// Erlaubte Werte für Beschäftigungsart und Abteilung. Einzige Quelle für Typen und Auswahllisten,
// die Anzeigetexte stehen in de.ts unter employeeForm.employmentType bzw. employeeForm.department.
export const EMPLOYMENT_TYPES = ['fullTime', 'partTime', 'workingStudent', 'intern', 'trainee', 'freelancer'] as const
export const DEPARTMENTS = ['development', 'marketing', 'sales', 'design', 'management', 'humanResources'] as const

export type EmploymentType = (typeof EMPLOYMENT_TYPES)[number]
export type Department = (typeof DEPARTMENTS)[number]

// Definition eines Objekttyps namens "Employee"
export type Employee = {
  id: number
  firstName: string
  lastName: string
  street: string
  zipCode: string
  city: string
  // Leer nur im noch nicht ausgefüllten Formular.
  typeOfEmployment: '' | EmploymentType
  department: '' | Department
  emailAddress: string
  // Reines Kalenderdatum im Format YYYY-MM-DD, so wie es die API liefert.
  dateOfEntry: string
  dateOfLeaving: string | null
  notes: string | null;
  // Kommt nur vom Server, null ohne Foto.
  photoUrl: string | null;
  // Vertikaler Bildausschnitt in Prozent (0 = oben, 100 = unten).
  photoPositionY: number;
  // Aktiv = erscheint zur Auswahl bei neuen Geräte-Zuordnungen. Inaktive bleiben bei bestehenden Geräten sichtbar.
  active: boolean;
};

// Felder, die das Formular an die API schickt (ohne die vom Server vergebenen Werte).
// Die Datumsfelder sind hier Date-Objekte aus dem DatePicker, der Store wandelt sie beim Senden um.
export type EmployeeInput = Omit<Employee, 'id' | 'photoUrl' | 'dateOfEntry' | 'dateOfLeaving'> & {
  dateOfEntry: Date
  dateOfLeaving: Date | null
};
