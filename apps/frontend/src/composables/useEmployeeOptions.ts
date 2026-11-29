import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { DEPARTMENTS, EMPLOYMENT_TYPES } from '@/types/employee.ts';

// Auswahllisten für Beschäftigungsart und Abteilung (Formular und Tabellenfilter).
// Format { label, value } passend zu optionLabel="label" / optionValue="value" bei PrimeVue Select.
export function useEmployeeOptions() {
  const { t } = useI18n();

  const employmentTypeOptions = computed(() =>
    EMPLOYMENT_TYPES.map((value) => ({ label: t(`employeeForm.employmentType.${value}`), value })),
  );

  const departmentOptions = computed(() =>
    DEPARTMENTS.map((value) => ({ label: t(`employeeForm.department.${value}`), value })),
  );

  return { employmentTypeOptions, departmentOptions };
}
