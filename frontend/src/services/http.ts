import axios, { type AxiosError } from 'axios'
import router from '@/router'
import { useAuthStore } from '@/stores/auth'

export const http = axios.create({
  baseURL: '/api/v1',
  headers: { Accept: 'application/json' },
})

http.interceptors.request.use((config) => {
  const auth = useAuthStore()

  if (auth.token) {
    config.headers.Authorization = `Bearer ${auth.token}`
  }

  return config
})

http.interceptors.response.use(
  (response) => response,
  async (error: AxiosError) => {
    const auth = useAuthStore()

    if (error.response?.status === 401 && auth.isAuthenticated) {
      auth.clear()
      await router.push({
        name: 'login',
        query: { redirect: router.currentRoute.value.fullPath },
      })
    }

    return Promise.reject(error)
  },
)