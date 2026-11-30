<script setup lang="ts">
import { computed, onMounted } from 'vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import StatCard from '@/components/dashboard/StatCard.vue'
import PriorityBadge from '@/components/tasks/PriorityBadge.vue'
import StatusBadge from '@/components/tasks/StatusBadge.vue'
import { useAsync } from '@/composables/useAsync'
import { dashboardService } from '@/services/dashboardService'
import { useAuthStore } from '@/stores/auth'
import type { TaskStatus } from '@/types/models'
import { formatDueDate } from '@/utils/format'

const auth = useAuthStore()
const { data: stats, loading, error, run: load } = useAsync(dashboardService.get)

const tones: Record<TaskStatus, 'slate' | 'blue' | 'amber' | 'emerald'> = {
  pendiente: 'slate',
  en_progreso: 'blue',
  en_revision: 'amber',
  completada: 'emerald',
}

const firstName = computed(() => auth.user?.name.split(' ')[0] ?? '')

onMounted(load)
</script>

<template>
  <div class="space-y-8">
    <header>
      <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Hola, {{ firstName }}</h1>
      <p class="text-sm text-slate-500">
        {{ auth.isAdmin ? 'Resumen de todo el equipo.' : 'Resumen de tus tareas asignadas.' }}
      </p>
    </header>

    <div v-if="loading" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5" aria-busy="true">
      <div v-for="n in 5" :key="n" class="h-24 animate-pulse rounded-xl bg-slate-200 dark:bg-slate-700" />
    </div>

    <div
      v-else-if="error"
      role="alert"
      class="flex items-center justify-between rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
    >
      <span>{{ error }}</span>
      <BaseButton variant="secondary" @click="load">Reintentar</BaseButton>
    </div>

    <template v-else-if="stats">
      <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5" aria-label="Tareas por estado">
        <StatCard
          v-for="item in stats.tasks_by_status"
          :key="item.value"
          :label="item.label"
          :value="item.total"
          :tone="tones[item.value]"
        />
        <StatCard label="Vencidas" :value="stats.overdue_count" tone="red" />
      </section>

      <section class="rounded-xl bg-white p-6 shadow-sm dark:bg-slate-800">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Próximas a vencer</h2>
        <p class="text-sm text-slate-500">Tareas abiertas con fecha límite en los próximos 7 días.</p>

        <ul v-if="stats.upcoming_tasks.length" class="mt-4 divide-y divide-slate-100 dark:divide-slate-700">
          <li
            v-for="task in stats.upcoming_tasks"
            :key="task.id"
            class="flex flex-wrap items-center justify-between gap-2 py-3"
          >
            <div class="min-w-0">
              <p class="truncate font-medium text-slate-900 dark:text-white">{{ task.title }}</p>
              <p class="text-xs text-slate-500">
                {{ task.project?.name }} · {{ task.assignee?.name ?? 'Sin asignar' }}
              </p>
            </div>
            <div class="flex items-center gap-3">
              <PriorityBadge :priority="task.priority" />
              <StatusBadge :status="task.status" />
              <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                {{ formatDueDate(task.due_date) }}
              </span>
            </div>
          </li>
        </ul>
        <p v-else class="mt-6 text-center text-sm text-slate-500">No hay tareas próximas a vencer.</p>
      </section>
    </template>
  </div>
</template>