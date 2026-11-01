<template>
  <!-- Overlay untuk mobile -->
  <div
    v-if="open"
    @click="$emit('close')"
    class="fixed inset-0 bg-black bg-opacity-50 md:hidden z-40"
  ></div>

  <!-- Sidebar -->
  <aside
    :class="[
      'fixed inset-y-0 left-0 w-64 bg-white shadow-md transform transition-transform duration-300 z-50',
      open ? 'translate-x-0' : '-translate-x-full'
    ]"
  >
    <div class="p-6 font-bold text-xl border-b flex justify-between items-center">
      Inventaris
      <button @click="$emit('close')" class="md:hidden p-1">✕</button>
    </div>

    <nav class="mt-6">
      <ul>
        <li>
          <router-link
            to="/"
            class="flex items-center px-6 py-3 hover:bg-gray-200 rounded-md"
          >
            Home
          </router-link>
        </li>
        <li>
          <router-link
            to="/transaksi"
            class="flex items-center px-6 py-3 hover:bg-gray-200 rounded-md"
          >
            Transaksi
          </router-link>
        </li>
        <li>
          <router-link
            to="/laporan"
            class="flex items-center px-6 py-3 hover:bg-gray-200 rounded-md"
          >
            Laporan
          </router-link>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<script setup>
defineProps({
  open: Boolean
})
</script>
