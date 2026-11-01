<template>
  <div>
    <h2 class="text-xl font-bold mb-4 text-pindad-dark-blue">{{ title }}</h2>
    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md overflow-hidden">
        <thead class="bg-pindad-light-blue text-white">   
          <tr>
            <th class="px-4 py-2 text-left">Kode Asset</th>
            <th class="px-4 py-2 text-left">ID Barang</th>
            <th class="px-4 py-2 text-left">Nama Barang</th>
            <th class="px-4 py-2 text-left">Nama Pegawai</th>
            <th class="px-4 py-2 text-left">Kategori</th>
            <th class="px-4 py-2 text-left">Lokasi</th> <th class="px-4 py-2 text-left">Jumlah</th>
            <th class="px-4 py-2 text-left">Tanggal Masuk</th>
            <th class="px-4 py-2 text-left">Tanggal Keluar</th>
            <th class="px-4 py-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="items.length === 0">
            <td colspan="10" class="text-center py-4 text-gray-500">Tidak ada data untuk kategori ini.</td>
          </tr>
          <tr
            v-for="row in items"
            :key="row.kode_asset"
            class="border-b hover:bg-gray-50"
          >
            <td class="px-4 py-2">{{ row.kode_asset }}</td>
            <td class="px-4 py-2">{{ row.id_barang }}</td>
            <td class="px-4 py-2">{{ row.nama_barang }}</td>
            <td class="px-4 py-2">{{ row.nama_pegawai }}</td>
            <td class="px-4 py-2">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="row.kategori.toLowerCase().includes('tools')
                  ? 'bg-blue-100 text-blue-700'
                  : 'bg-green-100 text-green-700'"
              >
                {{ row.kategori }}
              </span>
            </td>
            <td class="px-4 py-2">{{ row.lokasi }}</td> <td class="px-4 py-2">{{ row.jumlah }}</td>
            <td class="px-4 py-2">{{ row.tanggal_masuk }}</td>
            <td class="px-4 py-2">{{ row.tanggal_keluar || '-' }}</td>
            <td class="px-4 py-2">
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="
                  row.status.toLowerCase() === 'baik' || row.status.toLowerCase() === 'tersedia'
                    ? 'bg-green-100 text-green-700'
                    : row.status.toLowerCase() === 'dipinjam'
                    ? 'bg-yellow-100 text-yellow-700'
                    : row.status.toLowerCase() === 'rusak'
                    ? 'bg-red-100 text-red-700'
                    : 'bg-gray-100 text-gray-700'
                "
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
defineProps({
  title: {
    type: String,
    required: true
  },
  items: {
    type: Array,
    required: true
  }
})
</script>