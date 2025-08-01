<script setup>
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import { Link, usePage,router } from "@inertiajs/vue3";
import { ref, onMounted, computed } from "vue";
import { cartStore } from "@/Stores/cartStore"; // Use the global cart store
const isDropdownOpen = ref(false);
const toggleDropdown = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
};
// Close dropdown when clicking outside
const closeDropdown = (e) => {
    if (!e.target.closest(".relative")) {
        isDropdownOpen.value = false;
    }
};
const isOpen = ref(false);
const toggleMenu = () => {
    isOpen.value = !isOpen.value;
};
onMounted(() => {
    document.addEventListener("click", closeDropdown);
});
// Access the current page's route
const page = usePage();
const user = page.props.auth.user;

// Computed property to check if the current link is active
const getActiveLink = (routeName) => {
    const currentRoute = page.props?.currentRouteName;
    if (!currentRoute) return "";
    const routeParts = currentRoute.split(".");

    return currentRoute == routeName || routeName.includes(routeParts[0])
        ? "font-bold active text-green-800"
        : "";
};
const props = defineProps({
    cartItems: {
        type: Array,
        default: () => [],
    },
    grandTotal: {
        type: Number,
        default: 0,
    },
});
const isAuthenticated = computed(() => {
    return !!page.props.auth.user;
});
</script>
<template>
    <nav class="front-nav border-none fixed w-full z-40">
        <div class="front-nav-primary">
            <div class="front-nav-primary-wrapper">
                <!-- Logo -->
                <Link :href="route('home')" class="flex items-center space-x-2">
                    <img
                        alt="selling platform logo"
                        class="h-20"
                        src="/images/we-buy-logo.png"
                    />
                </Link>
                <!-- Contact Information -->
                <div
                    class="mt-2 md:mt-0 flex flex-col md:flex-row items-center md:space-x-10"
                >
                    <!-- Email -->
                    <a
                        class="flex flex-row items-center space-x-2"
                        href="mailto:purchasing@webuydiabeticsupplies.com"
                    >
                        <i
                            class="fa-regular text-lg md:text-3xl text-green-800 fa-envelope"
                        ></i>
                        <span class="text-lg md:text-xl"
                            >purchasing@webuydiabeticsupplies.com</span
                        >
                    </a>
                    <!-- Phone -->
                    <a
                        class="flex flex-row items-center space-x-2"
                        href="tel:+1 (908) 882-5247"
                    >
                        <i
                            class="fa-solid text-lg md:text-3xl text-green-800 fa-phone"
                        ></i>
                        <span class="text-lg md:text-xl">(908) 882-5247</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="front-nav-secondary-wrapper">
            <!-- Header Component -->
            <header class="bg-[#fff] border-gray-200 rounded">
                <div
                    class="flex flex-wrap justify-between items-center mx-auto"
                >
                    <div
                        class="inline-flex flex-row items-center space-x-6 lg:space-x-8 xl:space-x-10 nav-active-hover"
                    >
                        <Link
                            :href="route('brands')"
                            :class="getActiveLink('brands')"
                            class=""
                            >Sell Supplies</Link
                        >
                        <!-- <Link :href="route('about')" :class="getActiveLink('about')" class="hidden md:inline"
                            >About</Link
                        >
                        <Link :href="route('terms')" :class="getActiveLink('terms')" class="hidden md:inline"
                            >Terms</Link
                        >
                        <Link :href="route('sms_terms')" :class="getActiveLink('sms')" class="hidden md:inline"
                            >SMS Terms</Link
                        > -->
                        <Link :href="route('faqs')" :class="getActiveLink('faqs')" class="hidden md:inline"
                            >FAQS</Link
                        >
                        <!-- <Link :href="route('privacy_policy')" :class="getActiveLink('privacy_policy')" class="hidden md:inline"
                            >Privacy Policy</Link
                        > -->
                        <Link :href="route('contact')" :class="getActiveLink('contact')" class="hidden md:inline"
                            >Contact</Link
                        >
                        <!-- <Link
                        v-if="!isAuthenticated"
                        :href="route('register')"
                            class="hidden md:inline"
                            >Register</Link
                        > -->
                        <Link
                        v-if="!isAuthenticated"
                        :href="route('login')"
                            class="hidden md:inline"
                            >Login</Link
                        >
                    </div>

                    <div class="flex items-center justify-center md:hidden">
                        <div class="relative">
                            <!-- Clickable Area -->
                            <span
                                class="cursor-pointer flex items-center space-x-1"
                                @click="toggleDropdown"
                            >
                                <i class="fas fa-cart-shopping"></i>
                                <span
                                    >${{
                                        cartStore.grandTotal.toFixed(2)
                                    }}</span
                                >
                            </span>

                            <!-- Dropdown Menu with Fade Transition -->
                            <transition
                                enter-active-class="transition-opacity duration-300 ease-out"
                                enter-from-class="opacity-0"
                                enter-to-class="opacity-100"
                                leave-active-class="transition-opacity duration-200 ease-in"
                                leave-from-class="opacity-100"
                                leave-to-class="opacity-0"
                            >
                                <div
                                    v-if="isDropdownOpen"
                                    class="absolute right-0 mt-2 w-[200px] bg-white shadow-lg rounded-lg border border-gray-200 z-50"
                                >
                                    <div
                                        v-if="cartStore.items.length > 0"
                                        class="p-4"
                                    >
                                        <!-- Cart Items -->
                                        <div
                                            v-for="item in cartStore.items"
                                            :key="`${item.variantId}-${item.expiryDuration}`"
                                            class="flex items-center space-x-4 mb-4 border rounded px-2 text-[18px]"
                                        >
                                            <img
                                                :src="
                                                    item.variantImage ||
                                                    '/images/placeholder-image.png'
                                                "
                                                :alt="item.variantName"
                                                class="w-12 h-12 object-cover rounded"
                                            />
                                            <div class="flex-1">
                                                <p class=" text-black">
                                                    {{ item.variantName }}
                                                </p>
                                                <div
                                                    class="flex flex-row gap-2"
                                                >
                                                    <p
                                                        class=" text-black"
                                                    >
                                                        Qty: {{ item.quantity }}
                                                    </p>
                                                    <p
                                                        class=" text-black"
                                                    >
                                                        Subtotal: ${{
                                                            item.subtotal.toFixed(
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- Delete Button -->
                                            <button
                                                @click="
                                                    cartStore.removeItem(item)
                                                "
                                                class="text-red-500 hover:text-red-700"
                                            >
                                                <i class="fas fa-trash hover:text-red-700 hover:bg-red-700"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Empty State -->
                                    <div
                                        v-else
                                        class="p-4 text-center text-gray-400"
                                    >
                                        <p class="text-xl">
                                            Your cart is empty.
                                        </p>
                                    </div>
                                    <!-- Total and Buttons -->
                                    <div
                                        class="flex justify-between items-center p-4"
                                    >
                                        <p class="text-lg font-medium">
                                            Total: ${{
                                                cartStore.grandTotal.toFixed(2)
                                            }}
                                        </p>
                                        <div class="flex space-x-2">
                                            <Link
                                                class="add-hover bg-transparent text-[#0F4D0F] font-medium px-4 py-2 rounded-md hover:underline"
                                                :href="route('brands')"
                                                >Add More</Link
                                            >
                                            <Link
                                                :href="!user || user.type === 2 ? '/checkout' : '/admin/orders/create'"
                                                class="no-underline bg-[#0F4D0F] text-white font-sm px-4 py-2 rounded-md hover:bg-[#008000]"
                                            >
                                                <span>Checkout</span>
                                            </Link>

                                        </div>
                                    </div>
                                </div>
                            </transition>
                        </div>
                        <!-- Bootstrap Hamburger Button -->
                        <button
                            class="navbar-toggler inline-flex items-center p-2 ml-3  text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
                            type="button"
                            @click="toggleMenu"
                            aria-controls="mobile-menu"
                            :aria-expanded="isOpen"
                            aria-label="Toggle navigation"
                        >
                            <span class="sr-only">Open main menu</span>
                            <!-- Hamburger Icon -->
                            <svg
                                v-if="!isOpen"
                                class="w-6 h-6"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                    clip-rule="evenodd"
                                ></path>
                            </svg>
                            <!-- Cross Icon -->
                            <svg
                                v-else
                                class="w-6 h-6"
                                fill="currentColor"
                                viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                ></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Bootstrap Collapse Menu -->
                    <div
                        class="w-full md:w-auto"
                        :class="{ collapse: !isOpen }"
                        id="mobile-menu"
                    >
                        <ul>
                            <Link
                                :href="route('about')"
                                class="text-black border-b px-4 py-2"
                                >About</Link
                            >
                            <Link
                                :href="route('terms')"
                                class="text-black border-b px-4 py-2"
                                >Terms</Link
                            >
                            <Link
                                :href="route('contact')"
                                class="text-black border-b px-4 py-2"
                                >Contact</Link
                            >
                            <Link
                                v-if="!isAuthenticated"
                                :href="route('register')"
                                class="text-black border-b px-4 py-2"
                                >Register</Link
                            >
                            <Link
                                v-if="!isAuthenticated"
                                :href="route('login')"
                                class="text-black border-b px-4 py-2"
                                >Login</Link
                            >

                        </ul>
                    </div>

                    <div
                        class="hidden md:flex space-x-4 items-center md:justify-center pt-2 md:pt-0 border-b border-gray-100 hover:bg-gray-50 md:hover:bg-transparent md:border-0 text-lg"
                    >
                        <div class="relative hidden md:inline">
                            <!-- Trigger -->
                            <span
                                class="cursor-pointer flex items-center space-x-1"
                                @click="toggleDropdown"
                            >
                                <i class="fas fa-cart-shopping"></i>
                                <span
                                    >${{
                                        cartStore.grandTotal.toFixed(2)
                                    }}</span
                                >
                            </span>

                            <!-- Dropdown Menu with Transition -->
                            <transition
                                enter-active-class="transition-opacity duration-300 ease-out"
                                enter-from-class="opacity-0"
                                enter-to-class="opacity-100"
                                leave-active-class="transition-opacity duration-200 ease-in"
                                leave-from-class="opacity-100"
                                leave-to-class="opacity-0"
                            >
                                <div
                                    v-if="isDropdownOpen"
                                    class="absolute right-0 mt-2 w-[450px] bg-white shadow-lg rounded-lg border border-gray-200 z-50"
                                >
                                    <div
                                        v-if="cartStore.items.length > 0"
                                        class="p-4"
                                    >
                                        <!-- Cart Items -->
                                        <div
                                            v-for="item in cartStore.items"
                                            :key="`${item.variantId}-${item.expiryDuration}`"
                                            class="flex items-center space-x-4 mb-4 border rounded p-3"
                                        >
                                            <img
                                                :src="
                                                    item.variantImage ||
                                                    '/images/placeholder-image.png'
                                                "
                                                :alt="item.variantName"
                                                class="w-16 h-16 object-cover rounded"
                                            />
                                            <div class="flex-1">
                                                <p class=" text-black">
                                                    {{ item.variantName }}
                                                </p>
                                                <div
                                                    class="flex flex-row gap-2"
                                                >
                                                    <p
                                                        class=" text-black"
                                                    >
                                                        Qty: {{ item.quantity }}
                                                    </p>
                                                    <p
                                                        class=" text-black"
                                                    >
                                                        Subtotal: ${{
                                                            item.subtotal.toFixed(
                                                                2
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- Delete Button -->
                                            <button
                                                @click="
                                                    cartStore.removeItem(item)
                                                "
                                                title="Delete"
                                                class="text-red-500 text-[18px]"
                                            >
                                                <i class="fas fa-trash hover:text-red-700"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Empty State -->
                                    <div
                                        v-else
                                        class="p-4 text-center text-gray-400"
                                    >
                                        <p class="text-xl">
                                            Your cart is empty.
                                        </p>
                                    </div>
                                    <!-- Total and Buttons -->
                                    <div
                                        class="flex justify-between items-center p-4"
                                    >
                                        <p class="text-lg font-medium">
                                            Total: ${{
                                                cartStore.grandTotal.toFixed(2)
                                            }}
                                        </p>
                                        <div class="flex space-x-2">
                                            <Link
                                                class="add-hover bg-transparent text-[#0F4D0F] font-medium px-4 py-2 rounded-md hover:underline"
                                                :href="route('brands')"
                                                >Add More</Link
                                            >
                                            <Link
                                                :href="!user || user.type === 2 ? '/checkout' : '/admin/orders/create'"
                                                class="no-underline bg-[#0F4D0F] text-white font-sm px-4 py-2 rounded-md hover:bg-[#008000]"
                                            >
                                                <span>Checkout</span>
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </transition>
                        </div>
                        <div
                            v-if="$page.props.auth.user"
                            class="hidden sm:ms-6 sm:flex sm:items-center"
                        >
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-base font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none"
                                            >
                                                {{ $page.props.auth.user.name }}
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <template v-if="user && user.type === 2">
                                            <DropdownLink :href="route('customer.orders')">
                                                My Orders
                                            </DropdownLink>
                                        </template>
                                        <template v-else>
                                            <DropdownLink :href="route('orders.index')">
                                                Orders
                                            </DropdownLink>
                                        </template>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>
                        <!-- <a
                            target="_blank"
                            class="transition hover:scale-105"
                            href="https://www.facebook.com/supportCash4diabeticstrips"
                            ><i class="fab fa-facebook-f text-green-800"></i
                        ></a>
                        <a
                            target="_blank"
                            class="transition hover:scale-105"
                            href="https://www.linkedin.com/"
                            ><i class="fab fa-linkedin text-green-800"></i
                        ></a>
                        <a
                            target="_blank"
                            class="transition hover:scale-105"
                            href="https://www.instagram.com/cash4diabeticstrips"
                            ><i class="fab fa-instagram text-green-800"></i
                        ></a>
                        <a
                            target="_blank"
                            class="transition hover:scale-105"
                            href="https://www.instagram.com/cash4diabeticstrips/"
                            ><i class="fab fa-x-twitter text-green-800"></i
                        ></a> -->
                    </div>
                </div>
            </header>
            <!-- Main Content -->
        </div>
    </nav>
</template>
