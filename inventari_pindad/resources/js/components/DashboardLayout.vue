<template>
  <div class="relative min-h-screen md:flex">
    <div v-if="isSidebarOpen" @click="isSidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-20 md:hidden"></div>
    <aside 
      :class="[
        'fixed inset-y-0 left-0 z-30 w-64 bg-pindad-dark-blue text-white flex flex-col transition-transform duration-300 ease-in-out',
        isSidebarOpen ? 'translate-x-0' : '-translate-x-full',
        'md:relative md:translate-x-0'
      ]"
    >
      <div class="h-20 flex items-center justify-center px-4 border-b border-pindad-light-blue flex-shrink-0">
        <img class="h-12 w-auto mr-3" :src="pindadLogo" alt="Pindad Logo" />
        <div class="flex flex-col">
          <span class="font-bold text-lg leading-tight">Inventari</span>
          <span class="text-sm text-gray-300 leading-tight">Layanan IT</span>
        </div>
      </div>
      <nav class="flex-grow mt-5 px-4">
        <router-link to="/dashboard" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-pindad-light-blue" active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">Dashboard</router-link>
        <router-link to="/transaksi" class="block py-2.5 px-4 rounded transition duration-200 mt-2 hover:bg-pindad-light-blue" active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">Transaksi</router-link>
        <router-link to="/laporan" class="block py-2.5 px-4 rounded transition duration-200 mt-2 hover:bg-pindad-light-blue" active-class="bg-pindad-golden-yellow text-pindad-dark-blue font-bold">Laporan</router-link>
      </nav>
      <div class="p-4 border-t border-pindad-light-blue flex-shrink-0">
      </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
      <header class="flex justify-between items-center p-4 bg-white border-b md:hidden">
        <div class="font-bold text-pindad-dark-blue">Inventari Pindad</div>
        <button @click="isSidebarOpen = !isSidebarOpen" class="text-pindad-dark-blue focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path v-if="!isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </header>
      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
        <div class="container mx-auto px-6 py-8">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import pindadLogo from '../assets/pindad-logo.png';

const isSidebarOpen = ref(false);
</script>