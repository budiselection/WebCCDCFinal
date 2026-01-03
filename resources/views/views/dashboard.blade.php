<!DOCTYPE html>
<html lang="id" x-data="{ open: false, homeOpen: false, userOpen: false, settingsOpen: false, activeTab: 'keamanan' }" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard CCDC</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    [x-cloak] { display: none !important; }
  </style>
</head>
<body class="font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

      <!-- Logo + Menu -->
      <div class="flex items-center space-x-10">
        <div class="text-2xl font-bold text-white">CCDC</div>

        <!-- Menu Desktop -->
        <ul class="hidden md:flex space-x-8 text-gray-100 font-medium items-center">
          <li class="flex items-center space-x-2 relative">
            <button @click="homeOpen = !homeOpen" 
                    class="hover:text-yellow-400 focus:outline-none flex items-center space-x-1">
              <span>Home</span>
              <svg :class="{ 'rotate-90': homeOpen }" 
                   class="w-4 h-4 transform transition-transform duration-300" 
                   fill="none" stroke="currentColor" stroke-width="2" 
                   viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
            </button>

            <!-- Submenu Desktop -->
            <div x-show="homeOpen" 
                 x-transition
                 class="flex space-x-6 ml-6 text-gray-100 absolute left-full top-0">
              <a href="{{ route('karir') }}" class="hover:text-yellow-400">Karir</a>
              <a href="{{ route('event') }}" class="hover:text-yellow-400">Event</a>
              <a href="#" class="hover:text-yellow-400 whitespace-nowrap">Tracer Study</a>
              <a href="{{ url('/artikel') }}" class="hover:text-yellow-400 font-semibold">Artikel</a>
            </div>
          </li>
        </ul>
      </div>

      <!-- Kanan: User Profile -->
      <div class="relative" x-data="{ userOpen: false }">
        <button @click="userOpen = !userOpen" class="flex items-center space-x-2 text-white focus:outline-none">
          <div class="w-9 h-9 rounded-full bg-yellow-400 flex items-center justify-center font-bold text-teal-800">
            U
          </div>
          <span class="hidden md:block">User</span>
          <svg :class="{ 'rotate-180': userOpen }" 
               class="w-4 h-4 transform transition-transform duration-200"
               fill="none" stroke="currentColor" stroke-width="2" 
               viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <!-- Dropdown User -->
        <div x-show="userOpen" x-cloak
             x-transition
             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 text-gray-700 z-50">
          <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
          <button @click="settingsOpen = true; userOpen = false" class="w-full text-left block px-4 py-2 hover:bg-gray-100">Pengaturan</button>
          <div class="border-t my-1"></div>
          <a href="/logout" class="block px-4 py-2 text-red-600 hover:bg-red-50">Logout</a>
        </div>
      </div>

      <!-- Tombol Hamburger (Mobile) -->
      <button @click="open = !open" class="md:hidden text-white focus:outline-none">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>

    <!-- Dropdown Mobile -->
    <div x-show="open" x-cloak x-transition
         class="md:hidden bg-gradient-to-r from-teal-600 to-teal-800 shadow-inner px-4 pt-4 pb-6 space-y-4 text-gray-100 font-medium">
      <button @click="homeOpen = !homeOpen" 
              class="flex justify-between items-center w-full hover:text-yellow-400 focus:outline-none">
        <span>Home</span>
        <svg :class="{ 'rotate-90': homeOpen }" 
             class="w-5 h-5 transform transition-transform duration-300" 
             fill="none" stroke="currentColor" stroke-width="2" 
             viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
      <div x-show="homeOpen" x-transition
           class="pl-4 space-y-2">
        <a href="#" class="block hover:text-yellow-400">Karir</a>
        <a href="#" class="block hover:text-yellow-400">Event</a>
        <a href="#" class="block hover:text-yellow-400 whitespace-nowrap">Tracer Study</a>
        <a href="#" class="block hover:text-yellow-400">Artikel</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section (tetap) -->
  <section class="bg-gradient-to-r from-teal-600 to-teal-800 text-white text-center py-20">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
      Selamat Datang di Character & Career Development Center
    </h1>
    <p class="mb-6 text-lg">
      Selamat datang di pusat informasi karier mahasiswa dan alumni Tiga Serangkai University
    </p>
  </section>

  <!-- ====== LAYOUT UTAMA: sama dengan landing ====== -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-4 py-12">
    <!-- Sidebar Kiri: Event + Career Tips -->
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

    <!-- Tengah: Lowongan (5 item + pagination) -->
    <div class="md:col-span-2 space-y-6">
      <div class="bg-white shadow-md rounded-xl p-6 transform transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20">
        <h2 class="text-xl font-bold text-teal-700 mb-4">Lowongan Terbaru</h2>

        <!-- 1 -->
        <div class="border-b py-4">
          <h3 class="text-lg font-semibold text-blue-700">PT. Eksa Digital Agency</h3>
          <p class="text-sm text-gray-600">Industri: Periklanan</p>
          <p class="mt-1">Posisi: <span class="font-medium">Marketing Online</span> <span class="bg-yellow-400 text-xs px-2 py-0.5 rounded">New</span></p>
          <p class="text-sm text-gray-500">Batas: 19 September 2025 (16 hari lagi)</p>
          <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
        </div>

        <!-- 2 -->
        <div class="border-b py-4">
          <h3 class="text-lg font-semibold text-blue-700">PT. Charnic Capital Tbk</h3>
          <p class="text-sm text-gray-600">Industri: Investasi Keuangan</p>
          <p class="mt-1">Posisi: <span class="font-medium">Accounting and Finance Staff</span></p>
          <p class="text-sm text-gray-500">Batas: 7 September 2025 (4 hari lagi)</p>
          <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
        </div>

        <!-- 3 -->
        <div class="border-b py-4">
          <h3 class="text-lg font-semibold text-blue-700">UNDIP Merchandise</h3>
          <p class="text-sm text-gray-600">Industri: Lainnya</p>
          <p class="mt-1">Posisi: <span class="font-medium">Staff Administrasi dan Keuangan</span> <span class="bg-gray-400 text-white text-xs px-2 py-0.5 rounded">Closed</span></p>
          <p class="text-sm text-gray-500">Batas: 4 Agustus 2025</p>
          <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
        </div>

        <!-- 4 -->
        <div class="border-b py-4">
          <h3 class="text-lg font-semibold text-blue-700">Bank Central Asia (BCA)</h3>
          <p class="text-sm text-gray-600">Industri: Perbankan</p>
          <p class="mt-1">Posisi: <span class="font-medium">Customer Service Officer</span></p>
          <p class="text-sm text-gray-500">Batas: 25 September 2025 (22 hari lagi)</p>
          <a href="#" class="text-teal-700 text-sm font-medium hover:underline">Selengkapnya »</a>
        </div>

        <!-- 5 -->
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

    <!-- Sidebar Kanan: Berita + Artikel -->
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

  <!-- Footer (tetap) -->
  <footer class="bg-gradient-to-r from-teal-600 to-teal-800 text-white py-4 text-center">
    <p>© 2025 CCDC - Tiga Serangkai University | Dashboard User</p>
  </footer>

  <!-- Drawer / Bottom Sheet Pengaturan (TIDAK DIUBAH) -->
  <div 
    x-show="settingsOpen" 
    x-cloak
    class="fixed inset-0 flex items-end md:items-stretch justify-center md:justify-end z-50"
    >

    <!-- Overlay -->
    <div 
      x-show="settingsOpen"
      x-transition.opacity.duration.300ms
      class="fixed inset-0 bg-black bg-opacity-50"
      @click="settingsOpen = false">
    </div>

    <!-- Kontainer Drawer (Desktop) / Bottom Sheet (Mobile) -->
    <div 
      x-show="settingsOpen"
      x-transition:enter="transform transition ease-out duration-300"
      x-transition:enter-start="translate-y-full md:translate-x-full"
      x-transition:enter-end="translate-y-0 md:translate-x-0"
      x-transition:leave="transform transition ease-in duration-300"
      x-transition:leave-start="translate-y-0 md:translate-x-0"
      x-transition:leave-end="translate-y-full md:translate-x-full"
      class="relative w-full md:w-80 bg-white h-3/4 md:h-full rounded-t-2xl md:rounded-none shadow-xl p-6">

      <!-- Close Button -->
      <button @click="settingsOpen = false"
              class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
        ✕
      </button>

      <!-- Tabs -->
      <div class="flex border-b mb-4 space-x-4 overflow-x-auto">
        <button @click="activeTab = 'keamanan'" 
                :class="activeTab === 'keamanan' ? 'text-teal-600 border-b-2 border-teal-600' : 'text-gray-500'" 
                class="pb-2 whitespace-nowrap">Keamanan</button>
        <button @click="activeTab = 'preferensi'" 
                :class="activeTab === 'preferensi' ? 'text-teal-600 border-b-2 border-teal-600' : 'text-gray-500'" 
                class="pb-2 whitespace-nowrap">Preferensi Tampilan</button>
        <button @click="activeTab = 'notifikasi'" 
                :class="activeTab === 'notifikasi' ? 'text-teal-600 border-b-2 border-teal-600' : 'text-gray-500'" 
                class="pb-2 whitespace-nowrap">Notifikasi</button>
      </div>

      <!-- Tab Content -->
      <div class="mt-4">
        <div x-show="activeTab === 'keamanan'">
          <h2 class="font-bold text-lg mb-2">Pengaturan Keamanan</h2>
          <p class="text-sm text-gray-600">Contoh: Ubah password, aktifkan 2FA.</p>
        </div>
        <div x-show="activeTab === 'preferensi'">
          <h2 class="font-bold text-lg mb-2">Preferensi Tampilan</h2>
          <p class="text-sm text-gray-600">Contoh: Mode gelap, ukuran font.</p>
        </div>
        <div x-show="activeTab === 'notifikasi'">
          <h2 class="font-bold text-lg mb-2">Pengaturan Notifikasi</h2>
          <p class="text-sm text-gray-600">Contoh: Notifikasi email, push.</p>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
