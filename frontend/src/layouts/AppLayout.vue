<script setup lang="ts">
import { ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import logo from '@/assets/logo.svg'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const menuOpen = ref(false)

const navigation = [
  { name: 'dashboard', label: 'Dashboard', icon: 'M3 12l9-9 9 9M5 10v10h14V10' },
  { name: 'projects', label: 'Proyectos', icon: 'M3 7h6l2 2h10v10H3z' },
] as const

watch(
  () => route.fullPath,
  () => {
    menuOpen.value = false
  },
)

async function logout(): Promise<void> {
  await auth.logout()
  await router.push({ name: 'login' })
}
</script>

<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
    <div
      v-if="menuOpen"
      class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
      aria-hidden="true"
      @click="menuOpen = false"
    />

    <aside
      :class="[
        'fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform dark:border-slate-700 dark:bg-slate-800 lg:translate-x-0',
        menuOpen ? 'translate-x-0' : '-translate-x-full',
      ]"
    >
      <div class="flex h-16 items-center px-6">
        <img :src="logo" alt="Kameleon" class="h-8 w-auto" />
      </div>
      <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Navegación principal">
        <RouterLink
          v-for="item in navigation"
          :key="item.name"
          :to="{ name: item.name }"
          class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700"
          exact-active-class="bg-brand-50 text-brand-700 dark:bg-brand-900/40 dark:text-brand-200"
        >
          <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path :d="item.icon" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          {{ item.label }}
        </RouterLink>
      </nav>
    </aside>

    <div class="lg:pl-64">
      <header
        class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/80 px-4 backdrop-blur dark:border-slate-700 dark:bg-slate-800/80 sm:px-6"
      >
        <button
          type="button"
          class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
          aria-label="Abrir menú"
          :aria-expanded="menuOpen"
          @click="menuOpen = true"
        >
          <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
          </svg>
        </button>
        <div class="ml-auto flex items-center gap-4">
          <div class="text-right">
            <p class="text-sm font-medium text-slate-900 dark:text-white">{{ auth.user?.name }}</p>
            <p class="text-xs text-slate-500">{{ auth.user?.role.label }}</p>
          </div>
          <BaseButton variant="ghost" @click="logout">Salir</BaseButton>
        </div>
      </header>

      <main class="p-4 sm:p-6 lg:p-8">
        <RouterView />
      </main>
    </div>
  </div>
</template>