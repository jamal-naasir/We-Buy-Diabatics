<template>
    <AuthenticatedLayout>
      <div class="container mx-auto px-4 py-8">
        <OrderDetails :order="order" :variants="variants" />
      </div>
    </AuthenticatedLayout>
  </template>

  <script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import OrderDetails from '@/Components/OrderDetails.vue';

  const props = defineProps({
    order: Object,
    variants: Array,
  });
  </script>
