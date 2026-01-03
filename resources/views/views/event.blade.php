<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <!-- Judul Event -->
      <div>
        <h1 class="text-2xl font-bold">Upcoming Event</h1>
        <p class="text-teal-100 text-sm">Jangan lewatkan berbagai event pengembangan karir!</p>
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
        <input type="text" placeholder="Cari event..." 
               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Filter -->
      <div class="flex gap-2">
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Kategori</option>
          <option>Seminar</option>
          <option>Workshop</option>
          <option>Job Fair</option>
        </select>
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Bulan</option>
          <option>Januari</option>
          <option>Februari</option>
          <option>Maret</option>
          <option>April</option>
          <option>Mei</option>
          <option>Juni</option>
          <option>Juli</option>
          <option>Agustus</option>
          <option>September</option>
          <option>Oktober</option>
          <option>November</option>
          <option>Desember</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Daftar Event -->
  <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">

    <!-- Card Event -->
    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Rekrutmen Management Trainee PT KAI</h3>
      <p class="text-gray-600 mb-2">📅 06 Agustus 2025</p>
      <p class="text-gray-700 mb-4">Peluang berkarir di PT KAI untuk lulusan baru.</p>
      <a href="/event/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Seminar Karir Pre Job Training</h3>
      <p class="text-gray-600 mb-2">📅 27 Februari 2025</p>
      <p class="text-gray-700 mb-4">Belajar strategi menghadapi dunia kerja.</p>
      <a href="/event/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Virtual Job Fair XXVI</h3>
      <p class="text-gray-600 mb-2">📅 18-19 Maret 2025</p>
      <p class="text-gray-700 mb-4">Ikuti job fair virtual dengan puluhan perusahaan.</p>
      <a href="/event/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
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
