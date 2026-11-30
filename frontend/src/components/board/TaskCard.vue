<script setup lang="ts">
import PriorityBadge from '@/components/tasks/PriorityBadge.vue'
import { TASK_STATUS_LABELS } from '@/constants/tasks'
import type { Task, TaskStatus } from '@/types/models'
import { formatDueDate } from '@/utils/format'

const props = defineProps<{ task: Task }>()
const emit = defineEmits<{
  dragstart: [task: Task]
  dragend: []
  move: [task: Task, to: TaskStatus]
  open: [task: Task]
}>()

function onDragStart(event: DragEvent): void {
  event.dataTransfer?.setData('text/plain', String(props.task.id))
  emit('dragstart', props.task)
}

function onSelect(event: Event): void {
  const select = event.target as HTMLSelectElement
  if (select.value) emit('move', props.task, select.value as TaskStatus)
  select.value = ''
}
</script>

<template>
  <article
    draggable="true"
    class="cursor-grab rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:shadow-md active:cursor-grabbing dark:border-slate-700 dark:bg-slate-800"
    @dragstart="onDragStart"
    @dragend="emit('dragend')"
  >
    <button
      type="button"
      class="block w-full text-left text-sm font-medium text-slate-900 hover:text-brand-700 dark:text-white"
      @click="emit('open', props.task)"
    >
      {{ props.task.title }}
    </button>

    <div class="mt-2 flex items-center justify-between gap-2">
      <PriorityBadge :priority="props.task.priority" />
      <span :class="['text-xs', props.task.is_overdue ? 'font-semibold text-red-600' : 'text-slate-500']">
        {{ formatDueDate(props.task.due_date) }}
      </span>
    </div>

    <div class="mt-3 flex items-center justify-between gap-2">
      <span class="truncate text-xs text-slate-500">{{ props.task.assignee?.name ?? 'Sin asignar' }}</span>
      <select
        v-if="props.task.allowed_transitions.length"
        class="rounded border border-slate-200 bg-transparent py-0.5 pr-6 pl-1 text-xs text-slate-600 dark:border-slate-600 dark:text-slate-300"
        :aria-label="`Mover la tarea ${props.task.title}`"
        @change="onSelect"
      >
        <option value="">Mover a…</option>
        <option v-for="status in props.task.allowed_transitions" :key="status" :value="status">
          {{ TASK_STATUS_LABELS[status] }}
        </option>
      </select>
    </div>
  </article>
</template>