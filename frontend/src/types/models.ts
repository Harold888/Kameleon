export type UserRole = 'admin' | 'member'
export type ProjectStatus = 'activo' | 'archivado'
export type TaskStatus = 'pendiente' | 'en_progreso' | 'en_revision' | 'completada'
export type TaskPriority = 'baja' | 'media' | 'alta' | 'critica'

export interface Labeled<T extends string> {
  value: T
  label: string
}

export interface User {
  id: number
  name: string
  email: string
  role: Labeled<UserRole>
  avatar: string | null
}

export interface Project {
  id: number
  name: string
  description: string | null
  status: Labeled<ProjectStatus>
  owner?: User
  tasks_count?: number
  created_at: string
  updated_at: string
}

export interface Task {
  id: number
  title: string
  description: string | null
  status: Labeled<TaskStatus>
  priority: Labeled<TaskPriority>
  allowed_transitions: TaskStatus[]
  due_date: string | null
  is_overdue: boolean
  completed_at: string | null
  project?: Project
  assignee?: User | null
  comments_count?: number
  created_at: string
  updated_at: string
}

export interface Comment {
  id: number
  body: string
  author?: User
  created_at: string
}

export interface TaskActivity {
  id: number
  from_status: Labeled<TaskStatus> | null
  to_status: Labeled<TaskStatus>
  user?: User | null
  created_at: string
}