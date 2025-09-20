<script setup>
import PrimaryButton from '@/Components/PrimaryButton.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import '@vuepic/vue-datepicker/dist/main.css'
import Calendar from '@/Components/Calendar.vue';
import dayjs from 'dayjs'
import utc from 'dayjs/plugin/utc'
dayjs.extend(utc)

const today = new Date()
const selectedDate = ref(null)

const props = defineProps({
    doctors: {
        type: Array
    },
    appointments: {
        type: Array
    },
})

const form = useForm({
    doctor_id: null,
    appointment_at: null,
})

const specialties = computed(() => {
  return [...new Set(props.doctors.map(d => d.specialty))]
})

console.log(props.appointments)

const formSection = ref('specialty')

const selectedSpecialty = ref('');
const selectedHour = ref('');

const handleSpecialty = (specialty) => {
    selectedSpecialty.value = specialty
    const selectedDoctor = props.doctors.find(doctor => doctor.specialty === specialty);
    form.doctor_id = selectedDoctor.id
}

watch(selectedDate, (newDate) => {
  console.log(newDate)
}, {immediate: true})

const timeSlots = [
    { value: '08:00', label: '8:00 AM' },
    { value: '08:30', label: '8:30 AM' },
    { value: '09:00', label: '9:00 AM' },
    { value: '09:30', label: '9:30 AM' },
    { value: '10:00', label: '10:00 AM' },
    { value: '10:30', label: '10:30 AM' },
    { value: '11:00', label: '11:00 AM' },
    { value: '11:30', label: '11:30 AM' },
    { value: '14:00', label: '2:00 PM' },
    { value: '14:30', label: '2:30 PM' },
    { value: '15:00', label: '3:00 PM' },
    { value: '15:30', label: '3:30 PM' },
    { value: '16:00', label: '4:00 PM' },
    { value: '16:30', label: '4:30 PM' },
    { value: '17:00', label: '5:00 PM' },
]

const dateKey = computed(() => {
  if (!selectedDate.value) return null
  return typeof selectedDate.value === 'string'
    ? selectedDate.value
    : dayjs(selectedDate.value).format('YYYY-MM-DD')
})

const takenSlots = computed(() => {
  if (!form.doctor_id || !dateKey.value) return new Set()

  const slots = (props.appointments ?? [])
    .filter(appointment => 
        appointment.doctor_id === form.doctor_id &&
        dayjs.utc(appointment.appointment_at).format('YYYY-MM-DD') === dateKey.value
    )
    .map(appointment => dayjs.utc(appointment.appointment_at).format('HH:mm'))

  return new Set(slots)
})

const isTaken = (hhmm) => takenSlots.value.has(hhmm)

const handleHour = (hour) => {
  if (isTaken(hour)) return
  selectedHour.value = hour
}

// (OPCIONAL) arma el ISO en Z para enviar al backend sin convertir
watch([dateKey, selectedHour], ([d, h]) => {
  form.appointment_at = (d && h)
    ? dayjs.utc(`${d} ${h}`, 'YYYY-MM-DD HH:mm').toISOString()
    : null
})

const submitAppointment = () => {
    if (!selectedDate.value || !selectedHour.value) return

    // selectedDate puede ser 'YYYY-MM-DD' o un Date
    const date = typeof selectedDate.value === 'string'
    ? dayjs(selectedDate.value, 'YYYY-MM-DD', true)
    : dayjs(selectedDate.value)

    if (!date.isValid()) return

    const [hh, mm] = selectedHour.value.split(':').map(Number)

    // Combina fecha + hora SIN conversiones de zona
    const combined = date.hour(hh).minute(mm).second(0).millisecond(0)

    form.appointment_at = combined.format('YYYY-MM-DD HH:mm:ss')
    console.log(form)
    form.post(route('appointments.store'), {
        onSuccess: () => console.log('listo'),
        onError:(error) => console.log(error),
    });
  
}
</script>

<template>
    <Head title="Especialidades" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl text-center font-semibold leading-tight text-gray-800">
                <span v-if="formSection === 'specialty'">
                    Especialidades
                </span>
                <span v-if="formSection === 'date'">
                    Fecha
                </span>
                <span v-if="formSection === 'hour'">
                    Hora
                </span>
            </h2>
        </template>
        <template #header-p>
            <span v-if="formSection === 'specialty'">
                Por favor seleccione la especialidad con la cual desea consultarse
            </span>
            <span v-if="formSection === 'date'">
                Por favor seleccione la fecha en la cual desea consultarse
            </span>
            <span v-if="formSection === 'hour'">
                Por favor seleccione la hora en la cual desea consultarse
            </span>
        </template>
        <template #default>
            <div v-if="formSection === 'specialty'" class="grid grid-cols-2 gap-4 overflow-hidden">
                <div class="overflow-x-hidden" v-for="specialty in specialties" :key="specialty">
                <PrimaryButton
                    :class="selectedSpecialty === specialty ? '!bg-gray-400 border !border-gray-600 !text-gray-800' : ''"
                    @click="handleSpecialty(specialty)"
                >
                    {{ specialty }}
                </PrimaryButton>
                </div>
            </div>
            <div v-if="formSection === 'date'">
                <Calendar v-model="selectedDate" :min-date="today" />
                <p v-if="selectedDate" class="mt-2 text-center">
                Fecha seleccionada: {{ selectedDate?.toLocaleDateString?.('es-ES') ?? selectedDate }}
                </p>
            </div>
            <div v-if="formSection === 'hour'" class="grid grid-cols-3 gap-4 overflow-hidden">
            <button
                v-for="slot in timeSlots"
                :key="slot.value"
                type="button"
                :disabled="isTaken(slot.value)"
                @click="!isTaken(slot.value) && handleHour(slot.value)"
                class="p-2 rounded-3xl text-center select-none transition"
                :class="[
                isTaken(slot.value)
                    ? 'bg-red-300 text-white cursor-not-allowed'
                    : (selectedHour === slot.value
                        ? 'bg-black text-white'
                        : 'bg-gray-200 hover:bg-gray-300 cursor-pointer'
                    )
                ]"
            >
                {{ slot.label }}
            </button>
            </div>
        </template>

    <template #footer>
      <div class="flex justify-between items-end w-full">
        <Link class="underline italic font-bold" @click="formSection = 'specialty'">Volver atrás</Link>

        <PrimaryButton
          v-if="formSection === 'specialty'"
          @click="formSection = 'date'"
          :disabled="!selectedSpecialty"
        >
          Seleccionar fecha
        </PrimaryButton>

        <PrimaryButton
          v-if="formSection === 'date'"
          @click="formSection = 'hour'"
          :disabled="!selectedSpecialty || !selectedDate"
        >
          Seleccionar hora
        </PrimaryButton>

        <PrimaryButton
          v-if="formSection === 'hour'"
          @click="submitAppointment"
          :disabled="!selectedSpecialty || !selectedDate"
        >
          Programar cita
        </PrimaryButton>
      </div>
    </template>
    </AuthenticatedLayout>
</template>
