<template>
  <div v-if="open" @click="$emit('close')" class="fixed inset-0 bg-black bg-opacity-50 z-20"></div>

  <aside 
    :class="[
      'fixed inset-y-0 left-0 z-30 w-64 bg-pindad-dark-blue text-white flex flex-col transition-transform duration-300 ease-in-out',
      open ? 'translate-x-0' : '-translate-x-full'
    ]"
  >
    <div class="h-20 flex items-center justify-center px-4 border-b border-pindad-light-blue flex-shrink-0">
      <!--img class="h-12 w-auto mr-3" :src="pindadLogo" alt="Pindad Logo" /-->
      <div class="flex flex-col">
        <span class="font-bold text-lg leading-tight">Inventari</span>
        <span class="text-sm text-gray-300 leading-tight">Layanan TI</span>
      </div>
      <button @click="$emit('close')" class="absolute top-4 right-4 text-white">
         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
      </button>
    </div>
    
    <nav class="flex-grow mt-5 px-4">
      <router-link 
        to="/dashboard"
        @click="$emit('close')"
        class="block py-2.5 px-4 rounded transition duration-200 hover:bg-pindad-light-blue"
        active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">
        Dashboard
      </router-link>

      <div class="mt-2">
        <button @click="isTransaksiOpen = !isTransaksiOpen" class="w-full flex justify-between items-center py-2.5 px-4 rounded transition duration-200 hover:bg-pindad-light-blue">
          <span>Managemen Stock</span>
          <svg :class="['w-4 h-4 transition-transform', isTransaksiOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>
        <div v-if="isTransaksiOpen" class="pl-4 mt-2">
          <router-link to="/transaksi/manufaktur" @click="$emit('close')" class="block py-2 px-4 rounded text-sm hover:bg-pindad-light-blue" active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">Manufaktur</router-link>
          <router-link to="/transaksi/tools" @click="$emit('close')" class="block py-2 px-4 rounded text-sm hover:bg-pindad-light-blue mt-1" active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">Tools</router-link>
        </div>
      </div>

      <router-link
        to="/Peminjaman"
        @click="$emit('close')"
        class="block py-2.5 px-4 rounded transition duration-200 mt-2 hover:bg-pindad-light-blue"
        active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">
        Peminjaman
      </router-link>

      <router-link
        to="/laporan"
        @click="$emit('close')"
        class="block py-2.5 px-4 rounded transition duration-200 mt-2 hover:bg-pindad-light-blue"
        active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">
        Laporan
      </router-link>

    </nav>

    <div class="p-4 border-t border-pindad-light-blue flex-shrink-0">
       <button class="w-full bg-pindad-golden-yellow text-pindad-dark-blue px-3 py-2 rounded-md text-sm font-medium hover:bg-pindad-dark-yellow hover:text-white">
          SuperAdmin
       </button>
    </div>
  </aside>
</template>

<script setup>
import { ref } from 'vue';
import pindadLogo from '../assets/pindad-logo.png'; // Pastikan path ini benar

defineProps({
  open: Boolean
});

defineEmits(['close']);

// State untuk mengontrol buka/tutup dropdown transaksi
const isTransaksiOpen = ref(false);
</script>