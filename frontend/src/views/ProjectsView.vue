<script setup lang="ts">
import { onMounted, reactive, toRef, watch } from 'vue'
import { useRouter } from 'vue-router'
import BaseInput from '@/components/ui/BaseInput.vue'
import BasePagination from '@/components/ui/BasePagination.vue'
import BaseSelect from '@/components/ui/BaseSelect.vue'
import DataTable from '@/components/ui/DataTable.vue'
import { useAsync } from '@/composables/useAsync'
import { useDebouncedRef } from '@/composables/useDebouncedRef'
import { projectsService } from '@/services/projectsService'
import type { Project, ProjectStatus } from '@/types/models'
import type { Column, SelectOption } from '@/types/ui'
import { formatDueDate } from '@/utils/format'
import { ref } from 'vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import ProjectFormModal from '@/components/projects/ProjectFormModal.vue'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()
const modalOpen = ref(false)
const editing = ref<Project | null>(null)

function openCreate(): void {
  editing.value = null
  modalOpen.value = true
}

function openEdit(project: Project): void {
  editing.value = project
  modalOpen.value = true
}

function onSaved(): void {
  modalOpen.value = false
  load()
}

const filters = reactive<{ search: string; status: ProjectStatus | ''; page: number }>({
  search: '',
  status: '',
  page: 1,
})

const search = useDebouncedRef(toRef(filters, 'search'))
const { data, loading, error, run } = useAsync(projectsService.list)

const statusOptions: SelectOption[] = [
  { value: 'activo', label: 'Activos' },
  { value: 'archivado', label: 'Archivados' },
]

const columns: Column<Project>[] = [
  { key: 'name', label: 'Proyecto' },
  { key: 'status', label: 'Estado' },
  { key: 'owner', label: 'Responsable', class: 'hidden md:table-cell' },
  { key: 'tasks_count', label: 'Tareas', class: 'text-right' },
  { key: 'created_at', label: 'Creado', class: 'hidden lg:table-cell' },
  ...(auth.isAdmin ? [{ key: 'id' as const, label: '', class: 'text-right' }] : []),
]

function load(): void {
  void run({
    search: search.value || undefined,
    status: filters.status || undefined,
    page: filters.page,
  })
}

watch([search, () => filters.status], () => {
  if (filters.page !== 1) {
    filters.page = 1
  } else {
    load()
  }
})

watch(() => filters.page, load)

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Proyectos</h1>
        <p class="text-sm text-slate-500">Todos los proyectos del equipo.</p>
      </div>
      <BaseButton v-if="auth.isAdmin" @click="openCreate">+ Nuevo proyecto</BaseButton>
    </header>

    <div class="grid gap-3 sm:grid-cols-[1fr_200px]">
      <BaseInput v-model="filters.search" label="Buscar proyecto" type="search" placeholder="Buscar por nombre…" />
      <BaseSelect v-model="filters.status" label="Estado" :options="statusOptions" placeholder="Todos" />
    </div>

    <div v-if="error" role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
      {{ error }}
    </div>

    <DataTable :rows="data?.data ?? []" :columns="columns" :loading="loading"
      empty-text="No se encontraron proyectos con esos filtros."
      @row-click="(project) => router.push({ name: 'project-detail', params: { id: project.id } })">
      <template #cell-id="{ row }">
        <BaseButton variant="ghost" @click.stop="openEdit(row)">Editar</BaseButton>
      </template>
      <template #cell-name="{ row }">
        <p class="font-medium text-slate-900 dark:text-white">{{ row.name }}</p>
        <p class="line-clamp-1 text-xs text-slate-500">{{ row.description ?? 'Sin descripción' }}</p>
      </template>
      <template #cell-status="{ row }">
        <span :class="[
          'inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium',
          row.status.value === 'activo' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600',
        ]">
          {{ row.status.label }}
        </span>
      </template>
      <template #cell-owner="{ row }">{{ row.owner?.name ?? '—' }}</template>
      <template #cell-created_at="{ row }">{{ formatDueDate(row.created_at.slice(0, 10)) }}</template>
    </DataTable>

    <BasePagination v-if="data" :meta="data.meta" @change="(page) => (filters.page = page)" />
    <ProjectFormModal :open="modalOpen" :project="editing" @close="modalOpen = false" @saved="onSaved" />
  </div>
</template>