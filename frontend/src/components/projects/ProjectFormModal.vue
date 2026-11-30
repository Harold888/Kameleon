<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { isAxiosError } from 'axios'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseInput from '@/components/ui/BaseInput.vue'
import BaseModal from '@/components/ui/BaseModal.vue'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import BaseTextarea from '@/components/ui/BaseTextarea.vue'
import { projectsService } from '@/services/projectsService'
import { useToastStore } from '@/stores/toast'
import type { ValidationErrorResponse } from '@/types/api'
import type { Project, ProjectStatus } from '@/types/models'
import type { SelectOption } from '@/types/ui'

const props = defineProps<{ open: boolean; project: Project | null }>()
const emit = defineEmits<{ close: []; saved: [] }>()

const toast = useToastStore()
const isEdit = computed(() => props.project !== null)

const form = reactive<{ name: string; description: string; status: ProjectStatus }>({
  name: '',
  description: '',
  status: 'activo',
})
const errors = reactive<{ name?: string; description?: string; status?: string }>({})
const saving = ref(false)
const confirmingDelete = ref(false)

const statusOptions: SelectOption[] = [
  { value: 'activo', label: 'Activo' },
  { value: 'archivado', label: 'Archivado' },
]

watch(
  () => props.open,
  (isOpen) => {
    if (!isOpen) return
    form.name = props.project?.name ?? ''
    form.description = props.project?.description ?? ''
    form.status = props.project?.status.value ?? 'activo'
    errors.name = errors.description = errors.status = undefined
    confirmingDelete.value = false
  },
)

function validate(): boolean {
  errors.name = undefined
  if (form.name.trim() === '') errors.name = 'El nombre del proyecto es obligatorio.'
  else if (form.name.length > 150) errors.name = 'El nombre no puede superar los 150 caracteres.'
  return !errors.name
}

async function submit(): Promise<void> {
  if (!validate()) return
  saving.value = true

  const payload = {
    name: form.name.trim(),
    description: form.description.trim() || null,
    status: form.status,
  }

  try {
    if (props.project) {
      await projectsService.update(props.project.id, payload)
      toast.push('Proyecto actualizado.')
    } else {
      await projectsService.create(payload)
      toast.push('Proyecto creado.')
    }
    emit('saved')
  } catch (error) {
    if (isAxiosError<ValidationErrorResponse>(error) && error.response?.status === 422) {
      const serverErrors = error.response.data.errors
      errors.name = serverErrors.name?.[0]
      errors.description = serverErrors.description?.[0]
      errors.status = serverErrors.status?.[0]
    } else {
      toast.push('No se pudo guardar el proyecto.', 'error')
    }
  } finally {
    saving.value = false
  }
}

async function remove(): Promise<void> {
  if (!props.project) return
  if (!confirmingDelete.value) {
    confirmingDelete.value = true
    return
  }

  saving.value = true
  try {
    await projectsService.remove(props.project.id)
    toast.push('Proyecto eliminado.')
    emit('saved')
  } catch {
    toast.push('No se pudo eliminar el proyecto.', 'error')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <BaseModal :open="props.open" :title="isEdit ? 'Editar proyecto' : 'Nuevo proyecto'" @close="emit('close')">
    <form class="space-y-4" novalidate @submit.prevent="submit">
      <BaseInput v-model="form.name" label="Nombre" :error="errors.name" />
      <BaseTextarea v-model="form.description" label="Descripción" :error="errors.description" />
      <BaseSelect v-model="form.status" label="Estado" :options="statusOptions" :error="errors.status" />

      <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
        <BaseButton v-if="isEdit" variant="danger" :disabled="saving" @click="remove">
          {{ confirmingDelete ? '¿Confirmar eliminación?' : 'Eliminar' }}
        </BaseButton>
        <div class="ml-auto flex gap-2">
          <BaseButton variant="secondary" @click="emit('close')">Cancelar</BaseButton>
          <BaseButton type="submit" :loading="saving">{{ isEdit ? 'Guardar cambios' : 'Crear proyecto' }}</BaseButton>
        </div>
      </div>
    </form>
  </BaseModal>
</template>