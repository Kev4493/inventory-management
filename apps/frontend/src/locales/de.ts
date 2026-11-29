const de = {
  // ===== Allgemein =====
  common: {
    add: 'Hinzufügen',
    edit: 'Bearbeiten',
    delete: 'Löschen',
    cancel: 'Abbrechen',
    unknownError: 'Unbekannter Fehler',
    toast: {
      added: 'Hinzugefügt',
      edited: 'Bearbeitet',
      deleted: 'Gelöscht',
      deleteFailed: 'Löschen fehlgeschlagen',
    },
  },

  // ===== Navigation =====
  sidebar: {
    home: 'Home',
    inventory: 'Inventar',
    employee: 'Mitarbeiterliste',
  },

  // ===== Views ======
  home: {
    greeting: 'Willkommen in der Inventarverwaltung',
    employees: 'Aktive Mitarbeitende',
    items: 'Inventar-Items',
    assignedItems: 'Zugewiesene Items',
  },

  inventory: {
    title: 'Inventarliste',
    noItems: 'Keine Items im Inventar.',
    loading: 'Inventar wird geladen...',
    loadError: 'Inventar konnte nicht geladen werden.',
    imageColumn: 'Bild',
    imageAlt: 'Produktbild von {name}',
    noImage: 'Kein Produktbild',
    dialog: {
      create: 'Neues Produkt',
      edit: 'Produkt bearbeiten',
    },
    toast: {
      added: 'Das Inventar-Element wurde erfolgreich hinzugefügt.',
      edited: 'Das Inventar-Element wurde erfolgreich bearbeitet.',
      // Pluralform: Text vor | für ein Element, danach für mehrere.
      deleted: 'Ein Inventar-Element wurde gelöscht. | {count} Inventar-Elemente wurden gelöscht.',
      deleteFailed: 'Inventar-Elemente konnten nicht gelöscht werden.',
    },
    confirmDelete: {
      header: 'Inventar löschen',
      message: 'Möchtest du die ausgewählten Inventar-Elemente löschen?',
    },
  },

  employee: {
    title: 'Mitarbeiterliste',
    noEmployee: 'Keine Mitarbeiter gefunden',
    loading: 'Mitarbeiter werden geladen...',
    loadError: 'Mitarbeiter konnten nicht geladen werden.',
    column: {
      status: 'Status',
    },
    dialog: {
      create: 'Neuer Mitarbeiter',
      edit: 'Mitarbeiter bearbeiten',
    },
    toast: {
      added: 'Der Mitarbeiter wurde erfolgreich hinzugefügt.',
      edited: 'Der Mitarbeiter wurde erfolgreich bearbeitet.',
      // Pluralform: Text vor | für einen Mitarbeiter, danach für mehrere.
      deleted: 'Ein Mitarbeiter wurde gelöscht. | {count} Mitarbeiter wurden gelöscht.',
      deleteFailed: 'Mitarbeiter konnten nicht gelöscht werden.',
    },
    confirmDelete: {
      header: 'Mitarbeiter löschen',
      message: 'Möchtest du die ausgewählten Mitarbeiter löschen?',
    },
  },

  employeeDetail: {
    photoAlt: 'Profilbild von {name}',
    photoPlaceholder: 'Kein Profilbild von {name} hinterlegt',
    section: {
      assignedItems: 'Zugewiesene Items',
      contact: 'Kontakt',
      address: 'Adresse',
      employment: 'Beschäftigung',
      notes: 'Notizen',
    },
    label: {
      email: 'E-Mail',
      street: 'Straße',
      zipCode: 'PLZ',
      city: 'Ort',
      entry: 'Eintritt',
      leaving: 'Austritt',
    },
    noItems: 'Keine Items zugewiesen.',
    noNotes: 'Keine Notizen hinterlegt.',
  },

  // ===== Forms =====
  form: {
    requiredHint: 'Pflichtfelder sind mit * markiert.',
    validation: {
      required: 'Bitte ausfüllen.',
      email: 'Bitte eine gültige E-Mail-Adresse eingeben.',
    },
    toast: {
      errorSummary: 'Speichern fehlgeschlagen',
      errorDetail: 'Die Änderungen konnten nicht gespeichert werden.',
    },
  },

  itemForm: {
    // Suffix für einen inaktiven Mitarbeiter, der dem Gerät noch zugeordnet ist.
    inactiveSuffix: '(inaktiv)',
    label: {
      inventoryNumber: 'Inventar-Nr.',
      productName: 'Produktname',
      category: 'Kategorie',
      location: 'Standort',
      assigned: 'Zugewiesen an',
      purchaseDate: 'Anschaffungsjahr',
      notes: 'Anmerkungen',
      image: 'Produktbild',
    },
    // {0} wird von PrimeVue FileUpload durch den Dateinamen ersetzt.
    image: {
      choose: 'Bild auswählen',
      empty: 'Bild hierher ziehen oder oben auswählen.',
      hint: 'JPEG, PNG oder WebP, maximal 5 MB.',
      invalidFileType: '{0}: Bitte JPEG, PNG oder WebP auswählen.',
      invalidFileSize: '{0}: Die Datei darf höchstens 5 MB groß sein.',
      existingAlt: 'Vorhandenes Produktbild',
      removeExisting: 'Vorhandenes Produktbild entfernen',
      discardSelected: 'Ausgewähltes Bild verwerfen',
    },
    placeholder: {
      chooseCategory: 'Kategorie auswählen',
      location: 'Standort auswählen',
      assigned: 'Person auswählen',
    },
    button: {
      addItem: 'Item hinzufügen',
      saveItem: 'Änderungen speichern',
    },
  },

  employeeForm: {
    headline: {
      personalInfo: 'Persönliche Informationen',
      jobInfo: 'Beschäftigungsinformationen',
    },
    label: {
      firstName: 'Vorname',
      lastName: 'Nachname',
      street: 'Straße + Hausnummer',
      zip: 'Postleitzahl',
      city: 'Stadt',
      employmentType: 'Beschäftigungsart',
      department: 'Abteilung',
      email: 'E-Mail',
      entryDate: 'Eintrittsdatum',
      exitDate: 'Austrittsdatum',
      notes: 'Anmerkungen',
      photo: 'Foto',
      active: 'Aktiv',
    },
    status: {
      active: 'Aktiv',
      inactive: 'Inaktiv',
    },
    // {0} wird von PrimeVue FileUpload durch den Dateinamen ersetzt.
    photo: {
      choose: 'Foto auswählen',
      empty: 'Foto hierher ziehen oder oben auswählen.',
      hint: 'JPEG, PNG oder WebP, maximal 5 MB.',
      invalidFileType: '{0}: Bitte JPEG, PNG oder WebP auswählen.',
      invalidFileSize: '{0}: Die Datei darf höchstens 5 MB groß sein.',
      existingAlt: 'Vorhandenes Foto',
      removeExisting: 'Vorhandenes Foto entfernen',
      discardSelected: 'Ausgewähltes Foto verwerfen',
      uploadFailedSummary: 'Foto nicht gespeichert',
      uploadFailedDetail: 'Der Mitarbeiter wurde angelegt, das Foto konnte aber nicht hochgeladen werden: {0}',
      position: 'Bildausschnitt',
      positionTop: 'oben',
      positionBottom: 'unten',
      previewAlt: 'Vorschau des Bildausschnitts',
    },
    placeholder: {
      chooseEmploymentType: 'Beschäftigungsart auswählen',
      chooseDepartment: 'Abteilung auswählen',
    },
    employmentType: {
      fullTime: 'Vollzeit',
      partTime: 'Teilzeit',
      workingStudent: 'Werkstudent',
      intern: 'Praktikant',
      trainee: 'Trainee',
      freelancer: 'Freelancer',
    },
    department: {
      development: 'Entwicklung',
      marketing: 'Marketing',
      sales: 'Vertrieb',
      design: 'Design',
      management: 'Geschäftsführung',
      humanResources: 'Personalabteilung',
    },
    button: {
      addEmployee: 'Mitarbeiter hinzufügen',
      saveEmployee: 'Änderungen speichern',
    },
  },

  // ===== Data-Tables =====
  table: {
    globalFilter: 'Suche in allen Spalten',
  },
}

export default de
