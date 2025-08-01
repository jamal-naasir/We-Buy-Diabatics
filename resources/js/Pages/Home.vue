<style>
/* @import 'public/css/font-icons.css';
@import 'public/css/plugins.css';
@import 'public/css/style.css';
@import 'public/css/responsive.css'; */
@import "../../css/style.css";
@import "animate.css";
</style>
<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, router } from "@inertiajs/vue3";
import HomeLayout from "@/Layouts/HomeLayout.vue";
import { useHead } from '@vueuse/head';

const activeIndex = ref(0);
const slides = ref([
    {
        image: "images/tp-review.webp",
        title: "All 5+ transactions have been perfect every time!",
        description:
            "“Working with We Buy Diabetic Supplies couldn't be any easier! They offer an easy-to-use website, featuring an efficient and timely process, and provide several updates on the status of your shipment, value of shipment received, and when payment is being processed. I have eventually run into problems with online transactions with most vendors, but all 5+ transactions with We Buy Diabetic Supplies have been perfect every time!”",
    },
    {
        image: "images/tp-review.webp",
        title: "What a difference!",
        description:
            "“I was with another buyer and changed to webuydiabeticsupplies.com. What a difference! Payment amount was greater and customer service is excellent. Fast turnaround times from delivery to payment. A job well done. Will be doing business with webuydiabeticsupplies.com for the foreseeable future.”",
    },
    {
        image: "images/tp-review.webp",
        title: "This service is wonderful to me",
        description:
            "“This service is wonderful to me; it allows me to make money from my overstocked and unused supplies that I would eventually throw away. This company is trustworthy, fast, and efficient when selling my products and they make it so convenient to ship my products to them and get my payment.”",
    },
    {
        image: "images/tp-review.webp",
        title: "We Buy Diabetic Supplies has been a blessing for years",
        description:
            "“We Buy Diabetic Supplies has been a blessing for years. They provide tracking so I can see where my package is and I ALWAYS receive payment with 24 hours. Usually within a few hours! I will never deal with any other company or meet any strange scrupulous people for my test strip needs again!”",
    },
]);

const nextIndex = computed(() => (activeIndex.value + 1) % slides.value.length);
const prevIndex = computed(
    () => (activeIndex.value - 1 + slides.value.length) % slides.value.length
);
function nextSlide() {
    activeIndex.value = nextIndex.value;
}

function prevSlide() {
    activeIndex.value = prevIndex.value;
}

function goToSlide(index) {
    activeIndex.value = index;
}
const props = defineProps({
    brands: Array,
    metaDetails: Object,
});

const isOptionsExpanded = ref(false);
const options = ref(props.brands);
const selectedOption = ref("Choose a brand");

function setOption(option) {

    // Set the selected option
    selectedOption.value = {
        id: option.id,
        name: option.name,
        image: option.image,
    };

    // Navigate to the brand's page
    router.visit(`/brand/${option.slug}`);

    // Close the dropdown
    isOptionsExpanded.value = false;
}
const currentUrl = ref('');
onMounted(() => {
  currentUrl.value = window.location.href;
});
const metaTitle = computed(() =>
  (props.metaDetails && props.metaDetails.meta_title) ?? 'Home - We Buy Diabetic Supplies'
);
const metaDescription = computed(() =>
  (props.metaDetails && props.metaDetails.meta_description) ?? 'Home - We Buy Diabetic Supplies'
);
const metaKeywords = computed(() =>
    (props.metaDetails && props.metaDetails.meta_tags) ?? 'Home - We Buy Diabetic Supplies'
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

<template>
    <Head :title="metaTitle" />
    <slot />
    <HomeLayout>
        <div class="relative">
            <div class="min-h-screen flex flex-col">
                <div class="flex-1 flex flex-col">
                    <!-- Hero Section -->
                    <section
                        class=" bg-cover bg-center-top pt-36 pb-24 md:py-20 bg-no-repeat flex w-full"
                        style="
                            background: linear-gradient(
                                    rgba(0, 0, 0, 0.07),
                                    rgba(255, 255, 255, 0.7)
                                ),
                                url('/images/bg-hero-image.jpg');
                        "

                    >
                    <div class="relative flex-1 max-w-7xl mx-auto px-2 sm:px-4 lg:px-6">
                        <div class="inline-flex flex-col w-full md:w-4/6">
                            <div
                                class="px-3 md:px-20 space-y-6 md:space-y-10"
                            >
                                <!-- Heading -->
                                <h1
                                    class="font-opensans font-bold leading-12.5 md:leading-19 text-4.25xl md:text-6.5xl text-b2"

                                >
                                    We Buy Diabetic Supplies – We Buy All
                                    Major Brands!
                                </h1>

                                <!-- Description -->
                                <div
                                    class="text-xl font-opensans md:w-2/3"

                                >
                                    We Buy All Major Brands of Test Strips,
                                    CGMs, and Insulin Pump Supplies – Fast and
                                    Easy Process!
                                </div>

                                <!-- Brand Dropdown -->
                                <div
                                    class="relative "

                                >
                                    <!-- <button
                                        class="success-dropdown min-w-[150px] items-center"
                                        @click="
                                            isOptionsExpanded =
                                                !isOptionsExpanded
                                        "
                                        @blur="isOptionsExpanded = false"
                                    >
                                        <span>{{
                                            selectedOption.name ??
                                            "Choose a Brand"
                                        }}</span>
                                        <svg
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            class="h-4 w-4 ml-4 transform transition-transform duration-200 ease-in-out"
                                            :class="
                                                isOptionsExpanded
                                                    ? 'rotate-180'
                                                    : 'rotate-0'
                                            "
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </button>
                                    <transition
                                        enter-active-class="transform transition duration-500 ease-custom"
                                        enter-class="-translate-y-1/2 scale-y-0 opacity-0"
                                        enter-to-class="translate-y-0 scale-y-100 opacity-100"
                                        leave-active-class="transform transition duration-300 ease-custom"
                                        leave-class="translate-y-0 scale-y-100 opacity-100"
                                        leave-to-class="-translate-y-1/2 scale-y-0 opacity-0"
                                    >
                                        <ul
                                            v-show="isOptionsExpanded"
                                            class="cursor-pointer text-xl w-48 absolute max-h-[200px] left-0 right-0 mb-4 bg-white divide-y rounded-lg shadow-lg overflow-auto z-10"
                                        >
                                            <li
                                                v-for="(
                                                    option, index
                                                ) in options"
                                                :key="index"
                                                class="px-3 py-2 transition-colors duration-300 hover:bg-gray-200"
                                                @mousedown.prevent="
                                                    setOption(option)
                                                "
                                            >
                                                <div

                                                    class="flex items-center space-x-3"
                                                >
                                                    <img
                                                        :src="
                                                            option.image
                                                                ? `/storage/${option.image}`
                                                                : '/images/placeholder-image.png'
                                                        "
                                                        alt="Brand Logo"
                                                        class="w-8 h-8 object-fit rounded-md"
                                                    />
                                                    <span
                                                        class="text-gray-900"
                                                        >{{ option.name }}</span
                                                    >
                                                </div>
                                            </li>
                                        </ul>
                                    </transition> -->
                                    <!-- link that goes to brands page like above button style -->
                                    <Link :href="route('brands')" class="success-dropdown min-w-[100px] w-[100px] items-center text-[20px] font-semibold">
                                        <span>SELL NOW</span>
                                        <!-- <svg
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            class="h-4 w-4 ml-4 transform transition-transform duration-200 ease-in-out"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg> -->
                                    </Link>
                                </div>
                            </div>

                            <!-- Hero Image -->
                            <img
                                src="images/bg-hero-image.jpg"
                                alt=""
                                class="mt-10 md:hidden "

                            />

                            <!-- Additional Image Animation -->
                        </div>
                    </div>


                    </section>
                    <!-- <section  class="bg-gray-100 py-16 flex flex-col md:flex-row justify-center relative space-y-8 md:space-y-0 md:space-x-8 items-center bg-no-repeat bg-right-bottom bg-[length:156px_159px] bg-[url('/images/red-circle-intersection.png')]"
                    >
                        <img
                            src="/images/dot-matrix.webp"
                            class="absolute h-16 md:h-20 text-r-1 text-5xl font-extrabold font-nunito left-8 md:left-24 top-16"
                            alt="dot matrix image"
                        />
                    <div class="row max-w-7xl mx-auto w-100 justify-content-center md:justify-content-between">
                        <div
                        class="w-52 md:w-72 py-8 m-3 md:py-12 shadow-2xl bg-white rounded-2xl flex flex-col justify-center items-center space-y-3 md:space-y-6 "

                        >
                        <h4
                            class="text-[#008000] text-4xl md:text-[51px] font-extrabold font-nunito number "

                        >
                            13
                        </h4>
                        <div
                            class="text-xl md:text-3xl text-gray-400 font-bold"
                        >
                            Years in business
                        </div>
                        </div>
                        <div
                        class="w-52 md:w-72 py-8 m-3 md:py-12 shadow-2xl bg-white rounded-2xl flex flex-col justify-center items-center space-y-3 md:space-y-6 "

                        >
                        <h4
                            class="text-[#008000] text-4xl md:text-[51px] font-extrabold font-nunito"

                        >
                            3,000
                        </h4>
                        <div
                            class="text-xl md:text-3xl text-gray-400 font-bold"
                        >
                            5-Star Reviews
                        </div>
                        </div>

                        <div
                        class="w-52 md:w-72 py-8 m-3 md:py-12 shadow-2xl bg-white rounded-2xl flex flex-col justify-center items-center space-y-3 md:space-y-6 "

                        >
                        <h4
                            class="text-[#008000] text-4xl md:text-[51px] font-extrabold font-nunito"

                        >
                            A+
                        </h4>
                        <div
                            class="text-xl md:text-3xl text-gray-400 font-bold"
                        >
                            BBB Rating
                        </div>
                        </div>
                    </div>

                    </section> -->
                    <div
                        class="relative flex-1 px-2 sm:px-4 lg:px-6"
                    >
                        <!-- Stats Section -->

                        <!-- Brands Section -->
                        <section class="bg-white py-16">
                            <div class="flex-1 flex py-6 sm:py-6 md:py-4 lg:py-8">
                                <div
                                    class="relative flex-1 max-w-7xl mx-auto px-2 sm:px-4 lg:px-6"
                                >
                                    <h1
                                        class="text-5xl font-bold text-underline text-center mb-10"
                                    >
                                        Choose Brand
                                    </h1>
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"
                                    >
                                        <a
                                            v-for="brand in brands"
                                            :key="brand.id"
                                            :href="
                                                route(
                                                    'brand.products',
                                                    brand.slug
                                                )
                                            "
                                            class="hover:shadow-lg border rounded p-4 flex flex-col space-y-4 relative overflow-hidden bg-white"
                                        >
                                            <div
                                                class="rounded bg-gray-100 p-3"
                                            >
                                                <img
                                                    :src="
                                                        brand.image
                                                            ? `/storage/${brand.image}`
                                                            : '/images/placeholder-image.png'
                                                    "
                                                    class="rounded"
                                                    :alt="`${brand.name} brand image`"
                                                />
                                            </div>
                                            <div>
                                                <h2
                                                    class="text-xl font-medium text-center"
                                                >
                                                    {{ brand.name }}
                                                </h2>
                                            </div>
                                        </a>
                                    </div>
                                    <div
                                        v-if="brands.length === 0"
                                        class="text-center text-gray-500"
                                    >
                                        No brands available at the moment.
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Vision & Mission Section -->
                        <section class="bg-white">
                            <div
                                class="flex flex-col max-w-7xl mx-auto md:flex-row md:space-x-10 mt-12 justify-center"
                            >
                                <!-- Image -->
                                <div
                                    class="w-full md:w-1/2 h-96 md:h-auto bg-no-repeat bg-right bg-contain bg-[url('/images/vision-mission.png')] flex flex-col relative"
                                >
                                    <div
                                        class="absolute font-nunito bg-white rounded-2xl px-6 py-3 shadow-lg top-1/2"
                                    >
                                        <span
                                            class="absolute bg-r-1 p-2 flex flex-row items-center rounded-xl justify-center text-white w-8 h-8 -top-4 right-8"
                                        >
                                            <i class="fas fa-heart"></i>
                                        </span>
                                        <div class="text-md">
                                            <h5 class="font-bold text-r-1">
                                                11+
                                            </h5>
                                            <h6 class="font-bold">
                                                Years Experience
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- Text -->
                                <div
                                    class="w-full md:w-1/2 flex flex-col space-y-3 px-6 md:px-0 py-12 md:py-24 md:pr-24 overflow-hidden"
                                >
                                    <!-- Heading Section -->
                                    <div
                                        class="relative "

                                    >
                                        <h3
                                            class="font-nunito text-gray-800 text-3xl md:leading-17 md:text-5xl font-extrabold"
                                        >
                                            We purchase a
                                            <span class="block text-[#008000]"
                                                >wide variety of brands.</span
                                            >
                                        </h3>
                                        <!-- <img
                                            class="absolute right-0 top-0 -mt-20 md:-mt-36 -mr-20 md:-mr-24"
                                            alt=""
                                            src="images/faded-ellipsis.webp"
                                        /> -->
                                    </div>

                                    <!-- Paragraphs Section -->
                                    <div class="pt-5 md:pt-2 space-y-6">
                                        <p
                                            class="font-opensans text-base md:text-xl"

                                        >
                                            webuydiabeticsupplies.com buys back
                                            all major brands of diabetes test
                                            strips, CGMs and Insulin Pump
                                            Supplies: Accu-Chek, Bayer,
                                            Freestyle, Libre, One Touch, Dexcom,
                                            Medtronic, Omnipod, DASH, Tandem and
                                            more!
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- How It Works Section -->
                        <section
                            class="bg-gray-100 pt-10 md:pt-40 md:pb-20 pb-16 md:-mt-16"
                        >
                            <!-- Heading and Description -->
                            <div
                                class="flex flex-col items-center space-y-6 px-6 max-w-7xl mx-auto"
                            >
                                <h2
                                    class="text-3xl md:text-5xl font-nunito font-extrabold "

                                >
                                    How It Works
                                </h2>
                                <p
                                    class="text-base md:text-xl"

                                >
                                    Follow these three simple steps to sell back
                                    your extra diabetes supplies:
                                </p>
                            </div>
                            <!-- <section
                            class="flex flex-col md:flex-row md:gap-24 gap-10 py-20 justify-center items-center max-w-7xl mx-auto"
                            >
                                <iframe
                                    class="md:w-[50%] w-3/4 h-[150px] md:h-[360px] rounded"
                                    src="https://www.youtube.com/embed/w_XCs4QsPqc?si=QHltCFrM8Q7knRsO"
                                    title="YouTube video player"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </section> -->

                            <!-- Steps -->
                            <div
                                class="flex flex-col md:flex-row md:space-x-8 space-y-8 md:space-y-0 px-6 py-8 md:py-12 md:px-24 max-w-7xl mx-auto"
                            >
                                <!-- Step 1 -->
                                <div
                                    class="bg-white rounded-2xl w-full md:w-1/3 py-16 px-6 flex flex-col space-y-4 items-center md:items-start "

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] text-[#008000] rounded-full font-nunito font-extrabold"
                                    >
                                        1
                                    </div>
                                    <h2
                                        class="text-3xl font-bold font-opensans text-gray-800"
                                    >
                                        Submit Your Order
                                    </h2>
                                    <p
                                        class="text-md text-gray-500 text-center md:text-left"
                                    >
                                        Find the products you want to sell and
                                        submit an order. You’ll be asked for
                                        some basic information, including how
                                        you want to be paid. Before submitting
                                        your order, you’ll know exactly how much
                                        you’ll be paid for your supplies.
                                    </p>
                                </div>

                                <!-- Step 2 -->
                                <div
                                    class="bg-white rounded-2xl w-full md:w-1/3 py-16 px-6 flex flex-col space-y-4 items-center md:items-start"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] text-[#008000] rounded-full font-nunito font-extrabold"
                                    >
                                        2
                                    </div>
                                    <h2
                                        class="text-3xl font-bold font-opensans text-gray-800"
                                    >
                                        Ship Your Supplies
                                    </h2>
                                    <p
                                        class="text-md text-gray-500 text-center md:text-left"
                                    >
                                        We offer free shipping via USPS and
                                        FedEx. During order checkout, you’ll be
                                        asked to choose your preference. No
                                        Printer? No Problem! You’ll also have
                                        the option to have a shipping label
                                        mailed to you.
                                    </p>
                                </div>

                                <!-- Step 3 -->
                                <div
                                    class="bg-white rounded-2xl w-full md:w-1/3 py-16 px-6 flex flex-col space-y-4 items-center md:items-start"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] text-[#008000] rounded-full font-nunito font-extrabold"
                                    >
                                        3
                                    </div>
                                    <h2
                                        class="text-3xl font-bold font-opensans text-gray-800"
                                    >
                                        Get Paid
                                    </h2>
                                    <p
                                        class="text-md text-gray-500 text-center md:text-left"
                                    >
                                        Once we receive your supplies, we’ll
                                        release payment within 24 hours. We
                                        offer multiple payment options,
                                        including Business Check, ACH, and
                                        PayPal. We’re also working to integrate
                                        Zelle, Venmo, CashApp, and more.
                                    </p>
                                </div>
                            </div>
                            <!-- Video Section -->

                        </section>

                        <!-- Leading the Industry Section -->
                        <!-- <section class="bg-white pt-12 md:pt-24 max-w-7xl mx-auto">
                            <div class="flex flex-col items-center space-y-6">
                                <h2
                                    class="text-3xl md:text-5xl font-opensans font-extrabold text-center"

                                >
                                    <span class="text-[#008000]"
                                        >Leading the industry </span
                                    ><br />for over a decade
                                </h2>
                                <p
                                    class="text-center w-full md:w-1/2 text-base md:text-xl "

                                >
                                    webuydiabeticsupplies.com offers the simplest,
                                    most reliable platform for reselling your
                                    unneeded diabetes supplies.
                                </p>
                            </div>

                            <div
                                class="grid grid-cols-1 md:grid-cols-3 gap-4 gap-y-12 md:gap-y-24 pt-12 md:py-24 md:px-12"
                            >
                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="/images/maximize-solid.svg"
                                            alt=""
                                            class="w-[40%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        No Minimum<br />or Maximum
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        Whether you have 1,000 boxes to sell or
                                        just one, we can help!
                                    </p>
                                </div>

                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="/images/truck-fast-solid.svg"
                                            alt=""
                                            class="w-[60%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        Free Shipping
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        Choose between USPS and FedEx to ship
                                        your diabetes supplies free of charge.
                                    </p>
                                </div>

                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10 "

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="images/money-check-dollar-solid.svg"
                                            alt=""
                                            class="w-[60%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        24-Hour Payment
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        We guarantee that your payment will be
                                        released within 24 hours of receiving
                                        your supplies.
                                    </p>
                                </div>

                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="/images/headset-solid.svg"
                                            alt=""
                                            class="w-[60%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        24/7 Customer Service
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        We have a team on call around the clock
                                        to ensure you can reach us when you need
                                        us.
                                    </p>
                                </div>

                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10"

                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="/images/shield-solid.svg"
                                            alt=""
                                            class="w-[60%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        Highest Rated
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        webuydiabeticsupplies.com is the most
                                        highly rated buyback company out there
                                        for nearly a decade.
                                    </p>
                                </div>

                                <div
                                    class="flex flex-col items-center text-center px-6 md:px-10 "


                                >
                                    <div
                                        class="flex flex-row items-center justify-center text-4xl h-20 w-20 bg-[#ccffcc] rounded-full"
                                    >
                                        <img
                                            src="/images/money-bill-1-regular.svg"
                                            alt=""
                                            class="w-[60%]"
                                        />
                                    </div>
                                    <h3
                                        class="mt-6 mt-12 font-bold text-xl md:text-b-2xl"
                                    >
                                        Top Payout Rates
                                    </h3>
                                    <p
                                        class="mt-4 text-md md:text-xl leading-6.5"
                                    >
                                        We monitor the diabetes supply market to
                                        ensure that we offer the most
                                        competitive rates.
                                    </p>
                                </div>
                            </div>
                        </section> -->

                        <!-- Carousel Section -->
                        <!-- <section class="bg-g1 hidden md:block relative">
                            <section
                                class="carousel py-12 md:py-24 max-w-7xl mx-auto"
                                dir="ltr"
                                aria-label="Gallery"
                            >
                                <div class="carousel__viewport">
                                    <ol class="carousel__track">
                                        <li
                                            v-for="(slide, index) in slides"
                                            :key="index"
                                            :class="[
                                                'carousel__slide',
                                                {
                                                    'carousel__slide--active':
                                                        index === activeIndex,
                                                },
                                                {
                                                    'carousel__slide--visible':
                                                        index === activeIndex,
                                                },
                                                {
                                                    'carousel__slide--next':
                                                        index === nextIndex,
                                                },
                                                {
                                                    'carousel__slide--prev':
                                                        index === prevIndex,
                                                },
                                            ]"
                                        >
                                            <div
                                                class="flex flex-col md:flex-row-reverse md:items-center md:px-12"
                                            >
                                                <div
                                                    class="md:w-1/2 md:self-center"
                                                >
                                                    <img
                                                        :src="slide.image"
                                                        alt="Review"
                                                        class="w-full"
                                                    />
                                                </div>
                                                <div class="text-left md:w-1/2">
                                                    <div
                                                        class="mt-2 md:mt-6 flex flex-col space-y-2 px-6"
                                                    >
                                                        <h2
                                                            class="text-xl md:text-[33px] md:leading-10 font-semibold md:font-bold"
                                                        >
                                                            {{ slide.title }}
                                                        </h2>
                                                        <p
                                                            class="md:pt-4 text-base md:text-xl"
                                                        >
                                                            {{
                                                                slide.description
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ol>
                                </div>

                                <button
                                    type="button"
                                    class="carousel__prev"
                                    aria-label="Navigate to previous slide"
                                    @click="prevSlide"
                                >
                                    <svg
                                        class="carousel__icon"
                                        viewBox="0 0 24 24"
                                        role="img"
                                        ariaLabel="arrowLeft"
                                    >
                                        <title>arrowLeft</title>
                                        <path
                                            d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"
                                        ></path>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    class="carousel__next"
                                    aria-label="Navigate to next slide"
                                    @click="nextSlide"
                                >
                                    <svg
                                        class="carousel__icon"
                                        viewBox="0 0 24 24"
                                        role="img"
                                        aria-label="arrowRight"
                                    >
                                        <title>arrowRight</title>
                                        <path
                                            d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"
                                        ></path>
                                    </svg>
                                </button>

                                <ol class="carousel__pagination">
                                    <li
                                        v-for="(slide, index) in slides"
                                        :key="index"
                                        class="carousel__pagination-item"
                                    >
                                        <button
                                            type="button"
                                            :class="[
                                                'carousel__pagination-button',
                                                {
                                                    'carousel__pagination-button--active':
                                                        index === activeIndex,
                                                },
                                            ]"
                                            :aria-label="`Navigate to slide ${
                                                index + 1
                                            }`"
                                            @click="goToSlide(index)"
                                        ></button>
                                    </li>
                                </ol>
                            </section>
                        </section> -->

                        <!-- Reasons Section -->
                        <section class="bg-white py-12 md:py-8 max-w-7xl mx-auto">
                            <div class="flex flex-col-reverse md:flex-row">
                                <!-- Reasons Text -->
                                <div class="w-full md:w-1/2">
                                    <h2
                                        class="mt-4 md:mt-0 text-3xl md:text-5xl md:leading-17 font-opensans font-extrabold"
                                    >
                                        Top reasons for having extra diabetes
                                        supplies
                                    </h2>

                                    <!-- Accordion -->
                                    <div
                                        class="accordion mt-5"
                                        id="accordionExample5"
                                    >
                                        <!-- Accordion Item 1 -->
                                        <div

                                        >
                                            <div
                                                class="border-1 border-t-gray-300 border-l-0 border-r-0 bg-white"
                                            >
                                                <h2
                                                    class="accordion-header mb-0"
                                                    id="headingOne01"
                                                >
                                                    <button
                                                        class="accordion-button relative flex items-center w-full py-4 md:py-8 text-base text-gray-800 text-left bg-white rounded-none transition focus:outline-none"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseOne01"
                                                        aria-expanded="true"
                                                        aria-controls="collapseOne01"
                                                    >
                                                        <span
                                                            class="text-xl md:text-b-2xl font-bold font-opensans"
                                                        >
                                                            Upgraded meter or
                                                            switched brands
                                                        </span>
                                                    </button>
                                                </h2>
                                                <div
                                                    id="collapseOne01"
                                                    class="accordion-collapse show"
                                                    aria-labelledby="headingOne01"
                                                >
                                                    <div
                                                        class="accordion-body py-4 text-base md:text-xl"
                                                    >
                                                        Big-name companies are
                                                        constantly evolving
                                                        their products. A new
                                                        brand coming to market
                                                        often requires switching
                                                        to a new meter, test
                                                        strips, reader, sensors
                                                        & more, leaving you with
                                                        a surplus of supplies
                                                        you can no longer use.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Accordion Item 2 -->
                                        <div

                                        >
                                            <div
                                                class="border-1 border-b-gray-300 border-l-0 border-r-0 bg-white"
                                            >
                                                <h2
                                                    class="accordion-header mb-0"
                                                    id="headingOne11"
                                                >
                                                    <button
                                                        class="accordion-button relative flex items-center w-full py-4 md:py-8 text-base text-gray-800 text-left bg-white rounded-none transition focus:outline-none"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseOne11"
                                                        aria-expanded="false"
                                                        aria-controls="collapseOne11"
                                                    >
                                                        <span
                                                            class="text-xl md:text-b-2xl font-bold font-opensans"
                                                        >
                                                            Gestational Diabetes
                                                        </span>
                                                    </button>
                                                </h2>
                                                <div
                                                    id="collapseOne11"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="headingOne11"
                                                >
                                                    <div
                                                        class="accordion-body py-4 text-base md:text-xl"
                                                    >
                                                        Gestational Diabetes
                                                        occurs in women during
                                                        pregnancy. While
                                                        expecting, a
                                                        mother-to-be may develop
                                                        this form of diabetes
                                                        and need to test their
                                                        blood sugar accordingly.
                                                        After the pregnancy,
                                                        Gestational diabetes
                                                        often goes away and no
                                                        longer requires testing.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Accordion Item 3 -->
                                        <div

                                        >
                                            <div
                                                class="border-1 border-b-gray-300 border-l-0 border-r-0 bg-white"
                                            >
                                                <h2
                                                    class="accordion-header mb-0"
                                                    id="headingOne21"
                                                >
                                                    <button
                                                        class="accordion-button relative flex items-center w-full py-4 md:py-8 text-base text-gray-800 text-left bg-white rounded-none transition focus:outline-none"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseOne21"
                                                        aria-expanded="false"
                                                        aria-controls="collapseOne21"
                                                    >
                                                        <span
                                                            class="text-xl md:text-b-2xl font-bold font-opensans"
                                                        >
                                                            The passing of a
                                                            loved one
                                                        </span>
                                                    </button>
                                                </h2>
                                                <div
                                                    id="collapseOne21"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="headingOne21"
                                                >
                                                    <div
                                                        class="accordion-body py-4 text-base md:text-xl"
                                                    >
                                                        A person with diabetes
                                                        may leave innumerable
                                                        unused supplies behind
                                                        upon passing. Selling
                                                        these supplies can help
                                                        ensure they get to
                                                        someone who can use them
                                                        while alleviating some
                                                        of the financial burden
                                                        from relatives.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Accordion Item 4 -->

                                        <div

                                        >
                                            <div
                                                class="border-1 border-b-gray-300 border-l-0 border-r-0 bg-white"
                                            >
                                                <h2
                                                    class="accordion-header mb-0"
                                                    id="headingOne31"
                                                >
                                                    <button
                                                        class="accordion-button relative flex items-center w-full py-4 md:py-8 text-base text-gray-800 text-left bg-white rounded-none transition focus:outline-none"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapseOne31"
                                                        aria-expanded="false"
                                                        aria-controls="collapseOne31"
                                                    >
                                                        <span
                                                            class="text-xl md:text-b-2xl font-bold font-opensans"
                                                        >
                                                            Accumulation over
                                                            time
                                                        </span>
                                                    </button>
                                                </h2>
                                                <div
                                                    id="collapseOne31"
                                                    class="accordion-collapse collapse"
                                                    aria-labelledby="headingOne31"
                                                >
                                                    <div
                                                        class="accordion-body py-4 text-base md:text-xl"
                                                    >
                                                        Things tend to build up
                                                        over time, and because
                                                        test strips expire this
                                                        can lead to enormous
                                                        waste. You should always
                                                        work with your doctor to
                                                        find the right balance
                                                        of supplies to avoid
                                                        this, but if you find
                                                        yourself with overstock
                                                        don’t let it sit and
                                                        expire!
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Image -->
                                <div class="w-full md:w-1/2">
                                    <img
                                        src="images/diabetes-supplies.png"
                                        alt="Diabetes Supplies"
                                        class="md:pl-12"
                                    />
                                </div>
                            </div>
                        </section>

                        <section class="newsletter bg-white ">
                            <div class="newsletter-container max-w-7xl mx-auto">
                                <div
                                    class="flex flex-col md:flex-row justify-between"
                                >
                                    <!-- Newsletter Text -->
                                    <div class="w-full md:w-1/2">
                                        <h3
                                            class="text-3xl md:text-3xl font-bold "

                                        >
                                            Sign up for our mailing list.
                                        </h3>
                                        <p
                                            class="mt-5 opacity-60 text-xl w-full md:w-2/3 "

                                        >
                                            Keep up to date with rate changes,
                                            new products, and more!
                                        </p>
                                    </div>
                                    <!-- Newsletter Form -->
                                    <div class="w-full md:w-1/2">
                                        <form
                                            class="flex flex-col md:flex-row items-center mt-4 space-y-3 md:space-y-0"
                                        >
                                            <div class="input-field">
                                                <img
                                                    src="images/envelope-regular.svg"
                                                    alt="Envelope"
                                                    class="inline pl-2"
                                                />
                                                <input
                                                    type="text"
                                                    placeholder="Email Address"
                                                    class="focus:ring-0 pr-2"
                                                />
                                            </div>
                                            <input
                                                type="submit"
                                                class="btn-bulk-green py-4 w-full md:w-auto"
                                                style="
                                                    background-color: #008000;
                                                "
                                                value="Subscribe"
                                            />
                                        </form>
                                    </div>
                                </div>
                                <!-- Decorative Images -->
                                <img
                                    src="images/Intersection_1.png"
                                    alt="Intersection 1"
                                    class="absolute top-0 left-0 w-16 md:w-auto"
                                />
                                <img
                                    src="images/Intersection_2.png"
                                    alt="Intersection 2"
                                    class="absolute bottom-0 right-0 w-16 md:w-auto"
                                />
                                <img
                                    src="images/dotted-layer.webp"
                                    alt="Dotted Layer"
                                    class="absolute bottom-0 right-0 mr-16 md:mr-64 -mb-6 md:-mb-12 w-24 md:w-auto"
                                />
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        <Footer :brands="brands" />
        <!-- Pass full brands list to Footer -->
    </HomeLayout>
</template>
