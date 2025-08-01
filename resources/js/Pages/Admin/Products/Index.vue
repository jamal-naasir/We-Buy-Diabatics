<template>
    <Head title="Products" />

    <AuthenticatedLayout  :toolbarTitle="'Products'"
    :toolbarBreadcrumbs="[
      { text: 'Home', url: '/' },
      { text: 'Products', url: '/admin/products' },
    ]">
        <div class="py-6">

            <!--begin::Products-->
        <div class="card card-flush">
            <!--begin::Card header-->
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <!--begin::Card title-->
                <div class="card-title">
                    <!--begin::Search-->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-products-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Products" />
                    </div>
                    <!--end::Search-->
                </div>
                <!--end::Card title-->
                <!--begin::Card toolbar-->
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">

                    <!--begin::Add product-->
                    <Link :href="route('products.create')" class="bg-green-500 hover:bg-green-700 btn btn-success">
                        Add Products</Link>
                    <!--end::Add product-->
                </div>
                <!--end::Card toolbar-->
            </div>
            <!--end::Card header-->

            <div class="card-body pt-0">
                <DataTable
                    ref="dtRef"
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
                      <th class="text-first min-w-100px">Category</th>
                      <th class="text-first min-w-100px">Status</th>
                      <th class="text-end min-w-100px">Actions</th>
                    </tr>
                  </thead>
                </DataTable>
              </div>

            <!--end::Card body-->
        </div>
        <!--end::Products-->
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CustomDropdown from '@/Components/CustomDropdown.vue';
import { onMounted, ref, nextTick } from 'vue';
import ProductDataTable from '@/Components/ProductDataTable.vue';
import { useToast } from 'vue-toastification';

import { router, Head } from '@inertiajs/vue3';

const props = defineProps({
    products: Array,
});


  const toast = useToast();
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
      data: 'category.name',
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
          <a href="${route('products.edit', row.id)}" class="btn btn-sm btn-success inertia-link" data-id="${row.id}" data-action="edit"><i class="fas fa-edit mr-2"></i> Edit</a>
          <a href="${route('products.variants.index', row.id)}" class="btn btn-sm bg-yellow-500 text-dark btn-warning inertia-link" data-id="${row.id}" data-action="variants">Variants</a>
          <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}"><i class="fas fa-trash mr-2"></i> Delete</button>
        </div>
      `
    }
  ]);

  const options = ref({
    responsive: true,
  processing: true,
  serverSide: false,
  searching: true,
  paging: true,
  dom: `<"row" <"col-sm-12 col-md-6"><"col-sm-12 col-md-6">>t<"row" <"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>`,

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
// The toggleStatus function may be handled via an Inertia patch call.
// You may also bind events within the DataTable render functions if you need to call toggleStatus.
const toggleStatus = (productId) => {
    router.patch(route('products.toggle-status', productId), {}, {
        preserveScroll: true,
        preserveState: true,
        only: ['products'], // So that only products prop updates.
        onSuccess: () => {
            toast.success('Status updated successfully');
        }
    });
};


  // Handler for the `metronicLoaded` event
  onMounted(() => {
  nextTick(() => {

    const dtInstance = dtRef.value.dt; // ✅ Correct API access
    const searchInput = document.querySelector('[data-kt-products-filter="search"]');

    if (searchInput && dtInstance) {
      searchInput.addEventListener('keyup', (e) => {
        console.log('🔎 Searching for:', e.target.value);
        dtInstance.search(e.target.value).draw();
      });
    }
  });
});

</script>
<style scoped>
@import '/public/assets/plugins/custom/datatables/datatables.bundle.css';

/* Scoped CSS for page-specific styling */
.card {
  margin: 20px 0;
}
.table {
  width: 100%;
}
</style>
