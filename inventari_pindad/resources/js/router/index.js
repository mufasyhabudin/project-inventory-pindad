// resources/js/router.js
import { createRouter, createWebHistory } from 'vue-router';

// Impor semua komponen
import Dashboard from '../components/Dashboard.vue';
import Transaksi from '../components/Transaksi.vue';
import Laporan from '../components/Laporan.vue';

const routes = [
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: Dashboard,
  },
  {
    path: '/transaksi',
    name: 'Transaksi',
    component: Transaksi,
  },
  {
    path: '/laporan',
    name: 'Laporan',
    component: Laporan,
  },
  {
    path: '/',
    redirect: '/dashboard',
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
