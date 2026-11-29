// Umrechnung zwischen DatePicker-Werten und reinen Kalenderdaten der API (YYYY-MM-DD).
// Es werden bewusst die lokalen Datumsteile verwendet und nicht toISOString(),
// weil das nach UTC umrechnet und in Deutschland sonst einen Tag zu früh ergibt.

export function toIsoDate(date: Date): string {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');

  return `${year}-${month}-${day}`;
}

// new Date('YYYY-MM-DD') würde als UTC-Mitternacht gelesen, daher lokale Mitternacht erzeugen.
export function fromIsoDate(value: string): Date {
  const [year, month, day] = value.split('-').map(Number);

  return new Date(year, month - 1, day);
}
