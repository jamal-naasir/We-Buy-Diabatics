<template>
    <footer class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8 text-gray-500 text-[18px]">
        <div
            class="flex flex-col md:flex-row justify-between md:space-x-12 my-10"
        >
            <div class="flex flex-col space-y-6 w-full md:w-1/3">
                <a href="/">
                    <img
                        alt="selling platform logo"
                        class="h-20"
                        src="/images/we-buy-logo.png"
                    />
                </a>
                <div>
                    We buy all major brands of test strips, CGMs and Insulin
                    Pump Supplies.
                </div>
                <!-- <div class="flex flex-row space-x-6">
                    <a
                        href="https://www.facebook.com/supportCash4diabeticstrips"
                        class="transition hover:scale-105 rounded-red-icon bg-green-200 "
                        ><i class="fa-brands fa-facebook-f text-green-800"></i
                    ></a>
                    <a
                        href="https://www.linkedin.com/company/"
                        class="transition hover:scale-105 rounded-red-icon bg-green-200"
                        ><i class="fa-brands fa-linkedin text-green-800"></i
                    ></a>
                    <a
                        href="https://www.instagram.com/cash4diabeticstrips"
                        class="transition hover:scale-105 rounded-red-icon bg-green-200"
                        ><i class="fa-brands fa-instagram text-green-800"></i
                    ></a>
                    <a
                        href="https://twitter.com#"
                        class="transition hover:scale-105 rounded-red-icon bg-green-200"
                        ><i class="fa-brands fa-x-twitter text-green-800"></i

                    ></a>
                </div> -->
            </div>
            <div
                class="mt-6 md:mt-0 w-full md:w-2/3 flex flex-col md:flex-row justify-between space-y-6 md:space-y-0"
            >
                <div class="flex flex-col space-y-2 md:space-y-4  ">
                    <h3 class="text-xl font-semibold mb-6 text-black ">
                        Sell Supplies
                    </h3>
                    <Link :href="route('terms')">Terms</Link>
                    <Link :href="route('sms_terms')">SMS Terms</Link>
                    <Link :href="route('about')">About Us</Link>
                    <Link :href="route('faqs')">FAQs</Link>
                </div>
                <div class="flex flex-col space-y-2 md:space-y-4">
                    <h3 class="text-xl font-semibold mb-6 text-black">
                        Buy Supplies
                    </h3>
                    <div v-if="footerBrands.length">
                        <div class="mt-3" v-for="brand in footerBrands" :key="brand.id">
                            <a :href="route('brand.products', brand.slug)" >
                                {{ brand.name }}
                            </a>
                        </div>
                    </div>
                    <div v-else>
                        <p>No brands available</p> <!-- Fallback if no brands exist -->
                    </div>
                </div>
                <div class="flex flex-col space-y-2 md:space-y-4">
                    <h3 class="text-xl font-semibold mb-6 text-black">
                        Contact
                    </h3>
                    <div class="flex flex-row space-x-3">
                        <i class="fa-solid text-2xl text-green-800 fa-phone"></i>
                        <a href="tel:+1 (908) 882-5247">(908) 882-5247</a>
                    </div>
                    <div class="flex flex-row space-x-3">
                        <i class="fa-solid fa-envelope text-2xl text-green-800"></i>
                        <a href="mailto:purchasing@webuydiabeticsupplies.com"
                            >purchasing@webuydiabeticsupplies.com</a
                        >
                    </div>
                    <div class="flex flex-row space-x-3">
                        <i
                            class="fa-solid fa-location-dot text-2xl text-green-800"
                        ></i>
                        <div>
                            8 Morningside CT  <br />
                            Flemington NJ 08822
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-row space-x-6 flex items-center text-sm text-gray-400">
            <div>
                Copyright © 2025 We Buy Diabetic Supplies. All Right Reserved.
                Powered by
                <a
                    style="text-decoration: underline"
                    href="https://webuydiabeticsupplies.com/"
                    >We Buy Diabetic Supplies</a
                >
            </div>
            <div class="flex-1">
                <hr />
            </div>
            <div>
                 <Link :href="route('contact')" class="" >HELP &amp; SUPPORT</Link> |
                <Link :href="route('terms')" class="" >Terms &amp; Condition</Link>
            </div>
        </div>
    </footer>
</template>
<script setup>
import {computed, watchEffect }  from "vue";
import { Link } from "@inertiajs/vue3";
const props = defineProps({
    brands: {
        type: Array,
        default: () => [] // Ensures brands is always an array
    }

});
const footerBrands = computed(() => (props.brands ? props.brands.slice(0, 4) : []));

</script>
