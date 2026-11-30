import type { Paginated, ProjectFilters } from '@/types/api'
import type { Project } from '@/types/models'
import { http } from './http'

export const projectsService = {
  async list(filters: ProjectFilters = {}): Promise<Paginated<Project>> {
    const { data } = await http.get<Paginated<Project>>('/projects', { params: filters })
    return data
  },
}