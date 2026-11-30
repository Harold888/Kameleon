<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { isAxiosError } from 'axios'
import KanbanColumn from '@/components/board/KanbanColumn.vue'
import { TASK_STATUS_COLUMNS, TASK_STATUS_LABELS } from '@/constants/tasks'
import { projectsService } from '@/services/projectsService'
import { tasksService } from '@/services/tasksService'
import { useToastStore } from '@/stores/toast'
import type { Project, Task, TaskStatus } from '@/types/models'
import BaseButton from '@/components/ui/BaseButton.vue'
import TaskModal from '@/components/tasks/TaskModal.vue'
import { useAuthStore } from '@/stores/auth'

const props = defineProps<{ id: number }>()

const toast = useToastStore()
const auth = useAuthStore()
const modalOpen = ref(false)
const selectedTaskId = ref<number | null>(null)

function openTask(task: Task | null): void {
    selectedTaskId.value = task?.id ?? null
    modalOpen.value = true
}

async function onTaskSaved(): Promise<void> {
    modalOpen.value = false
    const page = await tasksService.list({ project_id: props.id, per_page: 100 })
    tasks.value = page.data
}
const project = ref<Project | null>(null)
const tasks = ref<Task[]>([])
const loading = ref(true)
const error = ref<string | null>(null)
const draggingTask = ref<Task | null>(null)

const columns = computed(() =>
    TASK_STATUS_COLUMNS.map((column) => ({
        ...column,
        tasks: tasks.value.filter((task) => task.status.value === column.value),
    })),
)

async function load(): Promise<void> {
    loading.value = true
    error.value = null
    try {
        const [projectData, taskPage] = await Promise.all([
            projectsService.get(props.id),
            tasksService.list({ project_id: props.id, per_page: 100 }),
        ])
        project.value = projectData
        tasks.value = taskPage.data
    } catch {
        error.value = 'No pudimos cargar el proyecto.'
    } finally {
        loading.value = false
    }
}

function replaceTask(updated: Task): void {
    tasks.value = tasks.value.map((task) => (task.id === updated.id ? updated : task))
}

async function moveTask(task: Task, to: TaskStatus): Promise<void> {
    if (task.status.value === to) return

    if (!task.allowed_transitions.includes(to)) {
        toast.push(`No se puede mover de "${task.status.label}" a "${TASK_STATUS_LABELS[to]}".`, 'error')
        return
    }

    const previous = task
    replaceTask({ ...task, status: { value: to, label: TASK_STATUS_LABELS[to] }, allowed_transitions: [] })

    try {
        replaceTask(await tasksService.changeStatus(task.id, to))
    } catch (e) {
        replaceTask(previous)
        const message = isAxiosError<{ message?: string }>(e) ? e.response?.data?.message : undefined
        toast.push(message ?? 'No se pudo cambiar el estado.', 'error')
    }
}

function onDrop(status: TaskStatus): void {
    if (draggingTask.value) void moveTask(draggingTask.value, status)
    draggingTask.value = null
}

function canDropOn(status: TaskStatus): boolean {
    return draggingTask.value?.allowed_transitions.includes(status) ?? false
}

onMounted(load)
</script>

<template>
    <div class="space-y-6">
        <RouterLink :to="{ name: 'projects' }" class="text-sm text-slate-500 hover:text-brand-700">← Proyectos
        </RouterLink>

        <div v-if="loading" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div v-for="n in 4" :key="n" class="h-64 animate-pulse rounded-xl bg-slate-200 dark:bg-slate-700" />
        </div>

        <div v-else-if="error" role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ error }}
        </div>

        <template v-else-if="project">
            <header class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">{{ project.name }}</h1>
                    <p class="mt-1 max-w-3xl text-sm text-slate-500">{{ project.description ?? 'Sin descripción' }}</p>
                </div>
                <BaseButton v-if="auth.isAdmin && project.status.value === 'activo'" @click="openTask(null)">
                    + Nueva tarea
                </BaseButton>
            </header>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <KanbanColumn v-for="column in columns" :key="column.value" :status="column.value" :label="column.label"
                    :tasks="column.tasks" :dragging="draggingTask !== null" :can-drop="canDropOn(column.value)"
                    @dragstart="(task) => (draggingTask = task)" @dragend="draggingTask = null" @drop="onDrop"
                    @move="moveTask" @open="openTask" />
            </div>
        </template>
        <TaskModal :open="modalOpen" :task-id="selectedTaskId" :project-id="props.id" @close="modalOpen = false"
            @saved="onTaskSaved" />
    </div>
</template>