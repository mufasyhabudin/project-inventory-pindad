<template>
  <div>
    <div class="mb-6">
      <router-link to="/dashboard" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
        ← Kembali ke Home
      </router-link>
    </div>

    <h2 class="text-xl font-bold mb-4 text-pindad-dark-blue">Dashboard Manufaktur TI</h2>

    <div class="mb-4">
      <input 
        v-model="search"
        type="text" 
        placeholder="Cari berdasarkan Kode, Nama Barang, atau Status..." 
        class="w-full p-2 border rounded-lg"
      />
    </div>

    <TableInventaris 
      title="" 
      :items="manufakturData"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import TableInventaris from './TableInventaris.vue';

const allData = ref([]);
const search = ref(''); // State untuk menampung teks pencarian

onMounted(async () => {
  try {
    const response = await fetch('/api/transaksi');
    const json = await response.json();
    allData.value = json;
  } catch (error) {
    console.error('Error fetch data:', error);
  }
});

// Computed property diperbarui dengan logika pencarian
const manufakturData = computed(() => {
  // 1. Filter dulu berdasarkan kategori
  let filtered = allData.value.filter(item => item.kategori.toLowerCase() === 'manufaktur ti');

  // 2. Jika ada teks pencarian, filter lagi hasilnya
  if (search.value) {
    const searchTerm = search.value.toLowerCase();
    filtered = filtered.filter(item => 
      item.kode_barang.toLowerCase().includes(searchTerm) ||
      item.nama_barang.toLowerCase().includes(searchTerm) ||
      item.status.toLowerCase().includes(searchTerm)
    );
  }
  
  return filtered;
});
</script>