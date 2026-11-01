// resources/js/router/index.js

import { createRouter, createWebHistory } from 'vue-router';

// Impor semua komponen halaman
import Dashboard from '../components/Dashboard.vue';
// import Transaksi from '../components/Transaksi.vue'; // <-- Dihapus
import Laporan from '../components/Laporan.vue';
import DashboardManufaktur from '../components/DashboardManufaktur.vue';
import DashboardTools from '../components/DashboardTools.vue';
import TransaksiManufaktur from '../components/TransaksiManufaktur.vue'; // <-- Impor baru
import TransaksiTools from '../components/TransaksiTools.vue';           // <-- Impor baru
// resources/js/router/index.js
import Peminjaman from '../components/Peminjaman.vue'; // <-- Impor baru

const routes = [
    { 
        path: '/dashboard', 
        name: 'Dashboard', 
        component: Dashboard // Halaman utama dengan tombol
    },
    { 
        path: '/dashboard/manufaktur',
        name: 'DashboardManufaktur', 
        component: DashboardManufaktur 
    },
    { 
        path: '/dashboard/tools',
        name: 'DashboardTools', 
        component: DashboardTools 
    },
        { 
        path: '/peminjaman', 
        name: 'Peminjaman', 
        component: Peminjaman 
    },
    { 
        path: '/laporan', 
        name: 'Laporan', 
        component: Laporan 
    },
    // Rute-rute baru untuk transaksi yang dipisah
    { 
        path: '/transaksi/manufaktur', 
        name: 'TransaksiManufaktur', 
        component: TransaksiManufaktur 
    },
    { 
        path: '/transaksi/tools', 
        name: 'TransaksiTools', 
        component: TransaksiTools 
    },
    { 
        path: '/', 
        redirect: '/dashboard' 
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;