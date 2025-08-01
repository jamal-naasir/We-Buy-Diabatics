<template>
    <nav v-if="links.length > 3" class="pagination">
      <div class="flex flex-wrap -mb-1">
        <template v-for="link in links" :key="link.label">
          <div v-if="link.url === null"  
               class="mr-1 mb-1 px-4 py-3 text-sm border rounded text-gray-400"
               v-html="link.label" />
          <Link v-else
                class="mr-1 mb-1 px-4 py-3 text-sm border rounded hover:bg-white focus:border-blue-500 focus:text-blue-500"
                :class="{ 'bg-white text-blue-600 border-blue-500': link.active }"
                :href="link.url"
                v-html="link.label" />
        </template>
      </div>
    </nav>
</template>

  
  <script setup>
  import { Link } from '@inertiajs/vue3';
  
  defineProps({
    links: Array
  });
  </script>