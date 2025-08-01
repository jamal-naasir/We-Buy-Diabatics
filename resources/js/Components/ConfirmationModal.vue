<template>
    <Transition name="modal">
      <div v-if="show" class="modal-mask">
        <div class="modal-container">
          <div class="modal-header">
            <h3 class="modal-title">
              <slot name="title"></slot>
            </h3>
          </div>
  
          <div class="modal-body">
            <slot name="content"></slot>
          </div>
  
          <div class="modal-footer">
            <button @click="$emit('close')" class="btn-cancel">
              Cancel
            </button>
            <button @click="$emit('confirm')" class="btn-confirm">
              Confirm
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </template>
  
  <script setup>
  defineProps({ show: Boolean });
  defineEmits(['close', 'confirm']);
  </script>
  
  <style scoped>
  .modal-mask {
    @apply fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50;
    transition: opacity 0.3s ease;
  }
  
  .modal-container {
    @apply bg-white rounded-lg shadow-xl overflow-hidden min-w-[400px];
  }
  
  .modal-header {
    @apply px-6 py-4 border-b;
  }
  
  .modal-title {
    @apply text-lg font-semibold;
  }
  
  .modal-body {
    @apply px-6 py-4;
  }
  
  .modal-footer {
    @apply px-6 py-4 border-t flex justify-end gap-3;
  }
  
  .btn-cancel {
    @apply bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600;
  }
  
  .btn-confirm {
    @apply bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600;
  }
  
  .modal-enter-from,
  .modal-leave-to {
    opacity: 0;
  }
  
  .modal-enter-active,
  .modal-leave-active {
    transition: opacity 0.3s ease;
  }
  </style>