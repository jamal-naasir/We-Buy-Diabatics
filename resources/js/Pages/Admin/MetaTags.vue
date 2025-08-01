<template>
    <Head title="Manage Meta" />
    <AuthenticatedLayout
      :toolbarTitle="'Manage Meta'"
      :toolbarBreadcrumbs="[
        { text: 'Home', url: '/' },
        { text: 'SEO Management' },
        { text: 'Meta Tags' },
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
                  placeholder="Search pages..."
                  class="search-input form-control form-control-solid w-250px ps-12 border-1"
                  @input="debouncedSearch"
                />
                <button @click="openCreateModal" class="btn-primary">
                  Add New Meta
                </button>
              </div>

              <!-- Meta Data Table -->
              <div class="overflow-x-auto">
                <table class="w-full table-auto">
                  <thead class="bg-gray-50">
                    <tr>
                      <TableHeader sortable @click="sort('page_name')" :current-sort="sortField" field="page_name">
                        Page Name
                      </TableHeader>
                      <TableHeader>Meta Title</TableHeader>
                      <TableHeader>Meta Description</TableHeader>
                      <TableHeader>Tags</TableHeader>
                      <TableHeader class="text-right">Actions</TableHeader>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="meta in metadata.data" :key="meta.id" class="border-t hover:bg-gray-50">
                      <td class="px-4 py-3">{{ meta.page_name }}</td>
                      <td class="px-4 py-3">{{ meta.meta_title }}</td>
                      <td class="px-4 py-3">{{ meta.meta_description }}</td>
                      <td class="px-4 py-3">{{ meta.meta_tags }}</td>
                      <td class="px-4 py-3 text-right space-x-2">
                        <button @click="openEditModal(meta)" class="btn-edit">
                          Edit
                        </button>
                        <button @click="initiateDelete(meta.id)" class="btn-danger">
                          Delete
                        </button>
                      </td>
                    </tr>
                    <tr v-if="metadata.data.length === 0">
                      <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        No metadata found
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <Pagination :links="metadata.links" class="mt-6" />
            </div>
          </div>
        </div>
      </div>

      <!-- Meta Modal -->
      <Transition name="modal">
        <div v-if="showModal" class="modal">
          <div class="modal-mask" @click.self="closeModal">
            <div class="modal-container">
              <div class="modal-content">
                <h3 class="modal-header">
                  {{ editMode ? 'Edit Meta' : 'Create Meta' }}
                </h3>

                <form @submit.prevent="handleSubmit" class="modal-body">
                  <!-- Page Name Field -->
                  <div class="form-group">
                    <label>Page Route</label>
                    <input
                      v-model="form.page_name"
                      required
                      class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                      :disabled="editMode"
                    />
                    <FormError :message="form.errors.page_name" />
                  </div>

                  <!-- Meta Title Field -->
                  <div class="form-group">
                    <label>Meta Title</label>
                    <input
                      v-model="form.meta_title"
                      required
                      class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                    />
                    <FormError :message="form.errors.meta_title" />
                  </div>

                  <!-- Meta Description Field -->
                  <div class="form-group">
                    <label>Meta Description</label>
                    <textarea
                      v-model="form.meta_description"
                      class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500"
                      rows="3"
                    ></textarea>
                    <FormError :message="form.errors.meta_description" />
                  </div>

                  <!-- Meta Tags Field -->
                  <div class="form-group">
                    <label>Meta Tags</label>
                    <!-- <TagInput v-model="form.meta_tags" /> -->
                     <input type="text" v-model="form.meta_tags" class="form-input w-full p-2 border-gray-300 rounded focus:ring-2 focus:ring-gray-500 focus:border-gray-500" />
                    <FormError :message="form.errors.meta_tags" />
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
        <template #title>Delete Meta</template>
        <template #content>
          Are you sure you want to delete this meta data? This action cannot be undone.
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
    metadata: Object,
    filters: Object,
    availableRoutes: Array,
  });

  const search = ref(props.filters.search);
  const sortField = ref(props.filters.field);
  const sortDirection = ref(props.filters.direction);

  const showModal = ref(false);
  const editMode = ref(false);
  const showDeleteModal = ref(false);
  const metaIdToDelete = ref(null);

  const form = useForm({
    _method: 'POST',
    id: null,
    page_name: '',
    meta_title: '',
    meta_description: '',
    meta_tags: '',
  });

  const debouncedSearch = debounce(() => {
    router.get(route('metadata.index'),
      { search: search.value },
      { preserveState: true, replace: true }
    );
  }, 300);

  const sort = (field) => {
    sortDirection.value = sortField.value === field
      ? (sortDirection.value === 'asc' ? 'desc' : 'asc')
      : 'asc';
    sortField.value = field;

    router.get(route('metadata.index'), {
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

  const openEditModal = (meta) => {
    editMode.value = true;
    form._method = 'PUT';
    form.id = meta.id;
    form.page_name = meta.page_name;
    form.meta_title = meta.meta_title;
    form.meta_description = meta.meta_description;
    form.meta_tags = meta.meta_tags || '';
    showModal.value = true;
  };

  const closeModal = () => {
    showModal.value = false;
    form.reset();
  };

  const initiateDelete = (id) => {
    metaIdToDelete.value = id;
    showDeleteModal.value = true;
  };

  const confirmDelete = () => {
    useForm({}).delete(route('metadata.destroy', metaIdToDelete.value), {
      preserveScroll: true,
      onSuccess: () => {
        showDeleteModal.value = false;
      }
    });
  };

  const handleSubmit = () => {
    const url = editMode.value
      ? route('metadata.update', form.id)
      : route('metadata.store');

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
