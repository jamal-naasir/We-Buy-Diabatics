<template>
  <Head title="Products" />
  <HomeLayout>
    <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
      <main class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-semibold text-b1 text-center mb-6">
          Products of {{ brandName }}
        </h1>

        <!-- Sorting Dropdown -->
        <div class="mb-4 flex justify-end items-center">
          <!-- <label class="mr-2 text-sm font-medium text-gray-700">
            Sort Products:
          </label> -->
          <SortDropdown v-model="sortOrder" />
        </div>

        <div class="grid grid-cols-3 gap-6">
          <Link
            v-for="product in sortedProducts"
            :key="product.id"
            :href="`/product/${product.slug}`"
            class="hover:shadow-lg border rounded p-4 flex flex-col space-y-8 relative overflow-hidden text-center"
          >
            <div class="rounded bg-gray-50 p-3">
              <img
                :src=" product.image ? `/storage/${product.image}` : '/images/placeholder-image.png' "
                class="object-cover w-100"
                :alt="`${product.name} product image`"
              />
            </div>
            <div>
              <h2 class="text-xl font-medium">{{ product.name }}</h2>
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
import { ref, computed } from 'vue';
import SortDropdown from "@/Components/SortDropdown.vue";

const props = defineProps({
  products: Array,
  brandName: String,
  meta_title: String,
  meta_description: String,
  meta_tags: Array
});

// Reactive sort order state ('asc' or 'desc')
const sortOrder = ref('asc');

// Create a computed array of products sorted by title.
const sortedProducts = computed(() => {
  return [...props.products].sort((a, b) => {
    return sortOrder.value === 'asc'
      ? a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' })
      : b.name.localeCompare(a.name, undefined, { numeric: true, sensitivity: 'base' });
  });
});

useHead({
  title: `${props.brandName} Products - We Buy Diabetic Supplies`,
  meta: [
    { name: 'description', content: props.meta_description },
    { name: 'keywords', content: props.meta_tags },
    { property: 'og:title', content: props.brandName },
    { property: 'og:description', content: props.meta_description },
    { property: 'og:type', content: 'website' },
    { property: 'og:url', content: window.location.href },
  ],
});
</script>
