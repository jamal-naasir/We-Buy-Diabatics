<template>
    <Layout>
        <h1>Categories</h1>
        <div>
            <Link :href="route('categories.create')" class="btn btn-primary">Create Category</Link>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brands</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="category in categories" :key="category.id">
                    <td>{{ category.id }}</td>
                    <td>{{ category.name }}</td>
                    <td>
                        <span v-for="brand in category.brands" :key="brand.id" class="badge">
                            {{ brand.name }},
                        </span>
                        <span v-if="category.brands.length === 0">No Brands</span>
                    </td>
                    <td>
                        <Link :href="route('categories.edit', category.id)" class="btn btn-sm btn-info">Edit</Link>
                        <button @click="deleteCategory(category.id)" class="btn btn-sm btn-danger">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </Layout>
</template>

<script setup>
import Layout from '@/Shared/Layout.vue';
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3'

const props = defineProps({
    categories: Array,
});

const deleteCategory = (id) => {
    if (confirm('Are you sure you want to delete this category?')) {
        router.delete(route('categories.destroy', id));
    }
};
</script>