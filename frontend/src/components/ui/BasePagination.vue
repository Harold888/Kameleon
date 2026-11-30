<script setup lang="ts">
import BaseButton from './BaseButton.vue'

const props = defineProps<{
  meta: { current_page: number; last_page: number; total: number }
}>()

const emit = defineEmits<{ change: [page: number] }>()
</script>

<template>
  <nav
    v-if="props.meta.last_page > 1"
    class="flex items-center justify-between text-sm text-slate-600"
    aria-label="Paginación"
  >
    <p>Página {{ props.meta.current_page }} de {{ props.meta.last_page }} · {{ props.meta.total }} resultados</p>
    <div class="flex gap-2">
      <BaseButton
        variant="secondary"
        :disabled="props.meta.current_page <= 1"
        @click="emit('change', props.meta.current_page - 1)"
      >
        Anterior
      </BaseButton>
      <BaseButton
        variant="secondary"
        :disabled="props.meta.current_page >= props.meta.last_page"
        @click="emit('change', props.meta.current_page + 1)"
      >
        Siguiente
      </BaseButton>
    </div>
  </nav>
</template>