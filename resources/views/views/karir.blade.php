<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lowongan Karir</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <!-- Judul Karir -->
      <div>
        <h1 class="text-2xl font-bold">Lowongan Karir</h1>
        <p class="text-teal-100 text-sm">Temukan peluang kerja dan magang sesuai minatmu</p>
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
        <input type="text" placeholder="Cari posisi atau perusahaan..." 
               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Filter -->
      <div class="flex gap-2">
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Lokasi</option>
          <option>Jakarta</option>
          <option>Surakarta</option>
          <option>Semarang</option>
        </select>
        <select class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
          <option>Semua Industri</option>
          <option>Perbankan</option>
          <option>Teknologi</option>
          <option>Pendidikan</option>
          <option>Retail</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Daftar Lowongan -->
  <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">
    
    <!-- Card Lowongan -->
    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Frontend Developer</h3>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📍</span> PT Digital Kreatif - Jakarta
      </p>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📅</span> Deadline: 20 September 2025
      </p>
      <p class="text-gray-700 mb-4">Membangun antarmuka website dengan teknologi modern.</p>
      <a href="#" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">UI/UX Designer</h3>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📍</span> Startup Edukasi - Yogyakarta
      </p>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📅</span> Deadline: 25 September 2025
      </p>
      <p class="text-gray-700 mb-4">Merancang pengalaman pengguna aplikasi berbasis mobile.</p>
      <a href="#" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Marketing Officer</h3>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📍</span> Bank Central Asia (BCA) - Surakarta
      </p>
      <p class="flex items-center text-gray-600 mb-2">
        <span class="mr-2">📅</span> Deadline: 30 September 2025
      </p>
      <p class="text-gray-700 mb-4">Mengelola strategi pemasaran dan relasi nasabah.</p>
      <a href="#" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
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
