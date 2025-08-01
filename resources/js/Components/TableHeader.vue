<template>
    <th 
      @click="sortable ? $emit('click') : null"
      :class="[
        'px-4 py-3 text-left cursor-pointer',
        sortable && 'hover:bg-gray-100',
        currentSort === field && 'text-blue-600'
      ]"
    >
      <slot />
      <span v-if="sortable" class="ml-1">
        <template v-if="currentSort === field">
          {{ currentDirection === 'asc' ? '↑' : '↓' }}
        </template>
        <span v-else>↕</span>
      </span>
    </th>
  </template>
  
  <script setup>
  defineProps({
    sortable: Boolean,
    currentSort: String,
    field: String,
    currentDirection: String
  });
  
  defineEmits(['click']);
  </script>