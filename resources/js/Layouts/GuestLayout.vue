<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="h-10 w-full bg-black"></div>
  <div class="flex min-h-screen px-6 flex-col items-center bg-white pt-12">

    <!-- Logo con espacio -->
    <div class="mt-8 flex justify-center">
      <Link href="/">
        <img 
          src="https://sdmntprwestus.oaiusercontent.com/files/00000000-1f28-6230-9a71-7bbdf7225fca/raw?se=2025-09-14T00%3A32%3A56Z&sp=r&sv=2024-08-04&sr=b&scid=110f1419-0700-51a2-8617-b94ab7c3c8b9&skoid=c156db82-7a33-468f-9cdd-06af263ceec8&sktid=a48cca56-e6da-484e-a814-9c849652bcb3&skt=2025-09-13T20%3A21%3A40Z&ske=2025-09-14T20%3A21%3A40Z&sks=b&skv=2024-08-04&sig=CeUuwU9YlIECcXzYdgkMY0OsRi2zjThVM0En1KeVKxE%3D" 
          alt="Logo KB Citas Médicas"
          class="h-16 w-auto"
        />
      </Link>
    </div>

    <!-- Contenedor formulario -->
    <div
      class="mt-6 w-full overflow-hidden bg-white px-6 border border-gray-200 py-4 sm:max-w-md sm:rounded-lg"
    >
      <slot />
    </div>
  </div>
</template>

