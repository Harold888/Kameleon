import type { Paginated, Resource, TaskFilters } from '@/types/api'
import type { Task, TaskStatus } from '@/types/models'
import { http } from './http'

export const tasksService = {
  async list(filters: TaskFilters = {}): Promise<Paginated<Task>> {
    const { data } = await http.get<Paginated<Task>>('/tasks', { params: filters })
    return data
  },

  async changeStatus(id: number, status: TaskStatus): Promise<Task> {
    const { data } = await http.patch<Resource<Task>>(`/tasks/${id}/status`, { status })
    return data.data
  },
}