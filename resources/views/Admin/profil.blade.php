<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-teal-600 to-teal-800 text-white shadow px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <h1 class="text-2xl font-bold">Profil Admin</h1>
      <a href="{{ route('admin.dashboard') }}" class="hover:text-yellow-400 font-semibold">Dashboard</a>
    </div>
  </nav>

  <div class="max-w-4xl mx-auto p-6 mt-8 bg-white shadow-md rounded-xl">

    <!-- Info Profil -->
    <div class="flex items-center space-x-6 border-b pb-6 mb-6">
      <div class="w-24 h-24 rounded-full bg-teal-600 flex items-center justify-center text-white text-3xl font-bold">
        A
      </div>
      <div>
        <h2 class="text-xl font-bold">Admin CCDC</h2>
        <p class="text-gray-600">admin@email.com</p>
        <span class="text-sm text-white bg-teal-500 px-2 py-1 rounded">Role: Super Admin</span>
      </div>
    </div>

    <!-- Update Profil -->
    <form class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" value="Admin CCDC" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" value="admin@email.com" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500"/>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Foto Profil</label>
        <input type="file" class="w-full border rounded-lg px-4 py-2"/>
      </div>
      <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
        Simpan Perubahan
      </button>
    </form>

    <!-- Ganti Password -->
    <div class="mt-10 border-t pt-6">
      <h3 class="text-lg font-semibold mb-4">Ganti Password</h3>
      <form class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Password Lama</label>
          <input type="password" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500"/>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Password Baru</label>
          <input type="password" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500"/>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
          <input type="password" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500"/>
        </div>
        <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
          Update Password
        </button>
      </form>
    </div>

  </div>

  <!-- Footer -->
  <footer class="bg-gradient-to-l from-teal-600 to-teal-800 text-white py-4 text-center mt-12">
    <p>© 2025 CCDC Admin Panel</p>
  </footer>

</body>
</html>
