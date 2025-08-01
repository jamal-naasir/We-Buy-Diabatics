

<template>


    <body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">

		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
				<!--begin::Header-->
				<div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize" data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
					<!--begin::Header container-->
					<div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
						<!--begin::Sidebar mobile toggle-->
						<div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
							<div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
								<i class="ki-duotone ki-abstract-14 fs-2 fs-md-1">
									<span class="path1"></span>
									<span class="path2"></span>
								</i>
							</div>
						</div>
						<!--end::Sidebar mobile toggle-->
						<!--begin::Mobile logo-->
						<div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
							<a :href="route('home')" class="d-lg-none">
								<img alt="Logo" src="/images/we-buy-logo.png" class="h-30px" />
							</a>
						</div>
						<!--end::Mobile logo-->
						<!--begin::Header wrapper-->
						<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
							<!--begin::Menu wrapper-->
							<div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">

							</div>
							<!--end::Menu wrapper-->
							<!--begin::Navbar-->
							<div class="app-navbar flex-shrink-0">


								<!--begin::User menu-->
								<div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
									<!--begin::Menu wrapper-->
									<div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
										<img :src="userImage" class="rounded-3" alt="user" />
									</div>
									<!--begin::User account menu-->
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
										<!--begin::Menu item-->
										<div class="menu-item px-3">
											<div class="menu-content d-flex align-items-center px-3">
												<!--begin::Avatar-->
												<!-- <div class="symbol symbol-50px me-5">
													<img alt="Logo" src="/assets/media/logos/default-dark.svg" />
												</div> -->
												<!--end::Avatar-->
												<!--begin::Username-->

												<div class="d-flex flex-column">
													<div class="fw-bold d-flex align-items-center fs-5">{{ $page.props.auth.user.name }}
													</div>
													<a href="#" class="fw-semibold text-muted text-hover-primary fs-7">{{ $page.props.auth.user.email }}</a>
												</div>
												<!--end::Username-->
											</div>
										</div>
										<!--end::Menu item-->
										<!--begin::Menu separator-->
										<div class="separator my-2"></div>
										<!--end::Menu separator-->
										<!--begin::Menu item-->
										<div class="menu-item px-5">
											<!-- <a href="../../demo1/dist/account/overview.html" class="menu-link px-5">My Profile</a> -->
                                            <ResponsiveNavLink :href="route('profile.edit')" class="menu-link px-5">
                                                My Profile
                                            </ResponsiveNavLink>
										</div>
										<!--end::Menu item-->


										<!--begin::Menu separator-->
										<div class="separator my-2"></div>
										<!--end::Menu separator-->


										<!--begin::Menu item-->
										<!-- <div class="menu-item px-5 my-1">
											<a href="../../demo1/dist/account/settings.html" class="menu-link px-5">Account Settings</a>
										</div> -->
										<!--end::Menu item-->
										<!--begin::Menu item-->
										<div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
											<!-- <a href="../../demo1/dist/authentication/layouts/corporate/sign-in.html" class="menu-link px-5">Sign Out</a> -->
                                            <ResponsiveNavLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                            class="menu-link px-5 w-100"
                                        >
                                        Sign Out
                                        </ResponsiveNavLink>
										</div>

										<!--end::Menu item-->
									</div>
									<!--end::User account menu-->
									<!--end::Menu wrapper-->
								</div>
								<!--end::User menu-->
								<!--begin::Header menu toggle-->
								<div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
									<div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px" id="kt_app_header_menu_toggle">
										<i class="ki-duotone ki-element-4 fs-1">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</div>
								</div>
								<!--end::Header menu toggle-->
								<!--begin::Aside toggle-->
								<!--end::Header menu toggle-->
							</div>
							<!--end::Navbar-->
						</div>
						<!--end::Header wrapper-->
					</div>
					<!--end::Header container-->
				</div>
				<!--end::Header-->
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
					<!--begin::Sidebar-->
					<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
						<!--begin::Logo-->
						<div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
							<!--begin::Logo image-->
							<a :href="route('home')">
                                <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800 app-sidebar-logo-default"
                                    />
								<img alt="Logo" src="/images/we-buy-logo.png" class="h-20px app-sidebar-logo-minimize" />
							</a>
							<div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
								<i class="ki-duotone ki-black-left-line fs-3 rotate-180">
									<span class="path1"></span>
									<span class="path2"></span>
								</i>
							</div>
							<!--end::Sidebar toggle-->
						</div>
						<!--end::Logo-->
						<!--begin::sidebar menu-->
						<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
							<!--begin::Menu wrapper-->
							<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
								<!--begin::Scroll wrapper-->
								<div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
									<!--begin::Menu-->
									<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
										<!--begin:Menu item-->
										<!--begin:Menu item-->
                                        <div class="menu-item">
                                            <!--begin:Menu link-->
                                            <NavLink class="menu-link" :href="route('home')" :active="route().current('home')">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Sell Supplies</span>
                                            </NavLink>
                                            <!--end:Menu link-->
                                        </div>
                                        <div class="menu-item">
                                            <!--begin:Menu link-->
                                            <NavLink class="menu-link" :href="route('dashboard')" :active="route().current('dashboard')">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Dashboard</span>
                                            </NavLink>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
										<!--end:Menu item-->
										<!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">Pages</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
										<!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion" >
											<!--begin:Menu link-->
											<span class="menu-link" v-if="user && user.type === 1" :class="route().current('customers.index') || route().current('customers.create')  ? 'active' : ''">
												<span class="menu-icon">
													<i class="ki-duotone ki-address-book fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</span>
												<span class="menu-title">Customers</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">
												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
                                                    <NavLink
                                                        class="menu-link"
                                                        :href="route('customers.index')"
                                                        :active="route().current('customers.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Customers</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->

                                                    <NavLink
                                                        class="menu-link"
                                                        :href="route('customers.create')"
                                                        :active="route().current('customers.create')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Create Customers</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->

											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->

										<!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
											<!--begin:Menu link-->
											<span class="menu-link"  v-if="user && user.type === 1" :class="route().current('brands.index') || route().current('brands.create')  ? 'active' : ''">
												<span class="menu-icon">
													<i class="ki-duotone ki-abstract-28 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
												<span class="menu-title">Brands</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion"  >

												<!--begin:Menu item-->
												<div class="menu-item" >
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"
                                                        :href="route('brands.index')"
                                                        :active="route().current('brands.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Brands</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
                                                <!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"
                                                        :href="route('brands.create')"
                                                        :active="route().current('brands.create')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Create Brand</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion" >
											<!--begin:Menu link-->
											<span class="menu-link"  v-if="user && user.type === 1" :class="route().current('products.index') || route().current('products.create') || route().current('categories.index')  ? 'active' : ''">
												<span class="menu-icon">
													<i class="ki-duotone ki-abstract-28 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
												<span class="menu-title">Products</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">

												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"
                                                        :href="route('products.index')"
                                                        :active="route().current('products.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Products</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
                                                <!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"
                                                        :href="route('products.create')"
                                                        :active="route().current('products.create')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Create Products</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
                                                <!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"
                                                        :href="route('categories.index')"
                                                        :active="route().current('categories.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Categories</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion" >
											<!--begin:Menu link-->
											<span class="menu-link" :class="route().current('orders.index') || route().current('orders.create') || route().current('customer.orders') ? 'active' : ''">
												<span class="menu-icon">
													<i class="ki-duotone ki-abstract-28 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
												<span class="menu-title">Orders</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">

												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
                                                    <NavLink
                                                        class="menu-link"
                                                        :href="route(user && user.type === 2 ? 'customer.orders' : 'orders.index')"
                                                        :active="route().current(user && user.type === 2 ? 'customer.orders' : 'orders.index')"
                                                    >
                                                        <span class="menu-bullet">
                                                            <span class="bullet bullet-dot"></span>
                                                        </span>
                                                        <span class="menu-title">View Orders</span>
                                                    </NavLink>		<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
                                                <!--begin:Menu item-->
												<div class="menu-item" v-if="user && user.type === 1">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"

                                                        :href="route('orders.create')"
                                                        :active="route().current('orders.create')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Create Order</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->

                                        <!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion"  v-if="user && user.type === 1">
											<!--begin:Menu link-->
											<span class="menu-link" :class="route().current('durations.index') || route().current('metadata.index')  ? 'active' : ''">
												<span class="menu-icon">
													<i class="ki-duotone ki-abstract-28 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
													</i>
												</span>
												<span class="menu-title">Settings</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">


                                                <!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"

                                                        :href="route('durations.index')"
                                                        :active="route().current('durations.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Durations</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
                                                <!--begin:Menu item-->
												<div class="menu-item" v-if="user && user.type === 1">
													<!--begin:Menu link-->
													<NavLink
                                                        class="menu-link"

                                                        :href="route('metadata.index')"
                                                        :active="route().current('metadata.index')"
                                                    >
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">View Meta</span>
                                                    </NavLink>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->

										<!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">Profile</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->

                                            <NavLink
                                                    class="menu-link"
                                                    :href="route('profile.edit')"
                                                    :active="route().current('profile.edit')"
                                                >
                                                <span class="menu-icon">
                                                    <i class="ki-duotone ki-rocket fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
                                                <span class="menu-title">My Profile</span>
                                                </NavLink>
											<!--end:Menu link-->
										</div>

										<!--begin:Menu item-->
										<div class="menu-item">
											<!--begin:Menu link-->

                                            <NavLink
                                                    class="menu-link"
                                                    :href="route('tickets.index')"
                                                    :active="route().current('tickets.index')"
                                                >
                                                <span class="menu-icon">
                                                <i class="ki-duotone ki-rocket fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                                <span class="menu-title">Support</span>
                                                </NavLink>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->

                                            <NavLink
                                                    class="menu-link"
                                                    :href="route('logout')"
                                                    method="post"
                                                    as="button"
                                                    >
                                                <span class="menu-icon">
                                                <i class="ki-duotone ki-rocket fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                                <span class="menu-title">Sign Out</span>
                                                </NavLink>
											<!--end:Menu link-->
										</div>
									</div>
									<!--end::Menu-->
								</div>
								<!--end::Scroll wrapper-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::sidebar menu-->
						<!--begin::Footer-->

						<!--end::Footer-->
					</div>
					<!--end::Sidebar-->
					<!--begin::Main-->
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<!--begin::Content wrapper-->
						<div class="d-flex flex-column flex-column-fluid">
							<!--begin::Toolbar-->
                            <AppToolbar
                                :title="toolbarTitle"
                                :breadcrumbs="toolbarBreadcrumbs"
                                :buttons="toolbarButtons"
                            >
                                <slot name="toolbar" />
                            </AppToolbar>

							<!--end::Toolbar-->
							<!--begin::Content-->
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<!--begin::Content container-->
								<div id="kt_app_content_container" class="app-container container-fluid">
									<!--begin::Row-->

									<!--end::Row-->
                                    <slot/>
								</div>
								<!--end::Content container-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->
						<!--begin::Footer-->
						<div id="kt_app_footer" class="app-footer">
							<!--begin::Footer container-->
							<div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
								<!--begin::Copyright-->
								<div class="text-dark order-2 order-md-1">
									<span class="text-muted fw-semibold me-1">2025&copy;</span>
									<Link :href="route('home')" target="_blank" class="text-gray-800 text-hover-primary fw-semibold me-1">We Buy Diabetic Supplies</Link>
								</div>
								<!--end::Copyright-->
								<!--begin::Menu-->
								<ul class="menu menu-gray-600 menu-hover-primary fw-semibold order-1">
									<li class="menu-item">
                                        <Link :href="route('about')" target="_blank" class="menu-link px-2">About Us</Link>
									</li>
									<li class="menu-item">
                                        <Link :href="route('tickets.index')" target="_blank" class="menu-link px-2">Support</Link>

										<!-- <a href="#" target="_blank" class="menu-link px-2">Support</a> -->
									</li>
									<li class="menu-item">
										<!-- <a href="#" target="_blank" class="menu-link px-2">Brands</a> -->
                                        <Link :href="route('brands')" target="_blank" class="menu-link px-2">Brands</Link>

									</li>
								</ul>
								<!--end::Menu-->
							</div>
							<!--end::Footer container-->
						</div>
						<!--end::Footer-->
					</div>
					<!--end:::Main-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::App-->
		<!--begin::Scrolltop-->
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-duotone ki-arrow-up">
				<span class="path1"></span>
				<span class="path2"></span>
			</i>
		</div>
		<!--end::Scrolltop-->
		<!--begin::Modals-->

	</body>
</template>

<script setup>
import { onMounted, defineEmits, nextTick } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { usePage } from "@inertiajs/vue3";
import AppToolbar from '@/Components/AppToolbar.vue';
import { router } from '@inertiajs/vue3';

import $ from 'jquery';
import moment from 'moment';
window.$ = $; // Make jQuery globally available
window.moment = moment; // Make Moment.js globally available
var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }

// const showingNavigationDropdown = ref(false);
const user = usePage().props.auth.user;

const customerDetails = user.customer_details || {};
const userImage = customerDetails.image ? `/storage/${customerDetails.image}` : '/images/placeholder-image.png';

const props = defineProps({
    brands: Array,
    toolbarTitle: {
      type: String,
      default: '',
    },
    toolbarBreadcrumbs: {
      type: Array,
      default: () => [],
    },
    toolbarButtons: {
      type: Array,
      default: () => [],
    },

});

// const emit = defineEmits(['metronicLoaded']);


// onMounted(async () => {
// //   if (window.metronicScriptsLoaded) {
// //     console.log('⚠️ Metronic scripts already loaded, skipping...');
// //     emit('metronicLoaded'); // Emit immediately if scripts are loaded
// //     return;
// //   }


//   // Function to load JS files dynamically
//   const loadScript = (src) => {
//     return new Promise((resolve, reject) => {
//       const script = document.createElement('script');
//       script.src = src;
//       script.onload = resolve;
//       script.onerror = reject;
//       document.body.appendChild(script);
//     });
//   };

//   try {
//     // Load Metronic scripts only once
//     await Promise.all([
//       loadScript('/js/plugins.bundle.js'),
//       loadScript('/js/scripts.bundle.js')
//     ]);
//     console.log('✅ Metronic scripts loaded successfully!');

//     // Ensure KTComponents and KTUtil are loaded before emitting the event
//     await nextTick();
//     if (typeof KTComponents !== 'undefined' && KTComponents.init) {
//       KTComponents.init();
//       console.log('🎯 KTComponents initialized.');
//     }
//     if (typeof KTUtil !== 'undefined') {
//       console.log('✅ KTUtil is available.');
//     }
//     // Set a global flag so that scripts are not reloaded
//     // window.metronicScriptsLoaded = true;
//     emit('metronicLoaded'); // Notify child components
//   } catch (error) {
//     console.error('❌ Error loading Metronic scripts:', error);
//   }
// });


</script>
