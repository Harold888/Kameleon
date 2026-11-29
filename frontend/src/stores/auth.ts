import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { authService } from '@/services/authService'
import type { LoginPayload } from '@/types/api'
import type { User } from '@/types/models'

const TOKEN_KEY = 'kameleon_token'

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY))
  const user = ref<User | null>(null)

  const isAuthenticated = computed(() => token.value !== null)
  const isAdmin = computed(() => user.value?.role.value === 'admin')

  async function login(payload: LoginPayload): Promise<void> {
    const response = await authService.login(payload)
    token.value = response.access_token
    user.value = response.user
    localStorage.setItem(TOKEN_KEY, response.access_token)
  }

  async function fetchUser(): Promise<void> {
    user.value = await authService.me()
  }

  async function logout(): Promise<void> {
    try {
      await authService.logout()
    } finally {
      clear()
    }
  }

  function clear(): void {
    token.value = null
    user.value = null
    localStorage.removeItem(TOKEN_KEY)
  }

  return { token, user, isAuthenticated, isAdmin, login, fetchUser, logout, clear }
})