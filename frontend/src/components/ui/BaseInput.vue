<script setup lang="ts">
import { useId } from 'vue'

const model = defineModel<string>({ required: true })

const props = withDefaults(
  defineProps<{
    label: string
    type?: 'text' | 'email' | 'password' | 'date' | 'search'
    error?: string
    placeholder?: string
    autocomplete?: string
  }>(),
  { type: 'text' },
)

const id = useId()
const errorId = `${id}-error`
</script>

<template>
  <div class="space-y-1.5">
    <label :for="id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
      {{ props.label }}
    </label>
    <input
      :id="id"
      v-model="model"
      :type="props.type"
      :placeholder="props.placeholder"
      :autocomplete="props.autocomplete"
      :aria-invalid="props.error ? 'true' : undefined"
      :aria-describedby="props.error ? errorId : undefined"
      class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/30 focus:outline-none aria-invalid:border-red-500 aria-invalid:focus:ring-red-500/30 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
    />
    <p v-if="props.error" :id="errorId" class="text-sm text-red-600 dark:text-red-400">
      {{ props.error }}
    </p>
  </div>
</template>