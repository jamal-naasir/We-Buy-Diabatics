<template>
    <Layout>
        <h1>Create Product Variant</h1>
        <form @submit.prevent="submit">
            <!-- Image Upload Field -->
            <div>
                <label for="image">Product Variant Image</label>
                <input type="file" id="image" @change="handleImageUpload" accept="image/*">
                <div v-if="form.image">
                    <img :src="form.image" alt="Preview" style="max-width: 200px; margin-top: 10px;">
                </div>
            </div>


            <!-- Existing Fields -->
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" v-model="form.name" required>
            </div>

            <div>
                <label for="price">Price</label>
                <input type="number" id="price" v-model="form.price" required>
            </div>
            <div>
                <label for="expiry_duration">Expiry Date</label>
                <input type="number" id="expiry_duration" v-model="form.expiry_expiry_duration" required>
            </div>
            <input type="hidden" name="product_id" value="{{ product. }}">
            <button type="submit">Create</button>
        </form>
    </Layout>
</template>

<script setup>
import Layout from '@/Shared/Layout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    // categories: Array, // Pass categories from the backend
});

const form = useForm({
    name: '',
    description: '',
    price: 0,
    stock: 0,
    image: null,
    // category_id: null, // Add category_id
});

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            form.image = e.target.result; // Update form.image with the base64 string
        };
        reader.readAsDataURL(file);
    } else {
        form.image = null; // Reset if no file is selected
    }
};

const submit = () => {
    form.post('/admin/product_variants', {
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            console.log('Product Variant created successfully!');
        },
        onError: (errors) => {
            console.error('Error creating product:', errors);
        },
    });
};
</script>
