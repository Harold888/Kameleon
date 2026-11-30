<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { isAxiosError } from 'axios'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseTextarea from '@/components/ui/BaseTextarea.vue'
import StatusBadge from '@/components/tasks/StatusBadge.vue'
import { tasksService } from '@/services/tasksService'
import { usersService } from '@/services/usersService'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'
import type { TaskPayload, ValidationErrorResponse } from '@/types/api'
import type { Comment, Task, TaskActivity, TaskPriority, User } from '@/types/models'
import type { SelectOption } from '@/types/ui'
import { formatDateTime } from '@/utils/format'

const props = defineProps<{ open: boolean; taskId: number | null; projectId: number }>()
const emit = defineEmits<{ close: []; saved: [] }>()

const auth = useAuthStore()
const toast = useToastStore()

const task = ref<Task | null>(null)
const comments = ref<Comment[]>([])
const activities = ref<TaskActivity[]>([])
const users = ref<User[]>([])
const loading = ref(false)
const saving = ref(false)
const newComment = ref('')
const commenting = ref(false)

const form = reactive({
  title: '',
  description: '',
  priority: 'media' as TaskPriority,
  due_date: '',
  assigned_to: '',
})
const errors = reactive<Partial<Record<keyof typeof form, string>>>({})

const isEdit = computed(() => props.taskId !== null)
const canAssign = computed(() => auth.isAdmin)
const canComment = computed(() => auth.isAdmin || task.value?.assignee?.id === auth.user?.id)

const priorityOptions: SelectOption[] = [
  { value: 'baja', label: 'Baja' },
  { value: 'media', label: 'Media' },
  { value: 'alta', label: 'Alta' },
  { value: 'critica', label: 'Crítica' },
]
const userOptions = computed<SelectOption[]>(() =>
  users.value.map((user) => ({ value: String(user.id), label: user.name })),
)

function resetForm(): void {
  form.title = task.value?.title ?? ''
  form.description = task.value?.description ?? ''
  form.priority = task.value?.priority.value ?? 'media'
  form.due_date = task.value?.due_date ?? ''
  form.assigned_to = task.value?.assignee ? String(task.value.assignee.id) : ''
  Object.keys(errors).forEach((key) => (errors[key as keyof typeof form] = undefined))
}

watch(
  () => props.open,
  async (isOpen) => {
    if (!isOpen) return
    task.value = null
    comments.value = []
    activities.value = []
    newComment.value = ''
    loading.value = true

    try {
      const [taskData, commentList, activityList, userList] = await Promise.all([
        props.taskId ? tasksService.get(props.taskId) : Promise.resolve(null),
        props.taskId ? tasksService.comments(props.taskId) : Promise.resolve([]),
        props.taskId ? tasksService.activities(props.taskId) : Promise.resolve([]),
        canAssign.value ? usersService.list() : Promise.resolve([]),
      ])
      task.value = taskData
      comments.value = commentList
      activities.value = activityList
      users.value = userList
      resetForm()
    } catch {
      toast.push('No se pudo cargar la tarea.', 'error')
      emit('close')
    } finally {
      loading.value = false
    }
  },
)

function validate(): boolean {
  errors.title = undefined
  if (form.title.trim() === '') errors.title = 'El título de la tarea es obligatorio.'
  else if (form.title.length > 150) errors.title = 'El título no puede superar los 150 caracteres.'
  return !errors.title
}

async function submit(): Promise<void> {
  if (!validate()) return
  saving.value = true

  const payload: TaskPayload = {
    title: form.title.trim(),
    description: form.description.trim() || null,
    priority: form.priority,
    due_date: form.due_date || null,
  }

  if (canAssign.value) {
    payload.assigned_to = form.assigned_to ? Number(form.assigned_to) : null
    if (!isEdit.value) payload.project_id = props.projectId
  }

  try {
    if (props.taskId) {
      await tasksService.update(props.taskId, payload)
      toast.push('Tarea actualizada.')
    } else {
      await tasksService.create(payload)
      toast.push('Tarea creada.')
    }
    emit('saved')
  } catch (error) {
    if (isAxiosError<ValidationErrorResponse>(error) && error.response?.status === 422) {
      const serverErrors = error.response.data.errors
      errors.title = serverErrors.title?.[0]
      errors.description = serverErrors.description?.[0]
      errors.priority = serverErrors.priority?.[0]
      errors.due_date = serverErrors.due_date?.[0]
      errors.assigned_to = serverErrors.assigned_to?.[0]
    } else {
      toast.push('No se pudo guardar la tarea.', 'error')
    }
  } finally {
    saving.value = false
  }
}

async function sendComment(): Promise<void> {
  if (!props.taskId || newComment.value.trim() === '') return
  commenting.value = true
  try {
    const comment = await tasksService.addComment(props.taskId, newComment.value.trim())
    comments.value = [comment, ...comments.value]
    newComment.value = ''
  } catch {
    toast.push('No se pudo publicar el comentario.', 'error')
  } finally {
    commenting.value = false
  }
}
</script>

<template>
  <BaseModal :open="props.open" :title="isEdit ? 'Detalle de la tarea' : 'Nueva tarea'" size="xl" @close="emit('close')">
    <div v-if="loading" class="space-y-3" aria-busy="true">
      <div v-for="n in 4" :key="n" class="h-10 animate-pulse rounded-lg bg-slate-200 dark:bg-slate-700" />
    </div>

    <div v-else class="grid gap-8 lg:grid-cols-[1fr_320px]">
      <form class="space-y-4" novalidate @submit.prevent="submit">
        <StatusBadge v-if="task" :status="task.status" />
        <BaseInput v-model="form.title" label="Título" :error="errors.title" />
        <BaseTextarea v-model="form.description" label="Descripción" :rows="4" :error="errors.description" />
        <div class="grid gap-4 sm:grid-cols-2">
          <BaseSelect v-model="form.priority" label="Prioridad" :options="priorityOptions" :error="errors.priority" />
          <BaseInput v-model="form.due_date" label="Fecha límite" type="date" :error="errors.due_date" />
        </div>
        <BaseSelect
          v-if="canAssign"
          v-model="form.assigned_to"
          label="Asignar a"
          :options="userOptions"
          placeholder="Sin asignar"
          :error="errors.assigned_to"
        />
        <p v-else-if="task" class="text-sm text-slate-500">
          Asignada a <span class="font-medium">{{ task.assignee?.name ?? 'nadie' }}</span>
        </p>

        <div class="flex justify-end gap-2 pt-2">
          <BaseButton variant="secondary" @click="emit('close')">Cancelar</BaseButton>
          <BaseButton type="submit" :loading="saving">{{ isEdit ? 'Guardar cambios' : 'Crear tarea' }}</BaseButton>
        </div>
      </form>

      <aside v-if="isEdit" class="space-y-6 lg:border-l lg:border-slate-200 lg:pl-6 dark:lg:border-slate-700">
        <section>
          <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Comentarios</h3>
          <form v-if="canComment" class="mb-4 space-y-2" @submit.prevent="sendComment">
            <BaseTextarea v-model="newComment" label="Nuevo comentario" :rows="2" />
            <BaseButton type="submit" variant="secondary" :loading="commenting" :disabled="newComment.trim() === ''">
              Comentar
            </BaseButton>
          </form>
          <ul class="space-y-3">
            <li v-for="comment in comments" :key="comment.id" class="rounded-lg bg-slate-50 p-3 dark:bg-slate-700/50">
              <p class="text-sm text-slate-800 dark:text-slate-100">{{ comment.body }}</p>
              <p class="mt-1 text-xs text-slate-500">
                {{ comment.author?.name }} · {{ formatDateTime(comment.created_at) }}
              </p>
            </li>
            <li v-if="comments.length === 0" class="text-sm text-slate-400">Aún no hay comentarios.</li>
          </ul>
        </section>

        <section>
          <h3 class="mb-3 text-sm font-semibold text-slate-900 dark:text-white">Actividad</h3>
          <ol class="space-y-3 border-l-2 border-brand-200 pl-4">
            <li v-for="activity in activities" :key="activity.id" class="text-sm">
              <p class="text-slate-700 dark:text-slate-200">
                <span class="font-medium">{{ activity.user?.name ?? 'Sistema' }}</span>
                cambió el estado
                <template v-if="activity.from_status">de {{ activity.from_status.label }}</template>
                a <span class="font-medium">{{ activity.to_status.label }}</span>
              </p>
              <p class="text-xs text-slate-500">{{ formatDateTime(activity.created_at) }}</p>
            </li>
            <li v-if="activities.length === 0" class="text-sm text-slate-400">Sin cambios de estado todavía.</li>
          </ol>
        </section>
      </aside>
    </div>
  </BaseModal>
</template>