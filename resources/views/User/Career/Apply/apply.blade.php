@extends('layouts.app')

@section('title', 'Daftar Lowongan')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-12">   
  <div class="bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-bold text-teal-700 mb-3">{{ $job->judul }}</h2>
    <p class="text-gray-600 mb-2">🏢 {{ $job->company_name }}</p>
    <p class="text-gray-500 text-sm mb-4">📍 {{ $job->lokasi }} | 📅 Mulai {{ $job->tanggal_mulai }} - {{ $job->tanggal_selesai }}</p>
    <p class="text-gray-700 mb-6">{{ $job->deskripsi }}</p>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
      {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
      {{ session('error') }}
    </div>
    @endif
   
    <form action="{{ route('user.job.apply.store', $job->job_id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium text-gray-700">Upload CV (PDF/DOC/DOCX)</label>
        <input type="file" name="cv" required class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
        @error('cv') 
          <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700">Upload lamaran (PDF/DOC/DOCX)</label>
        <input type="file" name="coverletter" required class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
        @error('coverletter') 
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex justify-between items-center mt-6">
        <a href="{{ session('last_detail', route('user.career.index')) }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
          ← Kembali
        </a>
        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
          ✍️ Daftar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
