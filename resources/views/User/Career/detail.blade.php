@extends('layouts.app')

@section('title', $job->judul)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
  <!-- Card Detail Job -->
  <div class="bg-white shadow-lg rounded-xl p-6">
    <!-- Judul -->
    <h2 class="text-3xl font-bold text-teal-700 mb-2">{{ $job->judul }}</h2>
    <p class="text-gray-500 text-sm mb-6">
      📝 Dipublikasikan: {{ \Carbon\Carbon::parse($job->created_at)->format('d F Y') }}
    </p>

    <!-- Info Perusahaan -->
    <div class="mb-6">
      <h3 class="text-xl font-semibold text-gray-700">🏢 {{ $job->company_name }}</h3>
      <p class="text-gray-600">📧 {{ $job->company_email }}</p>
      <p class="text-gray-600">📞 {{ $job->company_phone }}</p>
      <p class="text-gray-600">📍 {{ $job->lokasi }}</p>
    </div>

    <!-- Detail Lowongan -->
    <div class="space-y-4">
      <p><span class="font-semibold text-gray-700">📌 Tipe:</span> {{ $job->tipe }}</p>
      <p><span class="font-semibold text-gray-700">🎓 Jurusan:</span> {{ $job->jurusan }}</p>
      <p><span class="font-semibold text-gray-700">📅 Mulai:</span> {{ \Carbon\Carbon::parse($job->tanggal_mulai)->format('d F Y') }}</p>
      <p><span class="font-semibold text-gray-700">📅 Selesai:</span> {{ \Carbon\Carbon::parse($job->tanggal_selesai)->format('d F Y') }}</p>
      
      <div>
        <h4 class="font-semibold text-gray-700">📝 Deskripsi</h4>
        <p class="text-gray-600">{{ $job->deskripsi }}</p>
      </div>

      <div>
        <h4 class="font-semibold text-gray-700">✅ Requirement</h4>
        <p class="text-gray-600">{{ $job->requirement }}</p>
      </div>

      @if($job->foto_path)
        <div class="mt-4">
          <img src="{{ asset('storage/' . $job->foto_path) }}" alt="Foto {{ $job->judul }}" class="rounded-lg shadow-md">
        </div>
      @endif
    </div>
  </div>

<!-- Tombol Aksi -->
<div class="mt-8 flex justify-between items-center">
  <!-- Tombol Kembali (kiri) -->
  <a href="{{ session('last_list', route('user.career.index')) }}" 
     class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
    ← Kembali
  </a>

  <!-- Tombol Daftar (kanan) -->
  <a href="{{ route('user.job.apply', $job->job_id) }}" 
     class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
    ✍️ Daftar
  </a>
</div>
</div>
@endsection
