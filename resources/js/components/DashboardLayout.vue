<template>
  <div class="relative min-h-screen bg-gray-100">
    <Sidebar :open="isSidebarOpen" @close="isSidebarOpen = false" />

    <div class="flex flex-col flex-1">
      <header class="flex justify-between items-center p-4 bg-pindad-dark-blue border-b shadow-sm">
        <button @click="isSidebarOpen = true" class="text-white focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
          </svg>
        </button>
        <div class="font-bold text-lg text-white">Inventaris Infrakstuktur TI Di Departemen Layanan TI</div>
        <img class="h-12 w-auto mr-3" :src="pindadLog" alt="" /> 
      </header>

      <main class="flex-1 p-6">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import Sidebar from '../components/Sidebar.vue'; // Pastikan path ini benar
import pindadLogo from '../assets/pindad-logo.png'; // Pastikan path ini benar

defineProps({
  open: Boolean
});

defineEmits(['close']);
// State untuk mengontrol visibilitas sidebar
const isSidebarOpen = ref(false);
</script>