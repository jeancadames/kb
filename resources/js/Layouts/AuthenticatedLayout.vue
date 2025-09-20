<script setup>
import { ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link, router } from '@inertiajs/vue3'
import PrimaryButton from '@/Components/PrimaryButton.vue'

const logout = () => {
    router.post(route('logout'));
};

</script>

<template>
  <!-- Contenedor raíz: ocupa toda la pantalla y evita scroll del body -->
  <div class="h-screen flex flex-col overflow-hidden">
    <!-- HEADER (no se desplaza) -->
    <header class="shrink-0">
      <div class="h-10 w-full bg-black"></div>

      <nav class="border-b border-gray-100 bg-gray-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex h-16 justify-end">
            <!-- Menú de usuario -->
            <Dropdown class="mt-2" align="right" width="60">
              <template #trigger>
                <button
                  class="inline-flex items-center justify-center rounded-full p-2 transition duration-150 ease-in-out bg-white h-10 w-10 focus:outline-none"
                >
                  <img src="https://www.transparentpng.com/download/user/gray-user-profile-icon-png-fP8Q1P.png" alt="" />
                </button>
              </template>

              <template #content>
                <div class="w-60">
                  <div class="block px-4 py-2 text-xs border-b text-gray-400">Paciente</div>

                  <div>
                    <DropdownLink class="flex pl-2 gap-2 items-center justify-start" :href="route('appointments.index')">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                      </svg>
                      Agendar cita
                    </DropdownLink>
                  </div>

                  <div>
                    <DropdownLink class="flex pl-2 gap-2 items-center justify-start" :href="route('delete-appointments')">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 10.5h-6m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                      </svg>
                      Cancelar cita
                    </DropdownLink>
                  </div>

                  <div>
                    <DropdownLink class="flex pl-2 gap-2 items-center justify-start" :href="route('history')">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                      </svg>
                      Ver historial
                    </DropdownLink>
                  </div>

                  <div>
                    <DropdownLink 
                        :href="route('logout')" 
                        method="post" class="flex pl-2 gap-2 items-center justify-start border-t">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" />
                      </svg>
                      Salir de la cuenta
                    </DropdownLink>
                  </div>
                </div>
              </template>
            </Dropdown>
          </div>
        </div>
      </nav>

      <!-- Encabezado de página opcional -->
      <div v-if="$slots.header" class="bg-white shadow">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <slot name="header" />
          <p class="text-center mt-4 leading-tight text-gray-800">
            <slot name="header-p" />
          </p>
        </div>
      </div>
    </header>

    <!-- MAIN (ocupa el resto y SOLO él tiene scroll) -->
    <main class="flex-1 min-h-0 overflow-y-auto">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
        <slot />
      </div>
    </main>

    <!-- FOOTER (no se desplaza) -->
    <footer class="shrink-0 border-t">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8 pb-8">
        <slot name="footer" />
      </div>
    </footer>
  </div>
</template>
