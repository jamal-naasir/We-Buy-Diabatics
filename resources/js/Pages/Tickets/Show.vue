<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    ticket: Object,
    isAdmin: Boolean
})

const companyReview = ref(props.ticket.reviews || '')

const updateAdminReview = () => {
    router.put(route('tickets.review', props.ticket.id), {
        reviews: companyReview.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Optional: Show success message
            console.log('Review updated successfully.')

        }
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Ticket Header -->
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-semibold text-gray-800" v-if="isAdmin">
                            Ticket #{{ ticket.id }}
                        </h2>
                        <h2 class="text-2xl font-semibold text-gray-800" v-else>
                            Ticket Review
                        </h2>
                        <span :class="{
                            'px-4 py-2 rounded-full text-sm font-semibold': true,
                            'bg-yellow-100 text-yellow-800': ticket.status === 'pending',
                            'bg-green-100 text-green-800': ticket.status === 'resolved',
                            'bg-red-100 text-red-800': ticket.status === 'closed'
                        }">
                            {{ ticket.status }}
                        </span>
                    </div>
                </div>

                <!-- Ticket Content -->
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Subject</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ ticket.name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Submitted By</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ ticket.user.name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Date Submitted</h3>
                                <p class="mt-1 text-lg text-gray-900">
                                    {{ new Date(ticket.created_at).toLocaleDateString() }}
                                </p>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Description</h3>
                                <p class="mt-1 text-gray-900 whitespace-pre-line">{{ ticket.description }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Review Section -->
                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900">Company Review</h3>
                        <div class="mt-4">
                            <template v-if="isAdmin">
                                <textarea
                                    v-model="companyReview"
                                    rows="4"
                                    class="shadow-sm block w-full border-gray-300 rounded-md"
                                    placeholder="Add your review here..."
                                ></textarea>
                                <button
                                    @click="updateAdminReview"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md"
                                >
                                    Update Review
                                </button>
                            </template>
                            <p v-else class="text-gray-700 whitespace-pre-line">
                                {{ ticket.reviews || 'No company review yet.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
