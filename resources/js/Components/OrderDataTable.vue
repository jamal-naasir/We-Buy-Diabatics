<template>
    
  <DataTable
    ref="dtRef"
    :data="orders"
    :columns="columns"
    :options="options"
    class="table align-middle table-row-dashed fs-6 gy-5"
  >
    <thead>
      <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
        <th class="text-first min-w-70px">ID</th>
        <th class="text-first min-w-100px">Date</th>
        <th class="text-first min-w-100px">Customer</th>
        <th class="text-first min-w-100px">Total</th>
        <th class="text-first min-w-100px">Payment Status</th>
        <th class="text-first min-w-100px">Fulfillment Status</th>
        <th class="text-first min-w-100px">Items</th>
        <th class="text-first min-w-100px">Delivery Status</th>
        <th class="text-first min-w-100px">Delivery Method</th>
        <th class="text-end min-w-100px">Actions</th>
      </tr>
    </thead>
  </DataTable>
</template>

<script setup>
import { ref } from 'vue';
import DataTable from 'datatables.net-vue3';
import { router, Link } from '@inertiajs/vue3';

const props = defineProps({
  orders: Array,
});

const dtRef = ref(null);

const columns = ref([
  {
    data: 'id',
    className: 'text-first pe-0',
    render: (data, type, row) => {
      return `<a href="${route('orders.show', row.id)}" class="text-blue-500 text-underline inertia-link">#${row.id}</a>`;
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
    data: 'payment_status',
    className: 'px-5 py-4',
    render: (data) => {
      let cls = data === 'Paid'
        ? 'text-green-800 bg-green-100'
        : data === 'Pending'
        ? 'text-yellow-800 bg-yellow-100'
        : 'text-red-800 bg-red-100';
      return `<span class="inline-block px-3 py-1 text-sm font-semibold rounded-full ${cls}">${data ? data : ''}</span>`;
    }
  },
  {
    data: 'fulfillment_status',
    className: 'px-5 py-4',
    render: (data) => {
      let cls = data === 'Fulfilled'
        ? 'text-green-800 bg-green-100'
        : data === 'In Progress'
        ? 'text-yellow-800 bg-yellow-100'
        : 'text-red-800 bg-red-100';
      return `<span class="inline-block px-3 py-1 text-sm font-semibold rounded-full ${cls}">${data ? data : ''}</span>`;
    }
  },
  { data: 'items', className: 'text-first pe-0', render: data => data || 0 },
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
  { data: 'delivery_method', className: 'text-first pe-0' },
  {
    data: null,
    className: 'text-end pe-0',
    orderable: false,
    render: (data, type, row) => {
      // Simple Bootstrap dropdown
      return `
        <div class="dropdown">
          <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Actions
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="${route('orders.edit', row.id)}">Edit</a></li>
            <li><a class="dropdown-item delete-order" href="#" data-id="${row.id}">Delete</a></li>
            <li><a class="dropdown-item" href="#" data-action="approve" data-id="${row.id}">Approve</a></li>
            <li><a class="dropdown-item" href="#" data-action="decline" data-id="${row.id}">Decline</a></li>
            <li><a class="dropdown-item" href="#" data-action="label" data-id="${row.id}">Label</a></li>
            <li><a class="dropdown-item" href="#" data-action="track" data-id="${row.id}">Track</a></li>
          </ul>
        </div>
      `;
    }
  }
]);

const options = ref({
  responsive: true,
  order: [],
  searching: false, // Disable built-in search
  createdRow: (row, data) => {
    // Delete action
    const dropdownToggleEl = row.querySelector('.dropdown-toggle');
    if (dropdownToggleEl) {
      // Use bootstrap's Dropdown via the global bootstrap object
      new window.bootstrap.Dropdown(dropdownToggleEl);
    }
    row.querySelectorAll('.delete-order').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        router.delete(route('orders.destroy', data.id), { preserveScroll: true });
      });
    });
    row.querySelectorAll('.inertia-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          router.visit(link.getAttribute('href'), { preserveScroll: true });
        });
      });
    // Approve action
    row.querySelectorAll('[data-action="approve"]').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        updateStatus(data, 'completed');
      });
    });
    // Decline action
    row.querySelectorAll('[data-action="decline"]').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        updateStatus(data, 'cancelled');
      });
    });
    // Label action
    row.querySelectorAll('[data-action="label"]').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        generateShippingLabel(data.id);
      });
    });
    // Track action
    row.querySelectorAll('[data-action="track"]').forEach(el => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        trackShipment(data.id);
      });
    });
  }
});

// Action functions
const updateStatus = (order, status) => {
  router.put(route('admin.orders.updateStatus', order.id), { status }, {
    preserveScroll: true,
    preserveState: false,
    onSuccess: () => {
      console.log('Order status updated successfully.');
    },
  });
};

const generateShippingLabel = (orderId) => {
  router.post(route('admin.orders.generateShippingLabel', orderId), {}, {
    preserveState: false,
    onSuccess: (response) => {
      alert('Shipping label generated successfully!');
    },
    onError: () => {
      alert('Failed to generate shipping label.');
    },
  });
};

const trackShipment = (orderId) => {
  router.get(route('admin.orders.trackShipment', orderId), {}, {
    preserveState: false,
    onSuccess: (response) => {
      console.log('Shipment tracking info:', response.data);
    },
    onError: () => {
      alert('Failed to track shipment.');
    },
  });
};

defineExpose({ dtRef });

</script>

<style scoped>
@import 'datatables.net-dt';

.table {
  width: 100%;
}
</style>
