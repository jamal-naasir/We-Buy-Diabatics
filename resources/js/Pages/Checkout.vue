<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { cartStore } from "@/Stores/cartStore";
import { reactive, ref, nextTick, computed, onMounted } from "vue";
import { router, usePage, Head } from "@inertiajs/vue3";
import CountrySelect from "@/Components/ui/inputs/country-region-select/country-select.vue";
import RegionSelect from "@/Components/ui/inputs/country-region-select/region-select.vue";
import { useToast } from "vue-toastification";
import { useHead } from "@vueuse/head";

const currentUrl = ref("");

onMounted(() => {
    currentUrl.value = window.location.href;
    if (localStorage.getItem("termsConfirmed") !== "true") {
        showTermsModal.value = true;
    }
});
// Define props
const props = defineProps({
    cartItems: {
        type: Array,
        default: () => [],
    },
    grandTotal: {
        type: Number,
        default: 0,
    },
    metaDetails: Object,
});
const metaTitle = computed(
    () =>
        (props.metaDetails && props.metaDetails.meta_title) ??
        "Checkout - We Buy Diabetic Supplies"
);
const metaDescription = computed(
    () =>
        (props.metaDetails && props.metaDetails.meta_description) ??
        "Checkout - We Buy Diabetic Supplies"
);
const metaKeywords = computed(
    () =>
        (props.metaDetails && props.metaDetails.meta_tags) ??
        "Checkout - We Buy Diabetic Supplies"
);
useHead({
    title: metaTitle,
    meta: [
        {
            name: "description",
            content: metaDescription,
        },
        {
            name: "keywords",
            content: metaKeywords,
        },
        {
            property: "og:title",
            content: metaTitle,
        },
        {
            property: "og:description",
            content: metaDescription,
        },
        {
            property: "og:type",
            content: "website",
        },
        {
            property: "og:url",
            content: currentUrl,
        },
    ],
});
const page = usePage();

// const selectedCountry = ref('US');
// const selectedState = ref('');
const countrySelected = ref("US");
const regionSelected = ref("");

const selectedPayment = ref("zelle");
const paypalEmail = ref("");
const selectedShipping = ref("usps");
const sendLabelByMail = ref(false);
const fullName = ref("");
const email = ref("");
const address1 = ref("");
const address2 = ref("");
const zip = ref("");
const city = ref("");
const serverErrors = ref(null);
const isChecked = ref(false);
const isChecked2 = ref(false);
const errorMessage = ref("");
const errorMessageRef = ref(null);
const toast = useToast();
const uspsLabelOption = ref("email");
const fedexLabelOption = ref("email");
const createAccount = ref(true);
const password = ref("");
const passwordConfirmation = ref("");

const showFedexModal = ref(false);
const showTermsModal = ref(false);
const terms = reactive({
    agreement1: false,
    agreement2: false,
    agreement3: false,
});
const allAgreed = computed(() =>
    terms.agreement1 && terms.agreement2 && terms.agreement3
);
const confirmTerms = () => {
    if (allAgreed.value) {
        localStorage.setItem("termsConfirmed", "true");
        showTermsModal.value = false;
    }
};
const adjustedGrandTotal = computed(() => {
    let total = cartStore.grandTotal;
    if (
        (selectedShipping.value === "usps" &&
            uspsLabelOption.value === "mail_box") ||
        (selectedShipping.value === "fedex" &&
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
    check: '',
    paypal: '',
    bank: {
        firstName: '',
        lastName: '',
        accountNumber: '',
        routingNumber: ''
    }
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
// const manualDimensions = ref("");
// const manualWeight = ref(0);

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
                dimensions: "",
                weight: 0,
                labelCount: 1 // With manual, you may later trigger an email request
            };
        }
    }
});
function actualSubmitOrder() {
    // The existing submit order logic (router.post)
    const orderData = {
        items: cartStore.items,
        total: cartStore.grandTotal,
        payment_method: selectedPayment.value,
        payment_details:
            selectedPayment.value === 'bank'
                ? paymentDetails.bank
                : paymentDetails[selectedPayment.value],
        shipping_method: selectedShipping.value,
        full_name: fullName.value,
        email: email.value,
        address1: address1.value,
        address2: address2.value,
        zip: zip.value,
        city: city.value,
        country: countrySelected.value,
        state: regionSelected.value,
        paypal_email: selectedPayment.value === "paypal" ? paypalEmail.value : null,
        shipping_label_by_mail: sendLabelByMail.value,
        usps_label_option: selectedShipping.value === "usps" ? uspsLabelOption.value : null,
        fedex_label_option: selectedShipping.value === "fedex" ? fedexLabelOption.value : null,
        package_dimensions: packageInfo.value.dimensions,
        package_weight: packageInfo.value.weight,
        label_count: packageInfo.value.labelCount,
        manual_package: packageOption.value === "manual" ? true : false,
        password: createAccount.value ? password.value : null,
        password_confirmation: createAccount.value ? passwordConfirmation.value : null,
    };

    router.post("/checkout", orderData, {
        preserveScroll: true,
        onSuccess: (success) => {
            localStorage.removeItem("fedexConfirmed");
            localStorage.removeItem("termsConfirmed");
            cartStore.clearCart();
            // Use flash message from backend if available; otherwise fallback
            const successMsg =
                page.props.message ||
                (page.props.auth && page.props.auth.user
                    ? "Order placed successfully!"
                    : "Order created successfully. Please log in to access your account.");
            toast.success(successMsg, {
                timeout: 3000,
                closeOnClick: true,
            });
            if (
                page.props?.auth?.user?.type == 2 &&
                localStorage.getItem("resetPromptShown") !== true
            ) {
                localStorage.setItem("resetPrompt", "true");
            }
            if (page.props?.auth?.user?.type == 1) {
                router.visit("/admin/orders");
            } else if (success.props.guest_url) {
                // Redirect to guest URL for guest orders
                router.visit(success.props.guest_url);
            } else if (page.props?.auth?.user?.type == 2) {
                router.visit(`/customer/confirm/${success.props.auth.order.id}`, {
                    method: 'get',
                    data: {

                    },
                });
            }
            serverErrors.value = null;
        },
        onError: (errors) => {
            console.log(errors, props);
            let errorMsg;
            if (errors) {
                errorMsg = Object.values(errors).flat().join(", ");
            } else {
                errorMsg =
                    page.props.error ||
                    "Failed to place order. Please try again.";
            }
            serverErrors.value = errorMsg;
            toast.error(errorMsg, {
                timeout: 5000,
                closeOnClick: true,
            });
            nextTick(() => {
                if (errorMessageRef.value) {
                    errorMessageRef.value.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }
            });
        },
    });
}
// Submit order function
const submitOrder = () => {
    if (!isChecked.value  || !isChecked2.value) {
        errorMessage.value =
            "You must agree to the terms and conditions to proceed.";
        nextTick(() => {
            if (errorMessageRef.value) {
                errorMessageRef.value.scrollIntoView({
                    behavior: "smooth",
                    block: "center",
                });
            }
        });
        return;
    }
    if (selectedShipping.value === "fedex") {
        // If order is below $500 or FedEx confirmation not stored, show modal.
        if (
            cartStore.grandTotal < 500 ||
            localStorage.getItem("fedexConfirmed") !== "true"
        ) {
            showFedexModal.value = true;
            return;
        }
    }
    actualSubmitOrder();
};

function confirmFedex() {
    // If order meets minimum, store confirmation; if below $500, do not store so it shows again next time.
    if (cartStore.grandTotal >= 500) {
        localStorage.setItem("fedexConfirmed", "true");
    }
    showFedexModal.value = false;
    // actualSubmitOrder();
}
function handleFedexSelection(event) {
    // Only show modal if FedEx is selected and confirmation missing.
    if (
        event.target.value === "fedex" &&
        (cartStore.grandTotal < 500 ||
            localStorage.getItem("fedexConfirmed") !== "true")
    ) {
        showFedexModal.value = true;
    }
}

function cancelFedex() {
    showFedexModal.value = false;
    // Optionally reset shipping method to a default option.
    selectedShipping.value = "usps";
}
</script>
<template>

    <Head :title="metaTitle" />

    <HomeLayout>
        <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col divide-y divide-dashed">
                <div class="pb-4">
                    <div v-if="errorMessage" ref="errorMessageRef"
                        class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p>{{ errorMessage }}</p>
                    </div>
                    <div v-if="serverErrors"
                        class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p>{{ serverErrors }}</p>
                    </div>
                    <div class="overflow-x-auto bg-white rounded-lg shadow-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <!-- Table Header -->
                            <thead class="bg-gray-50 text-[18px]">
                                <tr>
                                    <th class="px-6 py-3 text-left  text-gray-500 uppercase tracking-wider">
                                        Product
                                    </th>
                                    <th class="px-6 py-3 text-left  text-gray-500 uppercase tracking-wider">
                                        Quantity
                                    </th>
                                    <th class="px-6 py-3 text-left  text-gray-500 uppercase tracking-wider">
                                        Price
                                    </th>
                                    <th class="px-6 py-3 text-left  text-gray-500 uppercase tracking-wider">
                                        Subtotal
                                    </th>
                                    <th class="px-6 py-3 text-left  text-gray-500 uppercase tracking-wider">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <!-- Table Body -->
                            <tbody class="bg-white divide-y divide-gray-200 text-[18px]">
                                <!-- Render Cart Items -->
                                <tr v-if="cartStore.items.length > 0" v-for="item in cartStore.items"
                                    :key="`${item.variantId}-${item.expiryDuration}`"
                                    class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <img :src="item.variantImage ||
                                                '/images/placeholder-image.png'
                                                " :alt="item.variantName" class="w-12 h-12 object-cover rounded-lg" />
                                            <p class="ml-4  text-gray-900">
                                                {{ item.variantName }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- Quantity Input -->
                                        <input
                                            class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ringgreen500 focus:bordergreen500 text-sm"
                                            type="number" v-model.number="item.quantity" min="1" @input="
                                                cartStore.updateSubtotal(item)
                                                " />
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap  text-gray-500">
                                        ${{ item.price.toFixed(2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap  text-gray-500">
                                        ${{ item.subtotal.toFixed(2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- Delete Button -->
                                        <button @click="cartStore.removeItem(item)"
                                            class="text-red-500 hover:text-red-700 transition-colors " title="delete">
                                            <i class="fas fa-trash text-gray-500 hover:text-red-700"></i>
                                        </button>
                                    </td>
                                </tr>
                                <!-- Empty State -->
                                <tr v-else>
                                    <td colspan="5" class="px-6 py-4 text-center">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <span class="text-gray-600">Your shopping cart is
                                                empty</span>
                                            <Link :href="route('brands')"
                                                class="bg-green-600 hover:bg-green-800 text-white px-4 py-2 rounded">
                                            <i class="fas fa-plus mr-2 text-white"></i>Add Products
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                            <!-- Table Footer -->
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-right">
                                        <span class="text-xl font-semibold text-gray-900">Total:
                                            <strong class="text-green-600">${{
                                                adjustedGrandTotal.toFixed(
                                                2
                                                )
                                                }}</strong></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="mt-2" style="display: none">
                        <p class="text-sm text-red-600"></p>
                    </div>
                </div>
            </div>

            <div class="py-4 flex flex-col lg:flex-row space-y-4 lg:space-y-0 lg:space-x-4">
                <div class="w-full lg:w-3/4">
                    <form @submit.prevent="submitOrder" class="flex flex-col space-y-4">
                        <div class="panel">
                            <div class="panel-header">
                                How do you want to get paid?
                            </div>
                            <div class="panel-body flex flex-col space-y-3 lg:space-y-3 flex-wrap">
                                <!-- Payment Options -->
                                <div class="row items-center">
                                    <div class="col-md-12">
                                        <div class="row justify-content-center">
                                            <!-- Zelle Payment Option -->
                                            <label
                                            class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                            :class="{
                                                'bg-gray-50 shadow':
                                                    selectedPayment === 'zelle',
                                            }" title="Zelle">
                                            <img class="h-24 transition duration-400" :class="{
                                                'filter grayscale opacity-40':
                                                    selectedPayment !== 'zelle',
                                            }" src="/images/zelle-logo.svg" alt="zelle logo" />
                                            <input class="hidden" type="radio" value="zelle" v-model="selectedPayment" />
                                            <span class="text-sm font-semibold">Zelle</span>
                                            </label>

                                            <!-- Venmo Payment Option -->
                                            <label
                                            class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                            :class="{
                                                'bg-gray-50 shadow':
                                                    selectedPayment === 'venmo',
                                            }" title="Venmo">
                                            <img class="h-24 transition duration-400" :class="{
                                                'filter grayscale opacity-40':
                                                    selectedPayment !== 'venmo',
                                            }" src="/images/Venmo-Logo.svg" alt="venmo logo" />
                                            <input class="hidden" type="radio" value="venmo" v-model="selectedPayment" />
                                            <span class="text-sm font-semibold">Venmo</span>
                                            </label>

                                            <!-- Cashapp Payment Option -->
                                            <label
                                            class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                            :class="{
                                                'bg-gray-50 shadow':
                                                    selectedPayment === 'cashapp',
                                            }" title="Cash App">
                                            <img class="h-24 transition duration-400" :class="{
                                                'filter grayscale opacity-40':
                                                    selectedPayment !==
                                                    'cashapp',
                                            }" src="/images/cashapp-logo.svg" alt="cashapp logo" />
                                            <input class="hidden" type="radio" value="cashapp" v-model="selectedPayment" />
                                            <span class="text-sm font-semibold">Cash App</span>
                                            </label>
                                        </div>

                                    </div>
                                    <div class="col-md-12">
                                        <div class="row justify-content-center">
                                            <!-- Check Payment Option -->
                                        <label
                                        class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                        :class="{
                                            'bg-gray-50 shadow':
                                                selectedPayment === 'check',
                                        }" title="Check">
                                        <img class="h-24 transition duration-400" :class="{
                                            'filter grayscale opacity-40':
                                                selectedPayment !== 'check',
                                        }" src="/images/check-logo.webp" alt="check logo" />
                                        <input class="hidden" type="radio" value="check" v-model="selectedPayment" />
                                        <span class="text-sm font-semibold">Check</span>
                                        </label>
                                        <!-- PayPal Payment Option -->
                                        <label
                                        class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                        :class="{
                                            'bg-gray-50 shadow':
                                                selectedPayment === 'paypal',
                                        }" title="PayPal">
                                        <img class="h-24 transition duration-400" :class="{
                                            'filter grayscale opacity-40':
                                                selectedPayment !== 'paypal',
                                        }" src="/images/paypal-logo.webp" alt="paypal logo" />
                                        <input class="hidden" type="radio" value="paypal" v-model="selectedPayment" />
                                        <span class="text-sm font-semibold">PayPal</span>
                                        </label>
                                        <!-- Bank Transfer Payment Option -->
                                        <label
                                        class="col-md-3 mx-2 flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                        :class="{
                                            'bg-gray-50 shadow':
                                                selectedPayment === 'bank',
                                        }" title="Bank Transfer">
                                        <img class="h-24 transition duration-400" :class="{
                                            'filter grayscale opacity-40':
                                                selectedPayment !== 'bank',
                                        }" src="/images/icons8-bank-cards-48.png" alt="bank transfer logo" />
                                        <input class="hidden" type="radio" value="bank" v-model="selectedPayment" />
                                        <span class="text-sm font-semibold">Bank Transfer ACH</span>
                                        </label>
                                        </div>

                                    </div>
                                </div>

                                <!-- Content Display -->
                                <div class="mt-6 p-4 border rounded-lg">
                                    <div v-if="selectedPayment === 'zelle'">
                                        <label for="zelleHandle" class="block text-[18px] text-gray-700">
                                            Zelle Handle:
                                        </label>
                                        <input id="zelleHandle" type="text" v-model="paymentDetails.zelle"
                                            placeholder="Enter your Zelle handle"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <p class="text-red-600 font-bold mt-1">
                                            Please note: Zelle Payments are NOT reversible. Please verify your Zelle
                                            handle.We will not be held responsible for incorrect Zelle handles entered
                                            here.
                                        </p>
                                    </div>
                                    <div v-else-if="selectedPayment === 'venmo'">
                                        <label for="venmoHandle" class="block text-[18px] text-gray-700">
                                            Venmo Handle:
                                        </label>
                                        <input id="venmoHandle" type="text" v-model="paymentDetails.venmo"
                                            placeholder="Enter your Venmo handle"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <p class="text-red-600 font-bold mt-1">
                                            Please note: Venmo Payments are NOT reversible. Please verify your venmo
                                            handle. We will not be held responsible for incorrect venmo handles entered
                                            here.
                                        </p>
                                    </div>
                                    <div v-else-if="selectedPayment === 'cashapp'">
                                        <label for="cashappHandle" class="block text-[18px] text-gray-700">
                                            Cash App Handle:
                                        </label>
                                        <input id="cashappHandle" type="text" v-model="paymentDetails.cashapp"
                                            placeholder="Enter your Cash App handle"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <p class="text-red-600 font-bold mt-1">
                                            Please note: Cashapp Payments are NOT reversible. Please verify your Cashapp
                                            handle.We will not be held responsible for incorrect Cashapp handles entered
                                            here.
                                        </p>
                                    </div>
                                    <div v-else-if="selectedPayment === 'check'">
                                        <label for="checkHandle" class="block text-[18px] text-gray-700">
                                            Send Check to this address (optional)
                                        </label>
                                        <textarea id="checkHandle" v-model="paymentDetails.check"
                                            placeholder="Enter your Address"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                                    </div>
                                    <div v-else-if="selectedPayment === 'paypal'">
                                        <label for="paypalHandle" class="block text-[18px] text-gray-700">
                                            Paypal:
                                        </label>
                                        <input id="paypalHandle" type="text" v-model="paymentDetails.paypal"
                                            placeholder="Enter your paypal"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                    </div>
                                    <div v-else-if="selectedPayment === 'bank'">
                                        <label for="bankFirstName" class="block text-[18px] text-gray-700">
                                            First Name:
                                        </label>
                                        <input id="bankFirstName" type="text" v-model="paymentDetails.bank.firstName"
                                            placeholder="First Name"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <label for="bankLastName" class="block text-[18px] text-gray-700 mt-4">
                                            Last Name:
                                        </label>
                                        <input id="bankLastName" type="text" v-model="paymentDetails.bank.lastName"
                                            placeholder="Last Name"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <label for="accountNumber" class="block text-[18px] text-gray-700 mt-4">
                                            Account Number:
                                        </label>
                                        <input id="accountNumber" type="text"
                                            v-model="paymentDetails.bank.accountNumber" placeholder="Account Number"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <label for="routingNumber" class="block text-[18px] text-gray-700 mt-4">
                                            Bank Routing #:
                                        </label>
                                        <input id="routingNumber" type="text"
                                            v-model="paymentDetails.bank.routingNumber" placeholder="Routing Number"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                                        <div class="mt-4">
                                            <p class="block text-[18px] text-gray-700 mb-2">
                                                Please select your account type:
                                            </p>
                                            <label class="inline-flex items-center mr-4">
                                                <input type="radio" class="form-radio" value="checking"
                                                    v-model="paymentDetails.bank.accountType">
                                                <span class="ml-2 text-[18px]">Checking Account</span>
                                            </label>
                                            <label class="inline-flex items-center">
                                                <input type="radio" class="form-radio" value="savings"
                                                    v-model="paymentDetails.bank.accountType">
                                                <span class="ml-2 text-[18px]">Savings Account</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <!-- Shipping Options -->
                            <div class="panel">
                                <div class="panel-header">
                                    How do you want to ship your items?
                                </div>
                                <div class="panel-body flex flex-col lg:flex-row space-y-3 lg:space-y-0 lg:space-x-8">
                                    <!-- Shipping Options -->
                                    <div class="flex flex-row space-x-8 h-full">
                                        <!-- USPS Shipping Option -->
                                        <label
                                            class="flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                            :class="{
                                                'bg-gray-50 shadow':
                                                    selectedShipping === 'usps',
                                            }">
                                            <img class="h-16 lg:h-24 transition duration-400" :class="{
                                                'filter grayscale opacity-40':
                                                    selectedShipping !==
                                                    'usps',
                                            }" src="/images/usps-logo.webp" alt="usps logo" />
                                            <input class="hidden" type="radio" value="usps"
                                                v-model="selectedShipping" />
                                        </label>

                                        <!-- FedEx Shipping Option -->
                                        <label
                                            class="flex flex-col justify-center items-center space-y-3 cursor-pointer p-3 border rounded-lg mb-3"
                                            :class="{
                                                'bg-gray-50 shadow':
                                                    selectedShipping ===
                                                    'fedex',
                                            }">
                                            <img class="h-16 lg:h-24 transition duration-400" :class="{
                                                'filter grayscale opacity-40':
                                                    selectedShipping !==
                                                    'fedex',
                                            }" src="/images/fedex-logo.webp" alt="fedex logo" />
                                            <input class="hidden" type="radio" value="fedex" v-model="selectedShipping"
                                                @change="handleFedexSelection" />
                                        </label>
                                    </div>

                                    <div class="flex-1 text-[18px]">
                                        <!-- USPS Shipping Content -->
                                        <div v-if="selectedShipping === 'usps'">
                                            <div class="flex flex-col space-y-3">
                                                <label class="cursor-pointer flex items-center">
                                                    <input type="radio" name="uspsLabelOption" v-model="uspsLabelOption
                                                        " value="email" class="mr-2" />
                                                    <span>Email me a label, I
                                                        have a box (Printer
                                                        Required)</span>
                                                </label>
                                                <label class="cursor-pointer flex items-center">
                                                    <input type="radio" name="uspsLabelOption" v-model="uspsLabelOption
                                                        " value="mail" class="mr-2" />
                                                    <span>Mail me a label, I have
                                                        a box</span>
                                                </label>
                                                <label class="cursor-pointer items-center">
                                                    <input type="radio" name="uspsLabelOption" v-model="uspsLabelOption"
                                                        value="mail_box" class="mr-2" />
                                                    <span>Mail me a label and a box ($12 service fee)</span>
                                                    <p v-if="uspsLabelOption === 'mail_box'"
                                                        class="ml-2 text-[13px] pt-2 px-6 text-gray-600">
                                                        Please allow up to 7 days to receive your box and label.
                                                    </p>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- FedEx Shipping Content -->
                                        <div v-if="selectedShipping === 'fedex'">
                                            <!-- New label options -->
                                            <div class="flex flex-col space-y-3  text-[18px]">
                                                <label class="cursor-pointer flex items-center">
                                                    <input type="radio" name="fedexLabelOption" v-model="fedexLabelOption
                                                        " value="email" class="mr-2" />
                                                    <span>Email me a label, I
                                                        have a box (Printer
                                                        Required)</span>
                                                </label>
                                                <label class="cursor-pointer flex items-center">
                                                    <input type="radio" name="fedexLabelOption" v-model="fedexLabelOption
                                                        " value="mail" class="mr-2" />
                                                    <span>Mail me a label, I have
                                                        a box</span>
                                                </label>
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="fedexLabelOption" v-model="fedexLabelOption
                                                        " value="mail_box" class="mr-2" />
                                                    <span>Mail me a label and a
                                                        box ($12 service
                                                        fee)</span>
                                                    <p v-if="fedexLabelOption === 'mail_box'"
                                                        class="ml-2 text-[13px] pt-2 px-6 text-gray-600">
                                                        Please allow up to 7 days to receive your box and label.
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 border rounded bg-blue-50 text-[18px]">
                            <label class="flex flex-row items-center space-x-4" for="guest">
                                <span>Do you want to create a customer account when placing an order?</span>
                                <div class="toggle-container" tabindex="0" aria-checked="false" role="switch">
                                    <input type="checkbox" id="guest" v-model="createAccount" name="toggle" value="false" style="display: none;">
                                    <div class="toggle toggle-off" v-if="!createAccount">
                                        <span class="toggle-handle toggle-handle-off"></span>
                                        <span class="toggle-label">No</span><!--v-if-->
                                    </div>
                                    <div class="toggle toggle-on" v-if="createAccount">
                                        <span class="toggle-handle toggle-handle-on"></span>
                                        <span class="toggle-label">Yes</span><!--v-if-->
                                    </div>
                                </div>
                            </label>
                            <div  v-if="!createAccount">
                                <Link :href="route('login')" class="btn btn-success py-2 text-md  rounded-lg mx-2">
                                    Login
                                    </Link> or continue as
                                <strong>Guest</strong>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="panel-header">Where should we direct your payment?</div>
                            <div class="panel-body flex flex-col space-y-6">
                                <div class="flex flex-row space-x-4 col-span-6 sm:col-span-4">
                                    <div class="w-1/2">
                                        <label class="block text-[18px] text-gray-700" for="full_name"><span>Full Name
                                                <!----></span></label><input v-model="fullName"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="full_name" placeholder="John Doe" type="text" required />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>
                                    <div class="w-1/2">
                                        <label class="block text-[18px] text-gray-700" for="email"><span>Email
                                                <!----></span></label><input v-model="email"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="email" placeholder="johndoe@email.tld" type="email" required />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="createAccount" class="flex flex-row w-full mt-4 space-y-4 items-center">
                                    <div class="w-1/2 px-2">
                                        <label for="password" class=" block text-[18px] text-gray-700">Password</label>
                                        <input id="password" type="password" v-model="password"
                                            placeholder="Enter password"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring-indigo-200"
                                            required />
                                    </div>
                                    <div class="w-1/2 px-2 mt-0">
                                        <label for="password_confirmation"
                                            class=" block text-[18px] text-gray-700">Confirm Password</label>
                                        <input id="password_confirmation" type="password" v-model="passwordConfirmation"
                                            placeholder="Confirm password"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring-indigo-200"
                                            required />
                                    </div>
                                </div>
                                <div class="flex flex-row space-x-4 col-span-6 sm:col-span-4">
                                    <div class="w-1/2">
                                        <label class="block text-[18px] text-gray-700" for="address1"><span>Address 1
                                                <!----></span></label><input v-model="address1"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="address1" placeholder="Address line 1" type="text" required />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>
                                    <div class="w-1/2">
                                        <label class="block text-[18px] text-gray-700" for="address2"><span>Address 2
                                                <!----></span></label><input v-model="address2"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="address2" placeholder="Apt, Unit, Suite etc" type="text" />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                                    <!-- Zip Code -->
                                    <div>
                                        <label class="block text-[18px] text-gray-700" for="zip">
                                            Zip Code
                                        </label>
                                        <input v-model="zip"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="zip" placeholder="" type="text" required />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>

                                    <!-- City -->
                                    <div>
                                        <label class="block text-[18px] text-gray-700" for="city">
                                            City
                                        </label>
                                        <input v-model="city"
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full"
                                            id="city" placeholder="" type="text" required />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>

                                    <!-- Country and State -->
                                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                                        <!-- Country -->
                                        <div>
                                            <label class="block text-[18px] text-gray-700" for="country">
                                                Country
                                            </label>
                                            <country-select placeholder="All Country" :country="countrySelected"
                                                @countrySelected="
                                                    (country) =>
                                                    (countrySelected =
                                                        country)
                                                "
                                                class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full" />
                                            <div class="mt-2" style="display: none">
                                                <p class="text-sm text-red-600"></p>
                                            </div>
                                        </div>

                                        <!-- State -->
                                    </div>
                                    <div>
                                        <label class="block text-[18px] text-gray-700" for="state">
                                            State
                                        </label>
                                        <region-select placeholder="All Region" :country="countrySelected"
                                            :region="regionSelected" @regionSelected="
                                                (region) =>
                                                    (regionSelected = region)
                                            "
                                            class="border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm mt-1 block w-full" />
                                        <div class="mt-2" style="display: none">
                                            <p class="text-sm text-red-600"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-column justify-between">
                            <div class="flex-grow text-[18px] font-medium">
                                <div class="flex flex-col space-y-3"></div>
                                <div class="mt-2" style="display: none">
                                    <p class="text-sm text-red-600"></p>
                                </div>
                                <div class="flex flex-row items-center space-x-3 mb-4">
                                    <input id="terms" type="checkbox" v-model="isChecked"
                                        class="form-checkbox h-5 w-5 text-green-500" />
                                    <label for="terms" class="text-gray-700">
                                        I have read and agree to the
                                        <Link :href="route('terms')" class="underline" target="_blank">
                                        Terms and Conditions
                                        </Link>.

                                    </label>
                                </div>
                                <div class="flex flex-row  space-x-3">
                                    <input id="terms2" type="checkbox" v-model="isChecked2"
                                        class="mt-2 form-checkbox h-5 w-5 text-green-500" />
                                    <label for="terms2" class="text-gray-700 ">
                                        I agree that I am submitting supplies in the same condition as noted above and
                                        understand my supplies will not be returned if they do not arrive in the same
                                        condition. By submitting my contact information, I agree to receive text
                                        messages & communications from the company.

                                    </label>
                                </div>
                            </div>

                            <div class="flex-1 text-right ">
                                <button type="submit"
                                    class="btn btn-success text-bold">
                                    Get Paid
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- FedEx Confirmation Modal -->
        <div v-if="showFedexModal"
            class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
            <div
                class="bg-white rounded-xl shadow-lg max-w-3xl w-full mx-4 transform transition-all duration-300 scale-100 min-h-[300px] flex flex-col justify-end">
                <div class="p-8">
                    <h2 class="text-3xl font-semibold text-gray-800 mb-6">
                        FedEx Shipping Notice
                    </h2>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        FedEx shipments require that you drop off your package
                        at a FedEx location.
                        <br />
                        Note: Orders must be a minimum of
                        <span class="font-bold">$500</span>.
                    </p>
                </div>
                <div class="bg-gray-100 px-8 py-6 flex justify-end space-x-4 rounded-b-xl">
                    <button @click="confirmFedex"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-xl rounded-lg transition duration-200">
                        Confirm
                    </button>
                    <button @click="cancelFedex"
                        class="px-4 py-2 text-white bg-gray-600 hover:bg-gray-800 rounded-lg transition duration-200">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        <!-- Terms and Conditions Modal -->
        <Transition enter-active-class="transition ease-out duration-300" enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100" leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
            <div v-if="showTermsModal"
                class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                <div class="bg-white rounded-xl shadow-lg max-w-2xl w-full mx-4 p-6">
                    <h2 class="text-3xl font-bold mb-4">Before Proceeding</h2>
                    <p class="mb-4 text-[18px]">
                        We just need to confirm that you understand and agree to these terms:
                    </p>
                    <div class="mb-4 space-y-3">
                        <label class="flex items-center space-x-3 text-[18px]">
                            <input type="checkbox" v-model="terms.agreement1"
                                class="form-checkbox h-5 w-5 text-green-600" />
                            <span>All boxes meet the expiration guidelines notated on the order.</span>
                        </label>
                        <label class="flex items-center space-x-3 text-[18px]">
                            <input type="checkbox" v-model="terms.agreement2"
                                class="form-checkbox h-5 w-5 text-green-600" />
                            <span>None of my items are opened, used, severely torn, stained, stolen, or soiled.</span>
                        </label>
                        <label class="flex items-center space-x-3 text-[18px]">
                            <input type="checkbox" v-model="terms.agreement3"
                                class="form-checkbox h-5 w-5 text-green-600" />
                            <span>Items will not be returned if they do not meet conditions stated. They will be donated
                                or disposed of.</span>
                        </label>
                    </div>
                    <div class="flex justify-end">
                        <button @click="confirmTerms" :disabled="!allAgreed"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded disabled:opacity-50">
                            I agree
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </HomeLayout>
</template>
