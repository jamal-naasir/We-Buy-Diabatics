<template>
    <Head title="Create Tickets" />
    <AuthenticatedLayout :toolbarTitle="'Create Ticket'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Tickets', url: '/admin/tickets' },
        { text: 'Create Tickets', url: '/admin/tickets/create' },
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
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" id="phone" v-model="form.phone" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.phone" class="text-sm text-red-600">{{ form.errors.phone }}</span>
                            </div>
                            <div>
                                <!-- make a text area in tailwind which is description -->
                                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" v-model="form.description" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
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
import { ref } from 'vue';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    description: '',
});


const submit = () => {
    form.post(route('tickets.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            console.log('error',error);

        },
    });
};
</script>
