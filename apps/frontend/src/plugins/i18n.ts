import { createI18n } from 'vue-i18n'
import de from '@/locales/de'

const i18n = createI18n({
  legacy: false, // composition API aktivieren
  locale: 'de',
  fallbackLocale: 'de',
  messages: {
    de,
  },
  // Datumsformate für $d(), z. B. $d(date, 'date') → 24.07.2026
  datetimeFormats: {
    de: {
      date: { year: 'numeric', month: '2-digit', day: '2-digit' },
    },
  },
})

export default i18n
