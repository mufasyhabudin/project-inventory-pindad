<template>
  <div>
    <h1 class="text-2xl font-bold mb-4 text-pindad-dark-blue">🔄 Peminjaman & Pengembalian (Tools)</h1>
    
    <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md">
      <thead class="bg-pindad-light-blue text-white">
        <tr>
          <th class="border px-2 py-1">Nama Barang</th>
          <th class="border px-2 py-1">Kategori</th>
          <th class="border px-2 py-1">Jumlah Tersedia</th>
          <th class="border px-2 py-1">Status</th>
          <th class="border px-2 py-1">Dipinjam oleh</th>
          <th class="border px-2 py-1">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="toolsData.length === 0">
            <td colspan="6" class="text-center py-4 text-gray-500">Tidak ada barang 'Tools' yang tersedia atau semua sedang dipinjam.</td>
        </tr>
        <!-- PERUBAHAN DI SINI: v-for sekarang menggunakan 'toolsData' -->
        <tr v-for="item in toolsData" :key="item.kode_asset" class="text-center even:bg-gray-50">
          <td class="border px-2 py-1">{{ item.nama_barang }}</td>
          <td class="border px-2 py-1">{{ item.kategori }}</td>
          <td class="border px-2 py-1 font-bold">{{ item.jumlah }}</td>
          <td class="border px-2 py-1">{{ item.status }}</td>
          <td class="border px-2 py-1">{{ item.status === 'dipinjam' ? item.nama_pegawai : '-' }}</td>
          <td class="border px-2 py-1">
            <button 
              v-if="item.status !== 'dipinjam' && item.jumlah > 0"
              @click="openPinjamModal(item)"
              class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
              Pinjam
            </button>
            <button 
              v-if="item.status === 'dipinjam'"
              @click="handleKembalikan(item)"
              class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
              Kembalikan
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Pinjam (tidak ada perubahan di sini) -->
    <div v-if="isPinjamModalVisible" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center p-4">
      <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Pinjam: {{ currentItem.nama_barang }}</h2>
        <form @submit.prevent="handlePinjam">
          <div class="mb-4">
            <label class="block mb-1">Nama Peminjam</label>
            <input v-model="formPinjam.nama_pegawai" type="text" class="border p-2 rounded w-full" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1">Jumlah Pinjam (Maks: {{ currentItem.jumlah }})</label>
            <input v-model.number="formPinjam.jumlah_pinjam" type="number" :max="currentItem.jumlah" min="1" class="border p-2 rounded w-full" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1">Tanggal Pinjam (Tanggal Keluar)</label>
            <input v-model="formPinjam.tanggal_keluar" type="date" class="border p-2 rounded w-full" required />
          </div>
          <div class="flex justify-end gap-4 mt-6">
            <button type="button" @click="isPinjamModalVisible = false" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
            <button type="submit" class="bg-pindad-dark-blue text-white px-4 py-2 rounded">Konfirmasi Pinjam</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'; // Tambahkan 'computed'

const allData = ref([]);
const isPinjamModalVisible = ref(false);
const currentItem = ref({});
const formPinjam = ref({
  nama_pegawai: '',
  jumlah_pinjam: 1,
  tanggal_keluar: new Date().toISOString().slice(0, 10),
});

const loadData = async () => {
  try {
    const response = await fetch('/api/transaksi');
    if (!response.ok) throw new Error('Gagal memuat data');
    allData.value = await response.json();
  } catch (error) {
    console.error('Error fetch data:', error);
  }
};

onMounted(loadData);

// PERUBAHAN DI SINI: Buat computed property untuk memfilter data Tools
const toolsData = computed(() => {
  return allData.value.filter(item => item.kategori.toLowerCase() === 'tools');
});


const openPinjamModal = (item) => {
  currentItem.value = item;
  formPinjam.value = {
    nama_pegawai: '',
    jumlah_pinjam: 1,
    tanggal_keluar: new Date().toISOString().slice(0, 10),
  };
  isPinjamModalVisible.value = true;
};

const handlePinjam = async () => {
  try {
    const url = `/api/transaksi/${currentItem.value.kode_asset}/pinjam`;
    const res = await fetch(url, {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(formPinjam.value),
    });
    const result = await res.json();
    if (res.ok) {
      alert(result.message);
      isPinjamModalVisible.value = false;
      loadData();
    } else {
      throw new Error(result.message || "Gagal meminjam barang");
    }
  } catch (error) {
    alert("Error: " + error.message);
  }
};

const handleKembalikan = async (item) => {
  const jumlahDikembalikan = prompt(`Berapa jumlah ${item.nama_barang} yang dikembalikan?`, 1);
  
  if (jumlahDikembalikan && !isNaN(jumlahDikembalikan) && parseInt(jumlahDikembalikan) > 0) {
    try {
      const url = `/api/transaksi/${item.kode_asset}/kembalikan`;
      const res = await fetch(url, { 
        method: 'POST',
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ jumlah_dikembalikan: parseInt(jumlahDikembalikan) })
      });
      const result = await res.json();
      if (res.ok) {
        alert(result.message);
        loadData();
      } else {
        throw new Error(result.message || "Gagal mengembalikan barang");
      }
    } catch (error) {
      alert("Error: " + error.message);
    }
  }
};
</script>
