<template>
  <div class="container">
    <div class="row justify-content-center mt-5">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body p-4">
            <h2 class="card-title text-center mb-4">Register</h2>
            <form @submit.prevent="onSubmit">
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input v-model="form.name" type="text" class="form-control" :class="{ 'is-invalid': errors.name }" autofocus />
                <div class="invalid-feedback" v-if="errors.name">{{ errors.name[0] }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input v-model="form.username" type="text" class="form-control" :class="{ 'is-invalid': errors.username }" />
                <div class="invalid-feedback" v-if="errors.username">{{ errors.username[0] }}</div>
                <small class="form-text text-muted">Only letters, numbers, dashes and underscores.</small>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input v-model="form.password" type="password" class="form-control" :class="{ 'is-invalid': errors.password }" />
                <div class="invalid-feedback" v-if="errors.password">{{ errors.password[0] }}</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input v-model="form.password_confirmation" type="password" class="form-control" />
              </div>
              <button type="submit" class="btn btn-primary w-100" :disabled="loading">
                {{ loading ? 'Registering...' : 'Register' }}
              </button>
            </form>
            <div class="text-center mt-3">
              <RouterLink to="/login" class="text-decoration-none">Already have an account? Login</RouterLink>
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

const form = reactive({ name: '', username: '', password: '', password_confirmation: '' })
const errors = reactive({})
const loading = ref(false)

async function onSubmit() {
  loading.value = true
  Object.keys(errors).forEach(k => delete errors[k])
  
  try {
    const { data } = await http.post('/register', form)
    emit('login', data.user)
    emit('notify', { type: 'success', message: 'Registration successful!' })
    // Wait a bit for parent to update, then navigate
    await new Promise(resolve => setTimeout(resolve, 100))
    await router.push('/cars')
  } catch (e) {
    if (e.validationErrors) Object.assign(errors, e.validationErrors)
    emit('notify', { type: 'error', message: e.normalizedMessage ?? 'Registration failed.' })
  } finally {
    loading.value = false
  }
}
</script>
