@extends('layouts.app')

@section('title', $job->judul)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Card Detail Job -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        
        {{-- Gambar di tengah (jika ada) --}}
        @if($job->foto_path)
        <div class="flex justify-center mb-6">
            <div class="relative group">
                <img src="{{ asset('storage/' . $job->foto_path) }}" 
                     alt="Poster {{ $job->judul }}" 
                     class="max-w-full h-auto max-h-80 rounded-xl shadow-md object-contain border border-gray-200">
                @if($job->company_name)
                <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                    {{ $job->company_name }}
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Judul -->
        <h2 class="text-3xl font-bold text-teal-700 mb-2 text-center md:text-left">{{ $job->judul }}</h2>
        <p class="text-gray-500 text-sm mb-6 text-center md:text-left">
            📝 Dipublikasikan: {{ \Carbon\Carbon::parse($job->created_at)->format('d F Y') }}
        </p>

        <!-- Info Perusahaan -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                <svg class="w-6 h-6 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                {{ $job->company_name }}
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <p class="text-gray-600 flex items-center">
                    <span class="w-6 text-gray-400">📧</span>
                    <span class="ml-2">{{ $job->company_email ?? '-' }}</span>
                </p>
                <p class="text-gray-600 flex items-center">
                    <span class="w-6 text-gray-400">📞</span>
                    <span class="ml-2">{{ $job->company_phone ?? '-' }}</span>
                </p>
                <p class="text-gray-600 flex items-center md:col-span-2">
                    <span class="w-6 text-gray-400">📍</span>
                    <span class="ml-2">{{ $job->lokasi ?? '-' }}</span>
                </p>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="bg-teal-50 p-3 rounded-lg text-center">
                <div class="text-teal-700 font-semibold">Tipe</div>
                <div class="text-sm text-gray-600">{{ $job->tipe }}</div>
            </div>
            <div class="bg-teal-50 p-3 rounded-lg text-center">
                <div class="text-teal-700 font-semibold">Jurusan</div>
                <div class="text-sm text-gray-600">{{ $job->jurusan ?? 'Umum' }}</div>
            </div>
            <div class="bg-teal-50 p-3 rounded-lg text-center">
                <div class="text-teal-700 font-semibold">Mulai</div>
                <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($job->tanggal_mulai)->format('d/m/Y') }}</div>
            </div>
            <div class="bg-teal-50 p-3 rounded-lg text-center">
                <div class="text-teal-700 font-semibold">Selesai</div>
                <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($job->tanggal_selesai)->format('d/m/Y') }}</div>
            </div>
        </div>

        <!-- Salary (jika ada) -->
        @if($job->salary)
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-green-700 font-semibold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Estimasi Gaji
                </span>
                <span class="text-xl font-bold text-green-700">Rp {{ number_format($job->salary, 0, ',', '.') }}</span>
            </div>
            <p class="text-xs text-gray-500 mt-1">*Estimasi gaji dapat berbeda tergantung kebijakan perusahaan</p>
        </div>
        @endif

        <!-- Detail Lowongan -->
        <div class="space-y-6">
            <!-- Deskripsi -->
            <div>
                <h4 class="font-semibold text-gray-800 text-lg mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Deskripsi Pekerjaan
                </h4>
                <div class="text-gray-600 prose max-w-none">
                    {{ $job->deskripsi ?? 'Tidak ada deskripsi' }}
                </div>
            </div>

            <!-- Requirement -->
            <div>
                <h4 class="font-semibold text-gray-800 text-lg mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Persyaratan
                </h4>
                @if($job->requirement)
                    <div class="text-gray-600 requirement-list prose max-w-none">
                        {!! $job->requirement !!}
                    </div>
                @else
                    <p class="text-gray-400 italic">Tidak ada persyaratan khusus</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="mt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
        <a href="{{ session('last_list', route('user.career.index')) }}" 
           class="w-full sm:w-auto px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition text-center flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        
        @if($job->is_published == 1 && \Carbon\Carbon::parse($job->tanggal_selesai)->isFuture())
            <a href="{{ route('user.job.apply', $job->job_id) }}" 
               class="w-full sm:w-auto px-8 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition text-center flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Daftar Sekarang
            </a>
        @else
            <button disabled class="w-full sm:w-auto px-8 py-3 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
                Lowongan Ditutup
            </button>
        @endif
    </div>
</div>

@push('styles')
<style>
.requirement-list ul {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
}

.requirement-list li {
    margin-bottom: 0.25rem;
    line-height: 1.6;
}

.requirement-list ul ul {
    list-style-type: circle;
    margin-left: 1rem;
}

.prose {
    max-width: 100%;
}
</style>
@endpush
@endsection