<script setup>
import { computed } from 'vue';
import Header from "@/Components/Header.vue";
import Footer from "@/Components/Footer.vue";
import { cartStore } from '@/Stores/cartStore';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
// Get brands from shared props (from middleware: 'auth.brands')
const brands = computed(() => page.props.auth.brands || []);
</script>

<template>
    <div>
        <div class="min-h-screen flex flex-col">
            <Header
            :cart-items="cartStore.cartItems"
            :grand-total="cartStore.grandTotal"
            class="top-0 sticky w-full z-50"
            />

            <main class="flex-grow bg-white">
            <slot @add-to-cart="updateCart" />
            </main>

            <Footer :brands="brands"/>
        </div>
    </div>
</template>
