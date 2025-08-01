<template>
    <Head title="Create Users" />
    <AuthenticatedLayout :toolbarTitle="'Create Customer'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'customer', url: '/admin/customers' },
        { text: 'Create customers', url: '/admin/customers/create' },
      ]">

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" id="name" v-model="form.name" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</span>
                            </div>
                            <!-- generate code for email and password input type -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" id="email" v-model="form.email" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.email" class="text-sm text-red-600">{{ form.errors.email }}</span>
                            </div>
                            <ImageInput
                                label="Customer Image"
                                :imageUrl="imageUrl"
                                :error="form.errors.image"
                                @update:image="handleImageUpload"
                            />
                            <div>
                                <InputLabel for="password" value="New Password" />

                                <TextInput
                                    id="password"
                                    ref="passwordInput"
                                    v-model="form.password"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="new-password"
                                />

                                <InputError :message="form.errors.password" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel
                                    for="password_confirmation"
                                    value="Confirm Password"
                                />

                                <TextInput
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="new-password"
                                />

                                <InputError
                                    :message="form.errors.password_confirmation"
                                    class="mt-2"
                                />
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
                            <div>
                                <button type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Create
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head,useForm } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import { ref, computed } from 'vue';
import ImageInput from '@/Components/ImageInput.vue';

const passwordInput = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    image: null,
    password_confirmation: '',
    phone: '',
    whatsapp: '',
    preferred_contact_method: '',
    current_address: '',
    delivery_address: '',
    payment_method: '',
    payment_details: '',
});

const imageUrl = computed(() => {
    return form.image ? window.URL.createObjectURL(form.image) : '';
});
const handleImageUpload = (file) => {
    form.image = file;
};


const submit = () => {
    form.post(route('customers.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }

        },
    });
};
</script>
