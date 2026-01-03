@extends('layouts.app')

@section('title', 'Konten - CCDC')

@section('content')
    @php
        session(['last_news' => request()->fullUrl()]);
    @endphp
<!-- Filter & Search -->
<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-3">
        <h1 class="text-3xl font-bold text-teal-700">Konten</h1>
        <p class="text-gray-500 text-sm">Temukan berita dan artikel terbaru seputar kampus dan karir!</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 mt-8">
    <!-- PERBAIKAN: route('user.berita.index') -->
    <form action="{{ route('user.berita.index') }}" method="GET" id="filterForm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Kategori & Tahun dalam satu baris -->
            <div class="flex flex-wrap gap-3">
                <!-- Filter Kategori -->
                <div x-data="{ open: false, selected: '{{ request('category', 'Semua') }}' }" class="relative">
                    <!-- Hidden input untuk form -->
                    <input type="hidden" name="category" x-model="selected">
                    
                    <!-- Trigger -->
                    <button type="button" @click="open = !open"
                            class="w-48 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                        <span x-text="selected == '' ? 'Semua Kategori' : selected"></span>
                        <!-- Icon panah -->
                        <svg :class="{ 'rotate-180': open }"
                             class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Options -->
                    <ul x-show="open" @click.away="open = false"
                        class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
                        <li @click="selected = 'Semua'; open=false; $el.closest('form').submit()"
                            class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Kategori</li>
                        <li @click="selected = 'berita'; open=false; $el.closest('form').submit()"
                            class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Berita</li>
                        <li @click="selected = 'artikel'; open=false; $el.closest('form').submit()"
                            class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Artikel</li>
                    </ul>
                </div>

                <!-- Dropdown Tahun -->
                <div x-data="{ open: false, selected: '{{ request('year', 'Semua Tahun') }}' }" class="relative">
                    <input type="hidden" name="year" x-model="selected">
                    
                    <button type="button" @click="open = !open"
                            class="w-40 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                        <span x-text="selected"></span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Options -->
                    <ul x-show="open" x-transition @click.away="open = false"
                        class="absolute mt-2 w-40 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
                        <li @click="selected = 'Semua Tahun'; open=false; $el.closest('form').submit()"
                            class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Tahun</li>
                        @php $currentYear = date('Y'); @endphp
                        @for($year = $currentYear; $year >= 2020; $year--)
                            <li @click="selected = '{{ $year }}'; open=false; $el.closest('form').submit()"
                                class="px-4 py-2 hover:bg-teal-50 cursor-pointer">{{ $year }}</li>
                        @endfor
                    </ul>
                </div>
                
                <!-- Reset Filter (jika ada filter aktif) -->
                @if(request()->hasAny(['category', 'year']))
                <!-- PERBAIKAN: route('user.berita.index') -->
                <a href="{{ route('user.berita.index') }}" 
                   class="flex items-center px-4 py-2 border border-gray-300 rounded-xl bg-white text-gray-700 hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Daftar Konten dalam Grid Card -->
<div class="max-w-7xl mx-auto px-4 py-12">
    @if($contents->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($contents as $item)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300 border border-gray-100 flex flex-col">
                    <!-- Gambar Thumbnail -->
                    @if($item->image_path)
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" 
                         class="w-full h-48 object-cover">
                    @else
                    <div class="h-48 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center relative">
                        <!-- Kategori Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 text-teal-700 text-xs font-semibold px-3 py-1 rounded-full capitalize">
                                {{ $item->category }}
                            </span>
                        </div>
                        <!-- Placeholder Icon -->
                        <span class="text-white text-2xl">
                            {{ $item->category == 'berita' ? '📰' : '📝' }}
                        </span>
                    </div>
                    @endif
                    
                    <!-- Content -->
                    <div class="p-6 flex-grow flex flex-col">
                        <!-- Judul -->
                        <h3 class="text-xl font-bold text-gray-800 mb-3 leading-tight line-clamp-2">
                            {{ $item->title }}
                        </h3>
                        
                        <!-- Deskripsi -->
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed line-clamp-2 flex-grow">
                            {{ Str::limit(strip_tags($item->content), 100, '...') }}
                        </p>
                        
                        <!-- Meta Info -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center gap-4">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $item->created_at->format('d M Y') }}
                                </span>
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $item->getReadTime() }} min read
                                </span>
                            </div>
                        </div>
                        
                        <!-- Tombol yang integrated -->
                        <a href="{{ route('user.berita.detail', $item->slug) }}" 
                           class="inline-flex items-center gap-2 text-teal-600 hover:text-teal-700 font-medium text-sm group">
                            <span>Baca {{ $item->category == 'berita' ? 'Berita' : 'Artikel' }}</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition duration-300" 
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-12">
            {{ $contents->withQueryString()->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v3m0-3a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada konten ditemukan</h3>
            <p class="text-gray-500 max-w-md mx-auto">
                Maaf, tidak ada berita atau artikel yang sesuai dengan filter Anda. Coba gunakan filter yang berbeda.
            </p>
        </div>
    @endif
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection