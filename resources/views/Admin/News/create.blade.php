@extends('layouts.app-sidebar')

@section('title', 'Tambah Berita')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-6">Tambah Berita</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-600 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block font-medium mb-2">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border-gray-300 rounded p-2" required>
        </div>
        <div class="mb-4">
          <label  class="block font-medium mb-2" for="category">Kategori</label>
          <select name="category" id="category" class="form-control" required>
            <option value="berita">Berita</option>
            <option value="career_tips">Career Tips</option>
            <option value="artikel">Artikel</option>
          </select>
        </div>

        {{-- <div class="mb-4">
            <label class="block font-medium mb-2">Kategori</label>
            <select name="category" class="w-full border-gray-300 rounded p-2" required>
                <option value="">-- Pilih --</option>
                <option value="news" {{ old('category')=='news' ? 'selected' : '' }}>Berita</option>
                <option value="career_tips" {{ old('category')=='career_tips' ? 'selected' : '' }}>Career Tips</option>
                <option value="artikel" {{ old('category')=='artikel' ? 'selected' : '' }}>Artikel</option>
            </select>
        </div> --}}

        <div class="mb-4">
            <label class="block font-medium mb-2">Konten</label>
            <textarea name="content" rows="6" class="w-full border-gray-300 rounded p-2" required>{{ old('content') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-2">Gambar</label>
            <input type="file" name="image" class="w-full border-gray-300 rounded p-2">
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_published" value="1"
                       class="mr-2" {{ old('is_published') ? 'checked' : '' }}>
                Publikasikan langsung
            </label>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.news.index') }}" class="px-4 py-2 bg-gray-300 rounded mr-2">Batal</a>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
