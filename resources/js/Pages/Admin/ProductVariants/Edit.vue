<template>
    <Layout>
        <h1>Edit Product</h1>
        <form @submit.prevent="submit">
            <!-- Image Upload Field -->
            <div>
                <label for="category_id">Category</label>
                <select id="category_id" v-model="form.category_id">
                    <option value="">Select a category</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                    </option>
                </select>
            </div>
         <div>
            <label for="image">Product Image</label>
            <input type="file" id="image" @change="handleImageUpload" accept="image/*">
            <div v-if="form.image || product.image">
                <img :src="form.image || `/storage/${product.image}`" alt="Preview" style="max-width: 200px; margin-top: 10px;">
            </div>
        </div>


            <!-- Existing Fields -->
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" v-model="form.name" required>
            </div>
            <div>
                <label for="description">Description</label>
                <textarea id="description" v-model="form.description"></textarea>
            </div>
            <div>
                <label for="price">Price</label>
                <input type="number" id="price" v-model="form.price" required>
            </div>
            <div>
                <label for="stock">Stock</label>
                <input type="number" id="stock" v-model="form.stock" required>
            </div>
            <button type="submit">Update</button>
        </form>
    </Layout>
</template>

<script setup>
import Layout from '@/Shared/Layout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
    categories: Array, // Pass categories from the backend

});

const form = useForm({
    name: props.product.name,
    description: props.product.description,
    price: props.product.price,
    stock: props.product.stock,
    category_id: props.product.category_id, // Add category_id
    image: null, // For new image upload
});

// const handleImageUpload = (event) => {
//     const file = event.target.files[0];
//     if (file) {
//         form.image = file; // Set the image as a File object
//     } else {
//         form.image = null; // Reset if no file is selected
//     }
// };


const handleImageUpload = (event) => {  
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            form.image = e.target.result; // Set the image as a base64 string
        };
        reader.readAsDataURL(file);
    }else {
        form.image = null; // Reset if no file is selected
    }
};
// Debugging: Log the FormData
    

const submit = () => {
    console.log('Form data:', form);
    const formData = new FormData();
    formData.append('name', form.name);
    formData.append('description', form.description);
    formData.append('price', form.price);
    formData.append('stock', form.stock);
    if (form.image) {
        // Append the File object (not the temporary URL)
        const fileInput = document.getElementById('image');
        if (fileInput && fileInput.files[0]) {
            formData.append('image', fileInput.files[0]);
        }
    }
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }

    form.put(`/admin/products/${props.product.id}`, formData, {
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            console.log('Product updated successfully!');
        },
        onError: (errors) => {
            console.error('Error updating product:', errors);
        },
    });
};
</script>