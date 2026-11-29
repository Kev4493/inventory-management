<template>
  <aside class="fixed left-0 top-0 flex h-screen w-52 flex-col items-end justify-center bg-main-black">
    <div class="absolute left-0 top-0 p-8">
      <Logo class="mb-8 h-auto w-full object-cover" />
    </div>
    <nav class="text-white">
      <ul class="m-0 flex flex-col gap-y-8 p-0">
        <li
          v-for="link in links"
          :key="link.to"
          class="flex h-12 list-none items-center rounded-l-xl px-8"
          :class="{ 'bg-white': isActive(link.to) }"
        >
          <router-link
            :to="link.to"
            class="no-underline"
            :class="isActive(link.to) ? 'text-black' : 'text-white hover:text-brand-yellow'"
          >
            {{ $t(link.label) }}
          </router-link>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<script setup lang="ts">
import { useRoute } from 'vue-router'
import Logo from '@/assets/Images/anders-und-sehr-logo.svg'

const route = useRoute()

// Menüpunkte der Navigation, label ist der i18n-Schlüssel.
const links = [
  { to: '/', label: 'sidebar.home' },
  { to: '/inventory', label: 'sidebar.inventory' },
  { to: '/employee', label: 'sidebar.employee' },
]

function isActive(path: string) {
  return route.path === path
}
</script>
