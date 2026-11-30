<script setup lang="ts">
import type { Labeled, TaskStatus } from '@/types/models'

defineProps<{ status: Labeled<TaskStatus> }>()

const styles: Record<TaskStatus, string> = {
  pendiente: 'bg-slate-100 text-slate-700',
  en_progreso: 'bg-blue-100 text-blue-700',
  en_revision: 'bg-amber-100 text-amber-800',
  completada: 'bg-emerald-100 text-emerald-700',
}
</script>

<template>
  <span :class="['inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium', styles[status.value]]">
    {{ status.label }}
  </span>
</template>