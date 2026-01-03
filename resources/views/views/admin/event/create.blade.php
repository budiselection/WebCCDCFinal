<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Event</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

  <!-- Container -->
  <div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold text-teal-700 mb-6">Tambah Event Baru</h1>

    <!-- Form -->
    <form action="#" method="POST" class="space-y-5">
      @csrf

      <!-- Judul -->
      <div>
        <label class="block font-medium mb-2">Judul Event</label>
        <input type="text" name="title" 
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block font-medium mb-2">Deskripsi</label>
        <textarea name="description" rows="4"
                  class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600"></textarea>
      </div>

      <!-- Tanggal -->
      <div>
        <label class="block font-medium mb-2">Tanggal Event</label>
        <input type="date" name="date"
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Lokasi -->
      <div>
        <label class="block font-medium mb-2">Lokasi</label>
        <input type="text" name="location" 
               class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
      </div>

      <!-- Kategori -->
      <div>
        <label class="block font-medium mb-2">Kategori</label>
        <select name="category"
                class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-600">
          <option>Seminar</option>
          <option>Workshop</option>
          <option>Job Fair</option>
        </select>
      </div>

      <!-- Tombol -->
      <div class="flex justify-end space-x-3">
        <a href="{{ route('admin.event.index') }}" 
           class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</a>
        <button type="submit" 
                class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan</button>
      </div>
    </form>
  </div>

</body>
</html>
