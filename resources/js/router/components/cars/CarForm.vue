<template>
  <div>
    <h1 class="h3 mb-4">{{ mode === 'create' ? 'Create' : 'Edit' }} Car</h1>
    
    <form @submit.prevent="onSubmit" class="card p-4">
      <div class="mb-3">
        <label class="form-label">Name *</label>
        <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': errors.name }" />
        <div class="invalid-feedback" v-if="errors.name">{{ errors.name[0] }}</div>
      </div>

      <div class="mb-3 form-check">
        <input v-model="form.is_registered" type="checkbox" class="form-check-input" id="is_registered" />
        <label class="form-check-label" for="is_registered">Is Registered</label>
      </div>

      <div class="mb-3" v-if="form.is_registered">
        <label class="form-label">Registration Number *</label>
        <input v-model="form.registration_number" type="text" class="form-control" :class="{ 'is-invalid': errors.registration_number }" />
        <div class="invalid-feedback" v-if="errors.registration_number">{{ errors.registration_number[0] }}</div>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" :disabled="loading">
          {{ loading ? 'Saving...' : 'Save' }}
        </button>
        <RouterLink to="/cars" class="btn btn-outline-secondary">Cancel</RouterLink>
      </div>
    </form>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import http from '../../../http'

const props = defineProps({
  mode: { type: String, required: true },
  id: { type: Number, default: null },
})

const router = useRouter()
const emit = defineEmits(['notify'])

const form = reactive({ name: '', is_registered: false, registration_number: '' })
const errors = reactive({})
const loading = ref(false)

async function fetchCar() {
  const { data } = await http.get(`/cars/${props.id}`, { params: { json: 1 } })
  // Unwrap API Resource response (data.data) or fallback to plain object
  const car = data.data ?? data
  Object.assign(form, { 
    name: car.name, 
    is_registered: Boolean(car.is_registered), 
    registration_number: car.registration_number ?? '' 
  })
}

async function onSubmit() {
  loading.value = true
  Object.keys(errors).forEach(k => delete errors[k])

  try {
    if (props.mode === 'create') {
      await http.post('/cars', form)
      emit('notify', { type: 'success', message: 'Car created.' })
    } else {
      await http.put(`/cars/${props.id}`, form)
      emit('notify', { type: 'success', message: 'Car updated.' })
    }
    await router.push('/cars')
  } catch (e) {
    if (e.validationErrors) Object.assign(errors, e.validationErrors)
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to save car.' })
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  if (props.mode === 'edit') await fetchCar()
})
</script>