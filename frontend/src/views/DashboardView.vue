<script setup lang="ts">
import { useRouter } from 'vue-router'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function logout(): Promise<void> {
  await auth.logout()
  await router.push({ name: 'login' })
}
</script>

<template>
  <div class="mx-auto max-w-2xl space-y-4 p-8">
    <h1 class="text-2xl font-semibold">Hola, {{ auth.user?.name }}</h1>
    <p class="text-slate-600">Rol: {{ auth.user?.role.label }}</p>
    <BaseButton variant="secondary" @click="logout">Cerrar sesión</BaseButton>
  </div>
</template>