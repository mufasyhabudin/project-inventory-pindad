// resources/js/app.js

import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import App from './App.vue'; // Impor komponen root App.vue
import router from './router'; // Impor file router kita

const app = createApp(App); // Buat aplikasi dari komponen App.vue

app.use(router); // Beritahu aplikasi Vue untuk menggunakan router

app.mount('#app'); // Pasang aplikasi ke div #app di HTML