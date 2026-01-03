<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Event</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold">Event</h1>
        <p class="text-teal-100 text-sm">Detail event & agenda terbaru</p>
      </div>
      <a href="/" class="hover:text-yellow-400 font-semibold">Home</a>
    </div>
  </nav>

  <!-- Konten Event -->
  <div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-teal-700 mb-4">Seminar Karir Pre Job Training</h2>
    <p class="text-gray-500 text-sm mb-6">📅 27 Februari 2025 | 📍 Aula Tiga Serangkai University</p>

    <!-- Isi Event -->
    <div class="prose max-w-none">
      <p>
        Seminar ini bertujuan membekali mahasiswa dengan keterampilan praktis sebelum memasuki dunia kerja, 
        meliputi penyusunan CV, teknik wawancara, dan pengenalan dunia industri.
      </p>
      <p>
        Narasumber berasal dari perusahaan multinasional serta alumni berprestasi yang sudah sukses berkarir.
      </p>
      <p>
        Jangan lewatkan kesempatan ini untuk menambah wawasan dan memperluas networking profesional kamu.
      </p>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-8 flex space-x-3">
      <a href="/event" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
        ← Kembali ke Event
      </a>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-l from-teal-600 to-teal-800 text-white py-4 text-center mt-12">
    <p>© 2025 Tiga Serangkai University</p>
  </footer>

</body>
</html>
