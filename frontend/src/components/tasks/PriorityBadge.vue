<script setup lang="ts">
import type { Labeled, TaskPriority } from '@/types/models'

defineProps<{ priority: Labeled<TaskPriority> }>()

const styles: Record<TaskPriority, string> = {
  baja: 'text-slate-500',
  media: 'text-blue-600',
  alta: 'text-orange-600',
  critica: 'text-red-600 font-semibold',
}
</script>

<template>
  <span :class="['inline-flex items-center gap-1 text-xs', styles[priority.value]]">
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true" />
    {{ priority.label }}
  </span>
</template>