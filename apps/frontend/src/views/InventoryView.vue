<template>
  <div class="inventory">
    <h1>{{ $t('inventory.title') }}</h1>

    <p v-if="loading">{{ $t('inventory.loading') }}</p>
    <p v-else-if="error">{{ error }}</p>

    <Toolbar class="mb-6">
      <template #start>
        <Button
          label="Hinzufügen"
          icon="pi pi-plus"
          class="mr-2"
          @click="openCreateModal = true"
        />
        <Button
          label="Bearbeiten"
          icon="pi pi-pencil"
          class="mr-2"
          severity="secondary"
          variant="outlined"
          :disabled="selectedProducts.length !== 1"
          @click="openEditModal = true"
        />
        <Button
          label="Löschen"
          icon="pi pi-trash"
          severity="danger"
          variant="outlined"
          :disabled="!selectedProducts || !selectedProducts.length"
          @click="confirmDelete"
        />
      </template>

      <template #end> </template>
    </Toolbar>

    <DataTable
      v-model:filters="filters"
      v-model:selection="selectedProducts"
      :value="tableItems"
      paginator
      :rows="10"
      dataKey="id"
      filterDisplay="row"
      :globalFilterFields="[
        'inventoryNumber',
        'name',
        'category',
        'location',
        'assignedEmployeeName',
        'purchaseDate',
        'notes',
      ]"
      tableStyle="min-width: 50rem"
      rowHover
    >
      <template #header>
        <div class="tableHeader">
          <IconField>
            <InputIcon class="pi pi-search" />
            <InputText
              v-model="filters.global.value"
              :placeholder="$t('table.globalFilter')"
            />
          </IconField>
        </div>
      </template>

      <template #empty>{{ $t('inventory.noItems') }}</template>

      <Column
        selectionMode="multiple"
        headerStyle="width: 3rem"
      ></Column>

      <Column
        field="inventoryNumber"
        :header="$t('itemForm.label.inventoryNumber')"
        style="min-width: 12rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            class="filterField"
            type="text"
            :placeholder="$t('itemForm.label.inventoryNumber')"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <!-- ===== Bild: abgerundetes Quadrat, ohne Bild ein Icon ===== -->
      <Column
        :header="$t('inventory.imageColumn')"
        style="width: 6rem"
      >
        <template #body="{ data }">
          <Avatar
            v-if="data.imageUrl"
            :image="data.imageUrl"
            :ariaLabel="$t('inventory.imageAlt', { name: data.name })"
            size="xlarge"
            shape="square"
            :pt="{ root: { class: 'overflow-hidden' }, image: { class: 'object-cover' } }"
          />
          <Avatar
            v-else
            icon="pi pi-image"
            :ariaLabel="$t('inventory.noImage')"
            size="xlarge"
            shape="square"
          />
        </template>
      </Column>

      <Column
        field="name"
        :header="$t('itemForm.label.productName')"
        style="min-width: 12rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            class="filterField"
            type="text"
            :placeholder="$t('itemForm.label.productName')"
            @input="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="category"
        :header="$t('itemForm.label.category')"
        style="min-width: 12rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <Select
            v-model="filterModel.value"
            class="filterField"
            :options="categoryOptions"
            :placeholder="$t('itemForm.label.category')"
            :showClear="true"
            fluid
            @change="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="location"
        :header="$t('itemForm.label.location')"
        style="min-width: 12rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <Select
            v-model="filterModel.value"
            class="filterField"
            :options="locationOptions"
            :placeholder="$t('itemForm.label.location')"
            :showClear="true"
            fluid
            @change="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="assignedEmployeeName"
        :header="$t('itemForm.label.assigned')"
        style="min-width: 14rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <Select
            v-model="filterModel.value"
            class="filterField"
            :options="employeeOptions"
            :placeholder="$t('itemForm.label.assigned')"
            :showClear="true"
            fluid
            @change="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="purchaseDate"
        :header="$t('itemForm.label.purchaseDate')"
        style="min-width: 10rem"
        :showFilterMenu="false"
      >
        <template #filter="{ filterModel, filterCallback }">
          <Select
            v-model="filterModel.value"
            class="filterField"
            :options="purchaseYearOptions"
            :placeholder="$t('itemForm.label.purchaseDate')"
            :showClear="true"
            fluid
            @change="filterCallback()"
          />
        </template>
      </Column>

      <Column
        field="notes"
        :header="$t('itemForm.label.notes')"
        style="min-width: 14rem"
        :showFilterMenu="false"
      >
        <template #body="{ data }">
          {{ data.notes }}
        </template>
        <template #filter="{ filterModel, filterCallback }">
          <InputText
            v-model="filterModel.value"
            class="filterField"
            type="text"
            :placeholder="$t('itemForm.label.notes')"
            @input="filterCallback()"
          />
        </template>
      </Column>
    </DataTable>

    <!-- ===== Create Modal: =====-->
    <ItemDialog
      v-model:isOpen="openCreateModal"
      @saved="handleItemCreated"
    />

    <!-- ===== Edit Modal: =====-->
    <ItemDialog
      v-model:isOpen="openEditModal"
      :item="selectedProducts[0] ?? null"
      @saved="handleItemUpdated"
    />
    <ConfirmDialog></ConfirmDialog>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { FilterMatchMode } from '@primevue/core/api';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';
import Select from 'primevue/select';
import {
  allItems,
  deleteItems,
  ensureItemsLoaded,
  itemsError,
  itemsLoading,
} from '@/stores/inventoryStore.ts';
import {
  employeesError,
  employeesLoading,
  ensureEmployeesLoaded,
  getEmployeeNameById,
} from '@/stores/employeeStore.ts';
import Button from 'primevue/button';
import Avatar from 'primevue/avatar';
import Toolbar from 'primevue/toolbar';
import ItemDialog from '@/components/ItemDialog.vue';
import type { Item } from '@/types/item.ts';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from 'primevue/usetoast';

const selectedProducts = ref<Item[]>([]);
const openCreateModal = ref(false);
const openEditModal = ref(false);
const confirm = useConfirm();
const toast = useToast();

const loading = computed(() => itemsLoading.value || employeesLoading.value);
const error = computed(() => itemsError.value ?? employeesError.value);

const filters = ref({
  global: { value: null, matchMode: FilterMatchMode.CONTAINS },
  inventoryNumber: { value: null, matchMode: FilterMatchMode.CONTAINS },
  name: { value: null, matchMode: FilterMatchMode.CONTAINS },
  category: { value: null, matchMode: FilterMatchMode.EQUALS },
  location: { value: null, matchMode: FilterMatchMode.EQUALS },
  assignedEmployeeName: { value: null, matchMode: FilterMatchMode.EQUALS },
  purchaseDate: { value: null, matchMode: FilterMatchMode.CONTAINS },
  notes: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const tableItems = computed(() =>
  allItems.value.map((item) => ({
    ...item,
    assignedEmployeeName: getEmployeeNameById(item.personId),
    notes: item.notes ?? '-',
  })),
);

const categoryOptions = computed(() =>
  [...new Set(tableItems.value.map((item) => item.category))].sort((a, b) => a.localeCompare(b)),
);

const locationOptions = computed(() =>
  [...new Set(tableItems.value.map((item) => item.location))].sort((a, b) => a.localeCompare(b)),
);

const employeeOptions = computed(() =>
  [...new Set(tableItems.value.map((item) => item.assignedEmployeeName))]
    .filter((name) => name !== '-')
    .sort((a, b) => a.localeCompare(b)),
);

const purchaseYearOptions = computed(() =>
  [...new Set(tableItems.value.map((item) => item.purchaseDate))].sort((a, b) => a - b),
);

function handleItemCreated() {
  toast.add({
    severity: 'success',
    summary: 'Hinzugefügt',
    detail: 'Das Inventar-Element wurde erfolgreich hinzugefügt.',
    life: 3000,
  });
}

function handleItemUpdated() {
  selectedProducts.value = [];
  toast.add({
    severity: 'success',
    summary: 'Bearbeitet',
    detail: 'Das Inventar-Element wurde erfolgreich bearbeitet.',
    life: 3000,
  });
}

onMounted(async () => {
  try {
    await Promise.all([ensureItemsLoaded(), ensureEmployeesLoaded()]);
  } catch {
    // Der jeweilige Store stellt die Fehlermeldung für die View bereit.
  }
});

async function handleDelete() {
  const ids = selectedProducts.value.map((item) => item.id);

  if (ids.length === 0) return;

  try {
    await deleteItems(ids);
    selectedProducts.value = [];
    toast.add({
      severity: 'success',
      summary: 'Gelöscht',
      detail: `${ids.length} Inventar-Elemente wurden gelöscht.`,
      life: 3000,
    });
  } catch (error) {
    // Nicht gelöschte Geräte bleiben ausgewählt, damit sichtbar ist, was fehlgeschlagen ist.
    const remainingIds = new Set(allItems.value.map((item) => item.id));
    selectedProducts.value = selectedProducts.value.filter((item) => remainingIds.has(item.id));
    toast.add({
      severity: 'error',
      summary: 'Löschen fehlgeschlagen',
      detail:
        error instanceof Error ? error.message : 'Inventar-Elemente konnten nicht gelöscht werden.',
      life: 4000,
    });
  }
}

const confirmDelete = () => {
  confirm.require({
    message: 'Möchtest du die ausgewählten Inventar-Elemente löschen?',
    header: 'Inventar löschen',
    icon: 'pi pi-info-circle',
    rejectLabel: 'Abbrechen',
    rejectProps: {
      label: 'Abbrechen',
      severity: 'secondary',
      outlined: true,
    },
    acceptProps: {
      label: 'Löschen',
      severity: 'danger',
    },
    accept: () => {
      void handleDelete();
    },
  });
};
</script>

<style scoped>
.tableHeader {
  display: flex;
  justify-content: flex-end;
}

:deep(.filterField) {
  width: 100%;
}
</style>
