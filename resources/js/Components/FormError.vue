<template>
    <span v-if="message" class="form-error">
      {{ message }}
    </span>
  </template>
  
  <script setup>
  defineProps({
    message: String
  });
  </script>
  
  <style scoped>
  .form-error {
    @apply text-sm text-red-600 mt-1 block;
  }
  </style>