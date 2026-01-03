@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Project</h2>

    <form action="{{ route('user.achievements.store') }}" method="POST">
        @csrf

        {{-- SEMESTER --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Semester</label>
            <input type="text" name="semester" class="w-full border rounded p-2" placeholder="Contoh: Semester 4" required>
        </div>

        {{-- JUDUL PROJECT --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Judul Project</label>
            <input type="text" name="title" class="w-full border rounded p-2" placeholder="Masukkan judul project" required>
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded p-2" placeholder="Deskripsi singkat project"></textarea>
        </div>

        {{-- LINK BUKTI --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Link Bukti / Demo</label>
            <input type="url" name="link" class="w-full border rounded p-2" placeholder="https://contoh-link.com">
        </div>

        {{-- BUTTON --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('user.achievements.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
