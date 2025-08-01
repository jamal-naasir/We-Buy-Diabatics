<template>
    <Layout>
        <h1>Create Category</h1>
        <form @submit.prevent="submit">
            <!-- Image Upload Field -->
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
            
            <button type="submit">Create</button>
        </form>
    </Layout>
</template>

<script setup>
import Layout from '@/Shared/Layout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    brands: Array, // Pass brands from the backend
});
const form = useForm({
    name: '',
    brands: [], // Add brands as an array

});

const submit = () => {
    console.log(form); // Debugging: Check the form object
    form.post('/admin/categories', {
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            console.log('Category created successfully!');
        },
        onError: (errors) => {
            console.error('Error creating product:', errors);
        },
    });
};
</script>