<template>
    <div class="card-body pt-0">
      <DataTable
        :data="products"
        :columns="columns"
        :options="options"
        class="table align-middle table-row-dashed fs-6 gy-5"
      >
        <thead>
          <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
            <th class="text-first min-w-70px">Name</th>
            <th class="text-first min-w-100px">Image</th>
            <th class="text-first min-w-100px">Brand</th>
            <th class="text-first min-w-100px">Status</th>
            <th class="text-end min-w-100px">Actions</th>
          </tr>
        </thead>
      </DataTable>
    </div>
  </template>

  <script setup>
  import { ref, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3';

  const props = defineProps({
    products: Array
  });
  const dtRef = ref(null);

  const columns = ref([
    {
      data: 'name',
      className: 'text-first pe-0'
    },
    {
      data: 'image',
      className: 'text-center',
      render: (data, type, row) => `
        <img src="${row.image ? '/storage/' + row.image : '/images/placeholder-image.png'}"
             class="img-thumbnail"
             style="max-width: 100px;">
      `
    },
    {
      data: 'brand.name',
      className: 'text-first',
      render: data => data || '-'
    },
    {
      data: 'status',
      className: 'text-first',
      render: (data, type, row) => `
        <button class="status-btn px-4 py-2 rounded-full text-sm font-semibold
                 ${row.status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}"
                data-id="${row.id}">
          ${row.status ? 'Active' : 'Inactive'}
        </button>
      `
    },
    {
      data: null,
      className: 'text-end pe-0',
      orderable: false,
      render: (data, type, row) => `
        <div class="d-flex gap-2 justify-content-end">
          <a href="${route('products.edit', row.id)}" class="btn btn-sm btn-light inertia-link" data-id="${row.id}" data-action="edit">Edit</a>
          <a href="${route('products.variants.index', row.id)}" class="btn btn-sm btn-light inertia-link" data-id="${row.id}" data-action="variants">Variants</a>
          <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
        </div>
      `
    }
  ]);

  const options = ref({
    responsive: true,
    info:false,
    order: [],
    createdRow: (row, data) => {
      // Attach click handler for status button to trigger toggleStatus
      row.querySelector('.status-btn')?.addEventListener('click', () => {
        toggleStatus(data.id);
      });
      // Attach click handler for inertia links on edit & variants that use router.visit
      row.querySelectorAll('.inertia-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          router.visit(link.getAttribute('href'), { preserveScroll: true });
        });
      });
      // (Optional) Attach click handler for delete button if needed.
      row.querySelector('.delete-btn')?.addEventListener('click', () => {
        // Implement deletion logic here (for example, a confirmation and router.delete call)
        router.delete(route('products.destroy', data.id), {
          preserveScroll: true,
          preserveState: false
        });
      });
    }
  });

  const toggleStatus = (productId) => {
    // Force a full update (do not preserve state) so that the products prop refreshes
    router.patch(route('products.toggle-status', productId), {}, {
      preserveScroll: true,
      preserveState: false,
      onSuccess: (page) => {
        // Optionally, you can show a toast alert or update local state here.
        console.log(`Status toggled for product ${productId}`);
      }
    });
  };

  onMounted(() => {
  const searchInput = document.querySelector('[data-kt-products-filter="search"]');
  if (searchInput && dtRef.value) {
    searchInput.addEventListener('keyup', (e) => {
      // Access the underlying DataTable API and perform search
      dtRef.value.api().search(e.target.value).draw();
    });
  }
});
  </script>

  <style>

  /* Custom styling to match Metronic */
  .table.align-middle td {
    vertical-align: middle;
  }

  .status-btn {
    transition: all 0.3s ease;
    border: none;
  }

  .status-btn:hover {
    filter: brightness(95%);
  }
  </style>
