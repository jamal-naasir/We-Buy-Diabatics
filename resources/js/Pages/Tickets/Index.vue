<template>
    <AuthenticatedLayout :toolbarTitle="'Tickets'"
    :toolbarBreadcrumbs="[
      { text: 'Home', url: '/' },
      { text: 'Tickets', url: '/admin/tickets' },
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
                            <input type="text" data-kt-tickets-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Tickets" />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--end::Card title-->
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">

                        <!--begin::Add product-->
                        <Link :href="route('tickets.create')" class="bg-green-500 hover:bg-green-700 btn btn-success">
                            Add Tickets</Link>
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
                        :data="tickets"
                        :columns="columns"
                        :options="options"
                        class="table align-middle table-row-dashed fs-6 gy-5"
                    >
                        <thead>
                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                            <th class="text-first min-w-100px">Date Submitted</th>
                            <th class="text-first min-w-70px">Subject</th>
                            <th class="text-first min-w-100px">Customer Name</th>
                            <th class="text-first min-w-100px">Phone</th>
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
  import { router } from '@inertiajs/vue3';
  import { defineProps,ref,nextTick, onMounted } from 'vue';

    // Define props
    const props = defineProps({
        tickets: Array,
    });
    const showingDeleteModal = ref(false)
    const ticketToDelete = ref(null)

    const showDeleteModal = (ticket) => {
        ticketToDelete.value = ticket
        showingDeleteModal.value = true
    }

    const deleteTicket = () => {
        router.delete(route('tickets.destroy', ticketToDelete.value.id), {
            onSuccess: () => {
                showingDeleteModal.value = false
                ticketToDelete.value = null
            }
        })
    }

    const dtRef = ref(null);

    const columns = ref([
  {
    data: 'created_at',
    className: 'px-5 py-4 border-b border-gray-200 text-sm',
    render: (data, type, row) => {
      return `<p class="text-gray-900 whitespace-nowrap">${new Date(data).toLocaleDateString()}</p>`;
    }
  },
  {
    data: 'name',
    className: 'text-first pe-0',
    render: (data) => data
  },
  {
    // Access the customer name from the nested user object
    data: 'user',
    className: 'px-5 py-4 border-b border-gray-200 text-sm',
    render: (data, type, row) => {
      return `<p class="text-gray-900 whitespace-nowrap">${row.user?.name || ''}</p>`;
    }
  },
  {
    data: 'phone',
    className: 'px-5 py-4 border-b border-gray-200 text-sm',
    render: (data) => `<p class="text-gray-900 whitespace-nowrap">${data}</p>`
  },
  {
    data: null,
    className: 'px-5 py-4 border-b border-gray-200 text-sm space-x-2',
    orderable: false,
    render: (data, type, row) => {
      return `
        <div>
          <a href="${route('tickets.edit', row.id)}" class="inertia-link inline-flex items-center px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-md transition-colors duration-200 ease-in-out">
            <i class="fas fa-edit mr-2"></i> Edit
          </a>
          <button data-kt-action="delete_row" class="inertia-link inline-flex items-center px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-md transition-colors duration-200 ease-in-out">
            <i class="fas fa-trash mr-2"></i> Delete
          </button>
          <a href="${route('tickets.show', row.id)}" class="inertia-link inline-flex items-center px-3 py-2 bg-green-100 hover:bg-green-200 text-green-700 rounded-md transition-colors duration-200 ease-in-out">
            <i class="fas fa-eye mr-2"></i> View
          </a>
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
    row.querySelectorAll('.inertia-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          router.visit(link.getAttribute('href'), { preserveScroll: true });
        });
      });
    // Attach Delete action event
    const deleteBtn = row.querySelector('[data-kt-action="delete_row"]');
    if (deleteBtn) {
      deleteBtn.addEventListener('click', (e) => {
        e.preventDefault();
        router.delete(route('tickets.destroy', data.id), { preserveScroll: true });
      });
    }
  }
});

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

//   onMounted(async () => {
//     try {
//         console.log('🔄 Initializing DataTables...');
//         await nextTick();

//         if (!isDataTableInitialized) {
//             await loadScript('/assets/plugins/custom/datatables/datatables.bundle.js');
//             if ($ && $.fn.dataTable) {
//                 await loadScript('/assets/js/custom/apps/ecommerce/sales/listing.js');
//                 console.log('✅ DataTables initialized successfully!');
//                 isDataTableInitialized = true;
//             } else {
//                 console.error('❌ jQuery or DataTables is not loaded.');
//             }
//         } else {
//             console.log('⚠️ DataTables already initialized, skipping...');
//         }
//     } catch (error) {
//         console.error('❌ Error initializing DataTables:', error);
//     }
// });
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
