<template>
    <AuthenticatedLayout :toolbarTitle="'Edit Brand'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Brands', url: '/admin/brands' },
      ]">
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
            Edit Brand
            </h2>
        </template>
        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" id="name" v-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <span v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</span>
                            </div>

                            <ImageInput
                                label="Brand Image"
                                :imageUrl="imageUrl"
                                :error="form.errors.image"
                                @update:image="handleImageUpload"
                            />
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
                            <div>
                                <button type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Update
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
import { useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    brand: Object,
});

const form = useForm({
    _method: 'PUT', // Spoof PUT request for Laravel
    name: props.brand.name,
    image: null,
    meta_description: props.brand.meta_description,
    meta_tags: props.brand.meta_tags

});
const imageUrl = computed(() => {
    return form.image ? window.URL.createObjectURL(form.image) : (props.brand.image ? `/storage/${props.brand.image}` : '');
});

const handleImageUpload = (file) => {
    form.image = file;
};

const submit = () => {
    const formData = new FormData();
    formData.append('_method', 'PUT'); // Explicitly add spoofing
    formData.append('name', form.name);
    formData.append('meta_description', form.meta_description);
    formData.append('meta_tags', form.meta_tags);

    if (form.image) {
        formData.append('image', form.image); // Append the file
    }

    form.post(route('brands.update', props.brand.id), {
        data: formData,
        forceFormData: true, // Force multipart/form-data
        onSuccess: () => {
            console.log("Brand updated successfully!");
        },
        onError: (errors) => {
            console.error("Error updating brand:", errors);
        },
    });

};
</script>
