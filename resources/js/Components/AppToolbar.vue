<template>
    <div id="kt_app_toolbar" class="app-toolbar py-3 pt-10 py-lg-6">
      <!-- Toolbar container -->
      <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
        <!-- Page title -->
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
          <!-- Title -->
          <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
            {{ title }}
          </h1>
          <!-- Breadcrumb -->
          <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
            <li
              v-for="(item, index) in breadcrumbs"
              :key="index"
              class="breadcrumb-item"
              :class="{ 'text-muted': index !== breadcrumbs.length - 1 }"
            >
              <template v-if="index !== breadcrumbs.length - 1">
                <Link :href="item.url" class="text-muted text-hover-primary">{{ item.text }}</Link>
                <li class="breadcrumb-item">
                    <span class="bullet bg-gray-400 w-5px h-2px"></span>
                </li>
              </template>
              <template v-else>
                {{ item.text }}
              </template>
            </li>
          </ul>
        </div>
        <!-- Actions -->
        <div class="d-flex align-items-center gap-2 gap-lg-3">
          <Link
            v-for="(button, index) in buttons"
            :key="index"
            :href="button.url"
            class="btn btn-sm fw-bold"
            :class="button.class"
          >
            {{ button.text }}
          </Link>
        </div>
      </div>
    </div>
  </template>

  <script>

export default {
    name: 'AppToolbar',
    
    props: {
        title: {
            type: String,
            required: true,
        },
        breadcrumbs: {
            type: Array,
            required: true,
        },
        buttons: {
            type: Array,
            required: true,
        },
    },
};
  </script>

  <style scoped>
  /* Add any custom styles here */
  </style>
