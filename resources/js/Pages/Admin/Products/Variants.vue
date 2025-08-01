<template>
    <Head title="Product Variants" />
    <AuthenticatedLayout  :toolbarTitle="'Product Variants'" :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Product', url: '/admin/products' },
        { text: 'Variants'  },
      ]">
        <!-- <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Variants of {{ product.name }}
            </h2>
        </template> -->

        <div class="py-12">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex sm:flex-row justify-between gap-4 mb-6">
                            <input
                              v-model="search"
                              type="text"
                              placeholder="Search variants..."
                              class="search-input form-control form-control-solid w-250px ps-12 border-1"
                              @input="debouncedSearch"
                            />
                            <button @click="openCreateModal" class="btn-primary">
                              Create Variant
                            </button>
                          </div>

                                    <!-- Variants Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto">
                            <!-- Table Header -->
                            <thead class="bg-gray-50">
                                <tr>
                                <TableHeader>Image</TableHeader>
                                <TableHeader sortable @click="sort('type')" :current-sort="sortField" field="type">
                                    Type
                                </TableHeader>
                                <TableHeader sortable @click="sort('quantity')" :current-sort="sortField" field="quantity">
                                    Quantity
                                </TableHeader>
                                <TableHeader class="text-right">Actions</TableHeader>
                                </tr>
                            </thead>

                            <!-- Table Body -->
                            <tbody>
                                <tr v-for="variant in variants.data" :key="variant.id" class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <img
                                    :src="variantImage(variant)"
                                    alt="Variant Image"
                                    class="object-cover w-20 h-20 rounded"
                                    />
                                </td>
                                <td class="px-4 py-3">{{ variant.type }}</td>
                                <td class="px-4 py-3">{{ variant.quantity }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <button @click="openEditModal(variant)" class="btn-edit">
                                    Edit
                                    </button>
                                    <button @click="initiateDelete(variant.id)" class="btn-danger">
                                    Delete
                                    </button>
                                </td>
                                </tr>
                                <tr v-if="variants.data.length === 0">
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    No variants found
                                </td>
                                </tr>
                            </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <Pagination :links="variants.links" class="mt-6" />


                    </div>
                </div>
            </div>
        </div>

        <!-- Variant Modal -->
        <Transition name="modal">
            <div v-if="showModal" class="modal">
                <div  class="modal-mask"  @click.self="closeModal">
                    <div class="modal-container" >
                        <div class="modal-content">
                            <h3 class="modal-header">
                                {{ editMode ? 'Edit Variant' : 'Create Variant' }}
                            </h3>

                            <form @submit.prevent="handleSubmit" class="modal-body">
                                <!-- Type Field -->
                                <div class="form-group">
                                    <label>Type</label>
                                    <input v-model="form.type" required class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"/>
                                    <FormError :message="form.errors.type" />
                                </div>

                                <!-- Image Upload -->
                                <div class="form-group">
                                    <!-- <FileInput
                                        :initial-image="form.image"
                                        @file-selected="handleFileSelect"
                                        :error="form.errors.image"
                                        :required="!editMode"
                                    /> -->
                                    <ImageInput
                                    label="Variant Image"
                                    :imageUrl="imageUrl"
                                    :error="form.errors.image"
                                    @update:image="handleImageUpload"
                                />
                                </div>

                                <!-- Quantity Field -->
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <input v-model="form.quantity" type="number" required class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                                    />
                                    <FormError :message="form.errors.quantity" />
                                </div>

                                <!-- Expiry Durations -->
                                <div class="form-group">
                                    <h4 class="form-subheader">Expiry Durations</h4>
                                    <div v-for="(expiry, index) in form.expiries" :key="expiry.uniqueKey" class="expiry-group">
                                        <select
                                            v-model="expiry.expiry_duration"
                                            class="form-select w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                                            required
                                        >
                                            <option value="" disabled>Select Duration</option>
                                            <option
                                                v-for="duration in availableDurations(index)"
                                                :key="duration"
                                                :value="duration"
                                            >
                                                {{ duration }}
                                            </option>
                                        </select>
                                        <input
                                            v-model="expiry.price"
                                            type="number"
                                            placeholder="Price"
                                            class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                                            required
                                        />
                                        <button @click="removeExpiry(index)" type="button" class="btn-remove focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-2 py-1.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
                                            <i class="fa fa-trash text-white" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <button
                                        @click="addExpiry"
                                        type="button"
                                        class="btn-add bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700"
                                        :disabled="isAddDisabled"
                                    >
                                        Add Expiry
                                    </button>
                                    <FormError :message="form.errors.expiries" />
                                </div>

                                <!-- Form Actions -->
                                <div class="modal-actions">
                                    <button type="button" @click="closeModal" class="btn-cancel">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn-save" :disabled="form.processing">
                                        {{ editMode ? 'Update' : 'Create' }}
                                        <Spinner v-if="form.processing" class="ml-2" />
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </Transition>

        <!-- Delete Confirmation Modal -->
        <ConfirmationModal
            :show="showDeleteModal"
            @close="closeDeleteModal"
            @confirm="confirmDelete"
        >
            <template #title>Delete Variant</template>
            <template #content>
                Are you sure you want to delete this variant? This action cannot be undone.
            </template>
        </ConfirmationModal>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import FormError from '@/Components/FormError.vue';
import ImageInput from '@/Components/ImageInput.vue';
import Pagination from '@/Components/Pagination.vue';
import TableHeader from '@/Components/TableHeader.vue';
import debounce from 'lodash/debounce';

const props = defineProps({
  product: Object,
  variants: Object, // Now expects paginated data
  filters: Object,
  availableDurations: Array,
});

//serach
const search = ref(props.filters.search);
const sortField = ref(props.filters.field);
const sortDirection = ref(props.filters.direction);

// Debounced search
const debouncedSearch = debounce(() => {
  router.get(route('products.variants.index', props.product.id),
    { search: search.value },
    { preserveState: true, replace: true }
  );
}, 300);

// Sorting
const sort = (field) => {
  sortDirection.value = sortField.value === field
    ? (sortDirection.value === 'asc' ? 'desc' : 'asc')
    : 'asc';
  sortField.value = field;

  router.get(route('products.variants.index', props.product.id), {
    search: search.value,
    field: sortField.value,
    direction: sortDirection.value
  }, { preserveState: true, preserveScroll: true });
};

const showModal = ref(false);
const editMode = ref(false);
const showDeleteModal = ref(false);
const variantIdToDelete = ref(null);
const allExpiryDurations = props.availableDurations;

const form = useForm({
    _method: 'POST',
    id: null,
    type: '',
    quantity: 0,
    image: null,
    expiries: [],
});
const handleImageUpload = (file) => {
    form.image = file;
};

const imageUrl = computed(() => {
    return form.image instanceof File
        ? window.URL.createObjectURL(form.image)
        : form.image
            ? `/storage/${form.image}`  // ✅ Correct storage URL reference
            : '';
});
// Image Handling
const variantImage = (variant) =>
    variant.image ? `/storage/${variant.image}` : '/images/placeholder-image.png';


// Expiry Handling
const addExpiry = () => {
    form.expiries.push({
        expiry_duration: '',
        price: '',
        uniqueKey: Date.now() + Math.random()
    });
};

const removeExpiry = (index) => {
    form.expiries.splice(index, 1);
};

const availableDurations = (currentIndex) => {
    return allExpiryDurations.filter(duration =>
        !form.expiries.some((exp, idx) =>
            idx !== currentIndex && exp.expiry_duration === duration
        )
    );
};

const isAddDisabled = computed(() =>
    form.expiries.length >= allExpiryDurations.length
);

// Modal Handling
const openCreateModal = () => {
    editMode.value = false;
    form.reset();
    form._method = 'POST';
    showModal.value = true;
};

const openEditModal = (variant) => {
    editMode.value = true;
    form._method = 'PUT';
    form.id = variant.id;
    form.type = variant.type;
    form.quantity = variant.quantity;
    form.image = variant.image;
    form.expiries = variant.expiries.map(exp => ({
        ...exp,
        uniqueKey: Date.now() + Math.random()
    }));
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    // form.reset();
};

// Delete Handling
const initiateDelete = (id) => {
    variantIdToDelete.value = id;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    useForm({}).delete(route('products.variants.destroy', {
        product: props.product.id,
        variant: variantIdToDelete.value
    }), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteModal.value = false;
        }
    });
};

// Form Submission
const handleSubmit = () => {
    const formData = new FormData();

    // Append all form data
    Object.entries(form.data()).forEach(([key, value]) => {
        if (key === 'image') {
            if (value instanceof File) {
            formData.append(key, value);
            } else if (typeof value === 'string') {
                console.log('delete', value, key);
                formData.append(key, null);
                // Do not append the image if it is a string.
            }
        } else if (key === 'expiries') {
            formData.append(key, JSON.stringify(value));
        } else {
            formData.append(key, value);
        }
    });

    const url = editMode.value
        ? route('products.variants.update', {
            product: props.product.id,
            variant: form.id
          })
        : route('products.variants.store', props.product.id);

    form.post(url, {
        data: formData,
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => closeModal()
    });
};
</script>

<style scoped>
/* Add your custom styles here */
.modal {
    @apply fixed inset-0 bg-black bg-opacity-50 block  p-4 z-[100] overflow-y-auto;
    transition: opacity 0.3s ease;
}
.modal-mask {
    @apply  flex items-center justify-center;
    transition: opacity 0.3s ease;
}

.modal-container {
    @apply bg-white rounded-lg shadow-xl overflow-hidden max-w-2xl w-full;
    transition: all 0.3s ease;
}

.modal-header {
    @apply text-lg font-semibold p-4 border-b;
}

.modal-body {
    @apply p-4 space-y-4;
}

.form-group {
    @apply space-y-2;
}

.form-input {
    @apply w-full p-2 border rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500;
}

.expiry-group {
    @apply flex gap-2 items-center;
}

.modal-actions {
    @apply flex justify-end gap-2 pt-4;
}

.btn-primary {
    @apply bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700;
}

.btn-edit {
    @apply bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600;
}

.btn-danger {
    @apply bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600;
}

.btn-save {
    @apply bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600;
}

.btn-cancel {
    @apply bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600;
}
</style>
