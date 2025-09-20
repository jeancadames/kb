<script setup>
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import utc from "dayjs/plugin/utc"

dayjs.extend(utc)

const props = defineProps({
    appointments: {
        type: Array
    },
})

const destroyAppointment = (id) => {
router.delete(route('appointments.destroy', id), { preserveScroll: true })
}

const canCancel = (date) => {
    console.log(dayjs.utc(date).diff(dayjs.utc(), 'minute') >= 24 * 60)
  // true si faltan >= 24 horas; false si faltan < 24h o ya pasó
  return dayjs.utc(date).diff(dayjs.utc(), 'minute') >= 24 * 60
}

</script>

<template>
    <Head title="Cancelar citas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl text-center font-semibold leading-tight text-gray-800">
                Cancelar citas
            </h2>
        </template>
        <template #default>
            <div v-if="appointments.data" v-for="appointment in appointments.data">
                <div class="flex py-2 border-b border-gray-300 items-center justify-center gap-4">
                    <div class="w-16 h-16">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-full w-full">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div class="py-2">
                    <div class="flex flex-col">
                        <div class="flex items-center justify-between">
                            <h1 class="font-bold text-3xl">
                                {{ appointment.doctor.specialty }}
                            </h1>
                            <button
                            v-if="canCancel(appointment.appointment_at)"  
                            @click="destroyAppointment(appointment.id)" type="submit" class="p-2 rounded hover:bg-gray-100">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75 14.25 12m0 0 2.25 2.25M14.25 12l2.25-2.25M14.25 12 12 14.25m-2.58 4.92-6.374-6.375a1.125 1.125 0 0 1 0-1.59L9.42 4.83c.21-.211.497-.33.795-.33H19.5a2.25 2.25 0 0 1 2.25 2.25v10.5a2.25 2.25 0 0 1-2.25 2.25h-9.284c-.298 0-.585-.119-.795-.33Z" />
                                </svg>
                            </button>
                        </div>
                        <div class="py-4 flex gap-4">
                            <span class="bg-gray-200 p-2 rounded-3xl">
                                {{ dayjs(appointment.appointment_at).format("MMM D, YYYY") }}
                            </span>
                            <span class="bg-gray-200 p-2 rounded-3xl">
                                {{ dayjs.utc(appointment.appointment_at).format("HH:mm A") }}
                            </span>
                        </div>
                        <div>
                            {{ appointment.doctor.name }}
                        </div>
                        <div>
                            Consultorio - {{ appointment.doctor.room }}
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template #footer>
            <div class="flex flex-col items-center justify-center">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                    <span class="font-bold">
                        IMPORTANTE - 
                    </span>
                    Citas solo podran ser canceladas antes de 24 horas de la fecha y hora programada
                </div>
                <div class="flex items-center justify-center md:justify-end">
                    <Pagination :links="appointments.links" />
                </div>
                <Link class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold tracking-widest disabled:text-gray-100 disabled:bg-gray-300 text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900" :href="route('dashboard')">
                    Volver al menu principal
                </Link>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
