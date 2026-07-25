<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'CCDC - Tiga Serangkai University')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
   <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    
    <!-- Untuk IE -->
    <meta name="msapplication-TileColor" content="#0d9488">
    <meta name="msapplication-config" content="{{ asset('browserconfig.xml') }}">

  {{-- SEO --}}
  <meta name="description" content="CCDC - Pusat Karier dan Pengembangan Karakter Mahasiswa Tiga Serangkai University">
  <meta name="keywords" content="karir, lowongan kerja, tracer study, universitas, event, seminar, ccdc">
  <meta name="author" content="CCDC TSU">

  {{-- OpenGraph --}}
  <meta property="og:title" content="CCDC - Tiga Serangkai University">
  <meta property="og:description" content="Mendukung pengembangan karier mahasiswa dan alumni TSU">
  {{-- <meta property="og:image" content="{{ asset('images/ccdc-banner.png') }}"> --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="font-sans text-gray-800 flex flex-col min-h-screen">

  {{-- Navbar --}}
  <nav class="bg-gradient-to-l from-teal-600 to-teal-800 shadow-lg sticky top-0 z-50" 
       x-data="{ open: false, aktivitasOpen: false, beasiswaOpen: false, userOpen: false, aboutOpen: false, careerOpen: false, tracerOpen: false, aboutMobileOpen: false,
      careerMobileOpen: false, tracerMobileOpen: false
       }">
    
     <nav class="bg-gradient-to-l from-teal-600 to-teal-800 shadow-lg sticky top-0 z-50" 
     x-data="{ open: false, aktivitasOpen: false, beasiswaOpen: false, userOpen: false, aboutOpen: false, careerOpen: false, tracerOpen: false, aboutMobileOpen: false,
    careerMobileOpen: false, tracerMobileOpen: false
     }">
     
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        
        {{-- Logo & Brand --}}
        <div class="flex items-center space-x-8">
            {{-- Logo CCDC --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="hover:opacity-90 transition-opacity">
                    <img src="{{ asset('main/logo-ccdc.png') }}" alt="CCDC Logo" class="h-10 w-auto">
                </a>
            </div>

            {{-- Desktop Menu --}}
            <ul class="hidden lg:flex space-x-2 text-gray-100 font-bold items-center">
                {{-- Home --}}
                <li>
                    <a href="{{ route('home') }}" 
                       class="hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Home</span>
                    </a>
                </li>

                {{-- About CCDC --}}
                <li class="relative">
    <button @click="aboutOpen = !aboutOpen" 
            class="group hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="group-hover:text-yellow-400">About</span>
        <svg :class="{ 'rotate-180': aboutOpen }" 
             class="w-4 h-4 transform transition-transform text-white group-hover:text-yellow-400" 
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
                    
                    {{-- Dropdown Menu --}}
                    <div x-show="aboutOpen" x-transition x-cloak
                         class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-2xl py-3 text-gray-700 z-50 border border-gray-100"
                         @click.outside="aboutOpen = false"
                         style="display: none;">
                        
                        {{-- Visi Misi --}}
                        <a href="{{ route('user.user.visi-misi') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <div>
                                    <span class="font-medium">Visi & Misi</span>
                                    <p class="text-xs text-gray-500 mt-1">Tujuan dan arahan CCDC</p>
                                </div>
                            </div>
                        </a>
                        
                        {{-- Partner --}}
                        <a href="{{ route('user.partners.indexUser') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <div>
                                    <span class="font-medium">Partner Kami</span>
                                    <p class="text-xs text-gray-500 mt-1">Perusahaan mitra CCDC</p>
                                </div>
                            </div>
                        </a>
                        
                        {{-- About CCDC --}}
                        <a href="{{ route('user.about.me') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <span class="font-medium">About</span>
                                    <p class="text-xs text-gray-500 mt-1">Profil lengkap CCDC</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </li>

                {{-- Career --}}
                <li class="relative">
    <button @click="careerOpen = !careerOpen" 
            class="group hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
        </svg>
        <span class="group-hover:text-yellow-400">Career</span>
        <svg :class="{ 'rotate-180': careerOpen }" 
             class="w-4 h-4 transform transition-transform text-white group-hover:text-yellow-400" 
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
                    
                    {{-- Dropdown Menu --}}
                    <div x-show="careerOpen" x-transition x-cloak
                         class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-2xl py-3 text-gray-700 z-50 border border-gray-100"
                         @click.outside="careerOpen = false"
                         style="display: none;">
                        
                        {{-- Lowongan Kerja --}}
                        <a href="{{ route('user.career.index') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                </svg>
                                <div>
                                    <span class="font-medium">Lowongan Kerja</span>
                                    <p class="text-xs text-gray-500 mt-1">Cari peluang karir terbaru</p>
                                </div>
                            </div>
                        </a>
                        
                        {{-- Career Tips --}}
                        <a href="{{ route('user.career_tips.index') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <div>
                                    <span class="font-medium">Career Tips</span>
                                    <p class="text-xs text-gray-500 mt-1">Tips pengembangan karir</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </li>

                {{-- Pelatihan --}}
                <li>
                    <a href="{{ route('user.events.index') }}" 
                       class="hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Events</span>
                    </a>
                </li>

                {{-- News --}}
               <li>
    <a href="{{ route('user.berita.index') }}"  
       class="hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v12m0 0h2m-2 0h4"/>
        </svg>
        <span>News</span>
    </a>
</li>

                {{-- Tracer Study --}}
                <li class="relative">
    <button @click="tracerOpen = !tracerOpen" 
            class="group hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <span class="group-hover:text-yellow-400">Tracer Study</span>
        <svg :class="{ 'rotate-180': tracerOpen }" 
             class="w-4 h-4 transform transition-transform text-white group-hover:text-yellow-400" 
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
                    
                    {{-- Dropdown Tracer Study --}}
                    <div x-show="tracerOpen" x-transition x-cloak
                         class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-2xl py-3 text-gray-700 z-50 border border-gray-100"
                         @click.outside="tracerOpen = false"
                         style="display: none;">
                        
                        {{-- Isi Tracer Study --}}
                        @if(auth()->check() && auth()->user()->role === 'alumni')
                            <a href="#" 
                               class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                                <div class="flex items-center space-x-3">
                                    <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <div>
                                        <span class="font-medium">Isi Tracer Study</span>
                                        <p class="text-xs text-gray-500 mt-1">Kuesioner untuk alumni</p>
                                    </div>
                                </div>
                            </a>
                       @endif
                        
                        {{-- Lihat Hasil --}}
                        <a href="{{ route('user.tracer.index') }}" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <div>
                                    <span class="font-medium">Tracer Study</span>
                                    <p class="text-xs text-gray-500 mt-1">Data tracer study</p>
                                </div>
                            </div>
                        </a>
                        
                        {{-- Statistik Alumni --}}
                        {{-- <a href="#" 
                           class="block px-4 py-3 hover:bg-teal-50 hover:text-teal-700 transition-colors border-l-4 border-transparent hover:border-teal-500 group">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-teal-600 group-hover:text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <div>
                                    <span class="font-medium">Statistik Alumni</span>
                                    <p class="text-xs text-gray-500 mt-1">Analisis data alumni</p>
                                </div>
                            </div>
                        </a> --}}
                    </div>
                </li>

                {{-- Talent Incubator --}}
                <li>
                    <a href="{{ route('user.talents.index') }}" 
                       class="hover:text-yellow-400 transition-colors py-2 px-4 rounded-lg hover:bg-teal-700/50 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Talent Incubator</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- CTA Button --}}
        <div class="flex items-left space-x-6">
            {{-- Auth/Guest Menu --}}
            @guest
                <a href="{{ route('user.login') }}" 
                   class="hidden md:inline-block bg-yellow-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-yellow-600 transition-colors shadow-md">
                    Login
                </a>
            @endguest

            @auth
                {{-- User Dropdown --}}
               <div class="relative">
    <button @click="userOpen = !userOpen" 
            class="flex items-center space-x-2 text-white focus:outline-none bg-teal-700/30 backdrop-blur-sm rounded-lg px-3 py-2 border border-teal-500/30 hover:bg-teal-700/50 transition-all">
        <div class="w-8 h-8 rounded-full bg-yellow-400 flex items-center justify-center font-bold text-teal-800">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
        <span class="hidden md:block font-medium">{{ Auth::user()->name }}</span>
        <svg :class="{ 'rotate-180': userOpen }" 
             class="w-4 h-4 transform transition-transform duration-200"
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown dengan card transparan -->
    <div x-show="userOpen" x-cloak x-transition
         class="absolute right-0 mt-2 w-48 bg-white/95 backdrop-blur-lg rounded-xl shadow-2xl py-3 text-gray-700 z-50 border border-white/20">
        <a href="{{ route('user.dashboard') }}" 
           class="block px-4 py-2 hover:bg-teal-50/80 hover:text-teal-700 transition-colors mx-2 rounded-lg">
            Dashboard
        </a>
        <a href="{{ route('user.profile.edit') }}" 
           class="block px-4 py-2 hover:bg-teal-50/80 hover:text-teal-700 transition-colors mx-2 rounded-lg">
            Profil
        </a>
        <a href="{{ route('user.achievements.index') }}" 
           class="block px-4 py-2 hover:bg-teal-50/80 hover:text-teal-700 transition-colors mx-2 rounded-lg">
            Talent Incubator
        </a>
        <a href="{{ route('user.assessment.index') }}" 
           class="block px-4 py-2 hover:bg-teal-50/80 hover:text-teal-700 transition-colors mx-2 rounded-lg">
            Assesment
        </a>
        <a href="{{ route('user.dashboard') }}" 
           class="block px-4 py-2 hover:bg-teal-50/80 hover:text-teal-700 transition-colors mx-2 rounded-lg">
            Riwayat
        </a>
        <div class="border-t border-gray-200/50 my-2 mx-3"></div>
        <form action="{{ route('user.logout') }}" method="POST" 
              class="block px-4 py-2 text-red-600 hover:bg-red-50/80 hover:text-red-700 transition-colors mx-2 rounded-lg">
            @csrf
            <button type="submit" class="block w-full text-left">Logout</button>
        </form>
    </div>
</div>
            @endauth

            {{-- Mobile toggle --}}
            <button @click="open = !open" class="lg:hidden text-white ml-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    {{-- MOBILE MENU YANG DIPERBAIKI --}}
{{-- Mobile Menu --}}
<div x-show="open" x-transition class="lg:hidden bg-teal-700 px-4 pt-4 pb-6 space-y-3 text-white font-medium">
    
    {{-- Home --}}
    <a href="{{ route('home') }}" class="block py-2 px-3 rounded-lg hover:bg-teal-600/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Home</span>
    </a>

    {{-- About CCDC Mobile --}}
    <div class="space-y-2">
        <button @click="aboutMobileOpen = !aboutMobileOpen" 
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-teal-600/50">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>About</span>
            </div>
            <svg :class="{ 'rotate-90': aboutMobileOpen }" 
                 class="w-4 h-4 transform transition-transform" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        <div x-show="aboutMobileOpen" class="pl-6 space-y-2 border-l-2 border-teal-500 ml-3">
            <a href="{{ route('user.user.visi-misi') }}" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>Visi & Misi</span>
            </a>
            <a href="{{ route('user.partners.indexUser') }}" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span>Partner Kami</span>
            </a>
            <a href="{{ route('user.about.me') }}" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>About</span>
            </a>
        </div>
    </div>

    {{-- Career Mobile --}}
    <div class="space-y-2">
        <button @click="careerMobileOpen = !careerMobileOpen" 
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-teal-600/50">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                </svg>
                <span>Career</span>
            </div>
            <svg :class="{ 'rotate-90': careerMobileOpen }" 
                 class="w-4 h-4 transform transition-transform" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        <div x-show="careerMobileOpen" class="pl-6 space-y-2 border-l-2 border-teal-500 ml-3">
            <a href="{{ route('user.career.index') }}" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                </svg>
                <span>Lowongan Kerja</span>
            </a>
            <a href="{{ route('user.career_tips.index') }}" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Career Tips</span>
            </a>
        </div>
    </div>

    {{-- Pelatihan --}}
    <a href="{{ route('user.events.index') }}" class="block py-2 px-3 rounded-lg hover:bg-teal-600/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <span>Events</span>
    </a>

    {{-- News --}}
    <a href="{{ route('user.berita.index') }}" class="block py-2 px-3 rounded-lg hover:bg-teal-600/50 flex items-center space-x-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v12m0 0h2m-2 0h4"/>
    </svg>
    <span>News</span>
</a>

    {{-- Tracer Study Mobile --}}
    <div class="space-y-2">
        <button @click="tracerMobileOpen = !tracerMobileOpen" 
                class="w-full flex justify-between items-center py-2 px-3 rounded-lg hover:bg-teal-600/50">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span>Tracer Study</span>
            </div>
            <svg :class="{ 'rotate-90': tracerMobileOpen }" 
                 class="w-4 h-4 transform transition-transform" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        <div x-show="tracerMobileOpen" class="pl-6 space-y-2 border-l-2 border-teal-500 ml-3">
            {{-- Isi Tracer Study Conditional --}}
            @if(auth()->check() && auth()->user()->role === 'alumni')
                <a href="#" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Isi Tracer Study</span>
                </a>
            @else
                <div class="block py-2 text-gray-400 text-sm cursor-not-allowed flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Isi Tracer Study</span>
                    </div>
                    <span class="text-xs bg-gray-200 text-gray-500 px-1 rounded">Alumni</span>
                </div>
            @endif
            <a href="#" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Lihat Hasil</span>
            </a>
            <a href="#" class="block py-2 hover:text-yellow-400 text-sm flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Statistik Alumni</span>
            </a>
        </div>
    </div>

    {{-- Talent Incubator --}}
    <a href="{{ route('user.talents.index') }}" class="block py-2 px-3 rounded-lg hover:bg-teal-600/50 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <span>Talent Incubator</span>
    </a>

    {{-- CTA Mobile --}}
    @guest
        <a href="{{ route('user.login') }}" 
           class="block bg-yellow-500 text-white text-center px-4 py-3 rounded-lg font-semibold hover:bg-yellow-600 transition-colors mt-4">
            Daftar Sekarang
        </a>
    @endguest
</div>
</nav>

  <main class="flex-grow bg-gray-100 "> <!-- TAMBAHKAN pt-16 DI SINI -->
      @stack('scripts')
    @yield('content')
  </main>

  {{-- Footer --}}
<footer class="bg-gradient-to-r from-teal-900 to-teal-700 text-gray-100 px-6 md:px-12 lg:px-24 py-12 font-sans mt-auto">
  <div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

      <!-- Kolom Kiri: Logo dan Deskripsi -->
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          <img src="{{ asset('main/logo-ccdc.png') }}" alt="Logo CCDC" class="h-12 w-auto">
          <div>
            <h3 class="text-xl font-bold text-white">CCDC</h3>
            <p class="text-xs tracking-wide text-gray-300">CAREER AND CHARACTER DEVELOPMENT CENTER</p>
          </div>
        </div>
        <p class="text-sm text-gray-200 leading-relaxed">
          Pusat Pengembangan Karir dan Karakter Mahasiswa Tiga Serangkai University 
          yang berkomitmen mencetak lulusan relevan dengan kebutuhan industri 
          serta meningkatkan kompetensi karir mahasiswa.
        </p>

        <!-- Icon Sosial -->
        <div class="flex gap-4 mt-4">
          <a href="#" class="hover:text-yellow-400 transition-colors p-2 rounded-lg hover:bg-teal-800/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
          </a>
          <a href="#" class="hover:text-yellow-400 transition-colors p-2 rounded-lg hover:bg-teal-800/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.042-3.441.219-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z"/>
            </svg>
          </a>
          <a href="#" class="hover:text-yellow-400 transition-colors p-2 rounded-lg hover:bg-teal-800/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.982 8.378 19 12c-.018 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/>
            </svg>
          </a>
          <a href="#" class="hover:text-yellow-400 transition-colors p-2 rounded-lg hover:bg-teal-800/50">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.982 8.378 19 12c-.018 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- Kolom Tengah: Maps Embed -->
      <div class="space-y-4">
        <h4 class="text-lg font-bold text-white">Lokasi Kami</h4>
        <div class="bg-white/10 rounded-xl overflow-hidden shadow-lg">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.0727316833704!2d110.79657107482835!3d-7.567049674736036!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a142c55e64769%3A0x9bb451d3422cd0c!2sTiga%20Serangkai%20University%20(TSU)!5e0!3m2!1sen!2sid!4v1764058162877!5m2!1sen!2sid" 
            width="100%" 
            height="200" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            class="w-full h-48 md:h-56 lg:h-48">
          </iframe>
        </div>
        <div class="space-y-2 text-sm text-gray-300">
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Jl. K.H Samanhudi No.84-86, Purwosari, Laweyan, Surakarta</span>
          </div>
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span>+62 271 716500</span>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Layanan CCDC -->
      <div class="space-y-4">
        <h4 class="text-lg font-bold text-white">Layanan CCDC</h4>
        <ul class="space-y-2 text-sm">
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Konseling Karir
            </a>
          </li>
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Lowongan Kerja
            </a>
          </li>
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Pelatihan & Workshop
            </a>
          </li>
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Career Tips
            </a>
          </li>
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Tracer Study
            </a>
          </li>
          <li>
            <a href="#" class="hover:text-yellow-400 transition-colors py-1 block hover:translate-x-1 transform transition-transform">
              Talent Incubator
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Garis Pemisah -->
    <div class="border-t border-teal-600/50 my-8"></div>

    <!-- Footer Bawah -->
    <div class="text-center text-gray-400 text-sm">
      <p>&copy; {{ date('Y') }} Career and Character Development Center - Tiga Serangkai University. All rights reserved.</p>
    </div>
  </div>

  <!-- Tombol WhatsApp -->
  {{-- <a href="https://wa.me/62895705354767" target="_blank" 
     class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-3 rounded-full shadow-lg transition-all hover:scale-110 z-50">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.262-6.209-3.553-8.485"/>
    </svg>
  </a> --}}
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
