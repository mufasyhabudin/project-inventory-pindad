export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      // --- Warna Kustom Pindad ---
      colors: {
        'pindad-dark-blue': '#0078d3ff',    // Biru Gelap Pindad
        'pindad-light-blue': '#001553ff',   // Biru Sedikit Lebih Terang (untuk border/hover)
        'pindad-golden-yellow': '#F7C730',// Kuning Emas Cerah (dari bintang)
        'pindad-dark-yellow': '#D4A729',  // Kuning Emas Gelap (dari teks "pindad")
      },
      // --- Akhir Warna Kustom ---
    },
  },  
  plugins: [],
}