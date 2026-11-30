import { ref, shallowRef } from 'vue'
import { isAxiosError } from 'axios'

export function useAsync<T, A extends unknown[] = []>(fn: (...args: A) => Promise<T>) {
  const data = shallowRef<T | null>(null)
  const error = ref<string | null>(null)
  const loading = ref(false)

  async function run(...args: A): Promise<T | null> {
    loading.value = true
    error.value = null

    try {
      data.value = await fn(...args)
      return data.value
    } catch (e) {
      error.value = isAxiosError<{ message?: string }>(e)
        ? (e.response?.data?.message ?? 'No pudimos conectar con el servidor.')
        : 'Ocurrió un error inesperado.'
      return null
    } finally {
      loading.value = false
    }
  }

  return { data, error, loading, run }
}