// Vue Router declarations for Cars and Parts SPA-like pages
import { createRouter, createWebHistory } from 'vue-router'
import CarsIndex from './components/cars/CarsIndex.vue'
import CarForm from './components/cars/CarForm.vue'
import PartsIndex from './components/parts/PartsIndex.vue'
import PartForm from './components/parts/PartForm.vue'
import Login from './components/auth/Login.vue'
import Register from './components/auth/Register.vue'

const routes = [
  { path: '/login', name: 'login', component: Login, meta: { guest: true } },
  { path: '/register', name: 'register', component: Register, meta: { guest: true } },
  { path: '/', redirect: '/cars' },
  { path: '/cars', name: 'cars.index', component: CarsIndex }, // public now
  { path: '/cars/create', name: 'cars.create', component: CarForm, props: { mode: 'create' }, meta: { auth: true } },
  { path: '/cars/:id/edit', name: 'cars.edit', component: CarForm, props: route => ({ mode: 'edit', id: Number(route.params.id) }), meta: { auth: true } },
  { path: '/parts', name: 'parts.index', component: PartsIndex }, // public now
  { path: '/parts/create', name: 'parts.create', component: PartForm, props: { mode: 'create' }, meta: { auth: true } },
  { path: '/parts/:id/edit', name: 'parts.edit', component: PartForm, props: route => ({ mode: 'edit', id: Number(route.params.id) }), meta: { auth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router