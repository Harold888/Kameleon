<script setup lang="ts">
type Tone = 'slate' | 'blue' | 'amber' | 'emerald' | 'red'

const props = withDefaults(defineProps<{ label: string; value: number; tone?: Tone }>(), { tone: 'slate' })

const tones: Record<Tone, string> = {
  slate: 'border-slate-200 text-slate-700',
  blue: 'border-blue-200 text-blue-700',
  amber: 'border-amber-200 text-amber-700',
  emerald: 'border-emerald-200 text-emerald-700',
  red: 'border-red-200 text-red-700',
}
</script>

<template>
  <div :class="['rounded-xl border-l-4 bg-white p-5 shadow-sm dark:bg-slate-800', tones[props.tone]]">
    <p class="text-sm text-slate-500 dark:text-slate-400">{{ props.label }}</p>
    <p class="mt-1 text-3xl font-semibold">{{ props.value }}</p>
  </div>
</template>