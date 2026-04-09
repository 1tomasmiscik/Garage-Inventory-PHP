// Entry for Vite - mounts Vue app
import { createApp } from 'vue'
import router from './router'
import App from './router/components/App.vue'

// Global styles: if you want to use Bootstrap via CDN you can keep it in Blade.
// Or import your SCSS here (optional):
// import '../scss/app.scss'

createApp(App)
  .use(router)
  .mount('#app')