<template>
    <Head title="Products" />
  <HomeLayout>
  <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
    <main class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-semibold text-b1 text-center mb-6">
        Products of {{ categoryName }}
      </h1>
      <div class="grid grid-cols-3 gap-6">
        <!-- Loop through the products array -->
        <Link
          v-for="product in products"
          :key="product.id"
          :href="`/product/${product.slug}`"
          class="hover:shadow-lg border rounded p-4 flex flex-col space-y-4 relative overflow-hidden"
        >
          <div class="rounded bg-gray-50 p-3">
            <img
              :src="product.image ? `/storage/${product.image}` : '/images/placeholder-image.png'"
              class="object-cover w-100"
              :alt="`${product.name} product image`"
            />
          </div>
          <div>
            <h2 class="text-xl font-medium text-center">{{ product.name }}</h2>
          </div>

        </Link>
      </div>
      <div v-if="products.length === 0" class="text-center text-gray-500">
        No products available for this brand.
      </div>
    </main>
  </div>
</HomeLayout>
</template>

<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head, Link } from '@inertiajs/vue3';
import { useHead } from '@vueuse/head';

const props = defineProps({
  products: Array,
  categoryName: String,
  meta_title: String,
  meta_description: String,
  meta_tags: Array
});
useHead({
    title: `${props.categoryName} Products - We Buy Diabetic Supplies`,
  meta: [
    {
      name: 'description',
      content: props.meta_description,
    },
    {
      name: 'keywords',
      content: props.meta_tags,
    },
    {
      property: 'og:title',
      content: props.categoryName,
    },
    {
      property: 'og:description',
      content: props.meta_description,
    },
    {
      property: 'og:type',
      content: 'website',
    },
    {
      property: 'og:url',
      content: window.location.href,
    },
  ],
});


</script>
