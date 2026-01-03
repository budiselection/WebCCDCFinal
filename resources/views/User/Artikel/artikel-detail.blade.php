@extends('layouts.app')

@section('title', $articles->title)

@section('content')
  <div class="max-w-4xl mx-auto px-4 py-12">
    <!-- title -->
    <h2 class="text-3xl font-bold text-teal-700 mb-4">{{ $articles->title }}</h2>
    <p class="text-gray-500 text-sm mb-6">📝 Dipublikasikan: {{ \Carbon\Carbon::parse($articles->created_at)->format('d F Y') }}</p>

    <!-- Isi -->
    <div class="prose max-w-none">
      {!! $articles->content !!}
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-8">
      <a href="{{ session('last_list', route('user.artikel.index')) }}" 
   class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
    ← Kembali ke Daftar Artikel
</a>
    </div>
  </div>
@endsection
