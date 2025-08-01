<template>
    <div v-if="modelValue" class="fixed inset-0 flex items-center justify-center bg-gray-500 bg-opacity-25 overflow-auto z-50">
      <div class="bg-white p-6 rounded shadow-lg w-1/2">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-lg font-bold">{{ title }}</h2>
          <button @click="closeModal" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>
  
        <!-- Modal Content -->
        <slot></slot>
  
        <!-- Modal Footer -->
        <div class="flex justify-end space-x-2 mt-4">
          <button @click="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
          <button @click="handleSubmit" class="bg-green-500 text-white px-4 py-2 rounded">
            {{ submitLabel }}
          </button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { defineProps, defineEmits, nextTick } from "vue";
  
  // Define component props
  const props = defineProps({
    modelValue: Boolean, // Controls modal visibility via v-model
    title: {
      type: String,
      default: "Modal",
    },
    submitLabel: {
      type: String,
      default: "Save",
    },
  });
  
  // Define events
  const emit = defineEmits(["update:modelValue", "submit"]);
  
  // Close modal properly
  const closeModal = async () => {
    await nextTick(); // Ensure DOM updates before closing
    emit("update:modelValue", false);
    };

  // Handle form submission
  const handleSubmit = () => {
    emit("submit");
  };
  </script>
  