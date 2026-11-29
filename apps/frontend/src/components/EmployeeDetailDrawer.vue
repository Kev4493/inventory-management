<template>
  <Drawer
    :visible="open"
    position="right"
    style="width: min(480px, 100vw)"
    @update:visible="handleVisibleChange"
  >
    <div v-if="employee">
      <h1>{{ employee.firstName }} {{ employee.lastName }}</h1>

      <div class="flex flex-col items-center gap-4">
        <Image
          v-if="employee.photoUrl"
          :src="employee.photoUrl"
          :alt="$t('employeeDetail.photoAlt', { name: `${employee.firstName} ${employee.lastName}` })"
          class="block w-full aspect-square overflow-hidden rounded-xl"
          imageClass="w-full h-full object-cover"
          :imageStyle="{ objectPosition: `50% ${employee.photoPositionY}%` }"
          preview
        />
        <!-- Ohne Foto: gleiche quadratische Fläche wie ein Foto, mit großen Initialen -->
        <div
          v-else
          class="w-full aspect-square"
        >
          <Avatar
            :label="initials"
            :dt="placeholderTokens"
            :aria-label="$t('employeeDetail.photoPlaceholder', { name: `${employee.firstName} ${employee.lastName}` })"
          />
        </div>

        <div class="mb-6 flex flex-wrap justify-center gap-2">
          <span class="flex items-center justify-center rounded-full bg-gray-200 px-3.5 py-2 text-sm font-semibold text-dark-brown">{{
            $t(`employeeForm.department.${employee.department}`)
          }}</span>
          <span class="flex items-center justify-center rounded-full bg-gray-200 px-3.5 py-2 text-sm font-semibold text-dark-brown">{{
            $t(`employeeForm.employmentType.${employee.typeOfEmployment}`)
          }}</span>
        </div>
      </div>

      <!-- ===== Assigned items ===== -->
      <Card class="border border-content-border">
        <template #title>{{ $t('employeeDetail.section.assignedItems') }}</template>
        <template #content>
          <div
            v-if="assignedItems.length > 0"
            class="grid gap-3.5"
          >
            <div
              v-for="item in assignedItems"
              :key="item.id"
              class="flex items-start justify-between gap-4"
            >
              <span class="text-sm">{{ item.category }}</span>
              <span class="text-right text-sm">{{ item.name }}</span>
            </div>
          </div>

          <p
            v-else
            class="m-0 leading-relaxed"
          >
            {{ $t('employeeDetail.noItems') }}
          </p>
        </template>
      </Card>

      <!-- ===== Contact Informations ===== -->
      <div class="grid gap-4 pt-6">
        <Card class="border border-content-border">
          <template #title>{{ $t('employeeDetail.section.contact') }}</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.email') }}</span>
                <span class="text-right text-sm">{{ employee.emailAddress }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Address Informations ===== -->
        <Card class="border border-content-border">
          <template #title>{{ $t('employeeDetail.section.address') }}</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.street') }}</span>
                <span class="text-right text-sm">{{ employee.street }}</span>
              </div>
              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.zipCode') }}</span>
                <span class="text-right text-sm">{{ employee.zipCode }}</span>
              </div>
              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.city') }}</span>
                <span class="text-right text-sm">{{ employee.city }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Job Informations ===== -->
        <Card class="border border-content-border">
          <template #title>{{ $t('employeeDetail.section.employment') }}</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.entry') }}</span>
                <span class="text-right text-sm">{{ $d(fromIsoDate(employee.dateOfEntry), 'date') }}</span>
              </div>

              <div class="flex items-start justify-between gap-4">
                <span class="text-sm">{{ $t('employeeDetail.label.leaving') }}</span>
                <span class="text-right text-sm">{{
                  employee.dateOfLeaving ? $d(fromIsoDate(employee.dateOfLeaving), 'date') : '-'
                }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Notes ===== -->
        <Card class="border border-content-border">
          <template #title>{{ $t('employeeDetail.section.notes') }}</template>
          <template #content>
            <p class="m-0 leading-relaxed">{{ employee.notes ?? $t('employeeDetail.noNotes') }}</p>
          </template>
        </Card>
      </div>
    </div>
  </Drawer>
</template>

<script setup lang="ts">
import { computed, onMounted } from 'vue';
import Drawer from 'primevue/drawer';
import type { Employee } from '@/types/employee.ts';
import { allItems, ensureItemsLoaded } from '@/stores/inventoryStore.ts';
import Card from 'primevue/card';
import Image from 'primevue/image';
import Avatar from 'primevue/avatar';
import { fromIsoDate } from '@/utils/date.ts';

const props = defineProps<{
  employee: Employee | null;
  open: boolean;
}>();

const emit = defineEmits<{
  close: [];
}>();

function handleVisibleChange(visible: boolean) {
  if (!visible) {
    emit('close');
  }
}

// Initialen für den Avatar, wenn kein Foto hinterlegt ist
// Avatar füllt den quadratischen Fotorahmen aus, Eckenradius passend zu rounded-xl beim Foto
const placeholderTokens = {
  root: {
    width: '100%',
    height: '100%',
    fontSize: '6rem',
    borderRadius: '0.75rem',
  },
};

const initials = computed(() =>
  `${props.employee?.firstName.charAt(0) ?? ''}${props.employee?.lastName.charAt(0) ?? ''}`.toUpperCase(),
);

// Alle Items filtern, die diesem Mitarbeiter zugewiesen sind
// computed reagiert automatisch wenn sich allItems oder employee ändert
const assignedItems = computed(() =>
  allItems.value.filter((item) => item.personId === props.employee?.id),
);

onMounted(async () => {
  try {
    await ensureItemsLoaded();
  } catch {
    // Der Inventory-Store hält den Fehlerzustand.
  }
});
</script>
