<template>
  <aside class="sidebar fixed left-0 top-0 flex h-screen w-52 flex-col items-end justify-center">
    <div class="absolute left-0 top-0 p-8">
      <Logo class="mb-8 h-auto w-full object-cover" />
    </div>
    <nav>
      <ul class="m-0 flex flex-col gap-y-8 p-0">
        <li
          class="flex h-12 list-none items-center px-8"
          :class="{ active: isActive('/') }"
        >
          <router-link to="/">{{ $t('sidebar.home') }}</router-link>
        </li>
        <li
          class="flex h-12 list-none items-center px-8"
          :class="{ active: isActive('/inventory') }"
        >
          <router-link to="/inventory">{{ $t('sidebar.inventory') }}</router-link>
        </li>
        <li
          class="flex h-12 list-none items-center px-8"
          :class="{ active: isActive('/employee') }"
        >
          <router-link to="/employee">{{ $t('sidebar.employee') }}</router-link>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<script setup lang="ts">
import { useRoute } from 'vue-router'
import Logo from '@/assets/Images/anders-und-sehr-logo.svg'

const route = useRoute()

function isActive(path: string) {
  return route.path === path
}
</script>

<style scoped lang="scss">
.sidebar {
  background-color: $mainBlackBG;

  nav {
    color: $mainWhiteText;
  }

  .active {
    background-color: $mainWhiteBG;
  }

  li {
    border-bottom-left-radius: 12px;
    border-top-left-radius: 12px;

    a {
      text-decoration: none;
      color: $mainWhiteText;

      &:hover {
        color: $brandYellowText;
      }

      &.router-link-active {
        color: $mainBlackText;
      }
    }
  }
}
</style>
