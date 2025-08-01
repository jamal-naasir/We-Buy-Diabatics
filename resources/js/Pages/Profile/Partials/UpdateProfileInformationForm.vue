<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import ImageInput from '@/Components/ImageInput.vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;
const customerDetails = user.customer_details || {};

const form = useForm({
    _method: 'PATCH', // Spoof PUT request for Laravel
    name: user.name,
    email: user.email,
    phone: customerDetails.phone || '',
    image: null,
    whatsapp: customerDetails.whatsapp || '',
    preferred_contact_method: customerDetails.preferred_contact_method || '',
    payment_method: customerDetails.payment_method || '',
    payment_details: customerDetails.payment_details || '',
    current_address: customerDetails.current_address || '',
    delivery_address: customerDetails.delivery_address || '',
});

const imageUrl = computed(() => {
    // if type of file
    if (form.image instanceof File) {
        return window.URL.createObjectURL(form.image);
    }
    return customerDetails.image ?  `/storage/${customerDetails.image}` : '/images/placeholder-image.png';
});

const handleImageUpload = (file) => {
    form.image = file;
};

</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                Profile Information
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Update your account's profile information and email address.
            </p>
        </header>

        <form
            @submit.prevent="form.post(route('profile.update'))"
            class="mt-6 space-y-6"
        >
            <ImageInput
                label="Profile Image"
                :imageUrl="imageUrl"
                :error="form.errors.image"
                @update:image="handleImageUpload"
            />
            <div>
                <InputLabel for="name" value="Name" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-gray-800">
                    Your email address is unverified.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>
            <div class="mt-4">
                <InputLabel for="phone" value="Phone Number" />
                <TextInput id="phone" type="text" class="mt-1 block w-full" v-model="form.phone" autocomplete="tel" />
                <InputError class="mt-2" :message="form.errors.phone" />
            </div>
            <div class="mt-4">
                <InputLabel for="whatsapp" value="WhatsApp (optional)" />
                <TextInput id="whatsapp" type="text" class="mt-1 block w-full" v-model="form.whatsapp" autocomplete="tel" />
                <InputError class="mt-2" :message="form.errors.whatsapp" />
            </div>
            <div class="mt-4">
                <InputLabel for="preferred_contact_method" value="Preferred Contact Method" />
                <select id="preferred_contact_method" v-model="form.preferred_contact_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="phone">Phone</option>
                    <option value="email">Email</option>
                    <option value="text">Text</option>
                    <option value="whatsapp">WhatsApp</option>
                </select>
                <InputError class="mt-2" :message="form.errors.preferred_contact_method" />
            </div>
            <div class="mt-4">
                <InputLabel for="current_address" value="Current Address" />
                <TextInput id="current_address" type="text" class="mt-1 block w-full" v-model="form.current_address" autocomplete="tel" />
                <InputError class="mt-2" :message="form.errors.current_address" />
            </div>
            <div class="mt-4">
                <InputLabel for="delivery_address" value="Street Address" />
                <TextInput id="delivery_address" type="text" class="mt-1 block w-full" v-model="form.delivery_address" autocomplete="tel" />
                <InputError class="mt-2" :message="form.errors.delivery_address" />
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900">Payment Information</h3>
                <div class="mt-4">
                    <InputLabel for="payment_method" value="Payment Preference" />
                    <select id="payment_method" v-model="form.payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="bank">Bank Details (ACH)</option>
                        <option value="venmo">Venmo (handle)</option>
                        <option value="zelle">Zelle (phone / email)</option>
                        <option value="paypal">PayPal (email)</option>
                        <option value="cashapp">Cash App (handle)</option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.payment_method" />
                </div>
                <div class="mt-4">
                    <InputLabel for="payment_details" value="Payment Details" />
                    <TextInput id="payment_details" type="text" class="mt-1 block w-full" v-model="form.payment_details" />
                    <InputError class="mt-2" :message="form.errors.payment_details" />
                </div>
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Save</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-gray-600"
                    >
                        Saved.
                    </p>
                </Transition>
            </div>
        </form>


    </section>
</template>
