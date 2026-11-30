<script setup lang="ts">
import { nextTick, onBeforeUnmount, ref, useId, watch } from 'vue'

const props = withDefaults(defineProps<{ open: boolean; title: string; size?: 'md' | 'xl' }>(), { size: 'md' })
const emit = defineEmits<{ close: [] }>()

const titleId = useId()
const panel = ref<HTMLElement | null>(null)

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') emit('close')
}

watch(
    () => props.open,
    async (isOpen) => {
        if (isOpen) {
            document.addEventListener('keydown', onKeydown)
            document.body.style.overflow = 'hidden'
            await nextTick()
            panel.value?.querySelector<HTMLElement>('input, textarea, select, button')?.focus()
        } else {
            document.removeEventListener('keydown', onKeydown)
            document.body.style.overflow = ''
        }
    },
)

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown)
    document.body.style.overflow = ''
})
</script>

<template>
    <Teleport to="body">
        <div v-if="props.open" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50" aria-hidden="true" @click="emit('close')" />
            <div ref="panel" role="dialog" aria-modal="true" :aria-labelledby="titleId" :class="[
                'relative max-h-[90vh] w-full overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-slate-800',
                props.size === 'xl' ? 'max-w-4xl' : 'max-w-lg',
            ]">
                <div class="mb-5 flex items-center justify-between">
                    <h2 :id="titleId" class="text-lg font-semibold text-slate-900 dark:text-white">{{ props.title }}
                    </h2>
                    <button type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                        aria-label="Cerrar" @click="emit('close')">
                        ✕
                    </button>
                </div>
                <slot />
            </div>
        </div>
    </Teleport>
</template>