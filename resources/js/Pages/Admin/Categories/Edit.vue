<template>
    <Layout>
        <h1>Edit Category</h1>
        <form @submit.prevent="submit">
            <!-- Brand Multi-Select Dropdown -->
            <div>
                <label for="brands">Brands</label>
                <select id="brands" v-model="form.brands" multiple>
                    <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                        {{ brand.name }}
                    </option>
                </select>
            </div>

            <!-- Existing Fields -->
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" v-model="form.name" required>
            </div>
            <button type="submit">Update</button>
        </form>
    </Layout>
</template>

<script setup>
import Layout from '@/Shared/Layout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    category: Object,
    brands: Array, // Pass brands from the backend
});

const form = useForm({
    name: props.category.name,
    brands: props.category.brands.map(brand => brand.id), // Pre-select brands
});

const submit = () => {
    form.put(route('categories.update', props.category.id));
};
</script>