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
          <span class="drawer__metaTag">{{
            $t(`employeeForm.department.${employee.department}`)
          }}</span>
          <span class="drawer__metaTag">{{
            $t(`employeeForm.employmentType.${employee.typeOfEmployment}`)
          }}</span>
        </div>
      </div>

      <!-- ===== Assigned items ===== -->
      <Card class="employeeCard">
        <template #title>Zugewiesene Items</template>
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
              <span class="drawer__infoLabel">{{ item.category }}</span>
              <span class="drawer__infoValue">{{ item.name }}</span>
            </div>
          </div>

          <p
            v-else
            class="drawer__note m-0"
          >
            Keine Items zugewiesen.
          </p>
        </template>
      </Card>

      <!-- ===== Contact Informations ===== -->
      <div class="grid gap-4 pt-6">
        <Card class="employeeCard">
          <template #title>Kontakt</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">E-Mail</span>
                <span class="drawer__infoValue">{{ employee.emailAddress }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Address Informations ===== -->
        <Card class="employeeCard">
          <template #title>Adresse</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">Straße</span>
                <span class="drawer__infoValue">{{ employee.street }}</span>
              </div>
              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">PLZ</span>
                <span class="drawer__infoValue">{{ employee.zipCode }}</span>
              </div>
              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">Ort</span>
                <span class="drawer__infoValue">{{ employee.city }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Job Informations ===== -->
        <Card class="employeeCard">
          <template #title>Beschäftigung</template>
          <template #content>
            <div class="grid gap-3.5">
              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">Eintritt</span>
                <span class="drawer__infoValue">{{ employee.dateOfEntry }}</span>
              </div>

              <div class="flex items-start justify-between gap-4">
                <span class="drawer__infoLabel">Austritt</span>
                <span class="drawer__infoValue">{{ employee.dateOfLeaving ?? '-' }}</span>
              </div>
            </div>
          </template>
        </Card>

        <!-- ===== Notes ===== -->
        <Card class="employeeCard">
          <template #title>Notizen</template>
          <template #content>
            <p class="drawer__note m-0">{{ employee.notes ?? 'Keine Notizen hinterlegt.' }}</p>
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

<style scoped lang="scss">
.drawer__metaTag {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0.45rem 0.85rem;
  border-radius: 999px;
  background: $lightGrayBG;
  color: #3b3125;
  font-size: 0.85rem;
  font-weight: 600;
}

.drawer__infoLabel {
  font-size: 0.92rem;
}

.drawer__infoValue {
  font-size: 0.95rem;
  text-align: right;
}

.drawer__note {
  line-height: 1.6;
}

.employeeCard {
  border: 1px solid var(--p-content-border-color);
}
</style>
