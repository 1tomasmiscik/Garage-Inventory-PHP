<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Cars</h1>
      <RouterLink v-if="user" class="btn btn-primary" :to="{ name: 'cars.create' }">Create Car</RouterLink>
    </div>

    <!-- Filters -->
    <form class="row g-2 mb-3" @submit.prevent="fetchCars(1)">
      <div class="col-md-6">
        <input v-model="filters.search" type="text" class="form-control" placeholder="Search name/registration…">
      </div>
      <div class="col-md-3">
        <select v-model="filters.is_registered" class="form-select">
          <option value="">-- Registered: any --</option>
          <option value="1">Yes</option>
          <option value="0">No</option>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-outline-secondary w-100">Filter</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Registration</th>
            <th>Registered</th>
            <th>Parts</th>
            <th v-if="user" style="width:180px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="car in cars.data" :key="car.id">
            <td>{{ car.name }}</td>
            <td>{{ car.registration_number ?? '—' }}</td>
            <td>
              <span class="badge" :class="car.is_registered ? 'bg-success' : 'bg-secondary'">
                {{ car.is_registered ? 'Yes' : 'No' }}
              </span>
            </td>
            <td>
              <RouterLink class="btn btn-sm btn-outline-primary" :to="{ name: 'parts.index', query: { car_id: car.id }}">
                Parts ({{ car.parts_count ?? 0 }})
              </RouterLink>
            </td>
            <td v-if="user">
              <RouterLink class="btn btn-sm btn-outline-secondary" :to="{ name: 'cars.edit', params: { id: car.id } }">Edit</RouterLink>
              <button class="btn btn-sm btn-outline-danger ms-1" @click="onDelete(car.id)">Delete</button>
            </td>
          </tr>
          <tr v-if="cars.data?.length === 0">
            <td :colspan="user ? 5 : 4" class="text-center text-muted">No cars.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav v-if="cars.meta?.last_page > 1" aria-label="Cars pagination">
      <ul class="pagination">
        <li class="page-item" :class="{ disabled: cars.meta.current_page === 1 }">
          <a class="page-link" href="#" @click.prevent="fetchCars(cars.meta.current_page - 1)">Prev</a>
        </li>
        <li class="page-item" v-for="p in cars.meta.last_page" :key="p" :class="{ active: p === cars.meta.current_page }">
          <a class="page-link" href="#" @click.prevent="fetchCars(p)">{{ p }}</a>
        </li>
        <li class="page-item" :class="{ disabled: cars.meta.current_page === cars.meta.last_page }">
          <a class="page-link" href="#" @click.prevent="fetchCars(cars.meta.current_page + 1)">Next</a>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script setup>
// Cars index with filtering and pagination, talking to JSON endpoints
import { onMounted, reactive, ref, watch, inject } from 'vue'
import http from '../../../http'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const user = inject('user')
const emit = defineEmits(['notify'])

const filters = reactive({
  search: route.query.search ?? '',
  is_registered: route.query.is_registered ?? '',
})
const cars = ref({ data: [], meta: { current_page: 1, last_page: 1 } })

async function fetchCars(page = 1) {
  router.replace({ query: { ...filters, page } })
  try {
    const { data } = await http.get('/cars', { params: { ...filters, page, json: 1 } })
    cars.value = data
  } catch (e) {
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to load cars.' })
  }
}

async function onDelete(id) {
  if (!confirm('Delete this car? Its parts will be removed as well.')) return
  try {
    await http.delete(`/cars/${id}`, { headers: { 'Accept': 'application/json' } })
    await fetchCars(cars.value.meta.current_page)
    // Emit message up to App.vue
    emit('notify', { type: 'success', message: 'Car deleted.' })
  } catch (e) {
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Failed to delete car.' })
  }
}

onMounted(() => fetchCars(Number(route.query.page ?? 1)))

watch(() => route.query, () => {
  // When user navigates via back/forward, reflect query state
  filters.search = route.query.search ?? ''
  filters.is_registered = route.query.is_registered ?? ''
})
</script>