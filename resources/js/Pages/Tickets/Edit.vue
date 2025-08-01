<template>
    <AuthenticatedLayout :toolbarTitle="'Edit Ticket'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Tickets', url: '/admin/tickets' },
        { text: 'Edit Tickets' },
      ]">

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" id="name" v-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</span>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" id="email" v-model="form.email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.email" class="text-sm text-red-600">{{ form.errors.email }}</span>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" id="phone" v-model="form.phone" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.phone" class="text-sm text-red-600">{{ form.errors.phone }}</span>
                            </div>
                            <div class="flex flex-col">
                                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" v-model="form.description" required class="mt-1 block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                            </div>

                            <div>
                                <button type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Update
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
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
const passwordInput = ref(null);

const props = defineProps({
    ticket: Object,
});

const form = useForm({
    name: props.ticket.name,
    email: props.ticket.email,
    phone: props.ticket.phone,
    description: props.ticket.description,
});

const submit = () => {
    const formData = new FormData();
    formData.append("name", form.name);
    formData.append("email", form.email);
    formData.append("phone", form.phone);
    formData.append("description", form.description);
    form.put(`/tickets/${props.ticket.id}`, formData, {
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            form.reset();
            console.log("Ticket updated successfully!");
        },
        onError: (errors) => {
            console.error("Error updating tickets:", errors);

        },
    });
};
</script>
