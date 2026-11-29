// Definition eines Objekttyps namens "Item"
export type Item = {
  id: number;
  inventoryNumber: string;
  name: string;
  category: string;
  location: string;
  personId: number | null;
  purchaseYear: number;
  notes: string | null;
  imageUrl: string | null;
};
