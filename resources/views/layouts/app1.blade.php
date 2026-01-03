<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'CCDC - Tiga Serangkai University')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  {{-- SEO --}}
  <meta name="description" content="CCDC - Pusat Karier dan Pengembangan Karakter Mahasiswa Tiga Serangkai University">
  <meta name="keywords" content="karir, lowongan kerja, tracer study, universitas, event, seminar, ccdc">
  <meta name="author" content="CCDC TSU">

  {{-- OpenGraph --}}
  <meta property="og:title" content="CCDC - Tiga Serangkai University">
  <meta property="og:description" content="Mendukung pengembangan karier mahasiswa dan alumni TSU">
  <meta property="og:image" content="{{ asset('images/ccdc-banner.png') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="font-sans text-gray-800 flex flex-col min-h-screen">

  {{-- Navbar --}}
  <nav class="bg-gradient-to-l from-teal-600 to-teal-800 shadow" 
       x-data="{ open: false, homeOpen: false, userOpen: false }">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center">
      {{-- Logo --}}
      <div class="text-2xl font-bold text-white mr-8">
        <a href="{{ auth()->check() ? route('user.dashboard') : route('home') }}" 
           class="hover:text-yellow-400">CCDC</a>
      </div>

      {{-- Menu Desktop --}}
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
          {{-- Submenu --}}
          <div x-show="homeOpen" x-transition 
               class="flex space-x-6 ml-6 text-gray-100 absolute left-full top-0">
            <a href="{{ route('user.career.index') }}" class="hover:text-yellow-400">Lowongan</a>
            <a href="{{ route('user.events.index') }}" class="hover:text-yellow-400">Event</a>
            <a href="{{ route('user.tracer.index') }}" class="hover:text-yellow-400 whitespace-nowrap">Tracer Study</a>
            <a href="{{ route('user.berita.index') }}" class="hover:text-yellow-400">Berita</a>
            <a href="{{ route('user.artikel.index') }}" class="hover:text-yellow-400">Artikel</a>
            <a href="{{ route('user.career_tips.index') }}" class="hover:text-yellow-400">Tips</a>
          </div>
        </li>
      </ul>

      <div class="flex-1"></div>

      {{-- Auth/Guest Menu --}}
      @guest
        <a href="{{ route('user.login') }}" 
           class="hidden md:inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
          Login
        </a>
      @endguest

      @auth
        {{-- User Dropdown --}}
        <div class="relative">
          <button @click="userOpen = !userOpen" 
                  class="flex items-center space-x-2 text-white focus:outline-none">
            <div class="w-9 h-9 rounded-full bg-yellow-400 flex items-center justify-center font-bold text-teal-800">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="hidden md:block">{{ Auth::user()->name }}</span>
            <svg :class="{ 'rotate-180': userOpen }" 
                 class="w-4 h-4 transform transition-transform duration-200"
                 fill="none" stroke="currentColor" stroke-width="2" 
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <!-- Dropdown -->
          <div x-show="userOpen" x-cloak x-transition
               class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 text-gray-700 z-50">
            <a href="{{ route('user.profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
            <a href="{{ route('user.achievements.index') }}" class="block px-4 py-2 hover:bg-gray-100">Talent Incubator</a>
            <div class="border-t my-1"></div>
            <form action="{{ route('user.logout') }}" method="POST" class="block px-4 py-2 text-red-600 hover:bg-red-50">
              @csrf
              <button type="submit" class="block w-full text-left hover:text-red-400">Logout</button>
            </form>
          </div>
        </div>
      @endauth

      {{-- Mobile toggle --}}
      <button @click="open = !open" class="md:hidden text-white ml-4">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" class="md:hidden bg-gradient-to-l from-teal-600 to-teal-800 px-4 pt-4 pb-6 space-y-4 text-gray-100 font-medium">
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
        <a href="{{ route('user.career.index') }}" class="block hover:text-yellow-400">Lowongan</a>
        <a href="{{ route('user.events.index') }}" class="block hover:text-yellow-400">Event</a>
        <a href="#" class="block hover:text-yellow-400 whitespace-nowrap">Tracer Study</a>
        <a href="{{ route('user.berita.index') }}" class="block hover:text-yellow-400">Berita</a>
        <a href="{{ route('user.artikel.index') }}" class="block hover:text-yellow-400">Artikel</a>
        <a href="{{ route('user.career_tips.index') }}" class="block hover:text-yellow-400">Tips</a>
      </div>

      {{-- Auth/Guest Mobile --}}
      @guest
        <a href="{{ route('user.login') }}" 
          class="block bg-yellow-500 text-white text-center px-4 py-2 rounded hover:bg-yellow-600 transition">
          Login / Register
        </a>
      @endguest

      @auth
        <div class="space-y-2">
          <a href="{{ route('user.dashboard') }}" class="block hover:text-yellow-400">Dashboard</a>
          <a href="{{ route('user.profile.edit') }}" class="block hover:text-yellow-400">Profil</a>
          <a href="{{ route('user.achievements.index') }}" class="block hover:text-yellow-400">Talent Incubator</a>
          <form action="{{ route('user.logout') }}" method="POST">
            @csrf
            <button type="submit" class="block w-full text-left hover:text-red-400">Logout</button>
          </form>
        </div>
      @endauth
    </div>
  </nav>

  {{-- Main Content --}}
  <main class="flex-grow bg-gray-100">
      @stack('scripts')
    @yield('content')

  </main>

  {{-- Footer --}}
<footer class="bg-gradient-to-r from-teal-900 to-teal-700 text-gray-100 px-10 md:px-24 py-12 font-sans mt-auto">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

    <!-- Kolom Kiri: Logo dan Deskripsi -->
    <div>
      <div class="flex items-center gap-3 mb-4">
        <img src="{{ asset('images/bca.png') }}" alt="Logo Tiga Serangkai" class="w-14">
        <div>
          <h3 class="text-xl font-bold text-white">TSU</h3>
          <p class="text-xs tracking-wide text-gray-300">TIGA SERANGKAI UNIVERSITY</p>
        </div>
      </div>
      <p class="text-sm text-gray-200 leading-relaxed">
        Perguruan tinggi berbasis kolaborasi industri dan Teaching Factory 
        yang berkomitmen mencetak lulusan relevan dengan kebutuhan industri 
        serta meningkatkan indeks entrepreneurship di Indonesia.
      </p>

      <!-- Icon Sosial -->
      <div class="flex gap-4 mt-5">
        <a href="#" class="hover:text-yellow-400"><i class="fab fa-facebook-f text-xl"></i></a>
        <a href="#" class="hover:text-yellow-400"><i class="fab fa-instagram text-xl"></i></a>
        <a href="#" class="hover:text-yellow-400"><i class="fab fa-tiktok text-xl"></i></a>
        <a href="#" class="hover:text-yellow-400"><i class="fab fa-youtube text-xl"></i></a>
      </div>
    </div>

    <!-- Kolom Tengah: Peta Lokasi -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">Peta Lokasi</h4>
      <p class="text-sm text-gray-300 leading-relaxed">
        Jl. K.H Samanhudi No.84-86, Purwosari, Kec. Laweyan, Kota Surakarta, Jawa Tengah 57149, Indonesia
      </p>
      <div class="flex items-center gap-2 mt-4 text-sm text-gray-300">
        <i class="fa-solid fa-phone text-yellow-400"></i>
        <span>+62 271 716500</span>
      </div>
      <div class="flex items-center gap-2 mt-1 text-sm text-gray-300">
        <i class="fa-brands fa-whatsapp text-green-400"></i>
        <span>0895705354767</span>
      </div>
    </div>

    <!-- Kolom Kanan: Portal Layanan Kampus -->
    <div>
      <h4 class="text-lg font-semibold mb-4 text-white">Portal Layanan Kampus</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-yellow-400 transition">Portal Akademik</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Penerimaan Mahasiswa</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Jurnal Online</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Perpustakaan</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">CBT Sinus</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Satuan Kredit Pendamping Ijazah</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Wisuda</a></li>
      </ul>
    </div>
  </div>

  <!-- Garis Pemisah -->
  <div class="border-t border-gray-700 my-8"></div>

  <!-- Footer Bawah -->
  <div class="text-center text-gray-400 text-sm">
    <p>&copy; {{ date('Y') }} Tiga Serangkai University. All rights reserved.</p>
  </div>

  <!-- Tombol WhatsApp -->
  <a href="https://wa.me/62895705354767" target="_blank" 
     class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-3 rounded-full shadow-lg transition">
     <i class="fa-brands fa fa-whatsapptext-2xl"> </i>
  </a>
</footer>



  {{-- Loader --}}
  <div id="page-loader" 
       class="fixed inset-0 bg-white/80 flex items-center justify-center z-50 
              opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col items-center">
      <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
      <p class="mt-3 text-gray-700 font-medium">Loading...</p>
    </div>
  </div>

  {{-- Popup Custom --}}
  @if(session('warning'))
  <div id="profile-popup" 
       class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 
              opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-white p-6 rounded-2xl shadow-lg max-w-md w-full relative transform transition-transform duration-300 scale-90">
      <p class="text-gray-700 mb-6">{{ session('warning') }}</p>
      <div class="flex justify-end space-x-3">
        <button onclick="closePopup()" 
                class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800">
          Nanti
        </button>
        <button onclick="redirectWithLoader('{{ session('redirect_to') }}')" 
                class="px-4 py-2 rounded-lg bg-gradient-to-r from-teal-600 to-teal-800 text-white hover:from-teal-700 hover:to-teal-900">
          Lengkapi Sekarang
        </button>
      </div>
      <button onclick="closePopup()" 
              class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">✕</button>
    </div>
  </div>
  @endif

  {{-- Scripts --}}
<script>
let loaderTimeout;
const loaderDelay = 1100;

function showLoaderWithDelay() {
    loaderTimeout = setTimeout(() => {
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.classList.remove('opacity-0', 'pointer-events-none');
            loader.classList.add('opacity-100');
        }
    }, loaderDelay);
}

function hideLoader() {
    clearTimeout(loaderTimeout);
    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.classList.remove('opacity-100');
        loader.classList.add('opacity-0', 'pointer-events-none');
    }
}

// SMART LINK DETECTION - YANG PENTING INI!
document.addEventListener('click', function(e) {
    const link = e.target.closest('a');
    if (!link) return;

    const href = link.href;
    
    // JANGAN trigger loader untuk:
    // 1. File downloads (PDF, Excel, dll)
    if (href.includes('/export-pdf') || 
        href.includes('/download') || 
        href.includes('/export') ||
        href.match(/\.(pdf|excel|xlsx|csv)$/i)) {
        e.preventDefault();
        hideLoader(); // Pastikan loader mati
        setTimeout(() => { window.location.href = href; }, 100);
        return;
    }
    
    // 2. External links
    if (link.target === '_blank' || !href.includes(window.location.hostname)) {
        return; // Biarkan browser handle, no loader
    }
    
    // 3. Email links
    if (href.startsWith('mailto:')) {
        return; // No loader untuk email
    }
    
    // 4. Hash links (anchor)
    if (href.includes('#') && href.split('#')[0] === window.location.href.split('#')[0]) {
        return; // No loader untuk scroll ke anchor
    }
    
    // 5. ONLY trigger loader untuk internal page navigation
    showLoaderWithDelay();
});

// Handle form submissions - no loader
document.addEventListener('submit', function(e) {
    hideLoader();
});

window.addEventListener('beforeunload', (e) => {
    if (e.target.activeElement) {
        const el = e.target.activeElement;
        if (el.tagName === 'A' && (
            el.href.includes('/export') ||
            el.href.includes('/download') ||
            el.target === '_blank' ||
            !el.href.includes(window.location.hostname)
        )) {
            return;
        }
        if (el.tagName === 'FORM') {
            return;
        }
    }
    showLoaderWithDelay();
});

window.addEventListener('load', () => {
    hideLoader();
    @if(session('warning'))
      setTimeout(() => openPopup(), 300);
    @endif
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        hideLoader();
    }
});

setTimeout(hideLoader, 10000);

// Popup functions (tetap sama)
function openPopup() {
    const popup = document.getElementById('profile-popup');
    if (popup) {
        popup.classList.remove('pointer-events-none', 'opacity-0');
        popup.classList.add('opacity-100');
        const box = popup.querySelector('div');
        box.classList.remove('scale-90');
        box.classList.add('scale-100');
    }
}

function closePopup() {
    const popup = document.getElementById('profile-popup');
    if (popup) {
        popup.classList.add('opacity-0', 'pointer-events-none');
        const box = popup.querySelector('div');
        box.classList.remove('scale-100');
        box.classList.add('scale-90');
        setTimeout(() => popup.remove(), 300);
    }

    fetch("{{ route('user.warning.dismiss') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        }
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePopup();
});
</script>

</body>
</html>

1. apa sudah memenuhi standar? 
2. bagaimana saranmu tapi aku mau warnya-nya tetep seperti itu