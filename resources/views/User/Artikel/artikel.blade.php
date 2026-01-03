@extends('layouts.app')

@section('title', 'Artikel - CCDC')

@section('content')
<!-- Header Section -->
<div class="bg-gray-50 border-b border-gray-200" >
    <div class="max-w-7xl mx-auto px-6 py-3">
        <h1 class="text-3xl font-bold text-teal-700">Artikel</h1>
        <p class="text-gray-500 text-sm">Ikuti informasi terbaru seputar kampus dan karir!</p>
    </div>
</div>

<!-- Filter & Search Section -->
<div class="max-w-6xl mx-auto px-4 mt-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <!-- Search Input dengan Accessibility -->
        <div class="relative flex-1">
            <label for="search-articles" class="sr-only">Cari artikel</label>
            <input id="search-articles" 
                   type="text" 
                   placeholder="Cari berita..." 
                   class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 bg-white text-gray-700 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
            <!-- Search Icon -->
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                 fill="none" 
                 stroke="currentColor" 
                 stroke-width="2" 
                 viewBox="0 0 24 24"
                 aria-hidden="true">
                <path stroke-linecap="round" 
                      stroke-linejoin="round" 
                      d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
            </svg>
        </div>

        <!-- Filter Options -->
        <div class="flex flex-wrap gap-3">
            <select class="border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                <option value="">Semua Kategori</option>
                <option value="kampus">Kampus</option>
                <option value="karir">Karir</option>
                <option value="beasiswa">Beasiswa</option>
                <option value="workshop">Workshop</option>
            </select>
            
            <select class="border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                <option value="terbaru">Terbaru</option>
                <option value="terlama">Terlama</option>
                <option value="popular">Populer</option>
            </select>
        </div>
    </div>
</div>

<!-- Articles List Section -->
<div class="max-w-6xl mx-auto px-4 py-12 space-y-6">
    {{-- Simpan URL halaman ini ke session untuk tombol back --}}
    @php
        session(['last_list' => request()->fullUrl()]);
    @endphp
    
    {{-- Empty State Handling --}}
    @if($articles->count() > 0)
        @foreach($articles as $item)
            <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition duration-300">
                <h3 class="text-xl font-bold text-teal-700 mb-2">{{ $item->title }}</h3>
                <div class="flex items-center text-gray-600 mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-sm">{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}</span>
                </div>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    {{ Str::limit(strip_tags($item->content), 120, '...') }}
                </p>
                <a href="{{ route('user.artikel.detail', ['news_id' => $item->news_id]) }}" 
                   class="inline-flex items-center text-teal-700 font-medium hover:text-teal-800 hover:underline transition">
                    Selengkapnya
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        @endforeach

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @else
        {{-- Empty State --}}
        <div class="text-center py-16">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v3m0-3a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada artikel ditemukan</h3>
            <p class="text-gray-500 max-w-md mx-auto">
                Maaf, tidak ada artikel yang sesuai dengan pencarian Anda. Coba gunakan kata kunci lain atau lihat kategori yang tersedia.
            </p>
        </div>
    @endif
</div>

@endsection