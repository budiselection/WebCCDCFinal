@extends('layouts.app-sidebar')

@section('title', 'Tambah Lowongan')
@section('page_title', 'Tambah Lowongan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">
    <form action="{{ route('admin.jobs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Judul Lowongan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Lowongan</label>
                <input type="text" name="judul" value="{{ old('judul') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                @error('judul') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Nama Perusahaan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                @error('company_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- Email Perusahaan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Email Perusahaan</label>
                <input type="email" name="company_email" value="{{ old('company_email') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Telepon Perusahaan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Telepon Perusahaan</label>
                <input type="text" name="company_phone" value="{{ old('company_phone') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Lokasi --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Tanggal Mulai --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Deadline / Tanggal Selesai --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Tipe Pekerjaan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe</label>
                <select name="tipe"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="full-time" {{ old('tipe') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="part-time" {{ old('tipe') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="internship" {{ old('tipe') == 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="freelance" {{ old('tipe') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                </select>
            </div>

            {{-- Salary --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Salary</label>
                <input type="number" name="salary" value="{{ old('salary') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Jurusan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="is_published"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="draft" {{ old('is_published') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('is_published') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="closed" {{ old('is_published') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="5"
                      class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('deskripsi') }}</textarea>
        </div>

        {{-- Requirement --}}
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700">Requirement</label>
            <textarea name="requirement" rows="3"
                      class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('requirement') }}</textarea>
        </div>

        {{-- Upload Foto --}}
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700">Poster / Foto</label>
            <input type="file" name="foto_path"
                   class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 
                          file:rounded-full file:border-0 file:text-sm file:font-semibold
                          file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
        </div>

        {{-- Tombol --}}
        <div class="mt-6 flex justify-end space-x-4">
            <a href="{{ route('admin.jobs.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit"
                    class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
