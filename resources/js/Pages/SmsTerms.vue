<template>
    <Head :title="metaTitle" />
    <HomeLayout>
        <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
            <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="dynamic-page">
                    <h2>SMS Terms and Conditions</h2>
                    <p><strong>Product Description</strong><br>
                    By providing your mobile phone number, you consent to receive SMS messages from We Buy Diabetic Supplies related to order updates and notifications.</p>

                    <p><strong>Message Frequency</strong><br>
                    Message frequency may vary.</p>

                    <p><strong>Message and Data Rates</strong><br>
                    Standard message and data rates may apply depending on your carrier.</p>

                    <p><strong>Opting Out</strong><br>
                    You may opt out of receiving SMS messages at any time by replying with "STOP" to any SMS message you receive from us. After opting out, you will receive a confirmation message, and we will cease sending SMS messages to your number.</p>

                    <p><strong>Help and Support</strong><br>
                    If you need assistance or have questions about our SMS service, reply with "HELP" to any SMS message you receive, or contact our customer support team at 908-882-5247.</p>

                    <p><strong>Privacy Policy</strong><br>
                    Your phone number will be handled in accordance with our Privacy Policy. We do not share SMS opt-in consent with any third parties for solicitation purposes.</p>
                </div>
            </div>
        </div>
    </HomeLayout>
</template>

<script setup>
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
  (props.metaDetails && props.metaDetails.meta_title) ?? 'SMS Terms and Conditions - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'SMS Terms and Conditions for We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'SMS Terms, SMS Conditions, We Buy Diabetic Supplies'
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
