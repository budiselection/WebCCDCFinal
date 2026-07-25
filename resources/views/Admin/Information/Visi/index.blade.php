@extends('layouts.app-sidebar')

@section('title', 'Edit Visi - CCDC')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Visi</h1>
        <a href="{{ route('admin.visi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.visi.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Judul Visi</label>
                <input type="text" name="title" value="{{ old('title', $visi->title) }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       placeholder="Masukkan judul visi">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Konten Visi</label>
                <textarea name="teks" rows="8" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                          placeholder="Masukkan teks visi">{{ old('teks', $visi->teks) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Gunakan format HTML untuk styling (contoh: &lt;strong&gt;teks tebal&lt;/strong&gt;, &lt;br&gt; untuk baris baru)</p>
                @error('teks')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Gambar (Opsional)</label>
                @if($visi->image_path)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ asset('storage/' . $visi->image_path) }}" class="h-24 w-24 object-cover rounded-lg border">
                        <span class="text-sm text-gray-500">Gambar saat ini</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $visi->is_active) ? 'checked' : '' }} 
                           class="w-5 h-5 rounded text-teal-600 focus:ring-teal-500">
                    <span class="text-gray-700 font-medium">Aktifkan Visi</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Jika tidak dicentang, visi tidak akan ditampilkan di halaman user.</p>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.visi.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection