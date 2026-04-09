<template>
  <div class="container">
    <div class="row justify-content-center mt-5">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body p-4">
            <h2 class="card-title text-center mb-4">Login</h2>
            <form @submit.prevent="onSubmit">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input v-model="form.username" type="text" class="form-control" :class="{ 'is-invalid': errors.username }" autofocus />
                <div class="invalid-feedback" v-if="errors.username">{{ errors.username[0] }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input v-model="form.password" type="password" class="form-control" :class="{ 'is-invalid': errors.password }" />
                <div class="invalid-feedback" v-if="errors.password">{{ errors.password[0] }}</div>
              </div>
              <div class="mb-3 form-check">
                <input v-model="form.remember" type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
              </div>
              <button type="submit" class="btn btn-primary w-100" :disabled="loading">
                {{ loading ? 'Logging in...' : 'Login' }}
              </button>
            </form>
            <div class="text-center mt-3">
              <RouterLink to="/register" class="text-decoration-none">Don't have an account? Register</RouterLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import http from '../../../http'

const router = useRouter()
const emit = defineEmits(['login', 'notify'])

const form = reactive({ username: '', password: '', remember: false })
const errors = reactive({})
const loading = ref(false)

async function onSubmit() {
  loading.value = true
  Object.keys(errors).forEach(k => delete errors[k])
  
  try {
    const { data } = await http.post('/login', form)
    emit('login', data.user)
    emit('notify', { type: 'success', message: 'Login successful!' })
    await router.push('/cars')
  } catch (e) {
    if (e.validationErrors) Object.assign(errors, e.validationErrors)
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Login failed.' })
  } finally {
    loading.value = false
  }
}
</script>
