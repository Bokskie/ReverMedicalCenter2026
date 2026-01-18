import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

// Import your global CSS file here
import './assets/main.css'

const app = createApp(App)

app.use(router)

app.mount('#app')