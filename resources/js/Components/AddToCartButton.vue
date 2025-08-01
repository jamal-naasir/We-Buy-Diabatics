<template>
    <div class="text-right mt-6">
      <button class="btn-blue" :disabled="grandTotal === 0" @click="addToCart(product)">
        <i class="fas fa-cart-plus"></i> Add To Cart
      </button>
    </div>
  </template>
  
  <script>
  export default {
    props: {
      product: {
        type: Object,
        required: true,
      },
    },
    methods: {
      addToCart(product) {
        this.$emit('add-to-cart', product);
      },
    },
  };
  </script>