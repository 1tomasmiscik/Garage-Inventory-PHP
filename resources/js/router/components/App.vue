<template>
  <div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
      <div class="container">
        <RouterLink to="/cars" class="navbar-brand">Garage Inventory</RouterLink>
        <div class="navbar-nav me-auto">
          <RouterLink class="nav-link" :class="{ active: $route.path.startsWith('/cars') }" to="/cars">Cars</RouterLink>
          <RouterLink class="nav-link" :class="{ active: $route.path.startsWith('/parts') }" to="/parts">Parts</RouterLink>
        </div>
        <div class="navbar-nav ms-auto" v-if="!isLoading">
          <template v-if="user && user.id">
            <a
              class="btn btn-outline-info btn-sm me-2 d-inline-flex align-items-center justify-content-center"
              href="/docs" target="_blank" rel="noopener"
            >
              API Docs
            </a>
            <span class="navbar-text me-3">Hello, {{ user.name }}</span>
            <button class="btn btn-outline-light btn-sm" @click="logout">Logout</button>
          </template>
          <template v-else>
            <RouterLink class="btn btn-outline-light btn-sm me-2" to="/login">Login</RouterLink>
            <RouterLink class="btn btn-light btn-sm" to="/register">Register</RouterLink>
          </template>
        </div>
      </div>
    </nav>

    <div class="container">
      <div v-if="globalMessage" class="alert" :class="globalClass" role="alert">
        {{ globalMessage }}
      </div>
      <!-- Always render content so Cars list shows immediately on '/' redirect -->
      <RouterView @notify="notify" @login="handleLogin" />
      <!-- removed loading gate around RouterView to avoid blocking public pages -->
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, provide } from 'vue'
import { RouterLink, RouterView, useRouter } from 'vue-router'
import http from '../../http'

const router = useRouter()
const user = ref(null)
const isLoading = ref(true)
const globalMessage = ref('')
const globalClass = ref('alert-info')

// Provide user to all child components
provide('user', user)

async function checkAuth() {
  try {
    const { data } = await http.get('/user')
    // unwrap possible { data: {...} } or accept plain object
    user.value = data?.data ?? data ?? null
  } catch (e) {
    user.value = null
  } finally {
    isLoading.value = false
  }
}

function handleLogin(userData) {
  // unwrap possible { data: {...} } from login response
  user.value = userData?.data ?? userData ?? null
  isLoading.value = false
  // refresh from backend to ensure cookies/session are synced
  checkAuth()
}

async function logout() {
  try {
    await http.post('/logout')
    user.value = null
    isLoading.value = false
    await checkAuth()
    notify({ type: 'success', message: 'Logged out successfully.' })
    await router.push('/cars')
  } catch (e) {
    notify({ type: 'error', message: e?.normalizedMessage ?? 'Logout failed.' })
  }
}

function notify({ type = 'success', message = '' }) {
  globalClass.value = type === 'error' ? 'alert-danger' : 'alert-success'
  globalMessage.value = message
  setTimeout(() => (globalMessage.value = ''), 3000)
}

// Guard unchanged
router.beforeEach(async (to, from, next) => {
  if (to.meta?.guest) {
    isLoading.value = false
    return next()
  }
  if (to.meta?.auth) {
    if (user.value === null) {
      await checkAuth()
    }
    if (!user.value) {
      notify({ type: 'error', message: 'Please login to access this page.' })
      return next('/login')
    }
  }
  return next()
})

onMounted(checkAuth)
</script>