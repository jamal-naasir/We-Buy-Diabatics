<template>
  <Head :title="metaTitle" />
  <HomeLayout>
    <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
      <div class="relative flex-1 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <article>
          <h1 class="text-4xl font-bold text-[#136F00] text-center mb-10">
            Frequently Asked Questions
          </h1>

          <div class="space-y-3">
            <div
              v-for="(faq, index) in faqs"
              :key="index"
              class="faq-item bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden transition-all duration-200"
              :class="{ 'shadow-md': activeIndex === index }"
            >
              <button
                @click="toggleAccordion(index)"
                class="w-full px-6 py-4 flex justify-between items-center text-left"
                :aria-expanded="activeIndex === index"
                :aria-controls="`faq-content-${index}`"
              >
                <span class="font-semibold text-gray-800 text-lg pr-4">{{ faq.question }}</span>
                <span class="text-[#136F00] flex-shrink-0">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-6 w-6 transition-transform duration-300"
                    :class="{ 'transform rotate-180': activeIndex === index }"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </span>
              </button>

              <div
                :id="`faq-content-${index}`"
                class="overflow-hidden transition-all duration-300 max-h-0"
                :class="{ 'max-h-96 py-6': activeIndex === index }"
                :aria-hidden="activeIndex !== index"
              >
                <div class="px-6 text-gray-600 prose prose-green" v-html="faq.answer"></div>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>
  </HomeLayout>
</template>

<script setup>
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { Head } from '@inertiajs/vue3';
import { useHead } from '@vueuse/head';
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
  metaDetails: Object,
});

const currentUrl = ref('');
const activeIndex = ref(null);

onMounted(() => {
  currentUrl.value = window.location.href;
});

const toggleAccordion = (index) => {
  activeIndex.value = activeIndex.value === index ? null : index;
};

const metaTitle = computed(() =>
  (props.metaDetails && props.metaDetails.meta_title) ?? 'FAQs - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'FAQs - We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
  (props.metaDetails && props.metaDetails.meta_tags) ?? 'FAQs - We Buy Diabetic Supplies'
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

// FAQ data with questions and answers
const faqs = [
    {
    question: "Can I edit an existing order?",
    answer: "To Edit an order please send us an <a href='mailto:Purchasing@webuydiabeticsupplies.com'>email</a> or <a href='https://webuydiabeticsupplies.com/contact-us/'>message</a>."
  },
  {
    question: "What happens if I send products that are OPENED or EXPIRED?",
    answer: "These supplies will be donated or destroyed unless otherwise notated on your order if we accept those products that are expired."
  },
  {
    question: "Do you have a Bonus or Referral Program?",
    answer: "Not yet, but we're working on it! Check back for updates."
  },
  {
    question: "How will I be paid?",
    answer: "We currently offer multiple options for payment: ACH bank transfer (for orders over $1,000). Zelle, Venmo, Cashapp, Business check or PayPal. In order to use PayPal, you FIRST need to set up a PayPal account at PayPal.com. Please note: PayPal charges a 2.9% fee to the SELLER."
  },
  {
    question: "Do you price match?",
    answer: "We currently have the highest prices out there, but if you see something different, let us know!"
  },
  {
    question: "Can my payment be rushed?",
    answer: "We do not offer a rush payment option. All payments are issued within 24 hours of receiving your package. Checks are sent via USPS First Class Mail."
  },
  {
    question: "How can I be sure that I'll be paid?",
    answer: "Our reputation is very important to us. We strive to make sure that everyone's experience with us is positive, and that includes getting paid! Feel free to call us and we'll address any concerns. A real person will answer!"
  },
  {
    question: "Is it legal to sell my supplies?",
    answer: "Yes. Any product that can be purchased over-the-counter at a pharmacy can be legally sold, even if the product was originally obtained by prescription."
  },
  {
    question: "What do you do with the supplies you buy?",
    answer: "We distribute them to people who need the supplies!"
  },
  {
    question: "What happens if I send products that are damaged?",
    answer: "Per our Terms and Conditions, supplies that do not meet our standards, will be donated or discarded. We may offer half price for boxes with minor damage that can still be resold. Please refer to the Damage Guidelines within our Terms and Conditions for more details."
  },
  {
    question: "Can I ship supplies using my own shipping label?",
    answer: "No. Each shipping label is linked to a specific order. Using the correct label ensures that your order can be properly tracked and processed. Using shipping labels from previous orders may delay payment."
  },
  {
    question: "Do you accept International products?",
    answer: "Due to FDA regulations, we cannot accept International products at this time."
  },
  {
    question: "Do you accept 'Mail Order' and 'Not for Retail' products?",
    answer: "We accept the following: Mail Order, Not for Retail Sale, Institutional Use, DME Beneficiaries, Point of Care, Health Plan/Contract. Please see product page for pricing difference."
  },
  {
    question: "What if I already removed the pharmacy labels?",
    answer: "Any damage resulting from label removal will be assessed based on the extent of the damage. Teststripz may offer half the standard rate for such products."
  },
  {
    question: "How long can I wait to ship my items?",
    answer: "We ask that you ship your items within 7 days of placing your sales order. <strong>PLEASE NOTE: RATES ARE BASED ON THE DATE WHEN THE SALES ORDER IS PLACED.</strong> If the order is not shipped before 15 days of placing the order, the label will cancel automatically and you will have to contact us."
  },
  {
    question: "Should I remove pharmacy labels?",
    answer: "NO. Please allow us to remove labels to avoid damage to the box. We remove and destroy all personal information from all incoming products."
  },
  {
    question: "What if I want to BUY products?",
    answer: "We can help! Call us and we'll help you."
  },
  {
    question: "Do you accept Medicare and Medicaid products?",
    answer: "We cannot accept test strip boxes designated MEDICARE OR MEDICAID due to FDA regulations. Some CGM products (e.g. Dexcom) also marked \"DME Beneficiaries\" or \"Government Payee\" may be accepted. Please refer to individual product pages for specific details."
  }
];
</script>

<style scoped>
.faq-item:hover {
  border-color: #136F00;
}

.faq-item button:focus {
  outline: none;
  box-shadow: 0 0 0 2px rgba(19, 111, 0, 0.2);
}

.prose a {
  color: #136F00;
  text-decoration: underline;
}

.prose strong {
  color: #136F00;
}
</style>
