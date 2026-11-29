<template>
  <div class="rounded-3xl bg-gradient-to-br from-card-offwhite-light to-card-offwhite-dark p-8">
    <h1>{{ $t('home.greeting') }}</h1>
    <div class="mt-8 flex gap-8">
      <div class="flex-1 rounded-3xl bg-gradient-to-br from-card-orange-light to-card-orange-dark p-8">
        <p class="font-bold">{{ $t('home.employees') }}</p>
        <p class="m-0 text-5xl font-bold leading-normal">{{ activeEmployeeCount }}</p>
      </div>
      <div class="flex-1 rounded-3xl bg-gradient-to-br from-card-pink-light to-card-pink-dark p-8">
        <p class="font-bold">{{ $t('home.items') }}</p>
        <p class="m-0 text-5xl font-bold leading-normal">{{ allItems.length }}</p>
      </div>
      <div class="flex-1 rounded-3xl bg-gradient-to-br from-card-yellow-light to-card-yellow-dark p-8">
        <p class="font-bold">{{ $t('home.assignedItems') }}</p>
        <p class="m-0 text-5xl font-bold leading-normal">{{ assignedItemCount }}</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue';
import { allEmployees, ensureEmployeesLoaded } from '@/stores/employeeStore.ts';
import { allItems, ensureItemsLoaded } from '@/stores/inventoryStore.ts';

// Kennzahlen für die Kacheln, direkt aus den Stores berechnet.
const activeEmployeeCount = computed(() => allEmployees.value.filter((employee) => employee.active).length);
const assignedItemCount = computed(() => allItems.value.filter((item) => item.personId !== null).length);

onMounted(async () => {
  try {
    await Promise.all([ensureEmployeesLoaded(), ensureItemsLoaded()]);
  } catch {
    // Ohne Daten zeigen die Kacheln 0, die Fehlermeldung zeigen die Listen-Views.
  }
});
</script>
