<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Artikel</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold">Artikel</h1>
        <p class="text-teal-100 text-sm">Detail artikel & insight terbaru</p>
      </div>
      <a href="/" class="hover:text-yellow-400 font-semibold">Home</a>
    </div>
  </nav>

  <!-- Konten Artikel -->
  <div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-teal-700 mb-4">Mengenal CDC-TSU</h2>
    <p class="text-gray-500 text-sm mb-6">📝 Dipublikasikan: 10 Januari 2025</p>

    <!-- Isi Artikel -->
    <div class="prose max-w-none">
      <p>
        Career Development Center Tiga Serangkai University (CDC-TSU) merupakan pusat layanan karir yang membantu mahasiswa dan alumni dalam mempersiapkan diri memasuki dunia kerja. 
      </p>
      <p>
        CDC-TSU menyediakan berbagai program seperti seminar karir, pelatihan soft skills, hingga job fair untuk mempertemukan mahasiswa dengan perusahaan.
      </p>
      <p>
        Dengan adanya CDC-TSU, diharapkan mahasiswa dan alumni lebih siap menghadapi tantangan dunia kerja dan dapat meraih kesuksesan karir.
      </p>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-8">
      <a href="/artikel" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
        ← Kembali ke Artikel
      </a>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-l from-teal-600 to-teal-800 text-white py-4 text-center mt-12">
    <p>© 2025 Tiga Serangkai University</p>
  </footer>

</body>
</html>
