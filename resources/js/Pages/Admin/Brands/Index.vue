<template>
    <AuthenticatedLayout
        :toolbarTitle="'Brands'"
        :toolbarBreadcrumbs="[
          { text: 'Home', url: '/' },
          { text: 'Brands', url: '/admin/brands' },
        ]"
    >
      <div class="card card-flush">
        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <input type="text" data-kt-brands-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Brands" />
                </div>
            </div>
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <Link :href="route('brands.create')" class="bg-green-500 hover:bg-green-700 btn btn-success">
                    Add Brands
                </Link>
            </div>
        </div>

        <div class="card-body pt-0">
            <DataTable
                ref="dtRef"
                :data="brands"
                :columns="columns"
                :options="options"
                class="table align-middle table-row-dashed fs-6 gy-5"
            />
        </div>
    </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DataTable from 'datatables.net-vue3';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  brands: Array,
});

const dtRef = ref(null);

const columns = ref([
  { data: 'name', className: 'text-first pe-0' },
  {
    data: 'image',
    className: 'text-center',
    render: (data, type, row) => {
      return `<img src="${row.image ? '/storage/' + row.image : '/images/placeholder-image.png'}"
                   alt="Brand Image"
                   class="img-thumbnail"
                   style="max-width: 100px;">`;
    }
  },
  {
    data: null,
    className: 'text-end pe-0',
    orderable: false,
    render: (data, type, row) => {
      return `
        <div>
          <a href="${route('brands.edit', row.id)}" class="btn btn-sm btn-success inertia-link"> <i class="fas fa-edit mr-2"></i> Edit</a>
          <button class="btn btn-sm btn-danger delete-brand  inertia-link" data-id="${row.id}"><i class="fas fa-trash mr-2"></i> Delete</button>
        </div>
      `;
    }
  }
]);

const options = ref({
  responsive: true,
  processing: true, // ✅ Improves performance
  serverSide: false, // ✅ Disable server-side processing (needed for client-side search)
  searching: true,   // ✅ Enable searching
  paging: true,      // ✅ Enable pagination
  dom: `<"row" <"col-sm-12 col-md-6"><"col-sm-12 col-md-6">>t<"row" <"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>`,
  createdRow: (row, data) => {
      // Attach click handler for status button to trigger toggleStatus

      // Attach click handler for inertia links on edit & variants that use router.visit
      row.querySelectorAll('.inertia-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          router.visit(link.getAttribute('href'), { preserveScroll: true });
        });
      });
      // (Optional) Attach click handler for delete button if needed.
      row.querySelector('.delete-brand')?.addEventListener('click', () => {
        // Implement deletion logic here (for example, a confirmation and router.delete call)
        router.delete(route('brands.destroy', data.id), {
          preserveScroll: true,
          preserveState: false
        });
      });
    }
});

// 🔎 Search Filtering
onMounted(() => {
  nextTick(() => {
    // Check if dtRef is ready
    if (!dtRef.value || !dtRef.value.dt) {
      console.error("❌ DataTable instance is not initialized.");
      return;
    }

    const dtInstance = dtRef.value.dt; // ✅ Correct API access
    const searchInput = document.querySelector('[data-kt-brands-filter="search"]');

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
</style>
