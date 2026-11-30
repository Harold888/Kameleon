<script setup lang="ts" generic="T extends { id: number }">
import type { Column } from '@/types/ui'

defineProps<{
  rows: T[]
  columns: Column<T>[]
  loading?: boolean
  emptyText?: string
}>()

const emit = defineEmits<{ rowClick: [row: T] }>()
</script>

<template>
  <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
      <thead class="bg-slate-50 dark:bg-slate-800/60">
        <tr>
          <th
            v-for="column in columns"
            :key="column.key"
            scope="col"
            :class="['px-4 py-3 text-left text-xs font-semibold tracking-wide text-slate-500 uppercase', column.class]"
          >
            {{ column.label }}
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
        <template v-if="loading">
          <tr v-for="n in 5" :key="n">
            <td v-for="column in columns" :key="column.key" class="px-4 py-4">
              <div class="h-4 animate-pulse rounded bg-slate-200 dark:bg-slate-700" />
            </td>
          </tr>
        </template>
        <tr v-else-if="rows.length === 0">
          <td :colspan="columns.length" class="px-4 py-12 text-center text-sm text-slate-500">
            {{ emptyText ?? 'No hay resultados.' }}
          </td>
        </tr>
        <tr
          v-for="row in rows"
          v-else
          :key="row.id"
          class="cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700/50"
          @click="emit('rowClick', row)"
        >
          <td v-for="column in columns" :key="column.key" :class="['px-4 py-3 text-sm', column.class]">
            <slot :name="`cell-${column.key}`" :row="row">
              {{ row[column.key] }}
            </slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>