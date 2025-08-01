<script setup>
import { cartStore } from "@/Stores/cartStore"; // Use the global cart store
</script>

<template>
  <div class="text-[18px]">
    <span @click="toggleDropdown">
      <i class="fas fa-cart-shopping"></i>
      <span>${{ cartStore.grandTotal.toFixed(2) }}</span>
    </span>

    <!-- Dropdown -->
    <div v-if="isDropdownOpen">
      <div v-if="cartStore.items.length > 0">
        <div v-for="item in cartStore.items" :key="item.variantId">
          <p>{{ item.variantName }}</p>
          <p>Qty: {{ item.quantity }}</p>
          <p>Subtotal: ${{ item.subtotal.toFixed(2) }}</p>
        </div>
        <p>Total: ${{ cartStore.grandTotal.toFixed(2) }}</p>
      </div>
      <div v-else>
        <p>Your cart is empty.</p>
      </div>
    </div>
  </div>
</template>
