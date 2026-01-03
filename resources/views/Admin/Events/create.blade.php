@extends('layouts.app-sidebar')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">

  <h1 class="text-2xl font-bold text-teal-700 mb-6">Tambah Event Baru</h1>

  <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf

    <!-- Judul -->
    <div>
      <label class="block font-medium mb-2">Judul Event</label>
      <input type="text" name="judul"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required />
    </div>

    <!-- Deskripsi -->
    <div>
      <label class="block font-medium mb-2">Deskripsi</label>
      <textarea name="deskripsi" rows="4"
                class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required></textarea>
    </div>

    <!-- Tanggal Mulai -->
    <div>
      <label class="block font-medium mb-2">Tanggal Mulai</label>
      <input type="date" name="tgl_mulai"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required />
    </div>

    <!-- Tanggal Selesai -->
    <div>
      <label class="block font-medium mb-2">Tanggal Selesai</label>
      <input type="date" name="tgl_selesai"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required />
    </div>

    <!-- Lokasi -->
    <div>
      <label class="block font-medium mb-2">Lokasi</label>
      <input type="text" name="lokasi"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required />
    </div>

<!-- Upload Foto -->
<div>
  <label class="block font-medium mb-2">Poster / Foto Event</label>
  <input type="file" name="foto" accept="image/*"
         class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" />
</div>
    <!-- Kuota -->
    <div>
      <label class="block font-medium mb-2">Kuota Peserta</label>
      <input type="number" name="kuota"
             class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600" required />
    </div>

    <!-- Online / Offline -->
    <div>
      <label class="block font-medium mb-2">Acara Online?</label>
      <select name="is_online"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
        <option value="1">Online</option>
        <option value="0">Offline</option>
      </select>
    </div>

    <!-- Publish -->
    <div>
      <label class="block font-medium mb-2">Publikasikan?</label>
      <select name="is_published"
              class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
        <option value="1">Published</option>
        <option value="0">Draft</option>
      </select>
    </div>

    <!-- Tombol -->
    <div class="flex justify-end space-x-3">
      <a href="{{ route('admin.events.index') }}"
         class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</a>

      <button type="submit"
        class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan</button>
    </div>
  </form>

</div>

@endsection
