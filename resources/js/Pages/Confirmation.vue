<script setup>
import PrimaryButton from '@/Components/PrimaryButton.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import utc from "dayjs/plugin/utc"

dayjs.extend(utc)

const props = defineProps({
    created_appointment: {
        type: Object
    },
})
console.log(props)
</script>

<template>
    <Head title="Cita programada" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl text-center font-semibold leading-tight text-gray-800">
                Cita programada
            </h2>
        </template>
        <template #default>
            <div>
                <div class="flex py-2 border-y border-gray-300 items-center justify-center gap-4">
                    <div class="w-16 h-16">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-full w-full">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div class="py-2">
                        <div class="flex flex-col">
                        <h1 class="font-bold text-3xl">
                            {{ created_appointment.doctor.specialty }}
                        </h1>
                        <div class="py-4 flex gap-4">
                            <span class="bg-gray-200 p-2 rounded-3xl">
                                {{ dayjs(created_appointment.appointment_at).format("MMM D, YYYY") }}
                            </span>
                            <span class="bg-gray-200 p-2 rounded-3xl">
                                {{ dayjs.utc(created_appointment.appointment_at).format("HH:mm A") }}
                            </span>
                        </div>
                        <div>
                            {{ created_appointment.doctor.name }}
                        </div>
                        <div>
                            Consultorio - {{ created_appointment.doctor.room }}
                        </div>
                    </div>
                </div>
                <div class="mt-8">
                    <p class="text-center">
                        Por favor recuerde llegar 20 minutos antes para proceder con el pago de la misma.
                    </p>
                </div>
            </div>
        </template>
        <template #footer>
            <div class="flex items-center justify-center">
                <Link class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold tracking-widest disabled:text-gray-100 disabled:bg-gray-300 text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900" :href="route('dashboard')">
                    Volver al menu principal
                </Link>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
