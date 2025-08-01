<template>
    <Head title="Manage Categories" />
    <AuthenticatedLayout
      :toolbarTitle="'Manage Categories'"
      :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'Products', url: '/admin/products' },
        { text: 'Categories' },
      ]"
    >
      <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
          <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
              <!-- Search and Create Button -->
              <div class="flex sm:flex-row justify-between gap-4 mb-6">
                <input
                  v-model="search"
                  type="text"
                  placeholder="Search categories..."
                  class="search-input form-control form-control-solid w-250px ps-12 border-1"
                  @input="debouncedSearch"
                />
                <button @click="openCreateModal" class="btn-primary">
                  Add Category
                </button>
              </div>

              <!-- Categories Data Table -->
              <div class="overflow-x-auto">
                <table class="w-full table-auto">
                  <thead class="bg-gray-50">
                    <tr>
                      <TableHeader sortable @click="sort('name')" :current-sort="sortField" field="name">
                        Name
                      </TableHeader>
                      <TableHeader sortable @click="sort('brand_id')" :current-sort="sortField" field="brand_id">
                        Brand
                      </TableHeader>
                      <TableHeader class="text-right">Actions</TableHeader>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="category in categories.data" :key="category.id" class="border-t hover:bg-gray-50">
                      <td class="px-4 py-3">{{ category.name }}</td>
                      <td class="px-4 py-3">{{ category.brand ? category.brand.name : '' }}</td>

                      <td class="px-4 py-3 text-right space-x-2">
                        <button @click="openEditModal(category)" class="btn-edit">
                          Edit
                        </button>
                        <button @click="initiateDelete(category.id)" class="btn-danger">
                          Delete
                        </button>
                      </td>
                    </tr>
                    <tr v-if="categories.length === 0">
                      <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No categories found
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <Pagination :links="categories.links" class="mt-6" />
            </div>
          </div>
        </div>
      </div>

      <!-- Categories Modal -->
      <Transition name="modal">
        <div v-if="showModal" class="modal">
          <div class="modal-mask" @click.self="closeModal">
            <div class="modal-container">
              <div class="modal-content">
                <h3 class="modal-header">
                  {{ editMode ? 'Edit Categories' : 'Create Categories' }}
                </h3>

                <form @submit.prevent="handleSubmit" class="modal-body">
                  <!-- Page Name Field -->


                  <!-- Categories Title Field -->
                  <div class="form-group">
                    <label>Name</label>
                    <input
                      v-model="form.name"
                      required
                      class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                    />
                    <FormError :message="form.errors.name" />
                  </div>
                  <div class="form-group mt-4">
                    <label>Brand</label>
                    <select
                      v-model="form.brand_id"
                      required
                      class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                    >
                      <option disabled value="">Select a brand</option>
                      <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                        {{ brand.name }}
                      </option>
                    </select>
                    <FormError :message="form.errors.brand_id" />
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
        <template #title>Delete Categories</template>
        <template #content>
          Are you sure you want to delete this category? This action cannot be undone.
        </template>
      </ConfirmationModal>
    </AuthenticatedLayout>
  </template>

  <script setup>
  import { ref, computed } from 'vue';
  import { useForm, Head, router } from '@inertiajs/vue3';
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import ConfirmationModal from '@/Components/ConfirmationModal.vue';
  import FormError from '@/Components/FormError.vue';
  import Pagination from '@/Components/Pagination.vue';
  import TableHeader from '@/Components/TableHeader.vue';
//   import TagInput from '@/Components/TagInput.vue';
  import debounce from 'lodash/debounce';

  const props = defineProps({
    categories: Object,
    brands: Array,
    filters: Object,
  });
  console.log('props', props.categories)
  const search = ref(props.filters.search);
  const sortField = ref(props.filters.field);
  const sortDirection = ref(props.filters.direction);

  const showModal = ref(false);
  const editMode = ref(false);
  const showDeleteModal = ref(false);
  const categoryIdToDelete = ref(null);

  const form = useForm({
    _method: 'POST',
    id: null,
    name: '',
    brand_id: '',
  });

  const debouncedSearch = debounce(() => {
    router.get(route('categories.index'),
      { search: search.value },
      { preserveState: true, replace: true }
    );
  }, 300);

  const sort = (field) => {
    sortDirection.value = sortField.value === field
      ? (sortDirection.value === 'asc' ? 'desc' : 'asc')
      : 'asc';
    sortField.value = field;

    router.get(route('categories.index'), {
      search: search.value,
      field: sortField.value,
      direction: sortDirection.value
    }, { preserveState: true, preserveScroll: true });
  };

  const openCreateModal = () => {
    editMode.value = false;
    form.reset();
    form._method = 'POST';
    showModal.value = true;
  };

  const openEditModal = (category) => {
    editMode.value = true;
    form._method = 'PUT';
    form.id = category.id;
    form.name = category.name;
    form.brand_id = category.brand_id || '';
    showModal.value = true;
  };

  const closeModal = () => {
    showModal.value = false;
    form.reset();
  };

  const initiateDelete = (id) => {
    categoryIdToDelete.value = id;
    showDeleteModal.value = true;
  };

  const confirmDelete = () => {
    useForm({}).delete(route('categories.destroy', categoryIdToDelete.value), {
      preserveScroll: true,
      onSuccess: () => {
        showDeleteModal.value = false;
      }
    });
  };

  const handleSubmit = () => {
    const url = editMode.value
      ? route('categories.update', form.id)
      : route('categories.store');

    form.post(url, {
      preserveScroll: true,
      onSuccess: () => closeModal()
    });
  };
  </script>

  <style scoped>
  /* Add your custom styles here */
  .tag {
    @apply bg-gray-200 text-gray-700 px-2 py-1 rounded text-sm mr-1 mb-1;
  }

  .modal {
    @apply fixed inset-0 bg-black bg-opacity-50 block p-4 z-[100] overflow-y-auto;
    transition: opacity 0.3s ease;
  }

  .modal-mask {
    @apply flex items-center justify-center;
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
