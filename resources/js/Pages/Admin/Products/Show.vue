<template>
    <Head title="Product Variants" />
    <AuthenticatedLayout>
      <template #header>
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
          Variants of {{ product.name }}
        </h2>
      </template>

      <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
          <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
              <div class="flex justify-end mb-4">
                <button
                  @click="openCreateModal"
                  class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                >
                  Create Variant
                </button>
              </div>
              <table class="table-fixed w-full">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="variant in variants" :key="variant.id">
                    <td>
                      <img
                        :src="variant.image ? `/storage/${variant.image}` : '/images/placeholder-image.png'"
                        alt="Variant Image"
                        class="img-thumbnail"
                        style="max-width: 100px;"
                      />
                    </td>
                    <td>{{ variant.type }}</td>
                    <td>{{ variant.quantity }}</td>
                    <td>
                      <div class="flex space-x-2">
                        <button
                          @click="openEditModal(variant)"
                          class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                        >
                          Edit
                        </button>
                        <button
                            @click="initiateDeleteVariant(variant.id)"
                            class="bg-red-500 text-white px-3 py-1 rounded"
                            >
                            Delete</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal for Creating/Editing Variants -->
      <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-gray-500 bg-opacity-25  overflow-auto">
        <div class="bg-white p-6 rounded shadow-lg w-1/2">
          <h2 class="text-lg font-bold mb-4">{{ editMode ? 'Edit Variant' : 'Create Variant' }}</h2>
          <form @submit.prevent="saveVariant">
            <div class="mb-4">
              <label for="type" class="block font-medium">Type</label>
              <input
                v-model="variantForm.type"
                type="text"
                id="type"
                class="border rounded w-full p-2"
                :class="{ 'border-red-500': variantForm.errors.type }"
                required
              />
              <div v-if="variantForm.errors.type" class="text-red-500 text-sm">
                {{ variantForm.errors.type }}
              </div>
            </div>
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700">Variant Image</label>
                <input type="file" id="image" :required="editMode ? false : true" @change="handleImageUpload" accept="image/*" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:border-indigo-500 focus:ring-indigo-500">
                <div v-if="variantForm.image">
                    <img
                        :src="editMode ? `/storage/${variantForm.image}` : variantForm.image "
                        alt="Preview"
                        style="max-width: 200px; margin-top: 10px"
                    />
                </div>
                <span v-if="variantForm.errors.image" class="text-sm text-red-600">{{ variantForm.errors.image }}</span>
            </div>
            <div class="mb-4">
              <label for="quantity" class="block font-medium">Quantity</label>
              <input
                v-model="variantForm.quantity"
                type="number"
                id="quantity"
                class="border rounded w-full p-2"
                :class="{ 'border-red-500': variantForm.errors.quantity }"
                required
              />
              <div v-if="variantForm.errors.quantity" class="text-red-500 text-sm">
                {{ variantForm.errors.quantity }}
              </div>
            </div>
            <div class="mb-4">
              <h3 class="font-medium">Expiry Durations</h3>
              <div v-for="(expiry, index) in variantForm.expiries" :key="index" class="flex items-center space-x-2 mb-2">
                <select
                    v-model="expiry.expiry_duration"
                    class="border rounded p-2 flex-1"
                    :class="{ 'border-red-500': variantForm.errors[`expiries.${index}.expiry_duration`] }"
                >
                    <option value="" disabled>Select Duration</option>
                    <option
                    v-for="duration in getAvailableDurations(index)"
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
                  class="border rounded p-2 flex-1"
                  :class="{ 'border-red-500': variantForm.errors[`expiries.${index}.price`] }"
                />
                <button
                  @click="removeExpiry(index)"
                  type="button"
                  class="bg-red-500 text-white px-2 rounded"
                >
                  Remove
                </button>
              </div>
              <div v-if="variantForm.errors.expiries" class="text-red-500 text-sm">
                {{ variantForm.errors.expiries }}
              </div>
              <button
                @click="addExpiry"
                type="button"
                :disabled="isAddDisabled"
                class="bg-green-500 text-white px-4 py-1 rounded"
              >
                Add Expiry
              </button>
              <div v-if="isAddDisabled" class="text-gray-500 text-sm mt-2">
                All expiry durations have been added.
              </div>
            </div>
            <div class="flex justify-end space-x-2">
              <button
                @click="closeModal"
                type="button"
                class="bg-gray-500 text-white px-4 py-2 rounded"
              >
                Cancel
              </button>
              <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">
                {{ editMode ? 'Update' : 'Save' }}
              </button>
            </div>
          </form>
        </div>
      </div>
        <!-- Delete Confirmation Modal -->
  <div
  v-if="isDeleteModalOpen"
  class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50"
>
  <div class="bg-white rounded-lg shadow-lg w-96">
    <div class="px-6 py-4">
      <h3 class="text-lg font-medium text-gray-800">Confirm Deletion</h3>
      <p class="mt-2 text-gray-600">
        Are you sure you want to delete this variant? This action cannot be undone.
      </p>
    </div>
    <div class="px-6 py-4 flex justify-end space-x-2">
      <button
        @click="closeDeleteModal"
        type="button"
        class="bg-gray-500 text-white px-4 py-2 rounded"
      >
        Cancel
      </button>
      <button
        @click="confirmDeleteVariant"
        type="button"
        class="bg-red-500 text-white px-4 py-2 rounded"
      >
        Delete
      </button>
    </div>
  </div>
</div>
    </AuthenticatedLayout>
  </template>
  <script setup>
  import { reactive, ref, computed } from 'vue';
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import { useForm, Head } from '@inertiajs/vue3';

  const props = defineProps({
    product: Object,
    variants: Array,
    variant: Object,
  });

  const showModal = ref(false);
  const editMode = ref(false);
  const deleteForm = useForm({});
  const allExpiryDurations = ['3 months', '4 months', 'upto 6 months'];

  // Initialize Inertia form
  const variantForm = useForm({
    id: null,
    type: '',
    quantity: '',
    image: null,
    expiries: [],
  });
  const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            variantForm.image = e.target.result; // Update variantForm.image with the base64 string
        };
        reader.readAsDataURL(file);
    } else {
        variantForm.image = null; // Reset if no file is selected
    }
};
  const openCreateModal = () => {
    editMode.value = false;
    resetForm();
    variantForm.reset();
    showModal.value = true;
  };

  const openEditModal = (variant) => {
    editMode.value = true;
    variantForm.id = variant.id;
    variantForm.type = variant.type;
    variantForm.quantity = variant.quantity;
    variantForm.image = variant.image;
    variantForm.expiries = [...variant.expiries];
    showModal.value = true;
  };

  const closeModal = () => {
    showModal.value = false;
    resetForm();
    variantForm.reset();
  };

  const resetForm = () => {
    variantForm.reset({
      id: null,
      type: '',
      image: null,
      quantity: '',
      expiries: [],
    });
  };
  const isDeleteModalOpen = ref(false);
    const variantIdToDelete = ref(null);

  const addExpiry = () => {
    variantForm.expiries.push({ expiry_duration: '', price: '' });
  };

  const removeExpiry = (index) => {
    variantForm.expiries.splice(index, 1);
  };
  const getAvailableDurations = (currentIndex) => {
        const selectedDurations = variantForm.expiries
        .map((expiry, index) => (index !== currentIndex ? expiry.expiry_duration : null))
        .filter(Boolean);
        return allExpiryDurations.filter(duration => !selectedDurations.includes(duration));
    };
    const isAddDisabled = computed(() => {
      const selectedDurations = variantForm.expiries.map(
        (expiry) => expiry.expiry_duration
      );
      return selectedDurations.length >= allExpiryDurations.length;
    });
  const saveVariant = () => {
    console.log('Form data:', props);

    const url = editMode.value
        ? `/admin/product_variants/${variantForm.id}`
        : `/admin/products/${props.product.id}/variants`;

    const method = editMode.value ? 'put' : 'post';

    variantForm[method](url, {
        replace: true,
        onSuccess: (response) => {
            if (!editMode.value) {
                if (response.props.variant !== undefined) {
                    props.variants.push(response.props.variant); // Add new variant to list
                }
            } else {
                if (response.props.variant !== undefined) {
                    const index = props.variants.findIndex(v => v.id == response.props.variant.id);
                    if (index !== -1) {
                        props.variants[index] = response.props.variant; // Update variant in list
                    }
                }
            }
            closeModal();
        },
        onError: (errors) => {
            console.error('Validation errors:', errors);
        },
    });
};
const initiateDeleteVariant = (id) => {
      variantIdToDelete.value = id;
      isDeleteModalOpen.value = true;
    };

    const closeDeleteModal = () => {
      isDeleteModalOpen.value = false;
      variantIdToDelete.value = null;
    };
    const confirmDeleteVariant = () => {
      if (variantIdToDelete.value) {
        deleteForm.delete(`/admin/product_variants/${variantIdToDelete.value}`, {
          replace: true,
          onSuccess: () => {
            const index = props.variants.findIndex(
              (v) => v.id === variantIdToDelete.value
            );
            if (index !== -1) {
              props.variants.splice(index, 1);
            }
            closeDeleteModal();
          },
          onError: (errors) => {
            console.error('Error deleting variant:', errors);
            closeDeleteModal();
          },
        });
      }
    };
const deleteVariant = (id) => {
    if (confirm('Are you sure you want to delete this variant?')) {
        deleteForm.delete(`/admin/product_variants/${id}`, {
            replace: true,
            onSuccess: () => {
                const index = props.variants.findIndex(v => v.id === id);
                if (index !== -1) {
                    props.variants.splice(index, 1);
                }
            },
            onError: (errors) => {
                console.error('Error deleting variant:', errors);
            },
        });
    }
};
  </script>
