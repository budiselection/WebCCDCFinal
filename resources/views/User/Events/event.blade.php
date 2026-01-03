@extends('layouts.app')

@section('title', 'Daftar Event - CCDC')

@section('content')
<!-- Header -->
<div class="bg-gray-50 border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-6 py-3">
    <h1 class="text-3xl font-bold text-teal-700">Upcoming Pelatihan</h1>
    <p class="text-gray-500 text-sm">Ikuti kegiatan terbaru seputar kampus dan karir!</p>
  </div>
</div>

<!-- Filter & Search -->
<div class="max-w-6xl mx-auto px-4 mt-8">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

    <!-- Search -->
    <div class="relative flex-1">
      <input type="text" placeholder="Cari event..." 
             class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 bg-white text-gray-700 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
      <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
           fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
      </svg>
    </div>

    <!-- Filter -->
    <div class="flex flex-wrap gap-3">

      <!-- Filter Kategori -->
      <div x-data="{ open: false, selected: 'Semua Kategori' }" class="relative">
        <button @click="open = !open"
                class="w-48 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
          <span x-text="selected"></span>
          <svg :class="{ 'rotate-180': open }"
               class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
               fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
        <ul x-show="open" @click.away="open = false"
            class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
          <li @click="selected = 'Semua Kategori'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Kategori</li>
          <li @click="selected = 'Seminar'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Seminar</li>
          <li @click="selected = 'Workshop'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Workshop</li>
          <li @click="selected = 'Job Fair'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Job Fair</li>
        </ul>
      </div>


      <!-- Filter Bulan -->
      <div x-data="{ open: false, selected: 'Semua Bulan' }" class="relative">
        <button @click="open = !open"
                class="w-40 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
          <span x-text="selected"></span>
          <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
               fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
        <ul x-show="open" x-transition @click.away="open = false"
            class="max-h-60 overflow-y-auto absolute mt-2 w-40 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
          <li @click="selected = 'Semua Bulan'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Bulan</li>
          @foreach ([
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
          ] as $bulan)
            <li @click="selected = '{{ $bulan }}'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">{{ $bulan }}</li>
          @endforeach
        </ul>
      </div>

    </div>
  </div>
</div>

<!-- Grid Event -->
<div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  @forelse($events as $event)
    <div class="bg-white shadow-md rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">

      <!-- Poster -->
      @if($event->foto_path)
        <img src="{{ asset('jobs/' . $event->foto_path) }}" 
             alt="{{ $event->judul }}" 
             class="w-full h-48 object-cover">
      @endif

      <div class="p-6">
        <h3 class="text-xl font-bold text-teal-700 mb-2">{{ $event->judul }}</h3>

        <p class="text-gray-600 text-sm mb-2">
          📅 {{ \Carbon\Carbon::parse($event->tgl_mulai)->format('d F Y') }}
          @if($event->tgl_selesai)
            – {{ \Carbon\Carbon::parse($event->tgl_selesai)->format('d F Y') }}
          @endif
        </p>

        <p class="text-gray-700 mb-4 line-clamp-3">
          {{ Str::limit(strip_tags($event->deskripsi), 120, '...') }}
        </p>

        <a href="{{ route('user.events.show', $event->event_id) }}" 
           class="inline-block text-teal-700 font-medium hover:underline">
          Selengkapnya »
        </a>
      </div>

    </div>
  @empty
    <p class="col-span-3 text-center text-gray-500">Belum ada event tersedia.</p>
  @endforelse
</div>

<!-- Pagination -->
<div class="max-w-6xl mx-auto px-4 mt-8 flex justify-center">
  {{ $events->links() }}
</div>
@endsection
