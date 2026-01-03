<!DOCTYPE html>
<html lang="id" 
      x-data="{ 
        themeColor: localStorage.getItem('themeColor') || 'teal',
        colors: {
          teal: { from: 'from-teal-600', to: 'to-teal-800', btn: 'bg-teal-600 hover:bg-teal-700', text: 'text-teal-800', border: 'border-teal-100/60' },
          tealblue: { from: 'from-cyan-400', to: 'to-blue-500', btn: 'bg-cyan-400 hover:bg-cyan-500', text: 'text-cyan-700', border: 'border-cyan-100/60' },
          tealungu: { from: 'from-teal-400', to: 'to-purple-500', btn: 'bg-teal-400 hover:bg-purple-500', text: 'text-purple-700', border: 'border-purple-100/60' },
        }
      }"
      x-init="themeColor = localStorage.getItem('themeColor') || 'teal'">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Admin - CCDC')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
 
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
  <div class="min-h-screen md:flex">

    <!-- Sidebar -->
    <aside id="sidebar"
           class="fixed md:static inset-y-0 left-0 z-40 w-72 md:w-64 transform -translate-x-full md:translate-x-0 transition-transform
                  text-white shadow-lg"
           x-bind:class="`bg-gradient-to-b ${colors[themeColor].from} ${colors[themeColor].to}`">
      <div class="px-6 py-5 flex items-center justify-between md:block">
        <div class="flex items-center space-x-2">
          <span class="text-2xl font-bold">CCDC Admin</span>
        </div>
        <button class="md:hidden text-white/80 hover:text-white" onclick="toggleSidebar()">✕</button>
      </div>

      <nav class="px-2 pb-6 space-y-1 text-white/90">
        <a href="#" 
           class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'hover:bg-white/10' }}">
          <span>📊</span><span class="ml-3 font-semibold">Dashboard</span>
        </a>
        <a href="#" 
           class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.lowongan.*') ? 'bg-white/20' : 'hover:bg-white/10' }}">
          <span>📄</span><span class="ml-3">Lowongan</span>
        </a>
        <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
          <span>🎪</span><span class="ml-3">Event</span>
        </a>
        <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
          <span>🧭</span><span class="ml-3">Tracer Study</span>
        </a>
        <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
          <span>📰</span><span class="ml-3">Artikel</span>
        </a>
        <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
          <span>👥</span><span class="ml-3">Pengguna</span>
        </a>
        <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
          <span>⚙️</span><span class="ml-3">Pengaturan</span>
        </a>
        <div class="pt-4 mt-4 border-t border-white/10"></div>
        <form method="POST" action="#">
          @csrf
          <button type="submit" class="w-full text-left flex items-center px-4 py-3 rounded-lg hover:bg-white/10">
            <span>🚪</span><span class="ml-3">Logout</span>
          </button>
        </form>
      </nav>
    </aside>

    <!-- Overlay (mobile) -->
    <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

    <!-- Main -->
    <div class="flex-1 md:ml-72 transition-all">

      <!-- Topbar -->
      <header class="sticky top-0 z-20 bg-white border-b shadow-sm"
              x-bind:class="colors[themeColor].border">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

          <!-- Kiri -->
          <div class="flex items-center space-x-3">
            <button class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-gray-200"
              onclick="toggleSidebar()">☰</button>
            <h1 class="text-xl font-semibold" 
                x-bind:class="colors[themeColor].text">
              @yield('page_title', 'Dashboard Admin')
            </h1>
          </div>

          <!-- Kanan -->
          <div class="flex items-center space-x-4">
            <!-- Search -->
            <div class="hidden md:block">
              <input type="text" placeholder="Cari…" 
                class="px-3 py-2 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 w-56"
                x-bind:class="colors[themeColor].border.replace('border-','focus:ring-')">
            </div>

            <!-- Notif -->
            <button class="relative w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100">
              🔔
              <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Profil Dropdown -->
            <div x-data="{ open: false }" class="relative">
              <!-- Tombol Avatar -->
              <button @click="open = !open"
                      class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold focus:outline-none"
                      x-bind:class="colors[themeColor].btn">
                A
              </button>

              <!-- Dropdown -->
              <div x-show="open"
                   x-transition
                   @click.outside="open = false"
                   class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg py-2 text-gray-700 z-50">
                  <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profil</a>
                  <a href="#" class="block px-4 py-2 hover:bg-gray-100">Pengaturan</a>
                <form method="POST" action="#">
                  @csrf
                  <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                </form>
              </div>
            </div>
          </div>

        </div>
      </header>

      <!-- Content -->
      <main class="max-w-7xl mx-auto p-4 md:p-6">
        @yield('content')
      </main>

      <!-- Footer -->
      <footer class="px-4 md:px-6 py-4 text-center text-sm text-gray-500">
        © 2025 CCDC – Admin Panel
      </footer>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const el = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');
      const isHidden = el.classList.contains('-translate-x-full');
      if (isHidden) {
        el.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
      } else {
        el.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      }
    }
  </script>
</body>
</html>
