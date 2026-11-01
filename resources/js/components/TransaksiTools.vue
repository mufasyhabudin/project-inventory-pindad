<template>
  <div>
    <h1 class="text-2xl font-bold mb-4 text-pindad-dark-blue">🛠️ Manajemen Tools IT</h1>
    
    <form @submit.prevent="saveData" class="grid grid-cols-2 gap-4 mb-6 bg-white p-6 rounded-lg shadow-md">
      <input v-model="form.kode_asset" type="text" placeholder="Kode Assets" class="border p-2 rounded" required />
      <input v-model="form.nama_barang" type="text" placeholder="Nama Barang" class="border p-2 rounded" required />
      <input v-model="form.nama_pegawai" type="text" placeholder="Nama Pegawai" class="border p-2 rounded" required />
      <input v-model="form.jumlah" type="number" placeholder="Jumlah" class="border p-2 rounded" required />
      
      <select v-model="form.lokasi" class="border p-2 rounded" required>
        <option disabled value="">Pilih Lokasi</option>
        <option>Gudang 1</option>
        <option>Gudang 2</option>
        <option>Gudang 3</option>
      </select>
      
      <select v-model="form.status" class="border p-2 rounded" required>
        <option value="tersedia">Tersedia</option>
        <option value="dipinjam">Dipinjam</option>
        <option value="rusak">Rusak</option>
      </select>

      <div class="col-span-2 flex gap-3">
        <button type="submit" class="bg-pindad-dark-blue text-white px-4 py-2 rounded hover:bg-pindad-light-blue">Tambah</button>
        <button type="button" @click="resetForm" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Reset</button>
      </div>
    </form>
    
    <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md">
      <thead class="bg-pindad-light-blue text-white">
        <tr>
          <th class="border px-2 py-1">Kode Asset</th>
          <th class="border px-2 py-1">Nama Barang</th>
          <th class="border px-2 py-1">Pegawai</th>
          <th class="border px-2 py-1">Jumlah</th>
          <th class="border px-2 py-1">Lokasi</th>
          <th class="border px-2 py-1">Status</th>
          <th class="border px-2 py-1">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in toolsData" :key="item.kode_asset" class="text-center even:bg-gray-50">
          <td class="border px-2 py-1">{{ item.kode_asset }}</td>
          <td class="border px-2 py-1">{{ item.nama_barang }}</td>
          <td class="border px-2 py-1">{{ item.nama_pegawai }}</td>
          <td class="border px-2 py-1">{{ item.jumlah }}</td>
          <td class="border px-2 py-1">{{ item.lokasi }}</td>
          <td class="border px-2 py-1">{{ item.status }}</td>
          <td class="border px-2 py-1 space-x-2">
            <button @click="openEditModal(item)" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</button>
            <button @click="deleteData(item.kode_asset)" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="isEditModalVisible" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center p-4">
      <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Edit: {{ currentEditItem.nama_barang }}</h2>
        <form @submit.prevent="handleUpdate">
          <div class="mb-4">
            <label class="block mb-1">Lokasi</label>
            <select v-model="currentEditItem.lokasi" class="border p-2 rounded w-full" required>
              <option>Gudang 1</option>
              <option>Gudang 2</option>
              <option>Gudang 3</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block mb-1">Jumlah</label>
            <input v-model="currentEditItem.jumlah" type="number" class="border p-2 rounded w-full" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select v-model="currentEditItem.status" class="border p-2 rounded w-full" required>
              <option value="tersedia">Tersedia</option>
              <option value="dipinjam">Dipinjam</option>
              <option value="rusak">Rusak</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block mb-1">Tanggal Keluar (jika dipinjam)</label>
            <input v-model="currentEditItem.tanggal_keluar" type="date" class="border p-2 rounded w-full" />
          </div>
          <div class="flex justify-end gap-4 mt-6">
            <button type="button" @click="isEditModalVisible = false" class="bg-gray-400 text-white px-4 py-2 rounded">Batal</button>
            <button type="submit" class="bg-pindad-dark-blue text-white px-4 py-2 rounded">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const allData = ref([]);
const isEditModalVisible = ref(false);
const currentEditItem = ref({});
const form = ref({
  kode_asset: "",
  nama_barang: "",
  nama_pegawai: "",
  jumlah: "",
  lokasi: "Gudang 1",
  kategori: "Tools",
  status: "tersedia",
});

// FUNGSI-FUNGSI YANG SUDAH DILENGKAPI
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

const toolsData = computed(() => {
  return allData.value.filter(item => item.kategori.toLowerCase() === 'tools');
});

const resetForm = () => {
  form.value = {
    kode_asset: "",
    nama_barang: "",
    nama_pegawai: "",
    jumlah: "",
    lokasi: "Gudang 1",
    kategori: "Tools",
    status: "tersedia",
  };
};

const saveData = async () => {
  try {
    const res = await fetch("/api/transaksi", {
      method: 'POST',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(form.value),
    });
    
    const result = await res.json();
    if (result.success) {
      alert(result.message);
      loadData();
      resetForm();
    } else {
      throw new Error(result.message || "Gagal menyimpan data");
    }
  } catch (error) {
    alert("Gagal: " + error.message);
  }
};

const openEditModal = (item) => {
  currentEditItem.value = { ...item };
  isEditModalVisible.value = true;
};

const handleUpdate = async () => {
  try {
    const url = `/api/transaksi/${currentEditItem.value.kode_asset}`;
    const res = await fetch(url, {
      method: 'PUT',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        id_barang: currentEditItem.value.id_barang,
        jumlah: currentEditItem.value.jumlah,
        status: currentEditItem.value.status,
        tanggal_keluar: currentEditItem.value.tanggal_keluar,
        lokasi: currentEditItem.value.lokasi,
      }),
    });
    
    const result = await res.json();
    if (result.success) {
      alert(result.message);
      isEditModalVisible.value = false;
      loadData();
    } else {
      throw new Error(result.error || "Gagal update");
    }
  } catch (error) {
    alert("Error: " + error.message);
  }
};

const deleteData = async (kode_asset) => {
  if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
    try {
      const res = await fetch(`/api/transaksi/${kode_asset}`, { method: "DELETE" });
      const result = await res.json();
      alert(result.message);
      loadData();
    } catch (error) {
      alert("Gagal menghapus data.");
    }
  }
};
</script>