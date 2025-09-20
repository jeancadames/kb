<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Checkbox from '@/Components/Checkbox.vue';
import { ref, watch, onMounted } from 'vue'

// Estados internos de los checks
const male = ref(false)
const female = ref(false)

const form = useForm({
    name: '',
    last_name: '',
    id_number: '',
    genre: '',
    birth_date: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const handleGenre = (value) => {
    form.genre = value
}

// Sincroniza los checks con form.genre (exclusivos)
watch(male, (val) => {
  if (val) {
    female.value = false
    form.genre = 'Masculino'
  } else if (!female.value) {
    form.genre = ''
  }
})

watch(female, (val) => {
  if (val) {
    male.value = false
    form.genre = 'Femenino'
  } else if (!male.value) {
    form.genre = ''
  }
})

// (opcional) Si llega valor pre-cargado en form.genre
onMounted(() => {
  if (form.genre === 'Masculino') male.value = true
  if (form.genre === 'Femenino') female.value = true
})

</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" value="Nombre(s)" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Value"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="last_name" value="Apellido(s)" />

                <TextInput
                    id="last_name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.last_name"
                    required
                    autocomplete="last_name"
                    placeholder="Value"
                />

                <InputError class="mt-2" :message="form.errors.last_name" />
            </div>

            <div class="mt-4">
                <InputLabel for="id_number" value="No. Identificación" />

                <TextInput
                    id="id_number"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.id_number"
                    required
                    autocomplete="id_number"
                    placeholder="Value"
                />

                <InputError class="mt-2" :message="form.errors.id_number" />
            </div>

            <h1 class="mt-2">
                Sexo
            </h1>

            <div class="flex justify-between mt-4">
            <div class="flex items-center gap-2">
                <Checkbox id="genre_m" v-model:checked="male" />
                <InputLabel for="genre_m" value="Masculino" />
            </div>

            <div class="flex items-center gap-2">
                <Checkbox id="genre_f" v-model:checked="female" />
                <InputLabel for="genre_f" value="Femenino" />
            </div>
            </div>

            <div class="mt-4">
                <InputLabel for="birth_date" value="Fecha de nacimiento" />

                <TextInput
                    id="birth_date"
                    type="date"
                    class="mt-1 block w-full"
                    v-model="form.birth_date"
                    required
                    autocomplete="birth_date"
                />

                <InputError class="mt-2" :message="form.errors.birth_date" />
            </div>
            
            <div class="mt-4">
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="email"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Contraseña" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel
                    for="password_confirmation"
                    value="Confirmar Contraseña"
                />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <div class="mt-4 flex items-center justify-center">
                <PrimaryButton
                    class="w-full flex items-center justify-center"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                    >
                    Registrarse
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
