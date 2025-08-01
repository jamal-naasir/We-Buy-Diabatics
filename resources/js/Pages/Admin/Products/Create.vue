<template>
    <Head title="Create Products" />
    <AuthenticatedLayout :toolbarTitle="'Create Product'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Product', url: '/admin/products' },
        { text: 'Create Products', url: '/admin/products/create' },
      ]">

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" id="name" v-model="form.name" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</span>
                            </div>
                            <!-- <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                                <input type="text" id="slug" v-model="form.slug" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</span>
                            </div> -->
                            <!-- Category Dropdown -->
                            <div>
                                <label for="brand_id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                    Brand
                                </label>
                                <select
                                    id="brand_id"
                                    v-model="form.brand_id"
                                    required
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 "
                                >
                                    <option value="">Select a brand</option>
                                    <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                                    {{ brand.name }}
                                    </option>
                                </select>
                                </div>

                                <div class="mt-4">
                                <label for="category_id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                    Category
                                </label>
                                <select
                                    id="category_id"
                                    required
                                    v-model="form.category_id"
                                    :disabled="!form.brand_id"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 "
                                >
                                    <option value="">Select a Category</option>
                                    <option v-for="category in filteredCategories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                    </option>
                                </select>
                                <p v-if="!form.brand_id" class="text-sm text-red-600 mt-1">
                                    Please select a brand first.
                                </p>
                                </div>
                            <ImageInput
                                label="Product Image"
                                :imageUrl="imageUrl"
                                :error="form.errors.image"
                                @update:image="handleImageUpload"
                            />
                            <div>
                                <!-- make a text area in tailwind which is description -->
                                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" v-model="form.description" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            </div>
                            <div class="mb-10 fv-row fv-plugins-icon-container">
                                <!--begin::Label-->
                                <label class="required form-label">Meta description</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" id="meta_description" v-model="form.meta_description" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-lg" placeholder="Meta description" value="">
                                <!--end::Input-->
                                <!--begin::Description-->
                                <!--end::Description-->
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"><span v-if="form.errors.meta_description" class="text-sm text-red-600">{{ form.errors.meta_description }}</span></div>
                            </div>
                            <div class="mb-10 fv-row fv-plugins-icon-container">
                                <!--begin::Label-->
                                <label class="required form-label">Meta tags</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" id="meta_tags" v-model="form.meta_tags" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-lg" placeholder="Meta tags" value="">
                                <!--end::Input-->
                                <!--begin::tags-->
                                <!--end::Description-->
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"><span v-if="form.errors.meta_tags" class="text-sm text-red-600">{{ form.errors.meta_tags }}</span></div>
                            </div>
                            <div>
                                <button type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Create
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>

</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ImageInput from '@/Components/ImageInput.vue';
import { ref, computed } from 'vue';

import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    brands: Array, // Pass categories from the backend
    categories: Array,
});

const form = useForm({
    name: "",
    image: null,
    brand_id: '', // Add brand_id to the form
    category_id: '',
    description: "",
    meta_description: "",
    meta_tags: "",
});
const filteredCategories = computed(() => {
  if (!form.brand_id) return [];
  return props.categories.filter(category => String(category.brand_id) === String(form.brand_id));
});

const imageUrl = computed(() => {
    return form.image ? window.URL.createObjectURL(form.image) : '';
});

const handleImageUpload = (file) => {
    form.image = file;
};

const submit = () => {
    form.post("/admin/products", {
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            console.log("Product created successfully!");
        },
        onError: (errors) => {
            console.error("Error creating product:", errors);
        },
    });
};
</script>
