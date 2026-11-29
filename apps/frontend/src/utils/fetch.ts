import i18n from '@/plugins/i18n';

// Wirft bei einer fehlgeschlagenen Antwort einen Error mit der Meldung aus dem Backend
// (Feld error oder message im JSON). Ohne lesbare Meldung wird der HTTP-Statustext verwendet.
export async function handleFetchError(res: Response): Promise<void> {
  if (res.ok) return;

  let msg = res.statusText || i18n.global.t('common.unknownError');
  try {
    const err = await res.json();
    msg = (err && (err.error || err.message)) || msg;
  } catch {
    // Kein JSON in der Antwort, es bleibt beim Statustext.
  }

  throw new Error(msg);
}
