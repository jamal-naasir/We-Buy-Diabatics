<template>
  <AuthenticatedLayout :toolbarTitle="'Orders'" :toolbarBreadcrumbs="[
      { text: 'Home', url: '/' },
      { text: 'Orders', url: '/admin/orders' }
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
              <input type="text" data-kt-orders-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Orders" />
            </div>
            <!--end::Search-->
          </div>
          <!--end::Card title-->
          <!--begin::Card toolbar-->
          <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <!--begin::Add product-->
            <Link :href="route('orders.create')" class="bg-green-500 hover:bg-green-700 btn btn-success">
              Add Orders</Link>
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
                <th class="text-first min-w-100px">Delivery Method</th>
                <th class="text-first min-w-100px">Total</th>
                <th class="text-first min-w-100px">Items</th>
                <th class="text-first min-w-100px">Shipping Label</th>
                <th class="text-first min-w-100px">Tracking Number</th>
                <th class="text-first min-w-100px">Delivery Status</th>
                <th class="text-first min-w-100px">Payment Status</th>
                <th class="text-first min-w-100px">Paid At</th>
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

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title fs-2 font-bold" id="confirmModalLabel">{{ modalTitle }}</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clearModal"></button>
          </div>
          <div class="modal-body fs-4">
            <p>{{ modalMessage }}</p>
          </div>
          <div class="modal-footer p-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="clearModal">
              Cancel
            </button>
            <button type="button" class="btn btn-primary" @click="performAction">
              Yes
            </button>
          </div>
        </div>
      </div>
    </div>
<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-2 font-bold" id="statusModalLabel">Update Order Status</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clearStatusModal"></button>
        </div>
        <div class="modal-body">
          <label>Select the new status for the order.</label>
          <select class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-200 focus:border-blue-300"
                  v-model="statusModalData.selectedStatus">
            <option :value="statusModalData.selectedStatus" selected disabled>{{ statusModalData.selectedStatus }}</option>
            <option value="paid">Paid</option>
            <option value="cancelled">Cancel Order</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="clearStatusModal">Cancel</button>
          <button type="button" class="btn btn-primary" @click="confirmStatusChange">Update Status</button>
        </div>
      </div>
    </div>
  </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, reactive, nextTick, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import DataTable from 'datatables.net-vue3';

const props = defineProps({ orders: Array });
const dtRef = ref(null);
const toast = useToast();

// For modal data and actions
const modalData = reactive({
  type: '', // "approve", "decline", "delete"
  order: null,
  title: '',
  message: ''
});
const modalTitle = ref('');
const modalMessage = ref('');

// Called when an action icon is clicked
const openConfirmModal = (action, order) => {
  modalData.type = action;
  modalData.order = order;
  if (action === 'approve') {
    modalData.title = 'Approve Order';
    modalData.message = `Are you sure you want to approve order of ${order.customer}?`;
  } else if (action === 'decline') {
    modalData.title = 'Decline Order';
    modalData.message = `Are you sure you want to decline order of ${order.customer}?`;
  } else if (action === 'delete') {
    modalData.title = 'Delete Order';
    modalData.message = `Are you sure you want to delete order of ${order.customer}?`;
  }
  modalTitle.value = modalData.title;
  modalMessage.value = modalData.message;
  // Show modal using Bootstrap's modal plugin
  const modalEl = document.getElementById('confirmModal');
  const bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static' });
  // add these classes in modal d-flex justify-cener items-center
  bsModal.show();
};

const clearModal = () => {
  modalData.type = '';
  modalData.order = null;
  modalTitle.value = '';
  modalMessage.value = '';
};

// Called when modal confirmation button is clicked
const performAction = () => {
  if (!modalData.order) return;
  if (modalData.type === 'approve') {
    updateStatus(modalData.order, 'completed');
  } else if (modalData.type === 'decline') {
    updateStatus(modalData.order, 'cancelled');
  } else if (modalData.type === 'delete') {
    router.delete(route('orders.destroy', modalData.order.id), { preserveScroll: true });
  }
  // Hide modal
  const modalEl = document.getElementById('confirmModal');
  const bsModal = bootstrap.Modal.getInstance(modalEl);
  bsModal.hide();
  clearModal();
};

const updateStatus = (order, status) => {
    router.put(`/admin/orders/${order.id}/status`, { status }, {
        preserveScroll: true,
        onSuccess: (response) => {
            toast.success('Status updated successfully!', { timeout: 3000 });
        },
        onError: (error) => {
            const errMsg = error?.error || 'Failed to update status.';
            toast.error(errMsg, { timeout: 3000 });
        }
    });
};
window.updateStatus = updateStatus;

function trackShipment(orderId) {
  router.post(route('orders.label', orderId), {}, {
    preserveScroll: true,
    onError: (error) => {
      // If error is JSON or contains error string, use it; otherwise show a generic message.
      const errMsg = error?.error || 'Failed to generate shipping label';
      toast.error(errMsg, { timeout: 3000 });
    },
    onSuccess: () => {
      toast.success('Shipping label generated successfully', { timeout: 3000 });
    }
  });
}
window.trackShipment = trackShipment;

function downloadPDF(pdf) {
  const linkSource = `data:application/pdf;base64,${pdf}`;
  const downloadLink = document.createElement("a");
  const fileName = "shipping-label.pdf";
  downloadLink.href = linkSource;
  downloadLink.download = fileName;
  downloadLink.click();
}
window.downloadPDF = downloadPDF;

// Table Columns with icon buttons for actions
const columns = ref([
  {
    data: 'id',
    className: 'text-first pe-0',
    render: (data, type, row) => {
      return `<a href="${route('orders.show', row.id)}" class="text-blue-500 inertia-link">#${row.id}</a>`;
    }
  },
  { data: 'date', className: 'text-first pe-0' },
  { data: 'customer', className: 'text-first pe-0' },
  { data: 'delivery_method', className: 'text-start pe-0' },
  {
    data: 'total',
    className: 'text-first px-5 py-4',
    render: (data) => `$${data}`
  },
  { data: 'items', className: 'text-start pe-0',
    render: (data,row) => {
        let badgeClass = row.payment_status === 'paid' ? 'badge bg-success' : 'badge bg-warning';
        return `<span class="${badgeClass}">${data}</span>`;
    }
  },
  {
    data: 'shipping_label',
    className: 'px-5 py-4',
    render: (data, type, row) => {
        if (row.label_data) {
        let labels;
        try {
            labels = JSON.parse(row.label_data);
        } catch (e) {
            // Fallback: Not valid JSON so treat as a single string label
            labels = { label1: row.label_data };
        }
        // Render buttons for each label in the parsed object
        let html = '';
        if (labels.label1) {
            const safePDF1 = labels.label1.replace(/'/g, "\\'");
            html += `<a href="javascript:void(0)" onclick="downloadPDF('${safePDF1}'); return false;" class="btn btn-sm btn-primary m-1">Download Label 1</a>`;
        }
        if (labels.label2) {
            const safePDF2 = labels.label2.replace(/'/g, "\\'");
            html += `<a href="javascript:void(0)" onclick="downloadPDF('${safePDF2}'); return false;" class="btn btn-sm btn-primary m-1">Download Label 2</a>`;
        }
        return html;
        }
        return '';
    }
    },
  { data: 'tracking_number', className: 'px-5 py-4 text-sm' },
  {
    data: 'delivery_status',
    className: 'px-5 py-4',
    render: (data) => {
    if(data === 'cancelled') {
      return `<span class="badge bg-danger text-white">${data}</span>`;
    } else if(data === 'delivered') {
      return `<span class="badge bg-success text-white">Delivered</span>`;
    } else if(data === 'in_transit') {
      return `<span class="badge bg-info text-white">In Transit</span>`;
    } else if(data === 'label_sent') {
      return `<span class="badge bg-primary text-white">Label Sent</span>`;
    } else if(data === 'pending') {
      return `<span class="badge bg-warning">${data}</span>`;
    } else {
      return `<span class="badge bg-secondary">${data}</span>`;
    }
  }
  },
  {
    data: 'payment_status',
    className: 'px-5 py-4',
    render: (data) => {
        let badgeClass = data === 'paid' ? 'badge bg-success text-white' : 'badge bg-warning';
        return `<span class="${badgeClass}">${data}</span>`;
    }
    },
    {
    data: 'paid_at',
    className: 'px-5 py-4 text-md',
    render: (data) => {
        return data ? new Date(data).toLocaleDateString() : '-';
    }
    },

  {
    data: null,
    className: 'text-end pe-0',
    orderable: false,
    render: ( row) => {
      let html = '';
      // If order is cancelled, only show delete button.
      if (row.delivery_status === 'cancelled' || row.delivery_status === 'completed') {
        html = `
          <div class="flex flex-row space-y-0 text-end">
            <!-- Delete only -->
            <div class="flex flex-col items-center mx-2">
              <small class="text-xs text-gray-500">Actions</small>
              <div class="btn-group">
                <button title="Delete" class="btn btn-light btn-sm" onclick='window.openConfirm("delete", ${JSON.stringify(row)})'>
                  <i class="fas fa-trash text-red-500"></i>
                </button>
              </div>
            </div>
          </div>
        `;
      }
      // For pending orders: show Edit, Delete and Status buttons (no Track).
      else if (row.delivery_status === 'pending') {
        html = `
          <div class="flex flex-row space-y-0 text-end">
            <!-- Actions Group -->
            <div class="flex flex-col items-center mx-2">
              <small class="text-xs text-gray-500">Actions</small>
              <div class="btn-group">
                <button title="Edit Order # ${row.id}" class="btn btn-light btn-sm" onclick="window.router.visit('${route('orders.edit', row.id)}', { preserveScroll: true })">
                  <i class="fas fa-pen text-green-500"></i>
                </button>
                <button title="Delete" class="btn btn-light btn-sm" onclick='window.openConfirm("delete", ${JSON.stringify(row)})'>
                  <i class="fas fa-trash text-red-500"></i>
                </button>
              </div>
            </div>
            <!-- Status Group -->
            <div class="flex flex-col items-center mx-2">
              <small class="text-xs text-gray-500">Status</small>
              <div class="btn-group">
                <button type="button" class="btn btn-light btn-sm" onclick='window.openStatusModal(${JSON.stringify(row)})'>
                  <i class="fas fa-info-circle"></i>
                </button>
              </div>
            </div>
          </div>
        `;
      }
      // For orders that are approved, shipped, or completed, include Track.
      else {
        html = `
          <div class="flex flex-row space-y-0 text-end">
            <!-- Actions Group -->
            <div class="flex flex-col items-center mx-2">
              <small class="text-xs text-gray-500">Actions</small>
              <div class="btn-group">
                <button title="Edit Order # ${row.id}" class="btn btn-light btn-sm" onclick="window.router.visit('${route('orders.edit', row.id)}', { preserveScroll: true })">
                  <i class="fas fa-pen text-green-500"></i>
                </button>
                <button title="Delete" class="btn btn-light btn-sm" onclick='window.openConfirm("delete", ${JSON.stringify(row)})'>
                  <i class="fas fa-trash text-red-500"></i>
                </button>
              </div>
            </div>
            <!-- Status Group -->
            <div class="flex flex-col items-center mx-2">
              <small class="text-xs text-gray-500">Status</small>
              <div class="btn-group">
                <button type="button" class="btn btn-light btn-sm" onclick='window.openStatusModal(${JSON.stringify(row)})'>
                  <i class="fas fa-info-circle"></i>
                </button>
              </div>
            </div>
            <!-- Track Group -->
            <div class="flex flex-col items-center mx-2">
              <div class="btn-group">
                <button title="Label Sent" class="btn btn-light btn-sm" >
                  Label Sent
                </button>
              </div>
            </div>
          </div>
        `;
      }
      return html;
    }
  },
]);

const statusModalData = reactive({
  order: null,
  selectedStatus: ''
});

const openStatusModal = (order) => {
  statusModalData.order = order;
  // Preselect current status if available
  statusModalData.selectedStatus = order.status ? order.status.toLowerCase() : 'pending';
  // Open modal using Bootstrap
  const modalEl = document.getElementById('statusModal');
  const bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static' });
  bsModal.show();
};

const clearStatusModal = () => {
  statusModalData.order = null;
  statusModalData.selectedStatus = '';
};

const confirmStatusChange = () => {
  if (!statusModalData.order) return;
  updateStatus(statusModalData.order, statusModalData.selectedStatus);
  // Hide the modal
  const modalEl = document.getElementById('statusModal');
  const bsModal = bootstrap.Modal.getInstance(modalEl);
  bsModal.hide();
  clearStatusModal();
};


// Make openConfirmModal globally accessible so our inline onclick handlers work
window.openConfirm = openConfirmModal;
window.openStatusModal = openStatusModal;

// DataTable Options – with proper dom setting for pagination and info
const options = ref({
  responsive: true,
  processing: true,
  serverSide: false,
  searching: true,
  scrollX: true,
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
    // No extra dropdown events are needed now
  },
  drawCallback: () => {
    // If any custom JS is needed after draw, add here.
    console.log('DataTable drawn.');
  }
});

onMounted(() => {
  nextTick(() => {
    if (!dtRef.value || !dtRef.value.dt) {
      console.error("DataTable instance is not initialized.");
      return;
    }
    const dtInstance = dtRef.value.dt;
    const searchInput = document.querySelector('[data-kt-orders-filter="search"]');
    if (searchInput && dtInstance) {
      searchInput.addEventListener('keyup', (e) => {
        dtInstance.search(e.target.value).draw();
      });
    }
  });
});
</script>

<style scoped>

.card {
  margin: 20px 0;
}
.table {
  width: 100%;
}
.modal .btn i {
  margin-right: 0.35rem;
}
</style>
