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
        
        input[type="file"]::file-selector-button {
            @apply mr-4 px-4 py-2 rounded-lg bg-teal-50 text-teal-700 border-0 hover:bg-teal-100 transition-colors;
        }
        
        /* Scrollbar styling untuk sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #115e59;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #2dd4bf;
            border-radius: 20px;
        }
        
        /* Scrollbar styling untuk main content */
        .main-content::-webkit-scrollbar {
            width: 6px;
        }
        .main-content::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .main-content::-webkit-scrollbar-thumb {
            background: #0d9488;
            border-radius: 20px;
        }
        
        /* Hilangkan scrollbar di Chrome jika tidak perlu */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="h-screen flex overflow-hidden">
        
        <!-- SIDEBAR - STICKY (TIDAK IKUT SCROLL) -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-teal-800 to-teal-900 text-white transform transition-transform md:translate-x-0 md:sticky md:top-0 md:h-screen flex flex-col shadow-xl" 
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Header dengan Logo - TETAP -->
            <div class="p-5 border-b border-teal-700 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div>
            {{-- GANTI INI DENGAN LOGO --}}
            <img src="{{ asset('main/logo-ccdc.png') }}" alt="{{ config('app.name') }}" class="h-8 w-auto">
            <p class="text-xs text-teal-300">Administration Panel</p>
        </div>
                </div>
            </div>

            <!-- Navigation - BISA DI-SCROLL JIKA MENU TERLALU PANJANG -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 sidebar-scroll">
                <!-- Dashboard -->
                <a href="{{ route('admin.home') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.home') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <!-- Menu Rekrutmen -->
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-teal-300 uppercase tracking-wider">Rekrutmen</p>
                </div>

                <!-- Lowongan -->
                <div x-data="{ open: {{ request()->routeIs('admin.jobs.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.jobs.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium">Lowongan</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.jobs.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.jobs.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            📋 Daftar Lowongan
                        </a>
                        <a href="{{ route('admin.jobs.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.jobs.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Lowongan
                        </a>
                    </div>
                </div>

                <!-- Event -->
                <div x-data="{ open: {{ request()->routeIs('admin.events.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.events.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium">Event</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.events.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.events.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            📅 Daftar Event
                        </a>
                        <a href="{{ route('admin.events.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.events.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Event
                        </a>
                    </div>
                </div>

                <!-- Menu Akademik -->
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-teal-300 uppercase tracking-wider">Akademik</p>
                </div>

                <!-- Dosen -->
                <div x-data="{ open: {{ request()->routeIs('admin.dosen.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dosen.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Dosen</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.dosen.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dosen.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            👨‍🏫 Daftar Dosen
                        </a>
                        <a href="{{ route('admin.dosen.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dosen.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Dosen
                        </a>
                    </div>
                </div>

                <!-- Mentor -->
                <div x-data="{ open: {{ request()->routeIs('admin.mentor.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.mentor.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Mentor</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.mentor.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.mentor.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            👥 Daftar Mentor
                        </a>
                        <a href="{{ route('admin.mentor.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.mentor.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Mentor
                        </a>
                    </div>
                </div>

                <!-- Menu Konten -->
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-teal-300 uppercase tracking-wider">Konten</p>
                </div>

                <!-- Berita -->
                <div x-data="{ open: {{ request()->routeIs('admin.news.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                            <span class="text-sm font-medium">Berita</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            📰 Daftar Berita
                        </a>
                        <a href="{{ route('admin.news.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Berita
                        </a>
                    </div>
                </div>

                <!-- About Me -->
                <a href="{{ route('admin.about-me.edit') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.about-me.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="text-sm font-medium">About Me</span>
                </a>

                <!-- Partner -->
                <div x-data="{ open: {{ request()->routeIs('admin.partners.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.partners.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Partner</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.partners.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.partners.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            🤝 Daftar Partner
                        </a>
                        <a href="{{ route('admin.partners.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.partners.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Partner
                        </a>
                    </div>
                </div>

                <!-- Banner -->
                <div x-data="{ open: {{ request()->routeIs('admin.banners.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.banners.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium">Banner</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.banners.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.banners.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            🖼️ Daftar Banner
                        </a>
                        <a href="{{ route('admin.banners.create') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.banners.create') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ➕ Tambah Banner
                        </a>
                    </div>
                </div>

                <!-- Menu Lainnya -->
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-teal-300 uppercase tracking-wider">Lainnya</p>
                </div>

                <!-- Tracer Study -->
                <div x-data="{ open: {{ request()->routeIs('admin.tracer.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tracer.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span class="text-sm font-medium">Tracer Study</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 pl-4 space-y-1">
                        <a href="{{ route('admin.tracer.index') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tracer.index') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            📊 Dashboard Tracer
                        </a>
                        <a href="{{ route('admin.tracer.alumni') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tracer.alumni*') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            👥 Data Alumni
                        </a>
                        <a href="{{ route('admin.tracer.questions') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tracer.questions*') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ❓ Kelola Pertanyaan
                        </a>
                        <a href="{{ route('admin.tracer.settings') }}" class="block px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tracer.settings') ? 'bg-teal-600 text-white' : 'text-teal-100 hover:bg-teal-600 hover:text-white' }}">
                            ⚙️ Periode Pengisian
                        </a>
                    </div>
                </div>

                <!-- Assessment -->
                <a href="{{ route('admin.assessments.index') }}"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.assessments.*') ? 'bg-teal-700 text-white shadow-md' : 'text-teal-100 hover:bg-teal-700 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="text-sm font-medium">Assessment</span>
                </a>
            </nav>

            <!-- User Profile & Logout - TETAP DI BAWAH -->
            <div class="flex-shrink-0 p-4 border-t border-teal-700">
                @php
                    $user = Auth::user();
                    $name = $user->name ?? 'Admin';
                    $words = explode(' ', trim($name));
                    $inisial = count($words) >= 2 
                        ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                        : strtoupper(substr($name, 0, 2));
                @endphp
                
                <div class="flex items-center space-x-3 mb-3 px-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 ring-2 ring-teal-300 flex items-center justify-center text-white font-bold text-sm shadow-md">
    {{ $inisial }}
</div>
                </div>
                
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT - BISA DI-SCROLL -->
        <div class="flex-1 flex flex-col h-screen overflow-y-auto main-content">
            
            <!-- Topbar - STICKY DI ATAS -->
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center sticky top-0 z-40">
                <!-- Hamburger -->
                <button @click="sidebarOpen = !sidebarOpen"
                        class="md:hidden text-gray-500 hover:text-gray-700 focus:outline-none p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="flex items-center space-x-4 ml-auto">
                    <!-- Notifications -->
                    <button class="text-gray-500 hover:text-teal-600 p-2 rounded-lg hover:bg-gray-100 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <div class="h-6 w-px bg-gray-300"></div>

                    <!-- User Info -->
                   <!-- User Info -->
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-gray-700">{{ $name }}</p>
                            <p class="text-xs text-gray-500">{{ now()->format('d M Y') }}</p>
                        </div>
                        
                        {{-- LANGSUNG TAMPILKAN INISIAL --}}
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 ring-2 ring-teal-300 flex items-center justify-center text-white font-bold text-sm shadow-md">
                            {{ $inisial }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content - DI-SCROLL DI SINI -->
            <main class="flex-1 p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>