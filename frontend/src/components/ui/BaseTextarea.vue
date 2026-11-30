<script setup lang="ts">
import { useId } from 'vue'

const model = defineModel<string>({ required: true })
const props = defineProps<{ label: string; error?: string; rows?: number }>()
const id = useId()
</script>

<template>
  <div class="space-y-1.5">
    <label :for="id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">{{ props.label }}</label>
    <textarea
      :id="id"
      v-model="model"
      :rows="props.rows ?? 3"
      :aria-invalid="props.error ? 'true' : undefined"
      class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 focus:outline-none aria-invalid:border-red-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
    />
    <p v-if="props.error" class="text-sm text-red-600">{{ props.error }}</p>
  </div>
</template>