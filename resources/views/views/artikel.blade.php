<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artikel</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold">Artikel</h1>
        <p class="text-teal-100 text-sm">Kumpulan artikel pengembangan diri & karir</p>
      </div>
      <a href="/" class="hover:text-yellow-400 font-semibold">Home</a>
    </div>
  </nav>

  <!-- Search -->
  <div class="max-w-6xl mx-auto px-4 mt-8">
    <input type="text" placeholder="Cari artikel..." 
           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-600">
  </div>

  <!-- Daftar Artikel -->
  <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">

    <!-- Card Artikel -->
    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Mengenal CDC-TSU</h3>
      <p class="text-gray-600 mb-2">📝 Dipublikasikan: 10 Januari 2025</p>
      <p class="text-gray-700 mb-4">Artikel tentang peran CDC-TSU dalam mendukung mahasiswa dan alumni...</p>
      <a href="/artikel/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">Tips Meningkatkan Personal Branding</h3>
      <p class="text-gray-600 mb-2">📝 Dipublikasikan: 22 Februari 2025</p>
      <p class="text-gray-700 mb-4">Strategi jitu agar lebih dikenal di dunia profesional...</p>
      <a href="{{ url('/artikel') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>               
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
