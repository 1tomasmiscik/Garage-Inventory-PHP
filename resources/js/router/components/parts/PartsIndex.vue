<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Parts</h1>
      <RouterLink v-if="user" class="btn btn-primary" :to="{ name: 'parts.create' }">Create Part</RouterLink>
    </div>

    <form class="row g-2 mb-3" @submit.prevent="fetchParts(1)">
      <div class="col-md-4">
        <input v-model="filters.search" type="text" class="form-control" placeholder="Search name/serial…" />
      </div>
      <div class="col-md-4">
        <select v-model="filters.car_id" class="form-select">
          <option value="">-- Any car --</option>
          <option v-for="c in cars" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
        </select>
      </div>
      <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Filter</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Serial</th>
            <th>Car</th>
            <th v-if="user" style="width:180px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in parts.data" :key="p.id">
            <td>{{ p.name }}</td>
            <td>{{ p.serialnumber }}</td>
            <td>{{ getCarDisplayName(p.car) }}</td>
            <td v-if="user">
              <RouterLink class="btn btn-sm btn-outline-secondary" :to="{ name: 'parts.edit', params: { id: p.id } }">Edit</RouterLink>
              <button class="btn btn-sm btn-outline-danger ms-1" @click="onDelete(p.id)">Delete</button>
            </td>
          </tr>
          <tr v-if="parts.data?.length === 0">
            <td :colspan="user ? 4 : 3" class="text-center text-muted">No parts.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <nav v-if="parts.meta?.last_page > 1" aria-label="Parts pagination">
      <ul class="pagination">
        <li class="page-item" :class="{ disabled: parts.meta.current_page === 1 }">
          <a class="page-link" href="#" @click.prevent="fetchParts(parts.meta.current_page - 1)">Prev</a>
        </li>
        <li class="page-item" v-for="p in parts.meta.last_page" :key="p" :class="{ active: p === parts.meta.current_page }">
          <a class="page-link" href="#" @click.prevent="fetchParts(p)">{{ p }}</a>
        </li>
        <li class="page-item" :class="{ disabled: parts.meta.current_page === parts.meta.last_page }">
          <a class="page-link" href="#" @click.prevent="fetchParts(parts.meta.current_page + 1)">Next</a>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref, inject } from 'vue'
import http from '../../../http'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const user = inject('user')
const emit = defineEmits(['notify'])

const filters = reactive({
  search: route.query.search ?? '',
  car_id: route.query.car_id ?? '',
})
const parts = ref({ data: [], meta: { current_page: 1, last_page: 1 } })
const cars = ref([])

async function fetchCarsList() {
  try {
    const { data } = await http.get('/cars', { params: { json: 1, per_page: 1000 } })
    const uniqueCars = data.data.reduce((acc, car) => {
      if (!acc.some(c => c.name === car.name)) {
        acc.push({ id: car.name, name: car.name })
      }
      return acc
    }, [])
    cars.value = uniqueCars.sort((a, b) => a.name.localeCompare(b.name))
  } catch (e) {
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to load cars list.' })
  }
}

async function fetchParts(page = 1) {
  router.replace({ query: { ...filters, page } })

  const params = { ...filters, page, json: 1 }

  const carIdValue = filters.car_id
  const isNumericId = carIdValue !== '' && !Number.isNaN(Number(carIdValue))

  if (filters.car_id) {
    if (isNumericId) {
      params.car_id = Number(carIdValue)
      delete params.car_name
    } else {
      params.car_name = carIdValue
      delete params.car_id
    }
  }

  try {
    const { data } = await http.get('/parts', { params })
    parts.value = data
  } catch (e) {
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to load parts.' })
  }
}

async function onDelete(id) {
  if (!confirm('Delete this part?')) return
  try {
    await http.delete(`/parts/${id}`, { headers: { 'Accept': 'application/json' } })
    await fetchParts(parts.value.meta.current_page)
    emit('notify', { type: 'success', message: 'Part deleted.' })
  } catch (e) {
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to delete part.' })
  }
}

function getCarDisplayName(car) {
  if (!car) return '—'
  if (car.registration_number) {
    return `${car.name} (${car.registration_number})`
  }
  return car.name
}

onMounted(async () => {
  await fetchCarsList()
  await fetchParts(Number(route.query.page ?? 1))
})
</script>