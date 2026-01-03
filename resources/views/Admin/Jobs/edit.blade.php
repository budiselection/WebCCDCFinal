@extends('layouts.app-sidebar')

@section('title', 'Edit Lowongan')
@section('page_title', 'Edit Lowongan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <form action="{{ route('admin.jobs.update', $job->job_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Judul Lowongan</label>
            <input type="text" name="judul" value="{{ old('judul', $job->judul) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Perusahaan --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Perusahaan</label>
            <input type="text" name="company_name" value="{{ old('company_name', $job->company_name) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Email Perusahaan</label>
            <input type="email" name="company_email" value="{{ old('company_email', $job->company_email) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Telepon --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Telepon</label>
            <input type="text" name="company_phone" value="{{ old('company_phone', $job->company_phone) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Lokasi --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Lokasi</label>
            <input type="text" name="lokasi" value="{{ old('lokasi', $job->lokasi) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Tanggal Mulai & Selesai --}}
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $job->tanggal_mulai) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $job->tanggal_selesai) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
            </div>
        </div>

        {{-- Tipe --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Tipe</label>
            <select name="tipe" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
                <option value="full-time" {{ old('tipe', $job->tipe) == 'full-time' ? 'selected' : '' }}>Full-time</option>
                <option value="part-time" {{ old('tipe', $job->tipe) == 'part-time' ? 'selected' : '' }}>Part-time</option>
                <option value="internship" {{ old('tipe', $job->tipe) == 'internship' ? 'selected' : '' }}>Internship</option>
                <option value="freelance" {{ old('tipe', $job->tipe) == 'freelance' ? 'selected' : '' }}>Freelance</option>
            </select>
        </div>

        {{-- Salary --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Salary</label>
            <input type="number" name="salary" value="{{ old('salary', $job->salary) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Jurusan --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan', $job->jurusan) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Status</label>
            <select name="is_published" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
                <option value="draft" {{ old('is_published', $job->is_published) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('is_published', $job->is_published) == 'published' ? 'selected' : '' }}>Published</option>
                <option value="closed" {{ old('is_published', $job->is_published) == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">{{ old('deskripsi', $job->deskripsi) }}</textarea>
        </div>

        {{-- Requirement --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Requirement</label>
            <textarea name="requirement" rows="3" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">{{ old('requirement', $job->requirement) }}</textarea>
        </div>

        {{-- Foto --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Foto</label>
            @if($job->foto_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$job->foto_path) }}" alt="Foto Lama" class="h-20 rounded">
                </div>
            @endif
            <input type="file" name="foto_path" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end">
            <a href="{{ route('admin.jobs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 mr-2">Batal</a>
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Update</button>
        </div>
    </form>
</div>
@endsection
