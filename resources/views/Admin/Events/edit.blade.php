@extends('layouts.app-sidebar')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">

  <h1 class="text-2xl font-bold text-teal-700 mb-6">Edit Event</h1>

  <!-- FORM UPDATE -->
  <form action="{{ route('admin.events.update', $event->event_id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('PUT')

    <!-- Judul -->
    <div>
      <label class="block font-medium mb-2">Judul Event <span class="text-red-500">*</span></label>
      <input type="text" name="judul"
             value="{{ old('judul', $event->judul) }}"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('judul') border-red-500 @enderror"
             required />
      @error('judul')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Deskripsi -->
    <div>
      <label class="block font-medium mb-2">Deskripsi <span class="text-red-500">*</span></label>
      <textarea name="deskripsi" rows="4"
                class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('deskripsi') border-red-500 @enderror"
                required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
      @error('deskripsi')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Tanggal Mulai -->
    <div>
      <label class="block font-medium mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
      <input type="date" name="tgl_mulai"
             value="{{ old('tgl_mulai', $event->tgl_mulai ? \Carbon\Carbon::parse($event->tgl_mulai)->format('Y-m-d') : '') }}"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('tgl_mulai') border-red-500 @enderror"
             required />
      @error('tgl_mulai')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Tanggal Selesai -->
    <div>
      <label class="block font-medium mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
      <input type="date" name="tgl_selesai"
             value="{{ old('tgl_selesai', $event->tgl_selesai ? \Carbon\Carbon::parse($event->tgl_selesai)->format('Y-m-d') : '') }}"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('tgl_selesai') border-red-500 @enderror"
             required />
      @error('tgl_selesai')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Lokasi -->
    <div>
      <label class="block font-medium mb-2">Lokasi <span class="text-red-500">*</span></label>
      <input type="text" name="lokasi"
             value="{{ old('lokasi', $event->lokasi) }}"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('lokasi') border-red-500 @enderror"
             required />
      @error('lokasi')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>
    
    <!-- Upload Foto -->
    <div>
      <label class="block font-medium mb-2">Ganti Foto (opsional)</label>
      <input type="file" name="foto" accept="image/*"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('foto') border-red-500 @enderror" />
      @error('foto')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror

      @if($event->foto_path)
        <div class="mt-3">
          <p class="text-sm text-gray-500 mb-1">Foto saat ini:</p>
          <img src="{{ asset('jobs/' . $event->foto_path) }}" 
               class="h-32 rounded border shadow-sm" 
               alt="{{ $event->judul }}" />
          <p class="text-xs text-gray-400 mt-1">{{ $event->foto_path }}</p>
        </div>
      @endif
    </div>

    <!-- Kuota -->
    <div>
      <label class="block font-medium mb-2">Kuota <span class="text-red-500">*</span></label>
      <input type="number" name="kuota" min="1"
             value="{{ old('kuota', $event->kuota) }}"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('kuota') border-red-500 @enderror"
             required />
      @error('kuota')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Acara Online -->
    <div>
      <label class="block font-medium mb-2">Acara Online? <span class="text-red-500">*</span></label>
      <select name="is_online"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('is_online') border-red-500 @enderror">
        <option value="1" {{ old('is_online', $event->is_online) == '1' ? 'selected' : '' }}>Online</option>
        <option value="0" {{ old('is_online', $event->is_online) == '0' ? 'selected' : '' }}>Offline</option>
      </select>
      @error('is_online')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Publikasi -->
    <div>
      <label class="block font-medium mb-2">Publikasikan? <span class="text-red-500">*</span></label>
      <select name="is_published"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600 @error('is_published') border-red-500 @enderror">
        <option value="1" {{ old('is_published', $event->is_published) == '1' ? 'selected' : '' }}>Published</option>
        <option value="0" {{ old('is_published', $event->is_published) == '0' ? 'selected' : '' }}>Draft</option>
      </select>
      @error('is_published')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Tombol -->
    <div class="flex justify-end space-x-3 pt-4 border-t">
      <a href="{{ route('admin.events.index') }}"
         class="px-5 py-2.5 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition duration-200 font-medium">
        Batal
      </a>

      <button type="submit"
              class="px-5 py-2.5 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition duration-200 font-medium">
        Update Event
      </button>
    </div>

  </form>
</div>

@endsection