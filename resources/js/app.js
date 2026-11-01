// resources/js/app.js

import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import App from './App.vue'; // Impor komponen root App.vue
import router from './router'; // Impor file router kita
import VueApexCharts from "vue3-apexcharts"; // <-- 1. TAMBAHKAN IMPOR INI

const app = createApp(App); // Buat aplikasi dari komponen App.vue

app.use(router); // Beritahu aplikasi Vue untuk menggunakan router
app.use(VueApexCharts);

app.component('apexchart', VueApexCharts);
app.mount('#app'); // Pasang aplikasi ke div #app di HTML