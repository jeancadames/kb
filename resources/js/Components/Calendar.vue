<script setup>
import { computed } from 'vue'
import Datepicker from '@vuepic/vue-datepicker'
import '@vuepic/vue-datepicker/dist/main.css'

const props = defineProps({
  modelValue: {                // <-- necesario para v-model
    type: [Date, String, Number, Array, null],
    default: null
  },
  minDate: {
    type: Date,
    default: () => new Date()
  },
  format: { type: String, default: 'yyyy-MM-dd' }
})

const emit = defineEmits(['update:modelValue'])

/* Puente para v-model en el hijo */
const model = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val),
})
</script>

<template>
  <!-- Tu tarjeta/contenedor como lo quieras estilizar -->
  <div class="rounded-2xl p-4 bg-violet-50 max-w-md mx-auto">
    <Datepicker
      v-model="model"
      :min-date="minDate"
      :inline="true"
      :auto-apply="true"
      :enable-time-picker="false"
      :clearable="false"
      :teleport="false"
      model-type="format"
      :format="format"
      class="dp-card w-full"
    />
  </div>
</template>

<style scoped>
.dp-card {
  --dp-background-color: #f3e8ff;
  --dp-primary-color: #7c3aed;
  --dp-primary-text-color: #ffffff;
  --dp-border-radius: 16px;
  --dp-border-color: transparent;
}
.dp-card .dp__menu { width: 100%; box-shadow: none; border-radius: 16px; }
</style>
