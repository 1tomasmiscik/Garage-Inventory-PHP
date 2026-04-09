import axios from 'axios'

const http = axios.create({
  headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
  withCredentials: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
  timeout: 15000, // 15s timeout for network requests
})

http.interceptors.response.use(
  (res) => res,
  (err) => {
    const status = err.response?.status
    const data = err.response?.data
    let message = 'Unexpected error occurred.'

    if (!status) {
      // Network error / timeout / CORS
      if (err.code === 'ECONNABORTED') {
        err.normalizedMessage = 'Request timed out. Please try again.'
      } else {
        err.normalizedMessage = 'Network error. Please check your connection.'
      }
      return Promise.reject(err)
    }

    if (status === 422 && data?.errors) {
      err.validationErrors = data.errors
      message = data.message ?? 'Validation failed.'
    } else if (status === 401) {
      message = 'Unauthenticated. Please login.'
      // Don't treat 401 on /user endpoint as error
      if (!err.config?.url?.includes('/user')) {
        console.error('Unauthenticated:', message)
      }
    } else if (status === 419) {
      // CSRF token mismatch / page expired
      message = 'Security check failed (CSRF). Please refresh the page and try again.'
    } else if (status === 404) {
      message = 'Resource not found.'
    } else if (status === 403) {
      message = 'Forbidden.'
    } else if (status === 409) {
      message = 'Conflict: duplicate or constraint violation.'
    } else if (status >= 500) {
      message = 'Server error. Please try again later.'
    }

    err.normalizedMessage = data?.message ?? message
    return Promise.reject(err)
  }
)

export default http