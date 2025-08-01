<template>
    <Head :title="metaTitle" />
    <HomeLayout @add-to-cart="handleAddToCart">
      <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
        <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-semibold text-b1 text-center mb-6">
            Variants for {{ productName }}
          </h1>
          <div class="flex flex-col md:flex-row space-x-4 relative justify-center">
            <div class="relative">
              <div
                class="w-full md:3/4"
                v-for="variant in variants"
                :key="variant.id"
              >
                <div class="flex flex-col md:flex-row space-y-8 md:space-y-0 md:space-x-8 mb-10">
                  <div class="md:w-1/4 p-4 md:p-0">
                    <div class="rounded bg-gray-50 p-3">
                      <img
                        :src="
                          variant.image
                            ? `/storage/${variant.image}`
                            : '/images/placeholder-image.png'
                        "
                        class="object-fit w-100 max-h-[300px]"
                        :alt="`${variant.name} variant image`"
                      />
                    </div>
                    <div>
                      <h2 class="text-xl font-medium text-center">
                        {{ variant.name }}
                      </h2>
                    </div>
                  </div>
                  <div class="w-full md:flex-1">
                    <div class="bg-b2 text-white px-3 py-2 font-semibold">
                      {{ variant.type }}
                      <sup><small>({{ variant.quantity }}ct)</small></sup>
                    </div>
                    <table
                      class="table-default"
                      v-if="variant.expiries?.length > 0"
                    >
                      <thead>
                        <tr>
                          <th>Min. Exp.</th>
                          <th>Unit Price</th>
                          <th class="w-2/6"># of Boxes</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="expiry in variant.expiries"
                          :key="expiry.expiry_duration"
                        >
                          <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            {{ expiry.expiry_duration }}
                          </td>
                          <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            ${{ expiry.price }}
                          </td>
                          <td class="px-0 md:px-6 py-4 whitespace-nowrap text-right">
                            <input
                              class="border-gray-300 disabled:cursor-not-allowed disabled:text-gray-800 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full min-w-[60px]"
                              type="number"
                              min="0"
                              step="1"
                              v-model.number="expiry.quantity"
                            />
                          </td>
                        </tr>
                        <tr>
                          <td colspan="3" class="text-right">
                            Sub Total:
                            <strong>
                              ${{ calculateSubTotal(variant).toFixed(2) }}
                            </strong>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="w-full p-4 md:p-0 md:w-1/6" v-if="variants.length > 0">
              <div class="md:sticky md:top-72 text-right">
                <div class="grand_total">
                  <span class="text-3xl">
                    Total:
                    <strong>${{ calculateGrandTotal().toFixed(2) }}</strong>
                  </span>
                </div>
                <button
                class="btn-blue"
                :disabled="calculateGrandTotal() === 0"
                @click="handleAddToCart"
                >
                <i class="fas fa-cart-plus"></i> Add To Cart
                </button>
            </div>
            </div>
          </div>
          <div v-if="variants.length === 0" class="text-center text-gray-500">
            No variants available for this brand.
          </div>
        </div>
      </div>
      <div
        v-if="showPopup"
        class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50 text-[18px]"
        >
        <div class="bg-white rounded-xl shadow-lg max-w-3xl w-full mx-4 transform transition-all duration-300 scale-100 min-h-[200px] flex flex-col justify-between text-start">
            <div class="p-8">
                <h2 class="text-3xl font-semibold text-gray-800 mb-6">Success!</h2>
                <div class="mt-2">
                    <p class="text-md text-gray-500">Product added. What would you like to do next?</p>
                </div>
            </div>
            <div class="bg-gray-100 px-8 py-6 flex justify-end space-x-4 rounded-b-xl">
                <button @click.prevent="handleGoToCheckout" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-xl rounded-lg transition duration-200">
                    Go to Checkout
                </button>
                <button @click="handleAddMore" class="px-4 py-2 rounded text-white bg-gray-600 hover:bg-gray-800">
                    Add More
                </button>
            </div>
        </div>
    </div>
    </HomeLayout>
  </template>

<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { cartStore } from "@/Stores/cartStore"; // Import the shared cart store
import { ref ,computed, onMounted} from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const user = usePage().props.auth.user;
import { useHead } from '@vueuse/head';

import { router } from "@inertiajs/vue3";
const showPopup = ref(false);

const handleAddMore = () => {
  // Hide the popup
  showPopup.value = false;

  // Optionally, you can reset the form or perform other actions here
  console.log('User wants to add more products');
};
const handleGoToCheckout = () => {

  const orderId = localStorage.getItem('order_id');
  if (orderId) {
    // Redirect to the edit page for the existing order
    router.visit(`/admin/orders/${orderId}/edit`);
  } else if (user && user.type == 1){
    // Redirect to the create page for a new order
    router.visit('/admin/orders/create');
  }else if (user && user.type == 2){
    // Redirect to the create page for a new order
    router.visit('/checkout');
  }else {
    router.visit('/checkout');
    }
};

const props = defineProps({
  variants: {
    type: Array,
    default: () => [],
  },
  productName: String,
  meta_description: String,
  meta_tags: Array,
});
const currentUrl = ref('');

onMounted(() => {
  currentUrl.value = window.location.href;
});

const metaTitle = computed(() =>
  (props.productName) ? `${props.productName} Variants - We Buy Diabetic Supplies` : 'Product Variants - We Buy Diabetic Supplies'
);

useHead({
  title: metaTitle,
  meta: [
    {
      name: 'description',
      content: props.meta_description,
    },
    {
      name: 'keywords',
      content: props.meta_tags,
    },
    {
      property: 'og:title',
      content: props.productName,
    },
    {
      property: 'og:description',
      content: props.meta_description,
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




/**
 * Calculate the sub-total for a variant.
 */
const calculateSubTotal = (variant) => {
  if (!variant.expiries) return 0;
  return variant.expiries.reduce((subTotal, expiry) => {
    return subTotal + (expiry.price * (expiry.quantity || 0));
  }, 0);
};

/**
 * Calculate the grand total for all variants.
 */
const calculateGrandTotal = () => {
  if (!props.variants) return 0;
  return props.variants.reduce((grandTotal, variant) => {
    return grandTotal + calculateSubTotal(variant);
  }, 0);
};

/**
 * Handle adding items to the cart.
 */
 const emit = defineEmits(['add-to-cart']);

const handleAddToCart = () => {
  const cartItems = props.variants.flatMap((variant) => {
    if (!variant.expiries) return [];
    return variant.expiries
      .filter((expiry) => expiry.quantity > 0)
      .map((expiry) => ({
        variantId: variant.id,
        variantName: variant.type,
        variantImage: variant.image ? `/storage/${variant.image}` : '/images/placeholder-image.png',
        expiryDuration: expiry.expiry_duration,
        price: expiry.price,
        quantity: expiry.quantity,
        subtotal: expiry.price * expiry.quantity,
      }));
  });

  cartStore.addToCart(cartItems);
  showPopup.value = true;
};

</script>

