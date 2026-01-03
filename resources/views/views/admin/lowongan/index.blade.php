@extends('layouts.admin')

@section('title', 'Kelola Lowongan')
@section('page_title', 'Kelola Lowongan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold text-teal-700">Daftar Lowongan</h2>
    <a href="{{ route('admin.lowongan.create') }}" 
       class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
        + Tambah Lowongan
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
  <table class="w-full border border-gray-200 text-sm">
      <thead class="bg-teal-600 text-white">
          <tr>
              <th class="px-4 py-2 text-left">Judul</th>
              <th class="px-4 py-2 text-left">Perusahaan</th>
              <th class="px-4 py-2 text-left">Lokasi</th>
              <th class="px-4 py-2 text-left">Tanggal</th>
              <th class="px-4 py-2 text-center">Aksi</th>
          </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
          <tr>
              <td class="px-4 py-2">Software Engineer</td>
              <td class="px-4 py-2">PT. Teknologi Indo</td>
              <td class="px-4 py-2">Jakarta</td>
              <td class="px-4 py-2">20 Agustus 2025</td>
              <td class="px-4 py-2 text-center">
                  <a href="#" class="text-blue-600 hover:underline">Edit</a> | 
                  <a href="#" class="text-red-600 hover:underline">Hapus</a>
              </td>
          </tr>
      </tbody>
  </table>
</div>
@endsection
