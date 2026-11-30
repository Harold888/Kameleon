import type { Paginated, Resource, TaskFilters, TaskPayload } from '@/types/api'
import type { Comment, Task, TaskActivity, TaskStatus } from '@/types/models'
import { http } from './http'

export const tasksService = {
  async list(filters: TaskFilters = {}): Promise<Paginated<Task>> {
    const { data } = await http.get<Paginated<Task>>('/tasks', { params: filters })
    return data
  },

  async get(id: number): Promise<Task> {
    const { data } = await http.get<Resource<Task>>(`/tasks/${id}`)
    return data.data
  },

  async create(payload: TaskPayload): Promise<Task> {
    const { data } = await http.post<Resource<Task>>('/tasks', payload)
    return data.data
  },

  async update(id: number, payload: Partial<TaskPayload>): Promise<Task> {
    const { data } = await http.patch<Resource<Task>>(`/tasks/${id}`, payload)
    return data.data
  },

  async changeStatus(id: number, status: TaskStatus): Promise<Task> {
    const { data } = await http.patch<Resource<Task>>(`/tasks/${id}/status`, { status })
    return data.data
  },

  async comments(id: number): Promise<Comment[]> {
    const { data } = await http.get<Paginated<Comment>>(`/tasks/${id}/comments`)
    return data.data
  },

  async addComment(id: number, body: string): Promise<Comment> {
    const { data } = await http.post<Resource<Comment>>(`/tasks/${id}/comments`, { body })
    return data.data
  },

  async activities(id: number): Promise<TaskActivity[]> {
    const { data } = await http.get<{ data: TaskActivity[] }>(`/tasks/${id}/activities`)
    return data.data
  },
}