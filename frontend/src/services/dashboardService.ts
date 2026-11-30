import type { DashboardStats, Resource } from '@/types/api'
import { http } from './http'

export const dashboardService = {
  async get(): Promise<DashboardStats> {
    const { data } = await http.get<Resource<DashboardStats>>('/dashboard')
    return data.data
  },
}