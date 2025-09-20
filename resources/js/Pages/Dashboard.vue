<script setup>
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import utc from "dayjs/plugin/utc"

dayjs.extend(utc)

const props = defineProps({
    appointments: {
        type: Array
    },
})
console.log(props)
</script>

<template>
    <Head title="Citas agendadas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl text-center font-semibold leading-tight text-gray-800">
                Citas agendadas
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
                        <h1 class="font-bold text-3xl">
                            {{ appointment.doctor.specialty }}
                        </h1>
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
                <div class="flex items-center justify-center md:justify-end">
                    <Pagination :links="appointments.links" />
                </div>
                <Link class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold tracking-widest disabled:text-gray-100 disabled:bg-gray-300 text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900" :href="route('appointments.index')">
                    Agendar otra cita
                </Link>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
