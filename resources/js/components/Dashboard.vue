<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-pindad-dark-blue">📦 Dashboard Utama Inventaris</h1>
    
    <!-- Bagian Navigasi (tidak berubah) -->
    <p class="text-gray-600 mb-6">Silakan pilih dashboard spesifik yang ingin Anda lihat:</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <router-link to="/dashboard/manufaktur" class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg hover:bg-gray-50 transition-all duration-300">
        <h2 class="text-xl font-bold text-pindad-dark-blue">Dashboard Manufaktur TI</h2>
        <p class="mt-2 text-gray-500">Lihat semua inventaris yang berhubungan dengan manufaktur TI.</p>
      </router-link>
      <router-link to="/dashboard/tools" class="block p-6 bg-white rounded-lg shadow-md hover:shadow-lg hover:bg-gray-50 transition-all duration-300">
        <h2 class="text-xl font-bold text-pindad-dark-blue">Dashboard Tools IT</h2>
        <p class="mt-2 text-gray-500">Lihat semua inventaris yang berhubungan dengan alat-alat IT.</p>
      </router-link>
    </div>

    <!-- Garis Pemisah -->
    <hr class="my-8">

    <!-- BAGIAN GRAFIK BARU -->
    <div v-if="loading" class="text-center text-gray-500">
      Memuat data grafik...
    </div>
    <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <!-- Grafik 1: Ringkasan Status Manufaktur TI -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-bold text-lg mb-4 text-pindad-dark-blue">Ringkasan Status Manufaktur TI</h3>
        <apexchart
          type="bar"
          height="350"
          :options="chartManufakturOptions"
          :series="chartManufakturSeries"
        ></apexchart>
      </div>

      <!-- Grafik 2: Ringkasan Status Tools -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="font-bold text-lg mb-4 text-pindad-dark-blue">Ringkasan Status Tools</h3>
        <apexchart
          type="bar"
          height="350"
          :options="chartToolsOptions"
          :series="chartToolsSeries"
        ></apexchart>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
// Impor ApexCharts tidak perlu jika sudah didaftarkan global di app.js

const allData = ref([]);
const loading = ref(true);

// 1. Mengambil semua data dari server
onMounted(async () => {
  try {
    const response = await fetch('/api/transaksi');
    const json = await response.json();
    allData.value = json;
  } catch (error) {
    console.error('Error fetch data:', error);
  } finally {
    loading.value = false;
  }
});

// --- LOGIKA UNTUK GRAFIK MANUFAKTUR ---
const chartManufakturData = computed(() => {
  const manufakturItems = allData.value.filter(item => item.kategori.toLowerCase() === 'manufaktur ti');
  const counts = manufakturItems.reduce((acc, item) => {
    acc[item.status] = (acc[item.status] || 0) + 1;
    return acc;
  }, {});
  return {
    categories: Object.keys(counts),
    data: Object.values(counts),
  };
});

const chartManufakturSeries = computed(() => [{ name: 'Jumlah Barang', data: chartManufakturData.value.data }]);
const chartManufakturOptions = computed(() => ({
  chart: { type: 'bar', height: 350, toolbar: { show: false } },
  plotOptions: { bar: { borderRadius: 4, horizontal: false, distributed: true } },
  dataLabels: { enabled: true },
  xaxis: { categories: chartManufakturData.value.categories },
  legend: { show: false }
}));


// --- LOGIKA UNTUK GRAFIK TOOLS ---
const chartToolsData = computed(() => {
  const toolsItems = allData.value.filter(item => item.kategori.toLowerCase() === 'tools');
  const counts = toolsItems.reduce((acc, item) => {
    acc[item.status] = (acc[item.status] || 0) + 1;
    return acc;
  }, {});
  return {
    categories: Object.keys(counts),
    data: Object.values(counts),
  };
});

const chartToolsSeries = computed(() => [{ name: 'Jumlah Barang', data: chartToolsData.value.data }]);
const chartToolsOptions = computed(() => ({
  chart: { type: 'bar', height: 350, toolbar: { show: false } },
  plotOptions: { bar: { borderRadius: 4, horizontal: false, distributed: true } },
  dataLabels: { enabled: true },
  xaxis: { categories: chartToolsData.value.categories },
  legend: { show: false }
}));
</script>
