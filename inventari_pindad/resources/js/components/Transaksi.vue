<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4 text-pindad-dark-blue">📦 Manajemen Transaksi</h1>

    <form @submit.prevent="saveData" class="grid grid-cols-2 gap-4 mb-6 bg-white p-6 rounded-lg shadow-md">
      <input v-model="form.kode_barang" type="text" placeholder="Kode Barang" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
      <input v-model="form.nama_barang" type="text" placeholder="Nama Barang" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
      <input v-model="form.kategori" type="text" placeholder="Kategori (mis: IT, Manufaktur)" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
      <input v-model="form.nama_pegawai" type="text" placeholder="Nama Pegawai" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
      <input v-model="form.jumlah" type="number" placeholder="Jumlah" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
      <input v-model="form.tanggal_keluar" type="date" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" />
      <select v-model="form.status" class="border border-gray-300 p-2 rounded focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required>
        <option value="ada">Ada</option>
        <option value="dipinjam">Dipinjam</option>
        <option value="rusak">Rusak</option>
      </select>

      <div class="col-span-2 flex gap-3">
        <button type="submit" class="bg-pindad-dark-blue text-white px-4 py-2 rounded hover:bg-pindad-light-blue">
          Tambah
        </button>
        <button type="button" @click="resetForm" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
          Reset
        </button>
      </div>
    </form>

    <table class="w-full border border-gray-300 bg-white rounded-lg shadow-md overflow-hidden">
      <thead class="bg-pindad-light-blue text-white">
        <tr>
          <th class="border px-2 py-1">Kode Barang</th>
          <th class="border px-2 py-1">ID Barang</th>
          <th class="border px-2 py-1">Nama Barang</th>
          <th class="border px-2 py-1">Kategori</th>
          <th class="border px-2 py-1">Nama Pegawai</th>
          <th class="border px-2 py-1">Jumlah</th>
          <th class="border px-2 py-1">Tanggal Masuk</th>
          <th class="border px-2 py-1">Tanggal Keluar</th>
          <th class="border px-2 py-1">Status</th>
          <th class="border px-2 py-1">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in data" :key="item.kode_barang" class="text-center even:bg-gray-50">
          <td class="border px-2 py-1">{{ item.kode_barang }}</td>
          <td class="border px-2 py-1">{{ item.id_barang }}</td>
          <td class="border px-2 py-1">{{ item.nama_barang }}</td>
          <td class="border px-2 py-1">{{ item.kategori }}</td>
          <td class="border px-2 py-1">{{ item.nama_pegawai }}</td>
          <td class="border px-2 py-1">{{ item.jumlah }}</td>
          <td class="border px-2 py-1">{{ item.tanggal_masuk }}</td>
          <td class="border px-2 py-1">{{ item.tanggal_keluar || "-" }}</td>
          <td class="border px-2 py-1">{{ item.status }}</td>
          <td class="border px-2 py-1 space-x-2">
            <button @click="openEditModal(item)" class="bg-pindad-golden-yellow text-pindad-dark-blue px-3 py-1 rounded hover:bg-pindad-dark-yellow">
              Edit
            </button>
            <button @click="deleteData(item.kode_barang)" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
              Hapus
            </button>
          </td>
        </tr>
      </tbody>
    </table>
    
    <div v-if="isEditModalVisible" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center p-4">
      <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-pindad-dark-blue">Edit Transaksi: {{ currentEditItem.kode_barang }}</h2>
        <form @submit.prevent="handleUpdate">
          <div class="mb-4">
            <label class="block mb-1 text-gray-700">Jumlah</label>
            <input v-model="currentEditItem.jumlah" type="number" class="border border-gray-300 p-2 rounded w-full focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 text-gray-700">Status</label>
            <select v-model="currentEditItem.status" class="border border-gray-300 p-2 rounded w-full focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" required>
              <option value="ada">Ada</option>
              <option value="dipinjam">Dipinjam</option>
              <option value="rusak">Rusak</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block mb-1 text-gray-700">Tanggal Keluar</label>
            <input v-model="currentEditItem.tanggal_keluar" type="date" class="border border-gray-300 p-2 rounded w-full focus:border-pindad-light-blue focus:ring focus:ring-pindad-light-blue focus:ring-opacity-50" />
          </div>
          <div class="flex justify-end gap-4 mt-6">
            <button type="button" @click="isEditModalVisible = false" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
              Batal
            </button>
            <button type="submit" class="bg-pindad-dark-blue text-white px-4 py-2 rounded hover:bg-pindad-light-blue">
              Update
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

const data = ref([]);

// State untuk modal edit
const isEditModalVisible = ref(false);
const currentEditItem = ref({
  kode_barang: '',
  jumlah: 0,
  status: 'ada',
  tanggal_keluar: '',
});

// Form untuk TAMBAH DATA
const form = ref({
  kode_barang: "",
  nama_barang: "",
  kategori: "",
  nama_pegawai: "",
  jumlah: "",
  // tanggal_masuk tidak perlu di form, karena di-handle backend
  tanggal_keluar: "",
  status: "ada",
});

const loadData = async () => {
  try {
    const res = await fetch("/api/transaksi");
    if (!res.ok) throw new Error("Gagal memuat data dari server");
    data.value = await res.json();
  } catch (error) {
    console.error("Error saat memuat data:", error);
    alert(error.message);
  }
};

// Fungsi untuk MENAMBAH data baru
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
      loadData(); // Muat ulang semua data setelah berhasil menambah
      resetForm();
    } else {
      throw new Error(result.message || "Terjadi kesalahan saat menyimpan data");
    }
  } catch (error) {
    console.error("Error saat menyimpan data:", error);
    alert("Gagal: " + error.message);
  }
};

// Fungsi untuk MEMBUKA MODAL EDIT
const openEditModal = (item) => {
  currentEditItem.value = {
    kode_barang: item.kode_barang,
    jumlah: item.jumlah,
    status: item.status,
    tanggal_keluar: item.tanggal_keluar || '',
  };
  isEditModalVisible.value = true;
};

// Fungsi untuk MENG-UPDATE data dari modal
const handleUpdate = async () => {
  if (!currentEditItem.value.kode_barang) return;
  try {
    const url = `/api/transaksi/${currentEditItem.value.kode_barang}`;
    const res = await fetch(url, {
      method: 'PUT',
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        jumlah: currentEditItem.value.jumlah,
        status: currentEditItem.value.status,
        tanggal_keluar: currentEditItem.value.tanggal_keluar,
      }),
    });
    
    const result = await res.json();
    if (result.success) {
      alert(result.message);
      
      // Perbarui data di frontend secara lokal (tanpa reload)
      const index = data.value.findIndex(d => d.kode_barang === currentEditItem.value.kode_barang);
      if (index !== -1) {
        data.value[index].jumlah = result.data.jumlah;
        data.value[index].status = result.data.status;
        data.value[index].tanggal_keluar = result.data.tanggal_keluar;
      }
      
      isEditModalVisible.value = false; // Tutup modal
    } else {
      throw new Error(result.error || "Terjadi kesalahan saat update");
    }
  } catch (error) {
    console.error("Error saat update:", error);
    alert("Gagal update: " + error.message);
  }
};

const deleteData = async (kode_barang) => {
  if (confirm("Yakin ingin menghapus data ini?")) {
    try {
      const res = await fetch(`/api/transaksi/${kode_barang}`, { method: "DELETE" });
      const result = await res.json();
      alert(result.message);
      loadData();
    } catch (error) {
      console.error("Error saat menghapus data:", error);
      alert("Gagal menghapus data.");
    }
  }
};

const resetForm = () => {
  form.value = {
    kode_barang: "",
    nama_barang: "",
    kategori: "",
    nama_pegawai: "",
    jumlah: "",
    tanggal_keluar: "",
    status: "ada",
  };
};

// Memanggil loadData() saat komponen pertama kali dimuat
onMounted(loadData);
</script>