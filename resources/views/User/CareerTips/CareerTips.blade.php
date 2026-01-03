@extends('layouts.app')

@section('title', 'Detail Artikel - CCDC')

@section('content')
  <div class="bg-gray-50 border-b">
    <div class="max-w-7xl mx-auto px-6 py-3">
      <h1 class="text-3xl font-bold text-teal-700">Berita</h1>
      <p class="text-gray-500 text-sm">Ikuti informasi terbaru seputar kampus dan karir!</p>
    </div>

<div class="max-w-6xl mx-auto px-4 mt-8">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <!-- Search -->
    <div class="relative flex-1">
  <input type="text" placeholder="Cari berita..." 
         class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 bg-white text-gray-700 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
  <!-- Icon search -->
  <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
       fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
  </svg>
</div>

    <!-- Filter -->
    <div class="flex flex-wrap gap-3">
     <!-- Filter Kategori -->
<div x-data="{ open: false, selected: 'Semua Kategori' }" class="relative">
  <!-- Trigger -->
  <button @click="open = !open"
          class="w-48 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
    <span x-text="selected"></span>
    <!-- Icon panah -->
    <svg :class="{ 'rotate-180': open }"
         class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
    </svg>
  </button>

  <!-- Options -->
  <ul x-show="open" @click.away="open = false"
      class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50 duration-600">
    <li @click="selected = 'Semua Kategori'; open=false"
        class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Kategori</li>
    <li @click="selected = 'Kampus'; open=false"
        class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Kampus</li>
    <li @click="selected = 'Karir'; open=false"
        class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Karir</li>
    <li @click="selected = 'Event'; open=false"
        class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Event</li>
    <li @click="selected = 'Prestasi'; open=false"
        class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Prestasi</li>
  </ul>
</div>

      <!-- Dropdown Tahun -->
      <div x-data="{ open: false, selected: 'Semua Tahun' }" class="relative">
        <button @click="open = !open"
                class="w-40 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
          <span x-text="selected"></span>
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <!-- Options -->
        <ul x-show="open" x-transition @click.away="open = false"
            class="absolute mt-2 w-40 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
          <li @click="selected = 'Semua Tahun'; open=false"
              class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Tahun</li>
          <li @click="selected = '2025'; open=false"
              class="px-4 py-2 hover:bg-teal-50 cursor-pointer">2025</li>
          <li @click="selected = '2024'; open=false"
              class="px-4 py-2 hover:bg-teal-50 cursor-pointer">2024</li>
          <li @click="selected = '2023'; open=false"
              class="px-4 py-2 hover:bg-teal-50 cursor-pointer">2023</li>
        </ul>
      </div>
    </div>

  </div>
</div>


  <!-- Daftar Berita -->
 <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">

  @foreach($career_tips as $item)
    <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
      <h3 class="text-xl font-bold text-teal-700 mb-2">{{ $item->title }}</h3>
      <p class="text-gray-600 mb-2">📅 {{ \Carbon\Carbon::parse($item->created_ad)->format('d F Y') }}</p>
      <p class="text-gray-700 mb-4">
        {{ Str::limit(strip_tags($item->isi), 120, '...') }}
      </p>
     <a href="{{ route('user.career_tips.detail', ['news_id' => $item->news_id]) }}" 
   class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
    </div>    
  @endforeach

  <div class="flex justify-center mt-8">
    {{ $career_tips->links() }}
  </div>

</div>

@endsection
