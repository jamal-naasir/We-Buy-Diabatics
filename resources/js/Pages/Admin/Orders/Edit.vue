<template>
    <AuthenticatedLayout :toolbarTitle="'Edit Order'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Orders', url: '/admin/orders' },
        { text: 'Edit Orders' },
      ]">
      <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Edit Order</h1>
        <form @submit.prevent="submitOrder">
          <!-- Customer Details -->
          <div class="bg-white shadow rounded-lg p-4 mb-6">
              <!-- Update Button -->
              <div class="my-5 flex justify-between">
                <h2 class="text-lg font-semibold mb-4">Customer Details for Order # {{props.order.id ?? ''}}</h2>
                <button
                type="submit"
                class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition duration-150 ease-in-out"
                >
                Update Order
                </button>
            </div>
            <div class="space-y-4">
              <!-- Full Name -->
              <div class="flex flex-row space-x-4">
                <div class="flex flex-col w-1/2">
                  <label for="fullName" class="block font-medium text-sm text-gray-700 mb-1">Full Name</label>
                  <input
                    v-model="form.fullName"
                    type="text"
                    id="fullName"
                    placeholder="Full Name"
                    class="w-full px-2 border rounded"
                    :class="{ 'border-red-500': $v.form.fullName.$error }"
                  />
                  <p v-if="$v.form.fullName.$error" class="text-red-500 text-sm">Full Name is required</p>
                </div>

                <!-- Email -->
                <div class="flex flex-col w-1/2">
                  <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email</label>
                  <input
                    v-model="form.email"
                    type="email"
                    id="email"
                    placeholder="Email"
                    class="w-full px-2 border rounded"
                    :class="{ 'border-red-500': $v.form.email.$error }"
                  />
                  <p v-if="$v.form.email.$error" class="text-red-500 text-sm">Valid Email is required</p>
                </div>
              </div>

              <!-- Address Line 1 and 2 -->
              <div class="flex flex-row space-x-4">
                <div class="flex flex-col w-1/2">
                  <label for="address1" class="block font-medium text-sm text-gray-700 mb-1">Address Line 1</label>
                  <input
                    v-model="form.address1"
                    type="text"
                    id="address1"
                    placeholder="Address Line 1"
                    class="w-full px-2 border rounded"
                    :class="{ 'border-red-500': $v.form.address1.$error }"
                  />
                  <p v-if="$v.form.address1.$error" class="text-red-500 text-sm">Address Line 1 is required</p>
                </div>

                <div class="flex flex-col w-1/2">
                  <label for="address2" class="block font-medium text-sm text-gray-700 mb-1">Address Line 2</label>
                  <input
                    v-model="form.address2"
                    type="text"
                    id="address2"
                    placeholder="Address Line 2"
                    class="w-full px-2 border rounded"
                  />
                </div>
              </div>

              <!-- Zip Code and City -->
              <div class="flex flex-row space-x-4">
                <div class="flex flex-col w-1/2">
                  <label for="zip" class="block font-medium text-sm text-gray-700 mb-1">Zip Code</label>
                  <input
                    v-model="form.zip"
                    type="text"
                    id="zip"
                    placeholder="Zip Code"
                    class="w-full px-2 border rounded"
                    :class="{ 'border-red-500': $v.form.zip.$error }"
                  />
                  <p v-if="$v.form.zip.$error" class="text-red-500 text-sm">Zip Code is required</p>
                </div>

                <div class="flex flex-col w-1/2">
                  <label for="city" class="block font-medium text-sm text-gray-700 mb-1">City</label>
                  <input
                    v-model="form.city"
                    type="text"
                    id="city"
                    placeholder="City"
                    class="w-full px-2 border rounded"
                    :class="{ 'border-red-500': $v.form.city.$error }"
                  />
                  <p v-if="$v.form.city.$error" class="text-red-500 text-sm">City is required</p>
                </div>
              </div>

              <!-- State and Country -->
              <div class="flex flex-row space-x-4">
                <div class="flex flex-col w-1/2">
                  <label for="country" class="block font-medium text-sm text-gray-700 mb-1">Country</label>
                  <country-select
                    id="country"
                    placeholder="All Country"
                    :country="form.countrySelected"
                    @countrySelected="(country) => (form.countrySelected = country)"
                    class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                    :class="{ 'border-red-500': $v.form.countrySelected.$error }"
                  />
                  <p v-if="$v.form.countrySelected.$error" class="text-red-500 text-sm">Country is required</p>
                </div>

                <div class="flex flex-col w-1/2">
                  <label for="state" class="block font-medium text-sm text-gray-700 mb-1">State</label>
                  <region-select
                    id="state"
                    placeholder="All States"
                    :country="form.countrySelected"
                    :region="form.regionSelected"
                    @regionSelected="(region) => (form.regionSelected = region)"
                    class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                    :class="{ 'border-red-500': $v.form.regionSelected.$error }"
                  />
                  <p v-if="$v.form.regionSelected.$error" class="text-red-500 text-sm">State is required</p>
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
                                <img :src="`/storage/${item?.product_variant?.image}` || '/images/placeholder-image.png'" :alt="item.variantName" class="w-12 h-12 object-cover rounded-lg" />
                                <p class="ml-4 text-sm font-medium text-gray-900">{{ item?.product_variant?.type }}</p>
                            </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                            <input
                                class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ringgreen500 focus:bordergreen500 text-sm"
                                type="number"
                                v-model.number="item.quantity"
                                min="1"
                                @input="updateSubtotal(item)"
                            />
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ item.price.toFixed(2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ item.subtotal.toFixed(2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                            <button @click="removeItem(item)" class="text-red-500 hover:text-red-700 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                            </td>
                        </tr>

                      <!-- Empty State -->
                      <tr v-if="cartStore.items.length === 0">
                        <td colspan="5" class="px-6 py-4 text-center">
                          <div class="flex flex-col items-center justify-center space-y-3">
                            <span class="text-gray-600">No items in this order</span>
                            <button @click.prevent="navigateToAddProducts" class="textgreen600 hover:textgreen800 transition-colors">
                              <i class="fas fa-plus mr-2"></i>Add Products
                            </button>
                          </div>
                        </td>
                      </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                      <td class="px-6 py-4 whitespace-nowrap">
                        <h2 class="text-lg font-semibold mb-4">Adjustments</h2>
                      </td>
                      <td class="px-6 py-4">
                        <input
                          type="number"
                          v-model.number="form.adjustments.quantity"
                          class="w-16 p-2 border rounded"
                          @input="updateAdjustmentSubtotal(form.adjustments)"
                        />
                      </td>
                      <td class="px-6 py-4">
                        <input
                          type="number"
                          v-model.number="form.adjustments.price"
                          class="w-full p-2 border rounded"
                          placeholder="Enter adjustment price"
                          @input="updateAdjustmentSubtotal(form.adjustments)"
                        />
                      </td>
                      <td class="px-6 py-4">
                        ${{ form.adjustments.subtotal ? form.adjustments.subtotal.toFixed(2) : 0 }}
                      </td>
                      <td class="px-6 py-4"></td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                      <td class="px-6 py-4" colspan="5">
                        <textarea
                          v-model="form.adjustments.note"
                          class="w-full p-2 border rounded"
                          placeholder="Enter adjustment notes"
                        ></textarea>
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
            <!-- Payment Method -->
            <div class="flex flex-col">
                <label for="paymentMethod" class="block font-medium text-sm text-gray-700 mb-1">Payment Method</label>
                <select
                v-model="form.paymentMethod"
                id="paymentMethod"
                class="w-1/2 p-2 border rounded"
                :class="{ 'border-red-500': $v.form.paymentMethod.$error }"
                required
                >
                    <option value="zelle">Zelle</option>
                    <option value="venmo">Venmo</option>
                    <option value="cashapp">Cash App</option>
                    <option value="bank">Bank Transfer</option>
                </select>
                <p v-if="$v.form.paymentMethod.$error" class="text-red-500 text-sm">Payment Method is required</p>
            </div>
            <div class="mt-4">
                <!-- <label class="block font-medium text-sm text-gray-700 mb-1">Payment Details</label> -->
                <div v-if="form.paymentMethod === 'bank'">
                  <div class="flex flex-row space-x-4">
                    <div class="flex flex-col w-1/2">
                      <label for="bankFirstName" class="block font-medium text-sm text-gray-700 mb-1">
                        Bank First Name
                      </label>
                      <input
                        v-model="form.paymentDetails.firstName"
                        type="text"
                        id="bankFirstName"
                        placeholder="Enter first name"
                        class="w-full p-2 border rounded"
                      />
                    </div>
                    <div class="flex flex-col w-1/2">
                      <label for="bankLastName" class="block font-medium text-sm text-gray-700 mb-1">
                        Bank Last Name
                      </label>
                      <input
                        v-model="form.paymentDetails.lastName"
                        type="text"
                        id="bankLastName"
                        placeholder="Enter last name"
                        class="w-full p-2 border rounded"
                      />
                    </div>
                  </div>
                  <div class="flex flex-row space-x-4 mt-4">
                    <div class="flex flex-col w-1/2">
                      <label for="accountNumber" class="block font-medium text-sm text-gray-700 mb-1">
                        Account Number
                      </label>
                      <input
                        v-model="form.paymentDetails.accountNumber"
                        type="text"
                        id="accountNumber"
                        placeholder="Account Number"
                        class="w-full p-2 border rounded"
                      />
                    </div>
                    <div class="flex flex-col w-1/2">
                      <label for="routingNumber" class="block font-medium text-sm text-gray-700 mb-1">
                        Routing Number
                      </label>
                      <input
                        v-model="form.paymentDetails.routingNumber"
                        type="text"
                        id="routingNumber"
                        placeholder="Routing Number"
                        class="w-full p-2 border rounded"
                      />
                    </div>
                  </div>
                </div>
                <div v-else>
                  <label for="paymentHandle" class="block font-medium text-sm text-gray-700 mb-1">
                    Payment Handle
                  </label>
                  <input
                    v-model="form.paymentDetails"
                    type="text"
                    id="paymentHandle"
                    placeholder="Enter Payment Handle"
                    class="w-1/2 p-2 border rounded"
                  />
                </div>
              </div>
            <!-- PayPal Email Field (Visible only when PayPal is selected) -->
            <div v-if="form.paymentMethod === 'paypal'" class="flex flex-col">
                <label for="paypalEmail" class="block font-medium text-sm text-gray-700 mb-1">PayPal Email</label>
                <input
                v-model="form.paypalEmail"
                type="email"
                id="paypalEmail"
                placeholder="Enter PayPal Email"
                class="w-1/2 p-2 border rounded"
                :class="{ 'border-red-500': $v.form.paypalEmail.$error }"
                required
                />
                <p v-if="$v.form.paypalEmail.$error" class="text-red-500 text-sm">Valid PayPal Email is required</p>
            </div>
            <!-- dropdown for payment_status paid or not paid -->
            <div class="flex flex-col">
                <label for="paymentStatus" class="block font-medium text-sm text-gray-700 mb-1">Payment Status</label>
                <select
                v-model="form.paymentStatus"
                id="paymentStatus"
                class="w-1/2 p-2 border rounded"
                >
                <option value="paid">Paid</option>
                <option value="Unpaid">Not Paid</option>
                </select>
            </div>

            <!-- Shipping Method -->
            <!-- <div class="flex flex-col">
                <label for="shippingMethod" class="block font-medium text-sm text-gray-700 mb-1">Shipping Method</label>
                <select
                v-model="form.shippingMethod"
                id="shippingMethod"
                class="w-1/2 p-2 border rounded"
                :class="{ 'border-red-500': $v.form.shippingMethod.$error }"
                required
                >
                <option value="usps">USPS</option>
                <option value="fedex">FedEx</option>
                </select>
                <p v-if="$v.form.shippingMethod.$error" class="text-red-500 text-sm">Shipping Method is required</p>
            </div>

            <div class="flex items-center space-x-2">
                <input
                v-model="form.sendLabelByMail"
                type="checkbox"
                id="sendLabelByMail"
                class="form-checkbox h-5 w-5 textgreen600"
                />
                <label for="sendLabelByMail" class="text-gray-700">Send Label by Mail</label>
            </div>

            <div v-if="form.sendLabelByMail" class="text-sm text-gray-600">
                <p v-if="form.shippingMethod === 'usps'">
                <strong>USPS:</strong> A shipping label will be mailed to your address.
                </p>
                <p v-if="form.shippingMethod === 'fedex'">
                <strong>FedEx:</strong> A shipping label will be emailed to you. If you cannot print, it will be mailed to your address.
                </p>
            </div> -->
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
                                        form.shippingMethod === 'usps',
                                }"
                            >
                                <img
                                    class="h-16 lg:h-24 transition duration-400"
                                    :class="{
                                        'filter grayscale opacity-40':
                                            form.shippingMethod !==
                                            'usps',
                                    }"
                                    src="/images/usps-logo.webp"
                                    alt="usps logo"
                                />
                                <input
                                    class="hidden"
                                    type="radio"
                                    value="usps"
                                    v-model="form.shippingMethod"
                                />
                            </label>

                            <!-- FedEx Shipping Option -->
                            <label
                                class="flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg"
                                :class="{
                                    'bg-gray-50 shadow':
                                    form.shippingMethod ===
                                        'fedex',
                                }"
                            >
                                <img
                                    class="h-16 lg:h-24 transition duration-400"
                                    :class="{
                                        'filter grayscale opacity-40':
                                        form.shippingMethod !==
                                            'fedex',
                                    }"
                                    src="/images/fedex-logo.webp"
                                    alt="fedex logo"
                                />
                                <input
                                    class="hidden"
                                    type="radio"
                                    value="fedex"
                                    v-model="form.shippingMethod"
                                />
                            </label>
                        </div>

                        <div class="flex-1">
                            <!-- USPS Shipping Content -->
                            <div v-if="form.shippingMethod === 'usps'">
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
                                            form.uspsLabelOption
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
                                            form.uspsLabelOption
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
                                            form.uspsLabelOption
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
                                v-if="form.shippingMethod === 'fedex'"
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
                                            form.fedexLabelOption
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
                                            form.fedexLabelOption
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
                                            form.fedexLabelOption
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
import { ref, computed, onMounted, watch } from "vue";
import { cartStore } from "@/Stores/cartStore";
import CountrySelect from "@/Components/ui/inputs/country-region-select/country-select.vue";
import RegionSelect from "@/Components/ui/inputs/country-region-select/region-select.vue";
import useVuelidate from "@vuelidate/core";
import { required, email as emailValidator } from "@vuelidate/validators";

// Props
const props = defineProps({
  order: {
    type: Object,
    required: true,
  },
});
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

// Reactive Form Data
const form = ref({
  fullName: props.order.details.full_name,
  email: props.order.details.email,
  address1: props.order.details.address1,
  address2: props.order.details.address2,
  zip: props.order.details.zip,
  city: props.order.details.city,
  countrySelected: props.order.details.country,
  regionSelected: props.order.details.state,
  paymentMethod: props.order.payment_method,
  paypalEmail: props.order.details.paypal_email || "",
  paymentDetails: (function() {
    if (props.order.payment_method === "bank") {
      try {
        // If payment_details exists, parse it; otherwise return empty bank details.
        return JSON.parse(props.order.details.payment_details || '{}') || { firstName: "", lastName: "", accountNumber: "", routingNumber: "" };
      } catch (err) {
        return { firstName: "", lastName: "", accountNumber: "", routingNumber: "" };
      }
    } else {
      // For other methods, a handle is stored as a string.
      return JSON.parse(props.order.details.payment_details) || "";
    }
  })(),
  shippingMethod: props.order.shipping_method,
  sendLabelByMail: props.order.details.shipping_label_by_mail ? true : false,
  paymentStatus: props.order.details.payment_status,
  uspsLabelOption: props.order.details.usps_label_option || null,
  fedexLabelOption: props.order.details.fedex_label_option || null,
  dimensions: props.order.details.package_dimensions,
  weight: props.order.details.package_weight,
  labelCount: props.order.details.label_count,
  manualPackage: props.order.details.manual_package,
  adjustments: JSON.parse(props.order.details.adjustments || '{}') || { quantity: 1, price: 0, note: '',subtotal: 0 }
});
console.log('form', form)
watch(
  () => form.value.paymentMethod,
  (newMethod) => {
    if (newMethod === "bank") {
      // Ensure paymentDetails is an object
      if (typeof form.value.paymentDetails !== "object") {
        form.value.paymentDetails = { firstName: "", lastName: "", accountNumber: "", routingNumber: "" };
      }
    } else {
      // For non-bank, clear out paymentDetails if it's an object.
      if (typeof form.value.paymentDetails === "object") {
        form.value.paymentDetails = "";
      }
    }
  }
);
const adjustedGrandTotal = computed(() => {
  let total = totalAmount.value;
  if (
    (form.value.shippingMethod === "usps" && form.value.uspsLabelOption === "mail_box") ||
    (form.value.shippingMethod === "fedex" && form.value.fedexLabelOption === "mail_box")
  ) {
    total = total - 12;
  }
  console.log('adjustedGrandTotal adj', form)
  if(form.value.adjustments.subtotal) {
    total = total - form.value.adjustments.subtotal;
  }
  return total;
});
const parseAdjustments = (adjustment) => {
    if (!adjustment) return {};
    try {
      const parsed = JSON.parse(adjustment);
      return parsed || {};
    } catch (error) {
      return {};
    }
  };
// Order Items
const orderItems = ref([...props.order.items]);
// Validation Rules
const rules = {
  form: {
    fullName: { required },
    email: { required, emailValidator },
    address1: { required },
    zip: { required },
    city: { required },
    countrySelected: { required },
    regionSelected: { required },
    paymentMethod: { required },
    paypalEmail: { emailValidator },
    shippingMethod: { required },
  },
};

const $v = useVuelidate(rules, { form });

// Save form data to localStorage before navigating
const navigateToAddProducts = () => {
  const formData = {
    fullName: form.value.fullName,
    email: form.value.email,
    address1: form.value.address1,
    address2: form.value.address2,
    zip: form.value.zip,
    city: form.value.city,
    countrySelected: form.value.countrySelected,
    regionSelected: form.value.regionSelected,
    paymentMethod: form.value.paymentMethod,
    paypalEmail: form.value.paypalEmail,
    shippingMethod: form.value.shippingMethod,
    sendLabelByMail: form.value.sendLabelByMail,
    paymentStatus: form.value.paymentStatus,
    uspsLabelOption: form.value.uspsLabelOption,
    fedexLabelOption: form.value.fedexLabelOption,
    dimensions: form.value.dimensions,
    weight: form.value.weight,
    labelCount: form.value.labelCount,
    manualPackage: form.value.manualPackage,
  };
  localStorage.setItem('orderFormData', JSON.stringify(formData));
  localStorage.setItem('order_id', props.order.id);

  router.visit('/brands'); // Navigate to brands page
};

// Retrieve form data from localStorage when component mounts
onMounted(() => {
    if (props.order.items.length > 0) {
    cartStore.items = [...props.order.items];
  }


  const savedFormData = localStorage.getItem('orderFormData');
  if (savedFormData) {
    const formData = JSON.parse(savedFormData);
    form.value = { ...form.value, ...formData }; // Merge saved data with existing form data
  }
});

// Total Amount Calculation
const totalAmount = computed(() => {
  return cartStore.items.reduce((total, item) => total + item.subtotal, 0);
});


// Update Subtotal for Order Items
const updateSubtotal = (item) => {
  item.subtotal = item.price * item.quantity;
};
const updateAdjustmentSubtotal = (item) => {
  item.subtotal = item.price * item.quantity;
};

// Remove Item from Order Items
const removeItem = (item) => {
  cartStore.items = cartStore.items.filter((i) => i.id !== item.id);
};


// Submit Order
const submitOrder = async () => {
  const isFormValid = await $v.value.$validate();
  if (!isFormValid) {
    return;
  }

  const orderData = {
    items: [...cartStore.items], // Use only cartStore.items
    total: adjustedGrandTotal.value,
    full_name: form.value.fullName,
    email: form.value.email,
    address1: form.value.address1,
    address2: form.value.address2,
    zip: form.value.zip,
    city: form.value.city,
    country: form.value.countrySelected,
    state: form.value.regionSelected,
    payment_method: form.value.paymentMethod,
    paypal_email:
      form.value.paymentMethod === "paypal" ? form.value.paypalEmail : null,
    payment_details: form.value.paymentDetails, // added payment_details
    shipping_method: form.value.shippingMethod,
    shipping_label_by_mail: form.value.sendLabelByMail,
    payment_status: form.value.paymentStatus,
    usps_label_option: form.value.uspsLabelOption,
    fedex_label_option: form.value.fedexLabelOption,
    package_dimensions: packageInfo.value.dimensions,
    package_weight: packageInfo.value.weight,
    label_count: packageInfo.value.labelCount,
    manual_package: packageInfo.value.manualPackage,
    adjustments: form.value.adjustments
  };


  router.put(`/admin/orders/${props.order.id}`, orderData, {
    onSuccess: () => {
      console.log("Order updated successfully!");
      cartStore.clearCart();
      localStorage.removeItem('orderFormData');
      localStorage.removeItem('order_id'); // Clear order_id after submission
    },
    onError: (errors) => {
      console.log("Failed to update order. Please try again.", errors);
    },
  });
};
</script>
