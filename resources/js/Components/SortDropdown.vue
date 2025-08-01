<template>
  <div class="relative inline-block text-left">
    <button
      @click="toggleDropdown"
      type="button"
      class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500"
      aria-haspopup="true"
    >
      {{ sortOrderLabel }}
      <svg
        class="-mr-1 ml-2 h-5 w-5"
        xmlns="http://www.w3.org/2000/svg"
        fill="none" viewBox="0 0 24 24"
        stroke="currentColor"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
    </button>
    <div
      v-if="open"
      class="absolute right-0 mt-2 w-40 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10"
    >
      <div class="py-1">
        <span
          @click="select('asc')"
          class="block px-4 py-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-100"
        >
          Ascending
        </span>
        <span
          @click="select('desc')"
          class="block px-4 py-2 text-sm text-gray-700 cursor-pointer hover:bg-gray-100"
        >
          Descending
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: 'asc'
  }
});
const emit = defineEmits(['update:modelValue']);

const open = ref(false);

const toggleDropdown = () => {
  open.value = !open.value;
};

const select = (value) => {
  emit('update:modelValue', value);
  open.value = false;
};

const sortOrderLabel = computed(() => {
  return props.modelValue === 'asc' ? 'Ascending' : 'Descending';
});
</script>
