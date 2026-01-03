@extends('layouts.app')

@section('title', $event->judul ?? 'Detail Event')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
  
  @if(session()->has('success') || session()->has('error'))
<div class="max-w-4xl mx-auto px-4 py-3">
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif
</div>
@endif
  <!-- VALIDASI AWAL -->
  @if(!isset($event) || !is_object($event))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      <p>Data event tidak valid.</p>
    </div>
    @php return; @endphp
  @endif

  <!-- Card Event -->
  <div class="bg-white shadow-lg rounded-xl p-8">
    
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-teal-700 mb-4">
      {{ $event->judul ?? 'Judul Event' }}
    </h2>
    
    <!-- Tanggal -->
    @if(isset($event->tgl_mulai) && $event->tgl_mulai)
    <div class="flex items-center text-gray-600 mb-6">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
      </svg>
      <span class="text-sm">
        {{ \Carbon\Carbon::parse($event->tgl_mulai)->format('d F Y') }} 
        – {{ \Carbon\Carbon::parse($event->tgl_selesai ?? $event->tgl_mulai)->format('d F Y') }}
      </span>
    </div>
    @endif

    <!-- FOTO PATH - INI YANG PERLU DIPERHATIKAN -->
    @if(isset($event->foto_path) && !empty($event->foto_path))
      <div class="mb-6">
        <img src="{{ asset('jobs/' . $event->foto_path) }}" 
             alt="{{ $event->judul ?? 'Poster Event' }}" 
             class="rounded-lg shadow-md w-full max-h-96 object-contain bg-gray-100">
      </div>
    @endif

    <!-- Deskripsi -->
    <div class="prose max-w-none mb-6">
      <h3 class="text-xl font-semibold text-gray-800 mb-3">Deskripsi Event</h3>
      <div class="text-gray-700 leading-relaxed">
        {!! isset($event->deskripsi) ? nl2br(e($event->deskripsi)) : 'Deskripsi tidak tersedia.' !!}
      </div>
    </div>

    <!-- Info Detail -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6">
      <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Event</h3>
      
      <div class="space-y-3">
        <!-- Lokasi -->
        <div class="flex items-start">
          <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <div>
            <p class="font-medium text-gray-700">Lokasi</p>
            <p class="text-gray-600">{{ $event->lokasi ?? 'Tidak ditentukan' }}</p>
          </div>
        </div>

        <!-- Kuota -->
        <div class="flex items-start">
          <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 4.5V9a2.5 2.5 0 00-5 0v4.5"/>
          </svg>
          <div>
            <p class="font-medium text-gray-700">Kuota Peserta</p>
            <p class="text-gray-600">{{ $event->kuota ?? 'Tidak terbatas' }} orang</p>
          </div>
        </div>

        <!-- Tipe Event -->
        <div class="flex items-start">
          <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
          </svg>
          <div>
            <p class="font-medium text-gray-700">Tipe Event</p>
            <p class="text-gray-600">
              @if(isset($event->is_online) && $event->is_online)
                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                  Online
                </span>
              @else
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                  Offline
                </span>
              @endif
            </p>
          </div>
        </div>

        <!-- Status -->

      </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="flex justify-between items-center pt-6 border-t">
      <a href="{{ route('user.events.index') }}" 
         class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-200 font-medium flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Event
      </a>
      
      @if(isset($event->is_published) && $event->is_published)
        @if(Route::has('user.events.register'))
        <form action="{{ route('user.events.register', $event->event_id) }}" method="POST">
          @csrf
          <button type="submit" 
                  class="px-6 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition duration-200 font-medium flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Daftar Sekarang
          </button>
        </form>
        @endif
      @else
        <div class="px-6 py-2.5 bg-gray-300 text-gray-500 rounded-lg font-medium cursor-not-allowed">
          Pendaftaran Belum Dibuka
        </div>
      @endif
    </div>
  </div>
</div>
@endsection