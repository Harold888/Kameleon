import type { User } from '@/types/models'
import { http } from './http'

export const usersService = {
  async list(): Promise<User[]> {
    const { data } = await http.get<{ data: User[] }>('/users')
    return data.data
  },
}