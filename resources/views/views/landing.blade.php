<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CCDC - Tiga Serangkai University</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-l from-teal-600 to-teal-800 shadow" 
       x-data="{ open: false, homeOpen: false }">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center">
      <div class="text-2xl font-bold text-white mr-8">CCDC</div>
      
      <!-- Menu Desktop -->
      <ul class="hidden md:flex space-x-8 text-gray-100 font-medium items-center">
        <li class="flex items-center space-x-2 relative">
          <button @click="homeOpen = !homeOpen" 
                  class="hover:text-yellow-400 focus:outline-none flex items-center space-x-1">
            <span>Home</span>
            <svg :class="{ 'rotate-90': homeOpen }" 
                 class="w-4 h-4 transform transition-transform" 
                 fill="none" stroke="currentColor" stroke-width="2" 
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </button>
          <!-- Submenu -->
          <div x-show="homeOpen" 
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="opacity-0 -translate-x-10"
               x-transition:enter-end="opacity-100 translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="opacity-100 translate-x-0"
               x-transition:leave-end="opacity-0 -translate-x-10"
               class="flex space-x-6 ml-6 text-gray-100 absolute left-full top-0">
            <a href="{{ route('karir') }}" class="hover:text-yellow-400">Karir</a>
            <a href="{{ route('event') }}" class="hover:text-yellow-400">Event</a>
            <a href="#" class="hover:text-yellow-400 whitespace-nowrap">Tracer Study</a>
            <a href="{{ url('/artikel') }}" class="hover:text-yellow-400 font-semibold">Artikel</a>
          </div>
        </li>
      </ul>

      <div class="flex-1"></div>
      <a href="{{ route('userlogin') }}" 
         class="hidden md:inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">Login / Register</a>

      <button @click="open = !open" class="md:hidden text-white ml-4">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

    <div x-show="open" 
         class="md:hidden bg-gradient-to-l from-teal-600 to-teal-800 px-4 pt-4 pb-6 space-y-4 text-gray-100 font-medium">
      <button @click="homeOpen = !homeOpen" 
              class="w-full text-left hover:text-yellow-400 flex justify-between items-center">
        Home
        <svg :class="{ 'rotate-90': homeOpen }" 
             class="w-5 h-5 transform transition-transform" 
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>
      <div x-show="homeOpen" class="pl-4 space-y-2">
        <a href="#" class="block hover:text-yellow-400">Karir</a>
        <a href="#" class="block hover:text-yellow-400">Event</a>
        <a href="#" class="block hover:text-yellow-400">Tracer Study</a>
        <a href="#" class="block hover:text-yellow-400">Artikel</a>
      </div>
      <a href="{{ route('userlogin') }}" 
         class="block bg-yellow-500 text-white text-center px-4 py-2 rounded hover:bg-yellow-600 transition">Login / Register</a>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="bg-gradient-to-l from-teal-600 to-teal-800 text-white text-center py-16">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Character & Career Development Center</h1>
    <p class="mb-6 text-lg">Mendukung pengembangan karier mahasiswa dan alumni Tiga Serangkai University</p>
  </section>

  <!-- Layout Utama -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-4 py-12">
    <!-- Sidebar Kiri -->
    <div class="space-y-6 md:col-span-1">
      <!-- Event -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
        <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Upcoming Event</h3>
        <ul class="divide-y divide-gray-200">
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Rekrutmen Management Trainee PT KAI – 06 Agustus 2025</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Seminar Karir Pre Job Training – 27 Februari 2025</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Virtual Job Fair XXVI – 18-19 Maret 2025</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Workshop UI/UX Design – 10 April 2025</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Pelatihan Digital Marketing – 22 Mei 2025</li>
        </ul>
        <div class="text-right px-4 py-3 bg-gray-50">
         <a href="{{ route('event.detail') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
        </div>
      </div>

      <!-- Tips Karir -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
        <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Career Tips</h3>
        <ul class="divide-y divide-gray-200">
          <li class="p-4 hover:bg-gray-50 cursor-pointer">4 Tips Interview Bahasa Inggris Tanpa Panik</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Jadi Generalis atau Spesialis? Simak Panduan Karir</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">5 Kesalahan Umum Fresh Graduate</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Networking Efektif di Dunia Kerja</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Cara Membuat CV ATS Friendly</li>
        </ul>
        <div class="text-right px-4 py-3 bg-gray-50">
          <a href="{{ route('karir') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
        </div>
      </div>
    </div>

    <!-- Konten Lowongan (Tengah) -->
<div class="md:col-span-2 space-y-6">
  <div class="bg-white shadow-md rounded-xl p-6 transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
    <h2 class="text-xl font-bold text-teal-700 mb-4">Lowongan Terbaru</h2>

    <!-- Card Lowongan -->
    <div class="border-b py-4">
      <h3 class="text-lg font-semibold text-blue-700">PT. Eksa Digital Agency</h3>
      <p class="text-sm text-gray-600">Industri: Periklanan</p>
      <p class="mt-1">Posisi: <span class="font-medium">Marketing Online</span> <span class="bg-yellow-400 text-xs px-2 py-0.5 rounded">New</span></p>
      <p class="text-sm text-gray-500">Batas: 19 September 2025 (16 hari lagi)</p>
      <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="border-b py-4">
      <h3 class="text-lg font-semibold text-blue-700">PT. Charnic Capital Tbk</h3>
      <p class="text-sm text-gray-600">Industri: Investasi Keuangan</p>
      <p class="mt-1">Posisi: <span class="font-medium">Accounting and Finance Staff</span></p>
      <p class="text-sm text-gray-500">Batas: 7 September 2025 (4 hari lagi)</p>
      <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="border-b py-4">
      <h3 class="text-lg font-semibold text-blue-700">UNDIP Merchandise</h3>
      <p class="text-sm text-gray-600">Industri: Lainnya</p>
      <p class="mt-1">Posisi: <span class="font-medium">Staff Administrasi dan Keuangan</span> <span class="bg-gray-400 text-white text-xs px-2 py-0.5 rounded">Closed</span></p>
      <p class="text-sm text-gray-500">Batas: 4 Agustus 2025</p>
      <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="border-b py-4">
      <h3 class="text-lg font-semibold text-blue-700">Bank Central Asia (BCA)</h3>
      <p class="text-sm text-gray-600">Industri: Perbankan</p>
      <p class="mt-1">Posisi: <span class="font-medium">Customer Service Officer</span></p>
      <p class="text-sm text-gray-500">Batas: 25 September 2025 (22 hari lagi)</p>
      <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
    </div>

    <div class="py-4">
      <h3 class="text-lg font-semibold text-blue-700">Shopee Indonesia</h3>
      <p class="text-sm text-gray-600">Industri: E-Commerce</p>
      <p class="mt-1">Posisi: <span class="font-medium">Software Engineer (Frontend)</span> <span class="bg-yellow-400 text-xs px-2 py-0.5 rounded">New</span></p>
      <p class="text-sm text-gray-500">Batas: 30 September 2025 (27 hari lagi)</p>
      <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center space-x-2 mt-6">
      <button class="px-3 py-1 bg-teal-600 text-white rounded">1</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">2</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">3</button>
      <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded">Lanjut »</button>
    </div>
  </div>
</div>


    <!-- Sidebar Kanan -->
    <div class="space-y-6 md:col-span-1">
      <!-- Berita -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
        <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Berita</h3>
        <ul class="divide-y divide-gray-200">
          <li class="p-4 hover:bg-gray-50 cursor-pointer">PT KAI Gandeng UNS Gelar Campus Hiring 2025</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">BRI Kunjungi UNS, Pererat Sinergi</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">PT Nihon Seiki Indonesia Jaring Talenta Muda UNS</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Mahasiswa UNS Menang Kompetisi Nasional</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Kolaborasi UNS dan Startup Lokal</li>
        </ul>
        <div class="text-right px-4 py-3 bg-gray-50">
          <a href="{{ url('/berita') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
        </div>
      </div>

      <!-- Artikel -->
      <div class="bg-white shadow-md rounded-xl overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
        <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Artikel</h3>
        <ul class="divide-y divide-gray-200">
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Mengenal CDC-TSU</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Berperilaku Seperti Karyawan Baru Setiap Hari</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Panduan Sukses Karier Bagi Fresh Graduate</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Tips Meningkatkan Personal Branding</li>
          <li class="p-4 hover:bg-gray-50 cursor-pointer">Strategi Bertahan di Dunia Kerja Digital</li>
        </ul>
        <div class="text-right px-4 py-3 bg-gray-50">
          <a href="/artikel/detail" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-l from-teal-600 to-teal-800 text-white py-4 text-center">
    <p>© 2025 CCDC - Tiga Serangkai University</p>
  </footer>

</body>
</html>
