<template>
    <Head :title="metaTitle" />
  <HomeLayout>
    <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
      <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" >
        <h1 class="text-3xl font-semibold text-b1 text-center mb-6">
          Choose Brand
        </h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

            <!-- <router-link :href="route('brand.products', brand.slug)">{{ brand.name }}</router-link> -->
            <Link
            v-for="brand in brands"
            :key="brand.id"
            :href="route('brand.products', brand.slug)"
            class="hover:shadow-lg border rounded p-4 flex flex-col space-y-4 relative overflow-hidden"
          >
            <div class="rounded bg-gray-100 p-3">
              <img
              :src="brand.image ? `/storage/${brand.image}` : '/images/placeholder-image.png'"
              class="rounded"
                :alt="`${brand.name} brand image`"
              />
            </div>
            <div>
              <h2 class="text-xl font-medium text-center">
                {{ brand.name }}
              </h2>
            </div>
          </Link>
        </div>
        <div v-if="brands.length === 0" class="text-center text-gray-500">
          No brands available at the moment.
        </div>
    </div>
    </div>

</HomeLayout>
</template>

<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head, Link } from '@inertiajs/vue3';
  // vue-meta dependency for metainfp
  import { useHead } from '@vueuse/head';
  import { computed, onMounted, ref } from 'vue';
  const currentUrl = ref('');

onMounted(() => {
  currentUrl.value = window.location.href;
});

const metaTitle = computed(() =>
  (props.metaDetails && props.metaDetails.meta_title) ?? 'Contact Us - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'Contact Us - We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'Contact Us - We Buy Diabetic Supplies'
);
const props = defineProps({
    brands: Array,
    meta_description: String,
        meta_tags: Array,
    meta_title: String,
    metaDetails: Object,
});

useHead({
    title: props.metaDetails?.meta_title ?? props.meta_title ?? 'All Brands - We Buy Diabetic Supplies',
    meta: [
        {
            name: 'description',
            content:
                props.metaDetails?.meta_description ??
                props.meta_description ??
                'Default description for All Brands',
        },
        {
            name: 'keywords',
            content:
                props.metaDetails?.meta_tags ??
                props.meta_tags ??
                'brands, ecommerce, shop',
        },
        {
            property: 'og:title',
            content: props.metaDetails?.meta_title ?? props.meta_title ?? 'Brands',
        },
        {
            property: 'og:description',
            content:
                props.metaDetails?.meta_description ??
                props.meta_description ??
                'Default description for All Brands',
        },
        {
            property: 'og:url',
            content: window.location.href,
        },
    ],
});
</script>
