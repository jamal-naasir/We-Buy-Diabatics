<template>
  <AuthenticatedLayout :toolbarTitle="'Create Order'" :toolbarBreadcrumbs="[
    { text: 'Home', url: '/' },
    { text: 'order', url: '/admin/orders' },
    { text: 'Create Orders', url: '/admin/orders/create' },
  ]">

      <div class="container mx-auto p-4">
        <!-- show error messages -->
        <div v-if="errors.length > 0" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Oops!</strong>
            <ul class="mt-2">
                <li v-for="(err, index) in errors" :key="index">{{ err }}</li>
            </ul>
        </div>
        <form @submit.prevent="submitOrder">
          <!-- Customer Details -->
          <div class="bg-white shadow rounded-lg p-4 mb-6">
            <div class="my-5 w-full flex justify-between items-center">
                <h2 class="text-lg font-semibold mb-4">Customer Details</h2>
                <!-- Submit Button -->
                    <button type="submit"class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition duration-150 ease-in-out">Create Order</button>

            </div>

            <div class="space-y-4">
                <div class="flex flex-row space-x-4">
                    <!-- Full Name -->
                    <div class="flex flex-col w-1/2">
                        <label for="fullName" class="block font-medium text-sm text-gray-700 mb-1">Full Name</label>
                        <input
                        v-model="fullName"
                        type="text"
                        id="fullName"
                        placeholder="Full Name"
                        class="w-full px-2 border rounded"
                        :class="{ 'border-red-500': $v.fullName.$error }"
                        />
                        <p v-if="$v.fullName.$error" class="text-red-500 text-sm">Full Name is required</p>
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col w-1/2">
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email</label>
                        <input
                        v-model="email"
                        type="email"
                        id="email"
                        placeholder="Email"
                        class="w-full px-2 border rounded"
                        :class="{ 'border-red-500': $v.email.$error }"
                        />
                        <p v-if="$v.email.$error" class="text-red-500 text-sm">Valid Email is required</p>
                    </div>
                </div>

                <div class="flex flex-row space-x-4">
                    <!-- Address Line 1 -->
                    <div class="flex flex-col w-1/2">
                        <label for="address1" class="block font-medium text-sm text-gray-700 mb-1">Address Line 1</label>
                        <input
                        v-model="address1"
                        type="text"
                        id="address1"
                        placeholder="Address Line 1"
                        class="w-full px-2 border rounded"
                        :class="{ 'border-red-500': $v.address1.$error }"
                        />
                        <p v-if="$v.address1.$error" class="text-red-500 text-sm">Address Line 1 is required</p>
                    </div>

                    <!-- Address Line 2 -->
                    <div class="flex flex-col w-1/2">
                        <label for="address2" class="block font-medium text-sm text-gray-700 mb-1">Address Line 2</label>
                        <input
                        v-model="address2"
                        type="text"
                        id="address2"
                        placeholder="Address Line 2"
                        class="w-full px-2 border rounded"
                        />
                    </div>
                </div>
                <div class="flex flex-row space-x-4">
                    <!-- Zip Code -->
                    <div class="flex flex-col w-1/2">
                        <label for="zip" class="block font-medium text-sm text-gray-700 mb-1">Zip Code</label>
                        <input
                        v-model="zip"
                        type="text"
                        id="zip"
                        placeholder="Zip Code"
                        class="w-full px-2 border rounded"
                        :class="{ 'border-red-500': $v.zip.$error }"
                        />
                        <p v-if="$v.zip.$error" class="text-red-500 text-sm">Zip Code is required</p>
                    </div>

                    <!-- City -->
                    <div class="flex flex-col w-1/2">
                        <label for="city" class="block font-medium text-sm text-gray-700 mb-1">City</label>
                        <input
                        v-model="city"
                        type="text"
                        id="city"
                        placeholder="City"
                        class="w-full px-2 border rounded"
                        :class="{ 'border-red-500': $v.city.$error }"
                        />
                        <p v-if="$v.city.$error" class="text-red-500 text-sm">City is required</p>
                    </div>
                </div>


              <!-- State and Country -->
              <div class="flex flex-row space-x-4">
                <div class="flex flex-col w-1/2">
                    <label for="country" class="block font-medium text-sm text-gray-700 mb-1">Country</label>
                    <country-select
                      id="country"
                      placeholder="All Country"
                      :country="countrySelected"
                      @countrySelected="(country) => (countrySelected = country)"
                      class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                      :class="{ 'border-red-500': $v.countrySelected.$error }"
                    />
                    <p v-if="$v.countrySelected.$error" class="text-red-500 text-sm">Country is required</p>
                </div>
                <div class="flex flex-col w-1/2">
                  <label for="state" class="block font-medium text-sm text-gray-700 mb-1">State</label>
                  <region-select
                    id="state"
                    placeholder="All States"
                    :country="countrySelected"
                    :region="regionSelected"
                    @regionSelected="(region) => (regionSelected = region)"
                    class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                    :class="{ 'border-red-500': $v.regionSelected.$error }"
                  />
                  <p v-if="$v.regionSelected.$error" class="text-red-500 text-sm">State is required</p>
                </div>

              </div>
            </div>
          </div>

          <!-- Order Items -->
          <div class="bg-white shadow rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold mb-4">Order Items</h2>
            <div class="flex flex-col divide-y divide-dashed">
              <div class="pb-4">
                <div class="overflow-x-auto bg-white rounded-lg shadow-lg">
                  <table class="min-w-full divide-y divide-gray-200">
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                      </tr>
                    </thead>
                    <!-- Table Body -->
                    <tbody class="bg-white divide-y divide-gray-200">
                      <!-- Render Cart Items -->
                      <tr v-if="cartStore.items.length > 0" v-for="item in cartStore.items" :key="`${item.variantId}-${item.expiryDuration}`" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                          <div class="flex items-center">
                            <img :src="item.variantImage || '/images/placeholder-image.png'" :alt="item.variantName" class="w-12 h-12 object-cover rounded-lg" />
                            <p class="ml-4 text-sm font-medium text-gray-900">{{ item.variantName }}</p>
                          </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                          <input
                            class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ringgreen500 focus:bordergreen500 text-sm"
                            type="number"
                            v-model.number="item.quantity"
                            min="1"
                            @input="cartStore.updateSubtotal(item)"
                          />
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ item.price.toFixed(2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ item.subtotal.toFixed(2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                          <button @click="cartStore.removeItem(item)" class="text-red-500 hover:text-red-700 transition-colors">
                            <i class="fas fa-trash"></i>
                          </button>
                        </td>
                      </tr>
                      <!-- Empty State -->
                      <tr v-else>
                        <td colspan="5" class="px-6 py-4 text-center">
                          <div class="flex flex-col items-center justify-center space-y-3">
                            <span class="text-gray-600">Your shopping cart is empty</span>
                            <button @click.prevent="navigateToAddProducts" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition duration-150 ease-in-out">
                              <i class="fa fa-plus text-white"></i> Add Products
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                    <!-- Table Footer -->
                    <tfoot class="bg-gray-50">
                      <tr>
                        <td colspan="5" class="px-6 py-4 text-right">
                          <span class="text-xl font-semibold text-gray-900">Total: <strong class="text-green-600">${{ adjustedGrandTotal.toFixed(2) }}</strong></span>
                        </td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment and Shipping -->
          <div class="bg-white shadow rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold mb-4">Payment & Shipping</h2>
            <div class="space-y-4">
                <div class="flex flex-row">

                </div>
              <!-- Payment Method -->
              <div class="flex flex-col">
                <label for="paymentMethod" class="block font-medium text-sm text-gray-700 mb-1">Payment Method</label>
                <select
                  v-model="paymentMethod"
                  id="paymentMethod"
                  class="w-1/2 p-2 border rounded"
                  :class="{ 'border-red-500': $v.paymentMethod.$error }"
                  required
                >
                  <option value="zelle">Zelle</option>
                  <option value="venmo">Venmo</option>
                  <option value="cashapp">Cash App</option>
                  <option value="bank">Bank Transfer</option>
                </select>
                <p v-if="$v.paymentMethod.$error" class="text-red-500 text-sm">Payment Method is required</p>
              </div>

              <!-- Content Display -->
              <div class="mt-6 p-4 border rounded-lg">
                <div v-if="paymentMethod === 'zelle'">
                  <label for="zelleHandle" class="block font-medium text-sm text-gray-700">
                    Zelle Handle:
                  </label>
                  <input
                    id="zelleHandle"
                    type="text"
                    v-model="paymentDetails.zelle"
                    placeholder="Enter your Zelle handle"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                </div>
                <div v-else-if="paymentMethod === 'venmo'">
                  <label for="venmoHandle" class="block font-medium text-sm text-gray-700">
                    Venmo Handle:
                  </label>
                  <input
                    id="venmoHandle"
                    type="text"
                    v-model="paymentDetails.venmo"
                    placeholder="Enter your Venmo handle"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                </div>
                <div v-else-if="paymentMethod === 'cashapp'">
                  <label for="cashappHandle" class="block font-medium text-sm text-gray-700">
                    Cash App Handle:
                  </label>
                  <input
                    id="cashappHandle"
                    type="text"
                    v-model="paymentDetails.cashapp"
                    placeholder="Enter your Cash App handle"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                </div>
                <div v-else-if="paymentMethod === 'bank'">
                  <label for="bankFirstName" class="block font-medium text-sm text-gray-700">
                    First Name:
                  </label>
                  <input
                    id="bankFirstName"
                    type="text"
                    v-model="paymentDetails.bank.firstName"
                    placeholder="First Name"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                  <label for="bankLastName" class="block font-medium text-sm text-gray-700 mt-4">
                    Last Name:
                  </label>
                  <input
                    id="bankLastName"
                    type="text"
                    v-model="paymentDetails.bank.lastName"
                    placeholder="Last Name"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                  <label for="accountNumber" class="block font-medium text-sm text-gray-700 mt-4">
                    Bank Account Number:
                  </label>
                  <input
                    id="accountNumber"
                    type="text"
                    v-model="paymentDetails.bank.accountNumber"
                    placeholder="Account Number"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                  <label for="routingNumber" class="block font-medium text-sm text-gray-700 mt-4">
                    Routing Number:
                  </label>
                  <input
                    id="routingNumber"
                    type="text"
                    v-model="paymentDetails.bank.routingNumber"
                    placeholder="Routing Number"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                </div>
            </div>

            <div>
            <!-- Shipping Options -->
            <div class="panel">
                <div class="panel-header">
                    How do you want to ship your items?
                </div>
                <div
                    class="panel-body flex flex-col lg:flex-row space-y-3 lg:space-y-0 lg:space-x-8"
                >
                    <!-- Shipping Options -->
                    <div class="flex flex-row space-x-8 h-full">
                        <!-- USPS Shipping Option -->
                        <label
                            class="flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg"
                            :class="{
                                'bg-gray-50 shadow':
                                    shippingMethod === 'usps',
                            }"
                        >
                            <img
                                class="h-16 lg:h-24 transition duration-400"
                                :class="{
                                    'filter grayscale opacity-40':
                                        shippingMethod !==
                                        'usps',
                                }"
                                src="/images/usps-logo.webp"
                                alt="usps logo"
                            />
                            <input
                                class="hidden"
                                type="radio"
                                value="usps"
                                v-model="shippingMethod"
                            />
                        </label>

                        <!-- FedEx Shipping Option -->
                        <label
                            class="flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg"
                            :class="{
                                'bg-gray-50 shadow':
                                    shippingMethod ===
                                    'fedex',
                            }"
                        >
                            <img
                                class="h-16 lg:h-24 transition duration-400"
                                :class="{
                                    'filter grayscale opacity-40':
                                        shippingMethod !==
                                        'fedex',
                                }"
                                src="/images/fedex-logo.webp"
                                alt="fedex logo"
                            />
                            <input
                                class="hidden"
                                type="radio"
                                value="fedex"
                                v-model="shippingMethod"
                            />
                        </label>
                    </div>

                    <div class="flex-1">
                        <!-- USPS Shipping Content -->
                        <div v-if="shippingMethod === 'usps'">
                            <div
                                class="flex flex-col space-y-3"
                            >
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="uspsLabelOption"
                                        v-model="
                                            uspsLabelOption
                                        "
                                        value="email"
                                        class="mr-2"
                                    />
                                    <span
                                        >Email me a label, I
                                        have a box (Printer
                                        Required)</span
                                    >
                                </label>
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="uspsLabelOption"
                                        v-model="
                                            uspsLabelOption
                                        "
                                        value="mail"
                                        class="mr-2"
                                    />
                                    <span
                                        >Mail me a label, I have
                                        a box</span
                                    >
                                </label>
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="uspsLabelOption"
                                        v-model="
                                            uspsLabelOption
                                        "
                                        value="mail_box"
                                        class="mr-2"
                                    />
                                    <span
                                        >Mail me a label and a
                                        box ($12 service
                                        fee)</span
                                    >
                                </label>
                            </div>
                        </div>

                        <!-- FedEx Shipping Content -->
                        <div
                            v-if="shippingMethod === 'fedex'"
                        >
                            <!-- New label options -->
                            <div
                                class="flex flex-col space-y-3"
                            >
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="fedexLabelOption"
                                        v-model="
                                            fedexLabelOption
                                        "
                                        value="email"
                                        class="mr-2"
                                    />
                                    <span
                                        >Email me a label, I
                                        have a box (Printer
                                        Required)</span
                                    >
                                </label>
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="fedexLabelOption"
                                        v-model="
                                            fedexLabelOption
                                        "
                                        value="mail"
                                        class="mr-2"
                                    />
                                    <span
                                        >Mail me a label, I have
                                        a box</span
                                    >
                                </label>
                                <label
                                    class="cursor-pointer flex items-center"
                                >
                                    <input
                                        type="radio"
                                        name="fedexLabelOption"
                                        v-model="
                                            fedexLabelOption
                                        "
                                        value="mail_box"
                                        class="mr-2"
                                    />
                                    <span
                                        >Mail me a label and a
                                        box ($12 service
                                        fee)</span
                                    >
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            </div>

          </div>
        <!-- Product Dimension Options -->
        <div class="panel my-4">
            <div class="panel-header font-semibold text-lg mb-2 bg-white">
            Package Dimensions and Weight
            </div>
            <div class="panel-body p-4 border rounded">
            <p>Total Items: {{ totalQuantity }}</p>
            <div v-if="!showExtraOptions">
                <p>
                Based on your order, your package will be automatically set to:
                <strong>{{ autoPackage.dimensions }}</strong> and weight
                <strong>{{ autoPackage.weight }} lbs</strong>.
                </p>
            </div>
            <div v-else>
                <p>
                For orders of 21 or more items, please choose:
                </p>
                <div class="flex flex-col space-y-2 mt-2">
                <label>
                    <input type="radio" value="autoSingle" v-model="packageOption" />
                    All my products will fit in a single box (Dimensions: 12x12x12, Weight: 6 lbs)
                </label>
                <label>
                    <input type="radio" value="autoDouble" v-model="packageOption" />
                    I will need 2 labels to ship my products (Two boxes of 12x12x12 & 6 lbs each)
                </label>
                <label>
                    <input type="radio" value="manual" v-model="packageOption" />
                    Manual – I will provide custom dimensions and weight via email.
                </label>
                </div>
                <div v-if="packageOption === 'manual'" class="mt-2">
                <input
                    type="text"
                    v-model="manualDimensions"
                    placeholder="Enter dimensions e.g. 10x10x10"
                    class="border p-2 rounded w-full mb-2"
                />
                <input
                    type="number"
                    v-model.number="manualWeight"
                    placeholder="Enter weight in lbs"
                    class="border p-2 rounded w-full"
                />
                <p class="text-sm text-gray-600 mt-1">
                    An email will be sent asking for further details.
                </p>
                </div>
            </div>
            <p class="mt-2 text-sm text-gray-500">
                (Note: These values will be used to generate your shipping label.)
            </p>
            </div>
        </div>
        </form>
      </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { router } from "@inertiajs/vue3";
import { reactive, ref, onMounted,computed } from "vue"; // Add onMounted
import { cartStore } from "@/Stores/cartStore";
import CountrySelect from "@/Components/ui/inputs/country-region-select/country-select.vue";
import RegionSelect from "@/Components/ui/inputs/country-region-select/region-select.vue";
import useVuelidate from '@vuelidate/core';
import { required, email as emailValidator } from '@vuelidate/validators';

const variants = ref([]); // Fetch variants from the backend
const items = ref([{ variantId: null, quantity: 1, price: 0 }]);

// Form fields
const fullName = ref("");
const email = ref("");
const address1 = ref("");
const address2 = ref("");
const zip = ref("");
const city = ref("");
const state = ref("");
const country = ref("");
const countrySelected = ref("");
const regionSelected = ref("");
const paymentMethod = ref("check");
const paypalEmail = ref("");
const shippingMethod = ref("usps");
const sendLabelByMail = ref(false);
const uspsLabelOption = ref("email");
const fedexLabelOption = ref("email");
const adjustedGrandTotal = computed(() => {
    let total = cartStore.grandTotal;
    if (
        (shippingMethod.value === "usps" &&
        uspsLabelOption.value === "mail_box") ||
        (shippingMethod.value === "fedex" &&
        fedexLabelOption.value === "mail_box"
        )
    ) {
        total = total - 12;
    }
    return total;
});
const paymentDetails = reactive({
    zelle: '',
    venmo: '',
    cashapp: '',
    bank: {
        firstName: '',
        lastName: '',
        accountNumber: '',
        routingNumber: ''
    }
});


// Error messages
const errors = ref([]);


// Validation rules
const rules = {
  fullName: { required },
  email: { required, emailValidator },
  address1: { required },
  zip: { required },
  city: { required },
  regionSelected: { required },
  countrySelected: { required },
  paymentMethod: { required },
  paypalEmail: { emailValidator },
  shippingMethod: { required },
};

const $v = useVuelidate(rules, { fullName, email, address1, zip, city, regionSelected, countrySelected, paymentMethod, paypalEmail, shippingMethod });

// Save form data to localStorage before navigating
const navigateToAddProducts = () => {
  const formData = {
    fullName: fullName.value,
    email: email.value,
    address1: address1.value,
    address2: address2.value,
    zip: zip.value,
    city: city.value,
    state: state.value,
    country: country.value,
    countrySelected: countrySelected.value,
    regionSelected: regionSelected.value,
    
    paymentMethod: paymentMethod.value,
    paypalEmail: paypalEmail.value,
    shippingMethod: shippingMethod.value,
    sendLabelByMail: sendLabelByMail.value,
    usps_label_option: shippingMethod.value === "usps" ? uspsLabelOption.value : null,
    fedex_label_option: shippingMethod.value === "fedex" ? fedexLabelOption.value : null,
    package_dimensions: packageInfo.value.dimensions,
    package_weight: packageInfo.value.weight,
    label_count: packageInfo.value.labelCount,
    manual_package: packageOption.value === "manual" ? true : false
  };
  localStorage.setItem('orderFormData', JSON.stringify(formData));
  router.visit('/brands'); // Navigate to brands page
};
// Compute total quantity from the cart
const totalQuantity = computed(() =>
    cartStore.items.reduce((sum, item) => sum + item.quantity, 0)
);

// For automatic dimensions/weight:
const autoPackage = computed(() => {
    const qty = totalQuantity.value;
    if (qty >= 1 && qty <= 6) {
        return { dimensions: "6x6x6", weight: 2, labelCount: 1 };
    }
    else if (qty >= 7 && qty <= 12) {
        return { dimensions: "9x9x9", weight: 4, labelCount: 1 };
    }
    else if (qty >= 13 && qty <= 20) {
        return { dimensions: "12x12x12", weight: 6, labelCount: 1 };
    }
    else {
        // For orders 21 or more we leave auto data as fallback
        return { dimensions: "12x12x12", weight: 6, labelCount: 1 };
    }
});

// For 21+ items, show extra options
const showExtraOptions = computed(() => totalQuantity.value >= 21);

// Radio selection for 21+ items
const packageOption = ref("autoSingle"); // "autoSingle" | "autoDouble" | "manual"
// For manual option we let user input custom dimension and weight:
const manualDimensions = ref("");
const manualWeight = ref(0);

// This computed value returns the final package info:
const packageInfo = computed(() => {
    if (!showExtraOptions.value) {
        // Use automatic values for qty 1-20
        return autoPackage.value;
    }
    else {
        // For 21+ items: check our selection
        if (packageOption.value === "autoSingle") {
            return { dimensions: "12x12x12", weight: 6, labelCount: 1 };
        }
        else if (packageOption.value === "autoDouble") {
            return { dimensions: "12x12x12", weight: 6, labelCount: 2 };
        }
        else if (packageOption.value === "manual") {
            return {
                dimensions: manualDimensions.value || "",
                weight: manualWeight.value || 0,
                labelCount: 1 // With manual, you may later trigger an email request
            };
        }
    }
});
// Retrieve form data from localStorage when component mounts
onMounted(() => {
  const savedFormData = localStorage.getItem('orderFormData');
  if (savedFormData) {
    const formData = JSON.parse(savedFormData);
    fullName.value = formData.fullName;
    email.value = formData.email;
    address1.value = formData.address1;
    address2.value = formData.address2;
    zip.value = formData.zip;
    city.value = formData.city;
    state.value = formData.state;
    country.value = formData.country;
    countrySelected.value = formData.countrySelected;
    regionSelected.value = formData.regionSelected;
    paymentMethod.value = formData.paymentMethod;
    paypalEmail.value = formData.paypalEmail;
    shippingMethod.value = formData.shippingMethod;
    sendLabelByMail.value = formData.sendLabelByMail;
    uspsLabelOption.value = formData.usps_label_option;
    fedexLabelOption.value = formData.fedex_label_option;
    packageInfo.value.dimensions = formData.package_dimensions;
    packageInfo.value.weight = formData.package_weight;
    packageInfo.value.labelCount = formData.label_count;
    packageOption.value = formData.manual_package ? "manual" : "autoSingle";

  }
});

// Submit order
const submitOrder = async () => {
  const isFormValid = await $v.value.$validate();
  if (!isFormValid) {
    return;
  }

  const orderData = {
    items: cartStore.items,
    total: adjustedGrandTotal.value,
    payment_method: paymentMethod.value,
    shipping_method: shippingMethod.value,
    full_name: fullName.value,
    email: email.value,
    address1: address1.value,
    address2: address2.value,
    zip: zip.value,
    city: city.value,
    country: countrySelected.value,
    state: regionSelected.value,
    payment_details:
    paymentMethod.value === 'bank'
                ? paymentDetails.bank
                : paymentDetails[paymentMethod.value],
    payment_method: paymentMethod.value,
    paypal_email: paymentMethod.value === "paypal" ? paypalEmail.value : null,
    shipping_method: shippingMethod.value,
    shipping_label_by_mail: sendLabelByMail.value,
    usps_label_option: shippingMethod.value === "usps" ? uspsLabelOption.value : null,
    fedex_label_option: shippingMethod.value === "fedex" ? fedexLabelOption.value : null,
    package_dimensions: packageInfo.value.dimensions,
    package_weight: packageInfo.value.weight,
    label_count: packageInfo.value.labelCount,
    manual_package: packageOption.value === "manual" ? true : false

  };

router.post("/admin/orders", orderData, {
    onSuccess: () => {
        console.log("Order created successfully!");
        cartStore.clearCart();
        localStorage.removeItem('orderFormData'); // Clear saved form data
        errors.value = [];
    },
    onError: (err) => {
        // Show error messages returned from the backend
        if (err) {
            errors.value = Object.values(err).flat();
        } else if (err.message) {
            errors.value = [err.message];
        } else {
            errors.value = ["Failed to create order. Please try again."];
        }
        console.log("Failed to create order. Please try again.", err);
    },
});
};
</script>
