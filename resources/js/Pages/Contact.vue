<template>
    <Head :title="metaTitle" />
    <HomeLayout>
      <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
        <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <article>
            <h1 class="text-[35px] font-bold text-b1 text-center mb-6">
              Contact Us
            </h1>
            <div class="flex md:flex-row flex-col gap-10">
              <!-- Left side contact info -->
              <div class="md:w-1/2 w-full">
                <h4 class="text-4xl">Contact</h4>
                <p class="py-2">
                  <strong>Location: </strong> 8 Morningside CT Flemington <br />
                  NJ 08822
                </p>
                <p class="py-2">
                    <strong>Phone: </strong>(908) 882-5247
                </p>
                <p class="py-2">
                  <strong>Email: </strong>
                  <a class="text-decoration-none" href="mailto:purchasing@webuydiabeticsupplies.com">
                    <span class="text-decoration-none">purchasing@webuydiabeticsupplies.com</span>
                  </a>
                </p>
                <!-- <div class="md:w-1/2 w-full mt-3">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d308822.4512237736!2d-74.793171!3d40.637135!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c38d9adbcc9f6b%3A0x1b4584f133289b5b!2s291%20US-22%2C%20Lebanon%2C%20NJ%2008833!5e1!3m2!1sen!2sus!4v1741339318331!5m2!1sen!2sus" width="450" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div> -->
              </div>
              <!-- Right side form -->
              <div class="md:w-1/2 w-full px-2">
                <form @submit.prevent="submit" class="flex flex-col space-y-5">
                  <div>
                    <label class="block font-medium text-sm text-gray-700" for="name">
                      First Name/Last Name <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="form.name"
                      class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                      id="name"
                      type="text"
                      autocomplete="full_name"
                    />
                    <p v-if="$v.form.name.$error" class="text-red-500 text-sm">
                      Full Name is required
                    </p>
                  </div>
                  <div>
                    <label class="block font-medium text-sm text-gray-700" for="email">
                      Email <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="form.email"
                      class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                      id="email"
                      type="email"
                      autocomplete="email"
                    />
                    <p v-if="$v.form.email.$error" class="text-red-500 text-sm">
                      Email is required
                    </p>
                  </div>
                  <div>
                    <label class="block font-medium text-sm text-gray-700" for="phone">
                      Phone <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="form.phone"
                      class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                      id="phone"
                      type="text"
                      autocomplete="phone"
                    />
                    <p v-if="$v.form.phone.$error" class="text-red-500 text-sm">
                      Phone is required
                    </p>
                  </div>
                  <!-- Communication Preference -->
                  <div>
                    <label class="block font-medium text-sm text-gray-700">
                      What is your preferred method of communication? <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-2 space-y-2">
                      <label class="flex items-center space-x-2">
                        <input
                          type="radio"
                          class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                          name="preferred_method"
                          value="phone"
                          v-model="form.preferred_method"
                        />
                        <span class="text-gray-700 font-medium">Phone</span>
                      </label>
                      <label class="flex items-center space-x-2">
                        <input
                          type="radio"
                          class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                          name="preferred_method"
                          value="email"
                          v-model="form.preferred_method"
                        />
                        <span class="text-gray-700 font-medium">Email</span>
                      </label>
                      <label class="flex items-center space-x-2">
                        <input
                          type="radio"
                          class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300"
                          name="preferred_method"
                          value="text"
                          v-model="form.preferred_method"
                        />
                        <span class="text-gray-700 font-medium">Text</span>
                      </label>
                      <p v-if="$v.form.preferred_method.$error" class="text-red-500 text-sm">
                        Preferred Method is required
                      </p>
                    </div>
                  </div>
                  <!-- Agree Checkbox -->
                  <div class="mt-2">
                    <label class="inline-flex">
                      <input
                        type="checkbox"
                        v-model="form.agree"
                        class="form-checkbox mt-2"
                      />
                      <span class="ml-2 text-sm text-gray-500">
                        I agree to receive communications by text message from
                        We Buy Diabetic Supplies. You may opt-out by replying STOP or ask for more information by replying HELP. Message frequency varies. Message and data rates may apply. We do not sell your Mobile information to third parties/affiliates for marketing/promotional purposes. You may review our
                        <Link :href="privacyPolicy" class="text-blue-600 underline" target="_blank">Privacy Policy</Link>
                        to learn how your data is used.
                      </span>
                    </label>
                    <p v-if="$v.form.agree.$error" class="text-red-500 text-sm">
                      Please check the box to agree
                    </p>
                  </div>
                  <div>
                    <label class="block font-medium text-sm text-gray-700" for="message">
                      Message <span class="text-red-500">*</span>
                    </label>
                    <textarea
                      v-model="form.message"
                      class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 disabled:opacity-70 disabled:cursor-not-allowed focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                      id="message"
                      rows="10"
                    ></textarea>
                    <p v-if="$v.form.message.$error" class="text-red-500 text-sm">
                      Message is required
                    </p>
                  </div>
                  <div class="flex justify-end">
                    <button
                      class="bg-green-600 font-bold text-white hover:bg-green-800 btn-lg"
                      type="submit"
                      :disabled="form.processing"
                    >
                      Send Message
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </article>
        </div>
      </div>
    </HomeLayout>
  </template>

  <script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head, useForm } from '@inertiajs/vue3';
import { useToast } from 'vue-toastification';
import { reactive, computed, onMounted, ref } from 'vue';
import useVuelidate from '@vuelidate/core';
import { required, email } from '@vuelidate/validators';
import { useHead } from '@vueuse/head';

  const toast = useToast();

// Create a reactive form object using Inertia's useForm
const form = useForm({
  name: '',
  phone: '',
  email: '',
  agree: '',
  message: '',
  preferred_method: ''
});

// Define rules for validation using Vuelidate validators
const rules = {
  form: {
    name: { required },
    phone: { required },
    email: { required, email },
    message: { required },
    preferred_method: { required },
    agree: { required }
  }
};

// Assign Vuelidate instance to $v so it's auto-unwrapped in the template
const $v = useVuelidate(rules, { form });

const submit = async () => {
  $v.value.$touch();
  if ($v.value.$invalid) {
    return;
  }

  // Use Inertia's form.post to submit the form
  form.post(route('contact.send'), {
    onSuccess: () => {
      toast.success('Message sent successfully!', {
        timeout: 3000,
        closeOnClick: true,
      });
      form.reset();

      // Reset Vuelidate validation state
      $v.value.$reset();
    },
    onError: (errors) => {
      toast.error('Failed to send message. Please check the form and try again.', {
        timeout: 5000,
        closeOnClick: true,
      });
    },
  });
};
  const props = defineProps({
    metaDetails: Object,
  });

  const currentUrl = ref('');
  onMounted(() => {
    currentUrl.value = window.location.href;
  });

  const metaTitle = computed(() =>
    (props.metaDetails && props.metaDetails.meta_title) ?? 'Contact Us - We Buy Diabetic Supplies'
  );
  const metaDescription = computed(() =>
    (props.metaDetails && props.metaDetails.meta_description) ?? 'Contact Us - We Buy Diabetic Supplies'
  );
  const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'Contact Us - We Buy Diabetic Supplies'
  );

  useHead({
    title: metaTitle,
    meta: [
      {
        name: 'description',
        content: metaDescription,
      },
      {
        name: 'keywords',
        content: metaKeywords,
      },
      {
        property: 'og:title',
        content: metaTitle,
      },
      {
        property: 'og:description',
        content: metaDescription,
      },
      {
        property: 'og:type',
        content: 'website',
      },
      {
        property: 'og:url',
        content: currentUrl,
      },
    ],
  });
  </script>
