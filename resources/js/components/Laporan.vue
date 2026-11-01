<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">📑 Laporan Inventaris Gudang</h1>

    <div class="flex flex-col md:flex-row items-center gap-4 mb-4 p-4 bg-white rounded-lg shadow">
      <div class="flex-grow w-full md:w-auto">
        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Pilih Kategori:</label>
        <select
          id="kategori"
          v-model="selectedCategory"
          class="w-full p-2 border border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
        >
          <option value="semua">Semua Kategori</option>
          <option v-for="kategori in uniqueCategories" :key="kategori" :value="kategori">
            {{ kategori }}
          </option>
        </select>
      </div>
      
      <div class="w-full md:w-auto">
        <label class="block text-sm font-medium text-white mb-1 md:invisible">Aksi</label>
        <button
          @click="exportExcel"
          class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
        >
          ⬇ Export ke Excel
        </button>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md overflow-hidden">
        <thead class="bg-pindad-light-blue text-white">   
          <tr>
            <th class="px-4 py-2 text-left">Kode Assets</th>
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
          <tr v-for="row in filteredTableData" :key="row.kode_asset" class="border-b hover:bg-gray-50">
            <td class="px-4 py-2">{{ row.kode_asset }}</td>
            <td class="px-4 py-2">{{ row.id_barang }}</td>
            <td class="px-4 py-2">{{ row.nama_barang }}</td>
            <td class="px-4 py-2">{{ row.nama_pegawai }}</td>
            <td class="px-4 py-2">{{ row.kategori }}</td>
            <td class="px-4 py-2">{{ row.jumlah }}</td>
            <td class="px-4 py-2">{{ row.tanggal_masuk }}</td>
            <td class="px-4 py-2">{{ row.tanggal_keluar || '-' }}</td>
            <td class="px-4 py-2">{{ row.status }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import * as XLSX from 'xlsx'

// 1. Ganti nama ref agar lebih jelas
const allData = ref([])
const selectedCategory = ref('semua')

onMounted(async () => {
  try {
    const response = await fetch('/api/transaksi') 
    const json = await response.json()
    allData.value = json
  } catch (error) {
    console.error('Error fetch laporan:', error)
  }
})

const uniqueCategories = computed(() => {
  const categories = allData.value.map(item => item.kategori)
  return [...new Set(categories)]
})

// 2. Buat computed property baru untuk data tabel
const filteredTableData = computed(() => {
  if (selectedCategory.value === 'semua') {
    return allData.value // Jika 'Semua Kategori', tampilkan semua data
  }
  // Jika tidak, filter data berdasarkan kategori yang dipilih
  return allData.value.filter(item => item.kategori === selectedCategory.value)
})

// Fungsi export excel tidak perlu diubah, hanya datanya yang disesuaikan
function exportExcel() {
  // Gunakan filteredTableData agar data yang diexport sama dengan yang tampil di tabel
  const dataToExport = filteredTableData.value
  
  if (dataToExport.length === 0) {
    alert('Tidak ada data untuk diekspor pada kategori yang dipilih.')
    return
  }

  const fileName = selectedCategory.value === 'semua' 
    ? 'laporan_inventaris_semua.xlsx' 
    : `laporan_inventaris_${selectedCategory.value.replace(/ /g, '_')}.xlsx`

  const worksheet = XLSX.utils.json_to_sheet(dataToExport)
  const workbook = XLSX.utils.book_new()
  XLSX.utils.book_append_sheet(workbook, worksheet, "Laporan")
  XLSX.writeFile(workbook, fileName)
}
</script>