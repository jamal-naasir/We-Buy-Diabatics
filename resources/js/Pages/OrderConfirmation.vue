<template>
    <HomeLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <!-- Order Header Section -->
          <div class="text-center mb-10">
            <div v-if="order.status === 'cancelled'" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                This order was cancelled on {{ formatDate(order.updated_at) }}
              </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
              Order Confirmation <span class="text-blue-600">#{{ order.id }}</span>
            </h1>
            <p class="text-lg text-gray-600">
              Placed on {{ formatDate(order.created_at) }}
            </p>
          </div>

          <!-- Order Status Stepper -->
          <div class="mb-12 px-6">
            <div class="relative flex justify-between items-center mb-8">
                <div v-for="(status, index) in statusSteps" :key="index" class="flex flex-col items-center w-1/4">
                    <div :class="`w-12 h-12 rounded-full flex items-center justify-center mb-2 ${currentStatusIndex >= index ? 'bg-blue-600 text-white' : 'bg-gray-200'}`">
                        <i :class="[statusIcons[index], currentStatusIndex >= index ? 'text-white' : '']"></i>
                    </div>
                    <span :class="`text-sm font-medium ${currentStatusIndex >= index ? 'text-blue-600' : 'text-gray-400'}`">
                        {{ status }}
                    </span>
                </div>
              <div class="absolute top-6 left-0 right-0 h-1 bg-gray-200 -z-10">
                <div class="bg-blue-600 h-full transition-all duration-500 ease-in-out"
                     :style="{ width: progressWidth }"></div>
              </div>
            </div>
          </div>

          <!-- Order Summary Cards -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Shipping Info Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
              <h3 class="text-lg font-semibold mb-4 flex items-center">
                <i class="fas fa-truck-moving text-blue-500 mr-2"></i>
                Shipping Information
              </h3>
              <div class="space-y-2 text-gray-600">
                <p>{{ order.details.full_name }}</p>
                <p>{{ order.details.address1 }}</p>
                <p v-if="order.details.address2">{{ order.details.address2 }}</p>
                <p>{{ order.details.city }}, {{ order.details.state }} {{ order.details.zip }}</p>
              </div>
            </div>

            <!-- Payment Info Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
              <h3 class="text-lg font-semibold mb-4 flex items-center">
                <i class="fas fa-credit-card text-green-500 mr-2"></i>
                Payment Method
              </h3>
              <div class="flex items-center">
                <img :src="paymentMethodLogo" class="w-12 h-12 mr-4 object-contain">
                <div>
                  <p class="font-medium">{{ capitalize(order.payment_method) }}</p>
                  <template v-if="order.payment_method === 'bank'">
                    <p class="text-sm text-gray-600">
                      Account: •••• {{ parseBankPaymentDetails(order.details.payment_details)?.accountNumber?.slice(-4) }}
                    </p>
                  </template>
                    <template v-else>
                        <p class="text-sm text-gray-600">
                        {{ parseBankPaymentDetails(order.details.payment_details) ?? 'Not Mentioned' }}
                        </p>
                    </template>
                </div>
              </div>
            </div>

            <!-- Order Total Card -->

          </div>

          <!-- Order Items Section -->
          <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
              <i class="fas fa-boxes text-orange-500 mr-3"></i>
              Order Items ({{ order.items.length }})
            </h2>
            <div class="space-y-6">
              <div v-for="item in order.items" :key="item.id"
                   class="flex items-center p-4 rounded-lg hover:bg-gray-50 transition-colors">
                   <img :src="item.product_variant.image ? `/storage/${item.product_variant.image}` : '/images/placeholder-image.png'"
                   :alt="item.product_variant.type"
                   class="w-20 h-20 object-cover rounded-lg shadow-sm border" />
                <div class="ml-6 flex-1">
                  <h3 class="font-semibold text-lg">{{ item.product_variant.type }}</h3>
                  <p class="text-gray-600">{{ item.product_variant.name }}</p>
                  <div class="flex items-center mt-2 text-sm text-gray-500">
                    <span class="mr-4">Qty: {{ item.quantity }}</span>
                    <span>Price: ${{ item.price }}</span>
                  </div>
                </div>
                <div class="text-right">
                  <p class="font-semibold">${{ (item.price * item.quantity).toFixed(2) }}</p>
                </div>

              </div>
              <div class="flex justify-between font-bold border-t pt-2">
                <span>Total:</span>
                <span class="text-blue-600">${{ order.total.toFixed(2) }}</span>
              </div>
            </div>
          </div>

          <!-- Action Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" v-if="order.status !== 'cancelled'">
            <button @click="printShippingLabel"
                    class="p-6 bg-white rounded-xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
              <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <i class="fas fa-print text-blue-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold mb-2">Print Shipping Label</h3>
                <p class="text-sm text-gray-600">Download and print your return label</p>
              </div>
            </button>

            <button @click="printOrderSummary"
                    class="p-6 bg-white rounded-xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
              <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <i class="fas fa-file-invoice text-green-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold mb-2">Order Summary</h3>
                <p class="text-sm text-gray-600">Print or save your order details</p>
              </div>
            </button>

            <button

            @click="openCancelConfirmation"
            class="p-6 bg-white rounded-xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow"
            :disabled="isCancelling"
          >
            <div class="text-center">
              <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-times-circle text-red-600 text-2xl"></i>
              </div>
              <h3 class="font-semibold mb-2">Cancel Order</h3>
              <p class="text-sm text-gray-600">Request order cancellation</p>
            </div>
          </button>
                  </div>
    <!-- Confirmation Modal -->
  <!-- Enhanced Confirmation Modal -->
  <div class="modal fade" id="cancelConfirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title font-bold">Confirm Order Cancellation</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to cancel this order? This action cannot be undone.</p>
          <!-- <div v-if="isGuest" class="mt-4 text-sm text-gray-600">
            <i class="fas fa-info-circle mr-2"></i>
            After cancellation, your access link will become invalid
          </div> -->
        </div>
        <div class="modal-footer">
          <button type="button" class="px-4 py-2 rounded text-white bg-gray-600 hover:bg-gray-800" data-bs-dismiss="modal">Close</button>
          <button
            type="button"
            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-xl rounded-lg transition duration-200"
            @click="confirmCancellation"
            :disabled="isCancelling"
          >
            <span v-if="isCancelling" class="spinner-border spinner-border-sm"></span>
            Confirm
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
      </HomeLayout>
</template>

<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { ref, computed } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import { useToast } from "vue-toastification";

const { order } = usePage().props;
const toast = useToast();

const effectiveStatus = computed(() => {
  if (order.status === 'cancelled') {
    return 'cancelled';
  }
  const status = order.status.toLowerCase();
  // If shipped but paid, then effective status is completed.
  if (status === 'shipped' && order.details?.paid_at) {
    return 'completed';
  }
  return status;
});

const statusSteps = computed(() => {
  if (effectiveStatus.value === 'cancelled') {
    return ['Cancelled'];
  }
  return ['Pending', 'Shipped', 'Completed'];
});

const statusIcons = computed(() => {
  if (effectiveStatus.value === 'cancelled') {
    return ['fas fa-times-circle'];
  }
  return ['fas fa-hourglass-start', 'fas fa-truck', 'fas fa-check-circle'];
});

const currentStatusIndex = computed(() => {
  if (effectiveStatus.value === 'cancelled') {
    return 0;
  }
  const steps = ['pending', 'shipped', 'completed'];
  const index = steps.indexOf(effectiveStatus.value);
  return index !== -1 ? index : 0;
});

// Map each effective status to a progress percent.
const statusMap = {
  pending: 20,
  shipped: 60,
  completed: 100,
  cancelled: 0,
};

const progressWidth = computed(() => {
  const width = statusMap[effectiveStatus.value] || 20;
  return width + "%";
});

const paymentMethodLogo = computed(() => {
  const method = order.payment_method;
  if(method === 'bank') return '/images/bank-logo.svg';
  if(method === 'paypal') return '/images/paypal-logo.png';
  if(method === 'venmo') return '/images/Venmo-Logo.svg';
  if(method === 'zelle') return '/images/zelle-logo.svg';
  if(method === 'cashapp') return '/images/cashapp-logo.svg';
  if(method === 'check') return '/images/check-logo.webp';
  if(method === 'paypal') return '/images/paypal-logo.webp';
  return '/images/default-payment.png';
});
const shippingMethodLogo = computed(() => {
  const method = order.shipping_method;
  if(method === 'usps') return '/images/usps-logo.webp';
  if(method === 'fedex') return '/images/fedex-logo.webp';
  return '/images/default-shipping.png';
});

// Helper: parse adjustments JSON
const parseBankPaymentDetails = (paymentDetails) => {
  if (!paymentDetails) return null;
  try {
    return JSON.parse(paymentDetails) || null;
  } catch (error) {
    return {};
  }
};

// Utility filter: capitalize first letter
const capitalize = (str) => {
  if (!str) return "";
  return str.charAt(0).toUpperCase() + str.slice(1);
};

function downloadPDF(pdf) {
    const linkSource = `data:application/pdf;base64,${pdf}`;
    const downloadLink = document.createElement("a");
    const fileName = "shipping-label.pdf";
    downloadLink.href = linkSource;
    downloadLink.download = fileName;
    downloadLink.click();
}
window.downloadPDF = downloadPDF;

const printShippingLabel = () => {
    console.log('order', order);

    if (order.details.label_data) {
        let labels;
        try {
            labels = JSON.parse(order.details.label_data);
        } catch (e) {
            // Fallback: not valid JSON; treat label_data as a single label
            labels = { label1: order.details.label_data };
        }
        // You can choose to give the user options if more than one label exists.
        // Here, for simplicity, if a label exists, download label1 automatically.
        if (labels.label1) {
            // Remove any problematic single quotes before downloading
            const safePDF = labels.label1.replace(/'/g, "\\'");
            downloadPDF(safePDF);
        } else {
            // Fall back to window.print() if no label found (or handle as needed)
            window.print();
        }
    } else {
        // If no label_data exists, fall back to print the window
        window.print();
    }
};

const printOrderSummary = () => {
    window.open(`/generate-pdf/${order.id}/${order.guest_hash}`, '_blank');
};

  const isCancelling = ref(false);

const openCancelConfirmation = () => {
  const modal = new bootstrap.Modal('#cancelConfirmationModal');
  modal.show();
};

const confirmCancellation = async () => {
  try {
    isCancelling.value = true;

    await router.delete(`/orders/${order.id}/cancel`, {
      preserveScroll: true,
      onSuccess: () => {
        toast.success('Order cancelled successfully');
        router.visit('/');
      },
      onError: (error) => {
        toast.error(error.message || 'Cancellation failed');
      }
    });

  } finally {
    isCancelling.value = false;
    const modal = bootstrap.Modal.getInstance('#cancelConfirmationModal');
    modal.hide();
  }
};

const openConfirmModal = () => {
  const modalEl = document.getElementById('confirmModal');
  const bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static' });
  // add these classes in modal d-flex justify-cener items-center
  bsModal.show();
};

window.openConfirm = openConfirmModal;

const formatDate = (dateStr) => {
  const d = new Date(dateStr);
  return d.toLocaleString();
};

</script>

<style scoped>
.panel {
  border: 1px solid #e5e7eb;
  padding: 1rem;
  border-radius: 0.375rem;
  background: #f9fafb;
}
.panel-header {
  font-weight: 600;
  margin-bottom: 0.5rem;
}
.btn {
  @apply px-4 py-2 rounded text-white;
}
.btn-blue {
  @apply bg-blue-600 hover:bg-blue-700;
}
.btn-yellow {
  @apply bg-yellow-500 hover:bg-yellow-600;
}
.btn-red {
  @apply bg-red-600 hover:bg-red-700;
}
</style>
