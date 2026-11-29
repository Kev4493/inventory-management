<template>
  <div class="flex">
    <AppSidebar></AppSidebar>
    <Toast position="top-right" />
    <main class="ml-52 w-full p-16">
      <RouterView />
    </main>
  </div>
</template>

<script setup lang="ts">
import { RouterView } from 'vue-router';
import Toast from 'primevue/toast';
import AppSidebar from '@/components/AppSidebar.vue';
</script>
