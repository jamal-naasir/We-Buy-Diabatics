<template>
<AuthenticatedLayout>
    <div class="bg-white shadow-lg rounded-lg p-6">
      <!-- Customer Information -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Customer Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Left Column -->
          <div>
            <p><strong>Customer ID:</strong> {{ user?.id ?? 'N/A' }}</p>
            <p><strong>Name:</strong> {{ user.name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ user.email ?? 'N/A' }}</p>
            <p v-if="user?.customer_details?.phone"><strong>Phone:</strong> {{ user.customer_details.phone }}</p>
          </div>
          <!-- Right Column -->
          <div>
            <p>
              <strong>Address:</strong>
              <span v-if="user?.customer_details?.address">{{ user.customer_details.address }}</span>
              <span v-else>N/A</span>
            </p>
            <p v-if="user?.customer_details?.city"><strong>City:</strong> {{ user.customer_details.city }}</p>
            <p v-if="user?.customer_details?.state"><strong>State:</strong> {{ user.customer_details.state }}</p>
            <p v-if="user?.customer_details?.country"><strong>Country:</strong> {{ user.customer_details.country }}</p>
          </div>
        </div>
      </div>

      <!-- Customer Orders -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Customer Orders</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3"></th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="order in user.orders || []" :key="order.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <Link :href="route('orders.show', order.id)" class="text-blue-500 hover:underline">
                    #{{ order.id }}
                  </Link>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  {{ new Date(order.created_at).toLocaleDateString() }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  ${{ order.total.toFixed(2) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span
                    class="inline-block px-3 py-1 text-sm font-semibold rounded-full"
                    :class="{
                      'text-green-800 bg-green-100': order.status === 'completed',
                      'text-yellow-800 bg-yellow-100': order.status === 'pending',
                      'text-red-800 bg-red-100': order.status === 'cancelled'
                    }"
                  >
                    {{ order.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <Link :href="route('orders.show', order.id)" class="text-indigo-600 hover:text-indigo-900">
                    View
                  </Link>
                </td>
              </tr>
            </tbody>
            <tfoot class="bg-gray-50">
              <tr>
                <td colspan="4" class="px-6 py-4 text-right font-semibold">Total Earnings:</td>
                <td class="px-6 py-4 text-right font-semibold">{{ user.orders.reduce((acc, order) => acc + order.total, 0).toFixed(2) ?? 0 }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

</AuthenticatedLayout>
  </template>

  <script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import { Link } from '@inertiajs/vue3';

  const props = defineProps({
    user: {
      type: Array,
      required: true,
    },
  //   orders: {
  //     type: Array,
  //     default: () => [],
  //   },
  });
  </script>

  <style scoped>
  /* Add custom styles if needed */
  </style>
