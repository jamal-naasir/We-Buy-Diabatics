<template>
    <Head :title="metaTitle" />
    <HomeLayout>
        <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
            <div class="relative flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="dynamic-page">
                    <h2>Terms &amp; Conditions</h2>
                    <p>Please read these terms and conditions carefully before using the services provided by Cash 4 Diabetes Strips (“we,” “us,” “our”). By using our website or engaging in any transaction with us, you agree to comply with and be bound by the following terms and conditions.</p>
                    <p><strong>1. General Information</strong><br>
                    Cash 4 Diabetes Strips is a company that purchases unused or surplus diabetes test strips, Continuous Glucose Monitors (CGMs), and insulin pump supplies. The purchase of these items is subject to the terms outlined herein.</p>
                    <p><strong>2. Eligibility</strong><br>
                    To sell test strips, CGMs, and insulin pump supplies to Cash 4 Diabetes Strips, you must:<br>
                    - Be the rightful owner of the products.<br>
                    - Be at least 18 years of age or have a legal guardian’s consent if under 18.<br>
                    - Ensure that the products are valid and have not expired.<br>
                    - Adhere to all applicable laws, including those related to the sale of medical supplies.</p>
                    <p><strong>3. Product Requirements</strong><br>
                    We only purchase products that meet the following criteria:<br>
                    - All test strips, CGMs, and insulin pump supplies must be sealed and in their original packaging.<br>
                    - Test strips must not be expired. Expired or damaged items will not be accepted.<br>
                    - The products must be from recognized, major brands and be in good, sellable condition.<br>
                    - Continuous Glucose Monitors and insulin pump supplies must be unopened and unexpired.<br>
                    - We reserve the right to reject any items that do not meet these conditions.</p>
                    <p><strong>4. Pricing and Payment</strong><br>
                    The price offered for your test strips, CGMs, and insulin pump supplies will be determined by the condition and brand of the products. Once we receive your items, we will inspect them and provide a final offer. If you accept our offer:<br>
                    - Payment will be made via the method agreed upon (e.g., check, PayPal, etc.).<br>
                    - Payments will be processed within [insert number of days] business days after receiving and inspecting the items.<br>
                    - We reserve the right to adjust the final payment based on the condition of the items received.</p>
                    <p><strong>5. Shipping and Handling</strong><br>
                    - <strong>Shipping Costs:</strong> Unless otherwise specified, customers are responsible for the cost of shipping products to us. We will provide instructions for shipping when an order is placed.<br>
                    - <strong>Return Shipping:</strong> If we determine that the items you have sent do not meet our criteria, we may return them to you at your expense.<br>
                    - <strong>Shipping Risks:</strong> We are not responsible for any lost or damaged items during the shipping process. We recommend using a trackable shipping method to ensure the safe arrival of your products.</p>
                    <p><strong>6. Product Ownership and Legal Compliance</strong><br>
                    By selling test strips, CGMs, and insulin pump supplies to Cash 4 Diabetes Strips, you represent and warrant that:<br>
                    - You are the legal owner of the items and have the right to sell them.<br>
                    - The sale of such items complies with all applicable laws and regulations.<br>
                    - The items are not counterfeit or stolen.<br>
                    - We reserve the right to refuse any transaction if we suspect the items are not legally obtained or if they violate any laws.</p>
                    <p><strong>7. Disclaimers</strong><br>
                    - <strong>Accuracy of Information:</strong> We make no warranties or representations regarding the accuracy or completeness of product descriptions or pricing on our website.<br>
                    - <strong>Liability:</strong> Cash 4 Diabetes Strips is not responsible for any damages, losses, or injuries arising from the use, sale, or purchase of test strips, CGMs, or insulin pump supplies.<br>
                    - <strong>Product Use:</strong> The products purchased from us are intended for personal use only. We are not responsible for any health-related issues or consequences related to their use.</p>
                    <p><strong>8. Privacy</strong><br>
                    We value your privacy and will only use your personal information in accordance with our <a href="insert_link_here">Privacy Policy</a>. By providing your personal information, you consent to its use as described in our Privacy Policy.</p>
                    <p><strong>9. Changes to Terms and Conditions</strong><br>
                    These terms and conditions are governed by and construed in accordance with the laws of [insert applicable jurisdiction]. Any disputes arising from these terms will be resolved in the courts of [insert jurisdiction].</p>
                    <p><strong>10. Governing Law</strong><br>
                    These terms and conditions are governed by and construed in accordance with the laws of [insert applicable jurisdiction]. Any disputes arising from these terms will be resolved in the courts of [insert jurisdiction].</p>
                    <p><strong>11. Contact Information</strong><br>
                    If you have any questions or concerns regarding these terms and conditions, please contact us at:<br>
                    Cash 4 Diabetes Strips<br>
                    [Insert Company Address]<br>
                    [Insert Email Address]<br>
                    [Insert Phone Number]</p>
                    <p>By using our services, you acknowledge that you have read, understood, and agree to these terms and conditions.</p>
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
  (props.metaDetails && props.metaDetails.meta_title) ?? 'Terms & Conditions - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'Terms & Conditions - We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'Terms & Conditions - We Buy Diabetic Supplies'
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
