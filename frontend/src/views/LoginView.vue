<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { isAxiosError } from 'axios'
import logo from '@/assets/logo.svg'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import { useAuthStore } from '@/stores/auth'
import type { LoginPayload, ValidationErrorResponse } from '@/types/api'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const form = reactive<LoginPayload>({ email: '', password: '' })
const errors = reactive<Partial<Record<keyof LoginPayload, string>>>({})
const generalError = ref<string | null>(null)
const loading = ref(false)

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const isDev = import.meta.env.DEV

function validate(): boolean {
  errors.email = undefined
  errors.password = undefined
  generalError.value = null

  if (form.email.trim() === '') {
    errors.email = 'El correo electrónico es obligatorio.'
  } else if (!EMAIL_PATTERN.test(form.email)) {
    errors.email = 'Ingresa un correo electrónico válido.'
  }

  if (form.password === '') {
    errors.password = 'La contraseña es obligatoria.'
  }

  return !errors.email && !errors.password
}

function safeRedirect(): string {
  const redirect = route.query.redirect
  return typeof redirect === 'string' && redirect.startsWith('/') ? redirect : '/'
}

async function submit(): Promise<void> {
  if (!validate()) return

  loading.value = true

  try {
    await auth.login(form)
    await router.push(safeRedirect())
  } catch (error) {
    if (isAxiosError<ValidationErrorResponse>(error) && error.response?.status === 422) {
      errors.email = error.response.data.errors.email?.[0]
      errors.password = error.response.data.errors.password?.[0]
    } else if (isAxiosError(error) && error.response?.status === 429) {
      generalError.value = 'Demasiados intentos. Espera un minuto y vuelve a intentarlo.'
    } else {
      generalError.value = 'No pudimos conectar con el servidor. Intenta de nuevo.'
    }
  } finally {
    loading.value = false
  }
}

function fillDemo(email: string): void {
  form.email = email
  form.password = 'password'
}
</script>

<template>
  <main class="grid min-h-screen lg:grid-cols-2">
    <section class="hidden flex-col justify-between bg-gradient-to-br from-brand-700 to-brand-900 p-12 text-white lg:flex">
      <img :src="logo" alt="" class="h-10 w-auto self-start " />
      <div class="space-y-4">
        <h2 class="text-4xl font-semibold leading-tight">Organiza el trabajo de tu equipo, tarea por tarea.</h2>
        <p class="text-brand-100">Proyectos, prioridades y avances en un solo tablero.</p>
      </div>
      <p class="text-sm text-brand-200">© Kameleon</p>
    </section>

    <section class="flex items-center justify-center px-6 py-12">
      <div class="w-full max-w-sm space-y-8">
        <div class="space-y-2">
          <img :src="logo" alt="Kameleon" class="h-10 w-auto lg:hidden" />
          <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Inicia sesión</h1>
          <p class="text-sm text-slate-500">Ingresa con tu cuenta para continuar.</p>
        </div>

        <div
          v-if="generalError"
          role="alert"
          class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        >
          {{ generalError }}
        </div>

        <form class="space-y-5" novalidate @submit.prevent="submit">
          <BaseInput
            v-model="form.email"
            label="Correo electrónico"
            type="email"
            autocomplete="email"
            placeholder="tu@empresa.com"
            :error="errors.email"
          />
          <BaseInput
            v-model="form.password"
            label="Contraseña"
            type="password"
            autocomplete="current-password"
            :error="errors.password"
          />
          <BaseButton type="submit" block :loading="loading">
            {{ loading ? 'Ingresando…' : 'Ingresar' }}
          </BaseButton>
        </form>

        <div v-if="isDev" class="rounded-lg border border-dashed border-brand-300 bg-brand-50 p-4 text-sm">
          <p class="mb-2 font-medium text-brand-800">Usuarios de prueba</p>
          <div class="flex flex-wrap gap-2">
            <BaseButton variant="secondary" @click="fillDemo('admin@kameleon.test')">Admin</BaseButton>
            <BaseButton variant="secondary" @click="fillDemo('ana@kameleon.test')">Ana (member)</BaseButton>
          </div>
        </div>
      </div>
    </section>
  </main>
</template>