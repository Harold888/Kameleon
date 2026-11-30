import type { Task, TaskStatus, User, ProjectStatus, TaskPriority } from './models'

export interface ProjectFilters {
  search?: string
  status?: ProjectStatus
  page?: number
  per_page?: number
}
export interface Paginated<T> {
  data: T[]
  links: {
    first: string | null
    last: string | null
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}

export interface Resource<T> {
  data: T
}

export interface ValidationErrorResponse {
  message: string
  errors: Record<string, string[]>
}

export interface LoginPayload {
  email: string
  password: string
}

export interface AuthResponse {
  access_token: string
  token_type: 'bearer'
  expires_in: number
  user: User
}

export interface DashboardStats {
  tasks_by_status: Array<{ value: TaskStatus; label: string; total: number }>
  overdue_count: number
  upcoming_tasks: Task[]
}

export interface ProjectPayload {
  name: string
  description: string | null
  status: ProjectStatus
}

export interface TaskFilters {
  status?: TaskStatus
  priority?: TaskPriority
  project_id?: number
  assigned_to?: number
  search?: string
  page?: number
  per_page?: number
}

export interface TaskPayload {
  title: string
  description: string | null
  priority: TaskPriority
  due_date: string | null
  project_id?: number
  assigned_to?: number | null
}