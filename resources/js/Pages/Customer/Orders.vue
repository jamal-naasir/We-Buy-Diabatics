<template>
    <AuthenticatedLayout  :toolbarTitle="'Customer Orders'"
    :toolbarBreadcrumbs="[
      { text: 'Home', url: '/' },
      { text: 'Orders', url: '/customer/orders' },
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
                        <input type="text" data-kt-customer_orders-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Orders" />
                    </div>
                    <!--end::Search-->
                </div>
                <!--end::Card title-->

            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!--begin::Table-->

                <DataTable
                    ref="dtRef"
                    :data="orders"
                    :columns="columns"
                    :options="options"
                    class="table align-middle table-row-dashed fs-6 gy-5"
                >
                    <thead>
                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                        <th class="text-first min-w-70px">ORDER #</th>
                        <th class="text-first min-w-100px">Date</th>
                        <th class="text-first min-w-100px">Customer</th>
                        <th class="text-first min-w-100px">Total</th>
                        <th class="text-first min-w-100px">Payment Method</th>
                        <th class="text-first min-w-100px">Delivery Method</th>
                        <th class="text-first min-w-100px">Payment Status</th>
                        <th class="text-first min-w-100px">Delivery Status</th>
                        <!-- <th class="text-end min-w-100px">Actions</th> -->
                    </tr>
                    </thead>
                </DataTable>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Products-->
      </div>
      <!-- <div> -->
        <!-- Render the reset password popup if needed -->
        <!-- <ResetPasswordPrompt
            v-if="showResetPrompt"
            :showInitial="true"
            @close="handlePopupClose"
        /> -->
      <!-- </div> -->
    </AuthenticatedLayout>
  </template>

  <script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import CustomDropdown from '@/Components/CustomDropdown.vue';
  import { router , Link} from '@inertiajs/vue3';
  import { onMounted, nextTick, ref  } from 'vue';
  import { useToast } from 'vue-toastification';
  import DataTable from 'datatables.net-vue3';
  import { usePage } from "@inertiajs/vue3";
//   import ResetPasswordPrompt from "@/Components/ResetPasswordPrompt.vue";

  const props = defineProps({
    orders: Array,
  });
  const page = usePage();

//   const showResetPrompt = ref(false);

//   const handlePopupClose = () => {
//     showResetPrompt.value = false;
//     localStorage.setItem('resetPromptShown', false);
//     // localStorage.removeItem('resetPrompt');
//     };
  const dtRef = ref(null);

const columns = ref([
  {
    data: 'id',
    className: 'text-first pe-0',
    render: (data, type, row) => {
      return `<a href="${route('customer.orders.show', row.id)}" class="text-blue-500 text-underline inertia-link">#${row.id}</a>`;
    }
  },
  { data: 'date', className: 'text-first pe-0' },
  { data: 'customer', className: 'text-first pe-0' },
  {
    data: 'total',
    className: 'text-first px-5 py-4',
    render: (data) => `$${data}`
  },

    {
        data: 'payment_details',
        className: 'px-5 py-4',
        render: (data) => {
        return `<span class="text-gray-600">${data}</span>`;
        }
    },
    // delivery method
    {
        data: 'delivery_method',
        className: 'px-5 py-4',
        render: (data) => {
        return `<span class="text-gray-600">${data}</span>`;
        }
    },
  {
    data: 'payment_status',
    className: 'px-5 py-4',
    render: (data) => {
      let cls =  data === 'paid'
        ? 'text-green-800 bg-green-100'
        :  'text-red-800 bg-red-100';
      return `<span class="inline-block px-3 py-1 text-sm font-semibold rounded-full ${cls}">${data}</span>`;
    }
  },
  {
    data: 'delivery_status',
    className: 'px-5 py-4',
    render: (data) => {
      let cls = data === 'approved' || data === 'completed'
        ? 'text-green-800 bg-green-100'
        : data === 'pending'
        ? 'text-yellow-800 bg-yellow-100'
        : 'text-red-800 bg-red-100';
      return `<span class="inline-block px-3 py-1 text-sm font-semibold rounded-full ${cls}">${data}</span>`;
    }
  },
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

    row.querySelectorAll('.inertia-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          router.visit(link.getAttribute('href'), { preserveScroll: true });
        });
      });

  }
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

  onMounted(async () => {
    try {
        console.log('🔄 Initializing DataTables...');
        await nextTick();

        if (!isDataTableInitialized) {
            await loadScript('/assets/plugins/custom/datatables/datatables.bundle.js');
            if ($ && $.fn.dataTable) {
                await loadScript('/assets/js/custom/apps/ecommerce/sales/listing.js');
                console.log('✅ DataTables initialized successfully!');
                isDataTableInitialized = true;
            } else {
                console.error('❌ jQuery or DataTables is not loaded.');
            }
            // if (localStorage.getItem('resetPrompt') === 'true') {
            //     showResetPrompt.value = true;
            // }
        } else {
            console.log('⚠️ DataTables already initialized, skipping...');
        }
    } catch (error) {
        console.error('❌ Error initializing DataTables:', error);
    }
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
  overflow-x: auto !important;
  white-space: nowrap;

}


</style>
