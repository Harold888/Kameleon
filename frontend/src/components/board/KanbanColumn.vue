<script setup lang="ts">
import { ref } from 'vue'
import TaskCard from './TaskCard.vue'
import type { Task, TaskStatus } from '@/types/models'

const props = defineProps<{
  status: TaskStatus
  label: string
  tasks: Task[]
  canDrop: boolean
  dragging: boolean
}>()

const emit = defineEmits<{
  drop: [status: TaskStatus]
  dragstart: [task: Task]
  dragend: []
  move: [task: Task, to: TaskStatus]
  open: [task: Task]
}>()

const isOver = ref(false)

function onDrop(): void {
  isOver.value = false
  if (props.canDrop) emit('drop', props.status)
}
</script>

<template>
  <section
    :class="[
      'flex min-h-64 flex-col rounded-xl bg-slate-100 p-3 transition dark:bg-slate-800/50',
      props.dragging && !props.canDrop ? 'opacity-40' : '',
      isOver && props.canDrop ? 'ring-2 ring-brand-500' : '',
    ]"
    :aria-label="`Columna ${props.label}`"
    @dragover.prevent="isOver = true"
    @dragleave="isOver = false"
    @drop.prevent="onDrop"
  >
    <header class="mb-3 flex items-center justify-between px-1">
      <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ props.label }}</h2>
      <span class="rounded-full bg-white px-2 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-700 dark:text-slate-300">
        {{ props.tasks.length }}
      </span>
    </header>

    <div class="flex flex-1 flex-col gap-2">
      <TaskCard
        v-for="task in props.tasks"
        :key="task.id"
        :task="task"
        @dragstart="(t) => emit('dragstart', t)"
        @dragend="emit('dragend')"
        @move="(t, to) => emit('move', t, to)"
        @open="(t) => emit('open', t)"
      />
      <p v-if="props.tasks.length === 0" class="py-6 text-center text-xs text-slate-400">Sin tareas</p>
    </div>
  </section>
</template>