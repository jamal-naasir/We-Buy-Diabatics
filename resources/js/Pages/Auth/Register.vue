<script setup>
var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Header from "@/Components/Header.vue";
import { cartStore } from '@/Stores/cartStore';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

</script>

<template>

    <Head title="Register" />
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
                                    <div class="form-floating mb-4">
                                        <TextInput
                                            id="name"
                                            type="text"
                                            class="mt-1 block w-full"
                                            v-model="form.name"
                                            required
                                            autocomplete="name"
                                            placeholder="Name"
                                        />
                                        <InputLabel for="name" value="Name" />
                                        <InputError class="mt-2" :message="form.errors.name" />
                                    </div>
                                </div>
                            </div>
                            <div class="fv-row">
                                <div class="mb-1">
                                    <div class="form-floating mb-4">
                                        <TextInput
                                            id="email"
                                            type="email"
                                            class="mt-1 block w-full"
                                            v-model="form.email"
                                            required
                                            autocomplete="email"
                                            placeholder="Email"
                                        />
                                        <InputLabel for="email" value="Email" />
                                        <InputError class="mt-2" :message="form.errors.email" />
                                    </div>
                                </div>
                            </div>
                            <div class="fv-row">
                                <div class="mb-1">
                                    <div class="form-floating mb-4">
                                        <TextInput
                                            id="password"
                                            type="password"
                                            class="mt-1 block w-full"
                                            v-model="form.password"
                                            required
                                            autocomplete="new-password"
                                            placeholder="Password"
                                        />
                                        <InputLabel for="password" value="Password" />
                                        <InputError class="mt-2" :message="form.errors.password" />
                                    </div>
                                </div>
                            </div>
                            <div class="fv-row" data-kt-password-meter="true">
                                <!--begin::Wrapper-->
                                <div class="mb-1">
                                    <!--begin::Input wrapper-->
                                    <div class="form-floating mb-4">
                                                    <TextInput
                                                        id="password_confirmation"
                                                        type="password"
                                                        class=" form-control"
                                                        v-model="form.password_confirmation"
                                                        required
                                                        autocomplete="password_confirmation"
                                                        placeholder="Password"
                                                    />
                                                    <InputLabel for="password_confirmation" value="Confirm Password" />
                                                    <InputError for="password_confirmation" class="mt-2" :message="form.errors.password_confirmation" />

                                            <!--begin::Visibility toggle-->
                                            <!-- <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                                                    data-kt-password-meter-control="visibility">
                                                            <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                                            <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                            </span> -->
                                            <!--end::Visibility toggle-->
                                    </div>
                                    <!--end::Input wrapper-->
                                </div>
                                <!--end::Wrapper-->

                            </div>
                            <!--end::Main wrapper-->
                            <div class="fv-row d-flex flex-start mb-3">
                                <div>
                                    <Link
                                        :href="route('login')"
                                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    >
                                        Already registered?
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
