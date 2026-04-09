<template>
  <div>
    <h1 class="h3 mb-4">{{ mode === 'create' ? 'Create' : 'Edit' }} Part</h1>
    
    <form @submit.prevent="onSubmit" class="card p-4">
      <div class="mb-3">
        <label class="form-label">Name *</label>
        <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': errors.name }" />
        <div class="invalid-feedback" v-if="errors.name">{{ errors.name[0] }}</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Serial Number *</label>
        <input v-model="form.serialnumber" type="text" class="form-control" :class="{ 'is-invalid': errors.serialnumber }" />
        <div class="invalid-feedback" v-if="errors.serialnumber">{{ errors.serialnumber[0] }}</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Car *</label>
        <select v-model="form.car_id" class="form-select" :class="{ 'is-invalid': errors.car_id }">
          <option value="">-- Select Car --</option>
          <option v-for="c in cars" :key="c.id" :value="c.id">
            {{ getCarDisplayName(c) }}
          </option>
        </select>
        <div class="invalid-feedback" v-if="errors.car_id">{{ errors.car_id[0] }}</div>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary" :disabled="loading">
          {{ loading ? 'Saving...' : 'Save' }}
        </button>
        <RouterLink to="/parts" class="btn btn-outline-secondary">Cancel</RouterLink>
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

const form = reactive({ name: '', serialnumber: '', car_id: '' })
const errors = reactive({})
const loading = ref(false)
const cars = ref([])

// Helper function to display car name with registration
function getCarDisplayName(car) {
  if (!car) return ''
  if (car.registration_number) {
    return `${car.name} (${car.registration_number})`
  }
  return car.is_registered ? `${car.name} (not registered)` : car.name
}

async function fetchCars() {
  const { data } = await http.get('/cars', { params: { json: 1, per_page: 1000 } })
  // Keep all cars (no deduplication), sorted by name then registration
  cars.value = data.data.sort((a, b) => {
    const nameCompare = a.name.localeCompare(b.name)
    if (nameCompare !== 0) return nameCompare
    // If same name, sort by registration (nulls last)
    if (!a.registration_number) return 1
    if (!b.registration_number) return -1
    return a.registration_number.localeCompare(b.registration_number)
  })
}

async function fetchPart() {
  const { data } = await http.get(`/parts/${props.id}`)
  // Unwrap API Resource response (data.data) or fallback to plain object
  const part = data.data ?? data
  Object.assign(form, { name: part.name, serialnumber: part.serialnumber, car_id: part.car_id })
}

async function onSubmit() {
  loading.value = true
  Object.keys(errors).forEach(k => delete errors[k])

  try {
    if (props.mode === 'create') {
      await http.post('/parts', form)
      emit('notify', { type: 'success', message: 'Part created.' })
    } else {
      await http.put(`/parts/${props.id}`, form)
      emit('notify', { type: 'success', message: 'Part updated.' })
    }
    await router.push('/parts')
  } catch (e) {
    if (e.validationErrors) Object.assign(errors, e.validationErrors)
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to save part.' })
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await fetchCars()
  if (props.mode === 'edit') await fetchPart()
})
</script>