@extends('layouts.admin')

@section('title', 'Tambah Lowongan')
@section('page_title', 'Tambah Lowongan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <form action="#" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Judul Lowongan</label>
            <input type="text" name="judul"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Perusahaan</label>
            <input type="text" name="perusahaan"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Lokasi</label>
            <input type="text" name="lokasi"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none"></textarea>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.lowongan.index') }}"
               class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 mr-2">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
