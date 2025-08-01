<script setup>
import { ref } from "vue";
import axios from "axios";
import { usePage,router } from "@inertiajs/vue3";

const props = defineProps({
  showInitial: {
    type: Boolean,
    default: false,
  },
});
const emit = defineEmits(["close"]);

const show = ref(props.showInitial);
const processing = ref(false);
const successMessage = ref("");
const errorMessage = ref("");

const page = usePage();

const sendResetEmail = async () => {
  processing.value = true;
  successMessage.value = "";
  errorMessage.value = "";
  try {
    // Post to your password reset endpoint so that it triggers the controller logic.
    await axios.post(route('password.email.reset'), {
        email: page.props.auth.user.email,
    });

    successMessage.value = "A reset link has been sent to your email.";
    localStorage.setItem('resetPromptShown', true);
    localStorage.removeItem('resetPrompt');
    await axios.post(route('logout'));
    // got to login page using inertia
    router.push(route('login'));

  } catch (err) {
    errorMessage.value = "Failed to send reset link. Please try again.";
  } finally {
    processing.value = false;
  }
};

const close = () => {
  show.value = false;
  emit("close");
};
</script>

<template>
  <div v-if="show" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
    <div class="bg-white rounded-xl shadow-lg max-w-3xl w-full mx-4 transform transition-all duration-300 scale-100 min-h-[120px] p-6 flex flex-col justify-between">
      <h2 class="text-xl font-semibold mb-4">Set Your Password</h2>
      <p class="mb-4">
        An account was created for you automatically. To secure your account,
        please set a new password by receiving a reset link to your email.
      </p>
      <div class="flex justify-end space-x-4">
        <button @click="sendResetEmail" :disabled="processing" class="bg-green-500 text-white px-4 py-2 rounded">
          {{ processing ? "Sending..." : "Send Reset Email" }}
        </button>
        <button @click="close" class="bg-gray-300 text-gray-700 px-4 py-2 rounded">
          Cancel
        </button>
      </div>
      <div v-if="successMessage" class="mt-4 text-green-600 absolute bottom-0 p-2">
        {{ successMessage }}
      </div>
      <div v-if="errorMessage" class="mt-4 text-red-600  absolute bottom-0 p-2">
        {{ errorMessage }}
      </div>
    </div>
  </div>
</template>
