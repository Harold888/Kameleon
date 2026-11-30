<script setup lang="ts">
import { useToastStore } from '@/stores/toast'

const toast = useToastStore()
</script>

<template>
  <div class="fixed right-4 bottom-4 z-50 flex w-80 flex-col gap-2" aria-live="polite" role="status">
    <div
      v-for="item in toast.toasts"
      :key="item.id"
      :class="[
        'flex items-start justify-between gap-3 rounded-lg px-4 py-3 text-sm shadow-lg',
        item.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white',
      ]"
    >
      <span>{{ item.message }}</span>
      <button type="button" class="opacity-80 hover:opacity-100" aria-label="Cerrar aviso" @click="toast.dismiss(item.id)">
        ✕
      </button>
    </div>
  </div>
</template>