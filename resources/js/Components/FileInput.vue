<template>
    <div class="file-input-group">
      <label v-if="label" class="file-input-label">
        {{ label }}
      </label>
      
      <div class="relative">
        <input
          type="file"
          @change="handleFileSelect"
          :accept="accept"
          :required="required"
          class="file-input"
        />
        
        <div v-if="previewUrl" class="preview-container mt-2">
          <img :src="previewUrl" alt="Preview" class="preview-image" />
        </div>
        
        <span v-if="error" class="file-input-error">
          {{ error }}
        </span>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, watch } from 'vue';
  
  const props = defineProps({
    initialImage: [String, File],
    label: String,
    error: String,
    accept: {
      type: String,
      default: 'image/*'
    },
    required: Boolean
  });
  
  const emit = defineEmits(['file-selected']);
  const previewUrl = ref('');
  
  const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        previewUrl.value = e.target.result;
        emit('file-selected', file);
      };
      reader.readAsDataURL(file);
    }
  };
  
  watch(() => props.initialImage, (newVal) => {
    if (typeof newVal === 'string') {
      previewUrl.value = newVal.startsWith('data:') ? newVal : `/storage/${newVal}`;
    }
  }, { immediate: true });
  </script>
  
  <style scoped>
  .file-input-group {
    @apply mb-4;
  }
  
  .file-input-label {
    @apply block text-sm font-medium text-gray-700 mb-1;
  }
  
  .file-input {
    @apply block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100;
  }
  
  .preview-image {
    @apply max-w-[200px] h-auto rounded border;
  }
  
  .file-input-error {
    @apply text-sm text-red-600 mt-1 block;
  }
  </style>