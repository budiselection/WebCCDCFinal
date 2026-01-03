<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <!-- Judul Berita -->
      <div>
        <h1 class="text-2xl font-bold">Berita</h1>
        <p class="text-teal-100 text-sm">Ikuti informasi terbaru seputar kampus dan karir!</p>
      </div>
      <!-- Tombol Home -->
      <a href="/" class="hover:text-yellow-400 font-semibold">Home</a>
    </div>
  </nav>

  <!-- Filter & Search -->
  <div class="max-w-6xl mx-auto px-4 mt-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      
      <!-- Search -->
      <div class="flex-1">
        <input type="text" placeholder="Cari berita..." 
               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Filter -->
      <div class="flex gap-2">
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Kategori</option>
          <option>Kampus</option>
          <option>Karir</option>
          <option>Event</option>
          <option>Prestasi</option>
        </select>
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Tahun</option>
          <option>2025</option>
          <option>2024</option>
          <option>2023</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Daftar Berita -->
  <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">

    <!-- Card Berita -->
    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">PT KAI Gandeng UNS Gelar Campus Hiring 2025</h3>
      <p class="text-gray-600 mb-2">📅 05 September 2025</p>
      <p class="text-gray-700 mb-4">PT KAI bekerjasama dengan UNS mengadakan Campus Hiring khusus untuk mahasiswa dan alumni...</p>
      <a href="/berita/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">BRI Kunjungi UNS, Pererat Sinergi</h3>
      <p class="text-gray-600 mb-2">📅 03 September 2025</p>
      <p class="text-gray-700 mb-4">Bank BRI berkunjung ke UNS untuk mempererat sinergi dan membuka peluang kerjasama strategis...</p>
      <a href="/berita/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Mahasiswa UNS Menang Kompetisi Nasional</h3>
      <p class="text-gray-600 mb-2">📅 28 Agustus 2025</p>
      <p class="text-gray-700 mb-4">Mahasiswa UNS berhasil meraih juara pertama dalam kompetisi nasional bidang teknologi...</p>
      <a href="/berita/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center space-x-2 mt-8">
      <button class="px-3 py-1 bg-teal-600 text-white rounded">1</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">2</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">3</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">Lanjut »</button>
    </div>

  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-l from-teal-600 to-teal-800 text-white py-4 text-center">
    <p>© 2025 Tiga Serangkai University</p>
  </footer>

</body>
</html>
