<template>
    <div class="bg-white shadow-lg rounded-lg p-6">
      <!-- Order Information -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Order Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Left Column -->
          <div>
            <p><strong>Order # :</strong> {{ order.id }}</p>
            <p><strong>Customer Name:</strong> {{ order.details.full_name }}</p>
            <p><strong>Email:</strong> {{ order.details.email }}</p>
            <p><strong>Total Amount:</strong> ${{ order.total.toFixed(2) }}</p>
          </div>
          <!-- Right Column -->
          <div>
            <p>
              <strong>Status:</strong>
              <span
                class="inline-block px-3 py-1 text-sm font-semibold rounded-full"
                :class="{
                  'text-green-800 bg-green-100': order.status === 'completed',
                  'text-yellow-800 bg-yellow-100': order.status === 'pending',
                  'text-red-800 bg-red-100': order.status === 'cancelled'
                }"
              >{{ order.status }}</span>
            </p>
            <p><strong>Order Date:</strong> {{ new Date(order.created_at).toLocaleDateString() }}</p>
          </div>
        </div>
      </div>

      <!-- Shipping and Payment Information -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Shipping & Payment</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Shipping Details -->
          <div>
            <p><strong>Shipping Method:</strong> {{ order.shipping_method }}</p>
            <p>
              <strong>Address:</strong>
              {{ order.details.address1 }}, {{ order.details.address2 }}
            </p>
            <p><strong>City:</strong> {{ order.details.city }}</p>
            <p><strong>State:</strong> {{ order.details.state }}</p>
            <p><strong>Zip Code:</strong> {{ order.details.zip }}</p>
            <p><strong>Country:</strong> {{ order.details.country }}</p>
          </div>
          <!-- Payment Details -->
          <div>
            <p><strong>Payment Method:</strong> {{ order.payment_method }}</p>
            <p v-if="order.payment_method === 'paypal'">
              <strong>PayPal Email:</strong> {{ order.details.paypal_email }}
            </p>
            <p><strong>Shipping Label:</strong>
              {{ order.details.shipping_label_by_mail ? 'Sent by Mail' : 'Not Sent' }}
            </p>
            <!-- Show payment details here -->
            <div class="mt-4">
              <template v-if="order.payment_method === 'bank'">
                <p class="mb-1"><strong>Bank Transfer Details:</strong></p>
                <p>
                  <strong>First Name:</strong>
                  {{ parseBankPaymentDetails(order.details.payment_details)?.firstName }}
                </p>
                <p>
                  <strong>Last Name:</strong>
                  {{ parseBankPaymentDetails(order.details.payment_details)?.lastName }}
                </p>
                <p>
                  <strong>Account Number:</strong>
                  {{ parseBankPaymentDetails(order.details.payment_details)?.accountNumber }}
                </p>
                <p>
                  <strong>Routing Number:</strong>
                  {{ parseBankPaymentDetails(order.details.payment_details)?.routingNumber }}
                </p>
              </template>
              <template v-else>
                <p>
                  <strong>{{ capitalize(order.payment_method) }} Handle:</strong>
                  {{ parseBankPaymentDetails(order.details.payment_details) }}
                </p>
              </template>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Items -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4">Order Items</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Product
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Quantity
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Price
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Subtotal
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="item in order.items" :key="item.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <img
                      :src="item.product_variant.image ? `/storage/${item.product_variant.image}` : '/images/placeholder-image.png'"
                      :alt="item.product_variant.type"
                      class="w-12 h-12 object-cover rounded-lg"
                    />
                    <div class="ml-4">
                      <p class="text-sm font-medium text-gray-900">
                        {{ item.product_variant.type }}
                      </p>
                      <p class="text-sm text-gray-500">
                        {{ item.product_variant.name }}
                      </p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <p class="text-sm text-gray-900">{{ item.quantity }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <p class="text-sm text-gray-900">
                    ${{ item.price.toFixed(2) }}
                  </p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <p class="text-sm text-gray-900">
                    ${{ (item.price * item.quantity).toFixed(2) }}
                  </p>
                </td>
              </tr>
              <tr v-if="order.details.adjustments">
                <td class="px-6 py-4 whitespace-nowrap">
                    <h2 class="text-lg font-semibold mb-4">Adjustments</h2>
                </td>
                <td class="px-6 py-4">
                    {{ parseBankPaymentDetails(order.details.adjustments).quantity }}
                </td>
                <td class="px-6 py-4">
                    ${{ parseBankPaymentDetails(order.details.adjustments).price }}
                </td>
                <td class="px-6 py-4">
                    ${{ parseBankPaymentDetails(order.details.adjustments).subtotal ? parseFloat(parseBankPaymentDetails(order.details.adjustments).subtotal).toFixed(2) : '0.00' }}
                </td>
                <td class="px-6 py-4"></td>
            </tr>
            <tr v-if="order.details.adjustments">
                <td class="px-6 py-4" colspan="5">
                    {{ parseBankPaymentDetails(order.details.adjustments).note }}
                </td>
            </tr>
            </tbody>
            <tfoot class="bg-gray-50">
              <tr>
                <td colspan="3" class="px-6 py-4 text-right font-semibold">
                  Grand Total:
                </td>
                <td class="px-6 py-4 text-right font-semibold">
                  ${{ order.total.toFixed(2) }}
                </td>
              </tr>

            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  const props = defineProps({
    order: {
      type: Object,
      required: true,
    },
  });

  // Helper function to parse bank details JSON string
  const parseBankPaymentDetails = (paymentDetails) => {
    if (!paymentDetails) return null;
    try {
      const parsed = JSON.parse(paymentDetails);
      return parsed || null;
    } catch (error) {
      return {};
    }
  };

  // Helper function to capitalize payment method names
  const capitalize = (str) => {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
  };

  console.log(props.order);
  </script>

  <style scoped>
  /* Add custom styles if needed */
  </style>
