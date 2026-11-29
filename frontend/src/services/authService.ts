import type { AuthResponse, LoginPayload, Resource } from '@/types/api'
import type { User } from '@/types/models'
import { http } from './http'

export const authService = {
  async login(payload: LoginPayload): Promise<AuthResponse> {
    const { data } = await http.post<AuthResponse>('/auth/login', payload)
    return data
  },

  async me(): Promise<User> {
    const { data } = await http.get<Resource<User>>('/auth/me')
    return data.data
  },

  async logout(): Promise<void> {
    await http.post('/auth/logout')
  },
}