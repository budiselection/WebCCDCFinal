
<!DOCTYPE html>
<html lang="id" 
      x-data="{ 
        tab: 'general',
        themeColor: localStorage.getItem('themeColor') || 'teal',
        colors: {
  teal: { from: 'from-teal-600', to: 'to-teal-800', btn: 'bg-teal-600 hover:bg-teal-700', text: 'text-teal-800', border: 'border-teal-100/60' },
  tealblue: { from: 'from-cyan-300', to: 'to-blue-400', btn: 'bg-cyan-300 hover:bg-cyan-400', text: 'text-blue-700', border: 'border-blue-100/60' },
  tealungu: { from: 'from-teal-300', to: 'to-violet-400', btn: 'bg-teal-300 hover:bg-violet-400', text: 'text-violet-700', border: 'border-violet-100/60' },
}

      }" 
      x-init="$watch('themeColor', val => localStorage.setItem('themeColor', val))"
      x-bind:class="colors[themeColor]">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-gray-100 font-sans text-gray-800">

  <!-- Navbar -->
  <nav class="text-white shadow px-6 py-4" 
       x-bind:class="`bg-gradient-to-r ${colors[themeColor].from} ${colors[themeColor].to}`">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <h1 class="text-2xl font-bold">Pengaturan Admin</h1>
      <a href="{{ route('admin.dashboard') }}" class="hover:text-yellow-400 font-semibold">Dashboard</a>
    </div>
  </nav>

  <div class="max-w-5xl mx-auto p-6 mt-8 bg-white shadow-md rounded-xl">

    <!-- Tab Navigation -->
    <div class="flex space-x-4 border-b mb-6">
      <button class="px-4 py-2" 
              :class="tab === 'general' ? `border-b-2 ${colors[themeColor].from.replace('from-','border-') } font-semibold` : ''" 
              @click="tab = 'general'">General</button>
      <button class="px-4 py-2" 
              :class="tab === 'tampilan' ? `border-b-2 ${colors[themeColor].from.replace('from-','border-') } font-semibold` : ''" 
              @click="tab = 'tampilan'">Tampilan</button>
      <button class="px-4 py-2" 
              :class="tab === 'notifikasi' ? `border-b-2 ${colors[themeColor].from.replace('from-','border-') } font-semibold` : ''" 
              @click="tab = 'notifikasi'">Notifikasi</button>
      <button class="px-4 py-2" 
              :class="tab === 'preferensi' ? `border-b-2 ${colors[themeColor].from.replace('from-','border-') } font-semibold` : ''" 
              @click="tab = 'preferensi'">Preferensi</button>
    </div>

    <!-- Tab Content -->
    <div>
      <!-- General -->
      <div x-show="tab === 'general'" class="space-y-4">
        <h2 class="text-lg font-bold">General</h2>
        <div>
          <label class="block text-sm font-medium">Nama Aplikasi</label>
          <input type="text" value="Career Center CCDC" class="w-full border rounded-lg px-4 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium">Email</label>
          <input type="email" value="info@ccdc.ac.id" class="w-full border rounded-lg px-4 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium">Telepon</label>
          <input type="text" value="+62 812-3456-7890" class="w-full border rounded-lg px-4 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium">Alamat</label>
          <textarea class="w-full border rounded-lg px-4 py-2">Jl. Pendidikan No. 123, Jakarta</textarea>
        </div>
      </div>

      <!-- Tampilan -->
      <div x-show="tab === 'tampilan'" class="space-y-4">
        <h2 class="text-lg font-bold">Tampilan</h2>
        <div>
          <label class="block text-sm font-medium">Tema</label>
          <select class="w-full border rounded-lg px-4 py-2">
            <option>🌞 Light</option>
            <option>🌙 Dark</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium">Warna Utama</label>
          <select class="w-full border rounded-lg px-4 py-2" x-model="themeColor">
            <option value="teal">Teal</option>
            <option value="tealblue">Teal Blue Muda</option>
            <option value="tealungu">Teal Ungu Muda</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium">Logo Aplikasi</label>
          <input type="file" class="w-full border rounded-lg px-4 py-2">
        </div>
      </div>

      <!-- Notifikasi -->
      <div x-show="tab === 'notifikasi'" class="space-y-4">
        <h2 class="text-lg font-bold">Notifikasi</h2>
        <div class="flex items-center">
          <input type="checkbox" id="notif1" class="mr-2" checked>
          <label for="notif1">Kirim notifikasi via Email</label>
        </div>
        <div class="flex items-center">
          <input type="checkbox" id="notif2" class="mr-2" checked>
          <label for="notif2">Notifikasi event baru</label>
        </div>
        <div class="flex items-center">
          <input type="checkbox" id="notif3" class="mr-2">
          <label for="notif3">Notifikasi lowongan baru</label>
        </div>
        <div class="flex items-center">
          <input type="checkbox" id="notif4" class="mr-2">
          <label for="notif4">Notifikasi user baru</label>
        </div>
      </div>

      <!-- Preferensi -->
      <div x-show="tab === 'preferensi'" class="space-y-4">
        <h2 class="text-lg font-bold">Preferensi</h2>
        <div>
          <label class="block text-sm font-medium">Bahasa</label>
          <select class="w-full border rounded-lg px-4 py-2">
            <option>Indonesia</option>
            <option>English</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium">Format Tanggal</label>
          <select class="w-full border rounded-lg px-4 py-2">
            <option>DD/MM/YYYY</option>
            <option>MM/DD/YYYY</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium">Zona Waktu</label>
          <select class="w-full border rounded-lg px-4 py-2">
            <option>WIB (UTC+7)</option>
            <option>WITA (UTC+8)</option>
            <option>WIT (UTC+9)</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Save Button -->
    <div class="mt-6">
      <button type="button"
              class="text-white px-4 py-2 rounded-lg transition"
              x-bind:class="colors[themeColor].btn"
              @click="localStorage.setItem('themeColor', themeColor)">
        Simpan Pengaturan
      </button>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-white py-4 text-center mt-12"
          x-bind:class="`bg-gradient-to-l ${colors[themeColor].from} ${colors[themeColor].to}`">
    <p>© 2025 CCDC Admin Panel</p>
  </footer>

</body>
</html>
