<template>
    <div>

        <header>
            <nav>
                <a href="/">Home</a>
                <a href="/about">Product</a>
                <a href="/faqs">Cart</a>
                <a href="/terms">Checkout</a>
                <a href="contact">Contact</a>
                <template v-if="$page.props.auth.user">
                    <template v-if="$page.props.auth.user.type === 1">
                        <a href="/admin/products">Admin Dashboard</a>
                    </template>
                    <template v-else>
                        <a href="/customer/dashboard">Customer Dashboard</a>
                    </template>
                    <form @submit.prevent="logout">
                        <button type="submit">Logout</button>
                    </form>
                </template>
                <template v-else>
                    <a href="/login">Login</a>
                    <a href="/register">Register</a>
                </template>
            </nav>
        </header>
        <main>
            <slot />
        </main>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';

const logout = () => {
    router.post('/logout');
};
</script>