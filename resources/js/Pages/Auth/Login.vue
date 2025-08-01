<script setup>
var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }

import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
import { onMounted, nextTick } from 'vue';
import Header from "@/Components/Header.vue";
import { cartStore } from '@/Stores/cartStore';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

onMounted(async () => {
  // Function to load JS files dynamically
  const loadScript = (src) => {
    return new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = src;
      script.onload = resolve;
      script.onerror = reject;
      document.body.appendChild(script);
    });
  };

  try {
    // Load Metronic scripts
    await Promise.all([
      loadScript('/js/plugins.bundle.js'),
      loadScript('/js/scripts.bundle.js')
    ]);

    console.log('✅ Metronic scripts loaded successfully!');

    // Ensure KTComponents and KTUtil are loaded before emitting the event
    await nextTick();
    if (typeof KTComponents !== 'undefined' && KTComponents.init) {
      KTComponents.init();
      console.log('🎯 KTComponents initialized.');
    }

    if (typeof KTUtil !== 'undefined') {
      console.log('✅ KTUtil is available.');
    }

  } catch (error) {
    console.error('❌ Error loading Metronic scripts:', error);
  }
});
</script>

<template>

        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>
        <Header
            :cart-items="cartStore.cartItems"
            :grand-total="cartStore.grandTotal"
            class="top-0 sticky w-full z-50"
            />

        <div class="d-flex flex-column flex-root" id="kt_app_root" >
            <!--begin::Authentication - Sign-in -->
            <div class="d-flex flex-column flex-column-fluid flex-lg-row justify-content-center">
                <!--begin::Body-->
                <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20 ">
                    <!--begin::Card-->
                    <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-550px p-15">
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-5 pb-lg-5 pt-10 pt-lg-10">
                            <!--begin::Form-->
                            <form @submit.prevent="submit" class="form w-100">
                                <!--begin::Main wrapper-->
                                
                                <div class="fv-row">
                                    <div class="mb-1">
                                        <div class="form-floating mb-7">
                                                <TextInput
                                                id="email"
                                                type="email"
                                                v-model="form.email"
                                                placeholder="email"
                                                autocomplete="off"
                                            />
                                            <InputLabel for="email" value="Email" />
                                            <InputError class="mt-2" :message="form.errors.email" />
                                        </div>
                                    </div>
                                </div>
                                <div class="fv-row" data-kt-password-meter="true">
                                    <!--begin::Wrapper-->
                                    <div class="mb-1">
                                        <!--begin::Input wrapper-->
                                        <div class="form-floating mb-7">
                                                <!-- <input class="form-control" type="password"  name="new_password" autocomplete="off" id="floatingPassword" placeholder="Password" />
                                                <label for="floatingPassword">Enter your password</label> -->

                                                        <TextInput
                                                            id="floatingPassword"
                                                            type="password"
                                                            class=" form-control"
                                                            v-model="form.password"
                                                            required
                                                            autocomplete="off"
                                                            placeholder="Password"
                                                        />
                                                        <InputLabel for="password" value="Password" />
                                                        <InputError for="floatingPassword" class="mt-2" :message="form.errors.password" />

                                                <!--begin::Visibility toggle-->
                                                <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                                                        data-kt-password-meter-control="visibility">
                                                                <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                                                <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                                </span>
                                                <!--end::Visibility toggle-->
                                        </div>
                                        <!--end::Input wrapper-->
                                    </div>
                                    <!--end::Wrapper-->

                                </div>
                                <!--end::Main wrapper-->
                                <div class="fv-row d-flex flex-stack mb-3">
                                    <div class="d-flex flex-stack">
                                        <label class="flex items-center">
                                            <Checkbox name="remember" v-model:checked="form.remember" />
                                            <span class="ms-2 text-sm text-gray-600"
                                                >Remember me</span
                                            >
                                        </label>
                                    </div>
                                    <div>
                                        <Link
                                            v-if="canResetPassword"
                                            :href="route('password.request')"
                                            class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                        >
                                            Forgot your password?
                                        </Link>
                                    </div>
                                </div>
                                <!--begin::Submit button-->
                                <div class="d-grid mb-10">
                                    <PrimaryButton
                                        :class="{ 'opacity-25': form.processing }"
                                        :disabled="form.processing"
                                    >
                                        Log in
                                    </PrimaryButton>
                                </div>
                                <!--end::Submit button-->

                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Wrapper-->

                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Body-->
            </div>
            <!--end::Authentication - Sign-in-->
        </div>
</template>
