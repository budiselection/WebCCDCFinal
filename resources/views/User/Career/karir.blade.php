@extends('layouts.app')

@section('title', 'Lowongan Karir - CCDC')

@section('content')

  <!-- Filter & Search -->
  <div class="bg-gray-50 border-b  border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-3">
      <h1 class="text-3xl font-bold text-teal-700">Lowongan Karir</h1>
      <p class="text-gray-500 text-sm">Temukan peluang kerja dan magang sesuai minatmu</p>
    </div>
  </div>
    <div class="max-w-6xl mx-auto px-4 mt-8">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        
        <!-- Search -->
        <div class="relative flex-1">
          <input type="text" placeholder="Cari posisi atau perusahaan..." 
                 class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 bg-white text-gray-700 shadow-sm 
                        focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
          <!-- Icon search -->
          <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
               fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
          </svg>
        </div>

        <!-- Filter -->
        <div class="flex flex-wrap gap-3">
          <!-- Lokasi -->
          <div x-data="{ open: false, selected: 'Semua Lokasi' }" class="relative">
            <button @click="open = !open"
                    class="w-48 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white 
                           text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
              <span x-text="selected"></span>
              <svg :class="{ 'rotate-180': open }"
                   class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                   fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <ul x-show="open" @click.away="open = false"
                class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
              <li @click="selected = 'Semua Lokasi'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Lokasi</li>
              <li @click="selected = 'Jakarta'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Jakarta</li>
              <li @click="selected = 'Surakarta'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Surakarta</li>
              <li @click="selected = 'Semarang'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semarang</li>
            </ul>
          </div>

          <!-- Industri -->
          <div x-data="{ open: false, selected: 'Semua Industri' }" class="relative">
            <button @click="open = !open"
                    class="w-48 flex justify-between items-center border border-gray-300 rounded-xl px-4 py-2 bg-white 
                           text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
              <span x-text="selected"></span>
              <svg :class="{ 'rotate-180': open }"
                   class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                   fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <ul x-show="open" @click.away="open = false"
                class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50">
              <li @click="selected = 'Semua Industri'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Semua Industri</li>
              <li @click="selected = 'Perbankan'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Perbankan</li>
              <li @click="selected = 'Teknologi'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Teknologi</li>
              <li @click="selected = 'Pendidikan'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Pendidikan</li>
              <li @click="selected = 'Retail'; open=false" class="px-4 py-2 hover:bg-teal-50 cursor-pointer">Retail</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

  <!-- Daftar Lowongan -->
  <div class="max-w-6xl mx-auto px-4 py-12 space-y-6">
    @foreach($career as $job)
      <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition">
        <h3 class="text-xl font-bold text-teal-700 mb-2">{{ $job->judul }}</h3>
        <p class="flex items-center text-gray-600 mb-2">
          <span class="mr-2">📍</span> {{ $job->company_name }} - {{ $job->lokasi }}
        </p>
        <p class="flex items-center text-gray-600 mb-2">
          <span class="mr-2">📅</span> Deadline: {{ \Carbon\Carbon::parse($job->tanggal_selesai)->format('d F Y') }}
        </p>
        <p class="text-gray-700 mb-4">{{ Str::limit(strip_tags($job->deskripsi), 120, '...') }}</p>
        <a href="{{ route('user.career.detail', ['job_id' => $job->job_id]) }}" 
           class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
      </div>
    @endforeach

    <!-- Pagination -->
    <div class="flex justify-center mt-8">
      {{ $career->links() }}
    </div>
  </div>
@endsection
