import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { Quasar } from 'quasar'
import '@quasar/extras/material-icons'
import '@quasar/extras/material-icons-outlined'
import 'quasar/dist/quasar.css'

const app = createApp(App)

app.use(Quasar, {
  config: {
    brand: {
      primary: '#1976D2',
      secondary: '#26A69A',
      accent: '#9C27B0',
      dark: '#1d1d1d',
      positive: '#21BA45',
      negative: '#DB2828',
      info: '#31CCEC',
      warning: '#F2711C'
    }
  }
})

app.use(router)
app.mount('#app')
