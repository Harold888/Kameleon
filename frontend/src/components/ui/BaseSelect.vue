<script setup lang="ts">
import { useId } from 'vue'
import type { SelectOption } from '@/types/ui'

const model = defineModel<string>({ required: true })

const props = defineProps<{
  label: string
  options: SelectOption[]
  placeholder?: string
  error?: string
  hideLabel?: boolean
}>()

const id = useId()
</script>

<template>
  <div class="space-y-1.5">
    <label :for="id" :class="props.hideLabel ? 'sr-only' : 'block text-sm font-medium text-slate-700 dark:text-slate-200'">
      {{ props.label }}
    </label>
    <select
      :id="id"
      v-model="model"
      :aria-invalid="props.error ? 'true' : undefined"
      class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 focus:outline-none aria-invalid:border-red-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
    >
      <option v-if="props.placeholder" value="">{{ props.placeholder }}</option>
      <option v-for="option in props.options" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>
    <p v-if="props.error" class="text-sm text-red-600">{{ props.error }}</p>
  </div>
</template>