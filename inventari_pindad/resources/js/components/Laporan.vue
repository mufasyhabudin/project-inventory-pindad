<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">📑 Laporan Inventaris Gudang</h1>

    <!-- Tombol Export Excel -->
    <div class="mb-4">
      <button
        @click="exportExcel"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
      >
        ⬇ Export ke Excel
      </button>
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
            v-for="row in data"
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
import { ref, onMounted } from 'vue'
import * as XLSX from 'xlsx'

const data = ref([])

onMounted(async () => {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/inventaris')
    const json = await response.json()
    console.log("Data laporan:", json)
    data.value = json
  } catch (error) {
    console.error('Error fetch laporan:', error)
  }
})

// fungsi export excel
function exportExcel() {
  const worksheet = XLSX.utils.json_to_sheet(data.value)
  const workbook = XLSX.utils.book_new()
  XLSX.utils.book_append_sheet(workbook, worksheet, "Laporan")
  XLSX.writeFile(workbook, "laporan_inventaris.xlsx")
}
</script>
