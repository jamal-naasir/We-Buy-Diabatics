<template>
    <Head title="Users" />
    <AuthenticatedLayout  :toolbarTitle="'Customers'"
    :toolbarBreadcrumbs="[
      { text: 'Home', url: '/' },
      { text: 'Customers', url: '/admin/customers' },
    ]">
        <!-- <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
            Users
            </h2>
        </template> -->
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
                <input type="text" data-kt-customers-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Customers" />
            </div>
            <!--end::Search-->
        </div>
        <!--end::Card title-->
        <!--begin::Card toolbar-->
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">

            <!--begin::Add product-->
            <Link :href="route('customers.create')" class="bg-green-500 hover:bg-green-700 btn btn-success">
                Add Customers</Link>
            <!--end::Add product-->
        </div>
        <!--end::Card toolbar-->
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Table-->

        <DataTable
        ref="dtRef"
        :data="users"
        :columns="columns"
        :options="options"
        class="table align-middle table-row-dashed fs-6 gy-5"
      >
        <thead>
          <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
            <th class="text-first min-w-70px">Name</th>
            <th class="text-first min-w-100px">Email</th>
            <th class="text-end min-w-100px">Actions</th>
          </tr>
        </thead>
      </DataTable>
        <!--end::Table-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Products-->
        </div>

    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { Link,Head,router } from '@inertiajs/vue3';
    import CustomDropdown from '@/Components/CustomDropdown.vue';
    import {ref, onMounted, nextTick } from 'vue';
    import DataTable from 'datatables.net-vue3';

const props = defineProps({
    users: Array,
});

const dtRef = ref(null);

const columns = ref([

  {
    data: 'name',
    className: 'text-first pe-0',
    render: (data, type, row) => {
    //   return row.name;
      return `<a href="${route('customers.show', row.id)}" class="text-blue-500 inertia-link">${row.name}</a>`;

    },
  },
  {
    data: 'email',
    className: 'text-first pe-0',
    render: (data, type, row) => {
      return row.email;
    },
  },
  {
    data: null,
    className: 'text-end pe-0',
    orderable: false,
    render: (data, type, row) => {
      // Render HTML buttons for Edit and Delete actions.
      return `
        <div>
          <a href="${route('customers.edit', row.id)}" class="btn btn-sm btn-success inertia-link"><i class="fas fa-edit mr-2"></i> Edit</a>
          <button class="btn btn-sm btn-danger delete-customer inertia-link" data-id="${row.id}"><i class="fas fa-trash mr-2"></i> Delete</button>
        </div>
      `;
    },
  },
]);

const options = ref({
    responsive: true,
  processing: true,
  serverSide: false,
  searching: true,
  paging: true,
  dom: `<"row" <"col-sm-12 col-md-6"><"col-sm-12 col-md-6">>t<"row" <"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>`,
  // Additional options as needed
  createdRow: (row, data) => {
    // Attach delete action handler
    row.querySelectorAll('.delete-customer').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        router.delete(route('customers.destroy', data.id), { preserveScroll: true });
      });
    });
    // If you need to wire up Inertia links for the Edit action, do it here as well.
    row.querySelectorAll('.inertia-link').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        router.visit(link.getAttribute('href'), { preserveScroll: true });
      });
    });
  },
});


const deleteUser = (id) => {
    if (confirm('Are you sure you want to delete this user?')) {
        router.delete(route('customers.destroy', id));
    }
};

  // Function to dynamically load JS files
  function loadScript(src) {
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.body.appendChild(script);
    });
}

  // Handler for the `metronicLoaded` event
  let isDataTableInitialized = false; // ✅ Prevent multiple initializations

  onMounted(() => {
  nextTick(() => {
    // Check if dtRef is ready
    if (!dtRef.value || !dtRef.value.dt) {
      console.error("❌ DataTable instance is not initialized.");
      return;
    }

    const dtInstance = dtRef.value.dt; // ✅ Correct API access
    const searchInput = document.querySelector('[data-kt-customers-filter="search"]');

    if (searchInput && dtInstance) {
      searchInput.addEventListener('keyup', (e) => {
        console.log('🔎 Searching for:', e.target.value);
        dtInstance.search(e.target.value).draw();
      });
    }
  });
});


</script>
<!-- <style scoped>
@import '/public/assets/plugins/custom/datatables/datatables.bundle.css';

/* Scoped CSS for page-specific styling */
.card {
  margin: 20px 0;
}
.table {
  width: 100%;
}
</style> -->
