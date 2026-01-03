<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Admin'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-teal-800 text-white transform transition-transform md:translate-x-0 md:relative"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="p-4 text-xl font-bold border-b border-teal-700">
                {{ config('app.name') }} Admin
            </div>

            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('admin.home') }}"
                   class="{{ request()->routeIs('admin.home') ? 'bg-teal-700' : '' }} block px-3 py-2 rounded hover:bg-teal-600">
                    Dashboard
                </a>

                <!-- Lowongan (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.jobs.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.jobs.*') ? 'bg-teal-700' : '' }}">
                        <span>Lowongan</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.jobs.dashboard') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Dashboard Lowongan</a>
                        <a href="{{ route('admin.jobs.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Lowongan</a>
                        <a href="{{ route('admin.jobs.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Lowongan</a>
                    </div>
                </div>

                <!-- Dosen (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.dosen.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.dosen.*') ? 'bg-teal-700' : '' }}">
                        <span>Dosen</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.dosen.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Dosen</a>
                        <a href="{{ route('admin.dosen.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Dosen</a>
                    </div>
                </div>

                <!-- Mentor (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.mentor.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.mentor.*') ? 'bg-teal-700' : '' }}">
                        <span>Mentor</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.mentor.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Mentor</a>
                        <a href="{{ route('admin.mentor.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Mentor</a>
                    </div>
                </div>

                <!-- News (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.news.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.news.*') ? 'bg-teal-700' : '' }}">
                        <span>Berita</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.news.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Berita</a>
                        <a href="{{ route('admin.news.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Berita</a>
                    </div>
                </div>

                <!-- About Me -->
                <a href="{{ route('admin.about-me.edit') }}"
                   class="{{ request()->routeIs('admin.about-me.*') ? 'bg-teal-700' : '' }} block px-3 py-2 rounded hover:bg-teal-600">
                    About Me
                </a>

                <!-- Partner (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.partners.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.partners.*') ? 'bg-teal-700' : '' }}">
                        <span>Partner</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.partners.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Partner</a>
                        <a href="{{ route('admin.partners.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Partner</a>
                    </div>
                </div>

                <!-- Banner (Dropdown) -->
                <div x-data="{ open: {{ request()->routeIs('admin.banners.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full text-left flex justify-between items-center px-3 py-2 rounded hover:bg-teal-600 {{ request()->routeIs('admin.banners.*') ? 'bg-teal-700' : '' }}">
                        <span>Banner</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="pl-4 mt-1 space-y-1">
                        <a href="{{ route('admin.banners.index') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Daftar Banner</a>
                        <a href="{{ route('admin.banners.create') }}" class="block px-3 py-1 rounded hover:bg-teal-600">Tambah Banner</a>
                    </div>
                </div>

                <!-- Tracer Study -->
                <a href="{{ route('admin.tracer.edit') }}"
                   class="{{ request()->routeIs('admin.tracer.*') ? 'bg-teal-700' : '' }} block px-3 py-2 rounded hover:bg-teal-600">
                    Tracer Study
                </a>

                <!-- Assessment -->
                <a href="{{ route('admin.assessments.index') }}"
                   class="{{ request()->routeIs('admin.assessments.*') ? 'bg-teal-700' : '' }} block px-3 py-2 rounded hover:bg-teal-600">
                    Assessment
                </a>
            </nav>

            <!-- Logout -->
            <form action="{{ route('admin.logout') }}" method="POST" class="p-4 border-t border-teal-700">
                @csrf
                <button type="submit" class="w-full bg-red-600 py-2 px-3 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar -->
            <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
                <!-- Hamburger -->
                <button @click="sidebarOpen = !sidebarOpen"
                        class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h1 class="text-xl font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>

                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <img src="{{ Auth::user()->avatar_url ?? asset('images/default-avatar.png') }}"
                         alt="Avatar"
                         class="w-9 h-9 rounded-full object-cover">
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>