<script setup lang="ts">
import logo from '@/assets/logo.svg'
</script>

<template>
  <div class="flex min-h-screen items-center justify-center">
    <div class="text-center">
      <img :src="logo" alt="Kameleon" class="mx-auto h-16" />
      <button class="mt-6 rounded-lg bg-brand-700 px-4 py-2 font-medium text-white hover:bg-brand-800">
        Botón de marca
      </button>
    </div>
  </div>
</template>