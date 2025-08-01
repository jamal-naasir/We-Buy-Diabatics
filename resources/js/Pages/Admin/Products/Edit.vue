<template>
    <Head title="Edit Products" />
    <AuthenticatedLayout :toolbarTitle="'Edit Product'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Product', url: '/admin/products' },
        { text: 'Edit Products'  },
      ]">
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
            Edit Products
            </h2>
        </template>
        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <div
                        v-if="errorMessage"
                        ref="errorMessageRef"
                        class="alert alert-danger mb-4"
                        role="alert"
                        >
                        <p>{{ errorMessage }}</p>
                        </div>
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Existing Fields -->
                            <div class="flex flex-col">
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" id="name" v-model="form.name" required class="mt-1 block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                            </div>
                            <!-- <div class="flex flex-col">
                                <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                                <input type="text" id="slug" v-model="form.slug" required class="mt-1 block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                            </div> -->
                            <!-- Image Upload Field -->
                            <div>
                                <label for="brand_id" class="block mb-2 text-sm font-medium text-gray-900 ">
                                    Brand
                                </label>
                                <select
                                    id="brand_id"
                                    v-model="form.brand_id"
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
                            <!-- generate textarea for description in edit.vue -->
                            <div class="flex flex-col">
                                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" v-model="form.description" required class="mt-1 block w-full pl-3 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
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
                                <!--end::tags-->
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"><span v-if="form.errors.meta_tags" class="text-sm text-red-600">{{ form.errors.meta_tags }}</span></div>
                            </div>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Update</button>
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
import { ref, computed, nextTick } from 'vue';
import { useToast } from 'vue-toastification';

import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    product: Object,
    brands: Array,
    categories: Array
});
const toast = useToast();
const errorMessage = ref('');
const errorMessageRef = ref(null);


const form = useForm({
    _method: 'PUT', // Spoof PUT request for Laravel
    name: props.product.name,
    brand_id: props.product.brand_id,
    category_id: props.product.category_id,
    image: null, // For new image upload
    description: props.product.description,
    meta_description: props.product.meta_description,
    meta_tags: props.product.meta_tags,
});
const filteredCategories = computed(() => {
  if (!form.brand_id) return [];
  return props.categories.filter(category => String(category.brand_id) === String(form.brand_id));
});
const imageUrl = computed(() => {
    return form.image ? URL.createObjectURL(form.image) : (props.product.image ? `/storage/${props.product.image}` : '');
});

const handleImageUpload = (file) => {
    form.image = file;
};
// Debugging: Log the FormData

const submit = () => {
    const formData = new FormData();
    formData.append('_method', 'PUT'); // Explicitly add spoofing
    formData.append("name", form.name);
    formData.append("brand_id", form.brand_id); // Append brand_id
    formData.append("description", form.description);
    formData.append("meta_description", form.meta_description);
    formData.append("meta_tags", form.meta_tags);
    if (form.image) {
        formData.append('image', form.image); // Append the file
    }


    form.post(`/admin/products/${props.product.id}`, {
        data: formData,
        forceFormData: true, // Use FormData for file uploads
        onSuccess: () => {
            console.log("Product updated successfully!");
            toast.success('Product updated successfully!', {
                timeout: 3000,
                closeOnClick: true,
            });
        },
        onError: (errors) => {
            console.error("Error updating product:", errors);
            if (errors) {
                errorMessage.value = Object.values(errors).flat().join(", ");
            } else {
                errorMessage.value = 'Failed to update product. Please try again.';
            }
            nextTick(() => {
                if (errorMessageRef.value) {
                errorMessageRef.value.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        },
    });
};
</script>
