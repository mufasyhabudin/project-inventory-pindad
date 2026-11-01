<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">📦 Dashboard Inventaris Gudang</h1>
    
    <!-- Search & Filter -->
    <div class="flex flex-col md:flex-row items-center gap-4 mb-6">
      <input
        v-model="search"
        type="text"
        placeholder="Cari barang / pegawai / kode..."
        class="w-full md:w-1/3 p-2 border rounded-lg focus:ring focus:ring-blue-200"
      />
      <select
        v-model="filterKategori"
        class="p-2 border rounded-lg w-full md:w-1/4"
      >
        <option value="">Semua Kategori</option>
        <option value="alat">Alat</option>
        <option value="alat it">Alat IT</option>
        <option value="manufaktur it">Manufaktur IT</option>
      </select>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md overflow-hidden">
        <thead class="bg-pindad-light-blue text-white">   
          <tr>
            <th class="px-4 py-2 text-left">Kode Barang</th>
            <th class="px-4 py-2 text-left">ID Barang</th>
            <th class="px-4 py-2 text-left">Nama Barang</th>
            <th class="px-4 py-2 text-left">Nama Pegawai</th>
            <th class="px-4 py-2 text-left">Kategori</th>
            <th class="px-4 py-2 text-left">Jumlah</th>
            <th class="px-4 py-2 text-left">Tanggal Masuk</th>
            <th class="px-4 py-2 text-left">Tanggal Keluar</th>
            <th class="px-4 py-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="row in filteredData"
            :key="row.kode_barang"
            class="border-b hover:bg-gray-50"
          >
            <td class="px-4 py-2">{{ row.kode_barang }}</td>
            <td class="px-4 py-2">{{ row.id_barang }}</td>
            <td class="px-4 py-2">{{ row.nama_barang }}</td>
            <td class="px-4 py-2">{{ row.nama }}</td>
            <td class="px-4 py-2">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="row.kategori.includes('alat')
                  ? 'bg-blue-100 text-blue-700'
                  : 'bg-green-100 text-green-700'"
              >
                {{ row.kategori }}
              </span>
            </td>
            <td class="px-4 py-2">{{ row.jumlah }}</td>
            <td class="px-4 py-2">{{ row.tanggal_masuk }}</td>
            <td class="px-4 py-2">{{ row.tanggal_keluar }}</td>
            <td class="px-4 py-2">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="row.status === 'ada' || row.status === 'aktif'
                  ? 'bg-green-100 text-green-700'
                  : row.status === 'dipinjam'
                  ? 'bg-yellow-100 text-yellow-700'
                  : 'bg-red-100 text-red-700'"
              >
                {{ row.status }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const data = ref([])
const search = ref('')
const filterKategori = ref('')

onMounted(async () => {
  try {
    const response = await fetch('/api/inventaris')
    const json = await response.json()
    data.value = json
  } catch (error) {
    console.error('Error fetch data:', error)
  }
})

const filteredData = computed(() => {
  return data.value.filter(row => {
    const matchSearch =
      row.nama?.toLowerCase().includes(search.value.toLowerCase()) ||
      row.nama_barang?.toLowerCase().includes(search.value.toLowerCase()) ||
      row.kode_barang?.toLowerCase().includes(search.value.toLowerCase())

    const matchKategori =
      filterKategori.value === '' || row.kategori === filterKategori.value

    return matchSearch && matchKategori
  })
})
</script>
