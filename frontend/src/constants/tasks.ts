import type { TaskStatus } from '@/types/models'

export const TASK_STATUS_COLUMNS: ReadonlyArray<{ value: TaskStatus; label: string }> = [
  { value: 'pendiente', label: 'Pendiente' },
  { value: 'en_progreso', label: 'En progreso' },
  { value: 'en_revision', label: 'En revisión' },
  { value: 'completada', label: 'Completada' },
]

export const TASK_STATUS_LABELS: Record<TaskStatus, string> = {
  pendiente: 'Pendiente',
  en_progreso: 'En progreso',
  en_revision: 'En revisión',
  completada: 'Completada',
}