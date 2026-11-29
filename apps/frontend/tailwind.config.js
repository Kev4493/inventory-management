/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts,jsx,tsx}'],
  theme: {
    extend: {
      // Projektfarben. Eigene Farben nur hier pflegen und im Template über Klassen
      // wie bg-main-black oder text-brand-yellow verwenden, keine Hex-Werte im Code.
      colors: {
        'main-black': '#161717',
        'brand-yellow': '#ffe633',
        'dark-brown': '#3b3125',
        // Rahmenfarbe aus dem PrimeVue-Theme (Aura), damit eigene Rahmen zu den Komponenten passen.
        'content-border': 'var(--p-content-border-color)',
        // Verläufe der Kacheln auf der Startseite (from-…-light to-…-dark).
        'card-offwhite': { light: '#f0e5d8', dark: '#e8d9c3' },
        'card-orange': { light: '#f5a16f', dark: '#f29a63' },
        'card-pink': { light: '#f58a93', dark: '#ef7d89' },
        'card-yellow': { light: '#f7d96f', dark: '#f3c85c' },
      },
    },
  },
  plugins: [],
}
