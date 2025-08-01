<template>
    <!-- <Head title="About Us" /> -->
    <HomeLayout>
        <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
            <div
                class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 md:px-4 lg:px-8"
            >
                <div class="dynamic-page">
                    <h2>About Us</h2>
                    <p>
                        Over the past decade, webuydiabeticsupplies.com has worked with

                        tens of thousands of diabetics across the country,
                        providing a safe, reliable source for both buying and
                        selling diabetic supplies. Diabetes is increasing at an
                        alarming rate and we know from personal experience how
                        difficult the disease is to manage. We also believe
                        individuals have the right and the ability to manage
                        their disease, along with a physicians assistance.
                    </p>
                    <p>
                        We exist because medical supplies are always in demand.
                        Americans no longer have access to affordable supplies.
                        Consistency has disappeared and uncertainty continues to
                        grow. We are an independent company and we've created an
                        alternative market to buy or sell your supplies.
                    </p>
                    <p>
                        Our selling platform is fully automated so that you can
                        sell your supplies with minimal time and effort. We
                        provide a free return shipping label for you to ship
                        your supplies and release all payments within 24 hours
                        of processing your package.
                    </p>
                    <p>&nbsp;</p>
                    <h3>
                        <strong>AFFILIATIONS AND PARTNERSHIPS</strong>
                    </h3>
                    <p>
                        <a href="http://www.diabetes.org/">
                            <strong>American Diabetes Association</strong>
                        </a>
                        <strong> | </strong>
                        <a href="https://bbgi.com/">
                            <strong>Beasley Media Group</strong>
                        </a>
                        <strong> | </strong>
                        <a href="https://985thesportshub.com/">
                            <strong>98.5 The Sports Hub</strong>
                        </a>
                        <strong> | </strong>
                        <a href="https://ifl-usa.org/">
                            <strong>Insulin for Life</strong>
                        </a>
                        <strong> | </strong>
                        <a href="https://iheart.com/">
                            <strong>iHeartMedia</strong>
                        </a>
                        <strong> | </strong>
                        <a href="http://wrko.com/">
                            <strong>The Kuhner Report</strong>
                        </a>
                    </p>
                    <p>&nbsp;</p>
                    <p>

                        Running through the webuydiabeticsupplies.com Selling Platform with
                        Scott Zolak, at 98.5 The Sports Hub:
                    </p>
                    <p>
                        We exist because medical supplies are always in demand.
                        Americans no longer have access to affordable supplies.
                        Consistency has disappeared and uncertainty continues to
                        grow. We are an independent company and we've created an
                        alternative market to buy or sell your supplies.
                    </p>
                    <p>
                        Our selling platform is fully automated so that you can
                        sell your supplies with minimal time and effort. We
                        provide a free return shipping label for you to ship
                        your supplies and release all payments within 24 hours
                        of processing your package.
                    </p>

                </div>
            </div>
        </div>
    </HomeLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';

import HomeLayout from "@/Layouts/HomeLayout.vue";
import { useHead } from '@vueuse/head';
const props = defineProps({
    metaDetails: Object,
});
import { computed, onMounted, ref } from 'vue';
const currentUrl = ref('');

onMounted(() => {
  currentUrl.value = window.location.href;
});

const metaTitle = computed(() =>
  (props.metaDetails && props.metaDetails.meta_title) ?? 'About Us - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'About Us - We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'About Us - We Buy Diabetic Supplies'
);
useHead({
    title: metaTitle,
  meta: [
    {
      name: 'description',
      content: metaDescription,
    },
    {
      name: 'keywords',
      content: metaKeywords,
    },
    {
      property: 'og:title',
      content: metaTitle,
    },
    {
      property: 'og:description',
      content: metaDescription,
    },
    {
      property: 'og:type',
      content: 'website',
    },
    {
      property: 'og:url',
      content: currentUrl,
    },
  ],
});
</script>
