<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Admin - CCDC</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

  <!-- Background -->
  <div class="absolute inset-0">
    <img src="{{ asset('images/tsu.jpg') }}" alt="Background" class="w-full h-full object-cover">
  </div>

  <!-- Overlay -->
  <div class="absolute inset-0 bg-black/10"></div>

  <!-- Card Form -->
  <div class="relative z-10 w-full max-w-lg">
    <div class="bg-white/20 backdrop-blur-md shadow-2xl rounded-2xl p-8">

      <!-- Judul -->
      <h2 class="text-3xl font-extrabold text-center text-white mb-6">Daftar Admin</h2>

      <form method="POST" action="{{ route('admin.register') }}" class="space-y-5">
        @csrf

        <div>
          <label for="name" class="block text-sm font-medium text-white">Nama Lengkap</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="no_pegawai" class="block text-sm font-medium text-white">Nomor Pegawai</label>
          <input id="no_pegawai" name="no_pegawai" type="text" value="{{ old('no_pegawai') }}" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('no_pegawai') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="gender" class="block text-sm font-medium text-white">Jenis Kelamin</label>
          <select id="gender" name="gender" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
          </select>
          @error('gender') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-white">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="no_hp" class="block text-sm font-medium text-white">Nomor HP</label>
          <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('no_hp') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="alamat" class="block text-sm font-medium text-white">Alamat (Opsional)</label>
          <textarea id="alamat" name="alamat" rows="3"
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">{{ old('alamat') }}</textarea>
          @error('alamat') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-white">Password</label>
          <input id="password" name="password" type="password" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-white">Konfirmasi Password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required
            class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
            focus:border-teal-400 focus:ring focus:ring-teal-300">
          @error('password_confirmation') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
          <button type="submit"
            class="w-full bg-gradient-to-r from-teal-500 to-teal-700 text-white 
            font-semibold py-2.5 rounded-lg shadow-md 
            hover:from-teal-600 hover:to-teal-800 transition">
            Daftar
          </button>
        </div>

      </form>

      <div class="mt-6 text-center">
        <p class="text-gray-200 text-sm">Sudah punya akun?</p>
        <a href="{{ route('admin.login') }}" 
          class="inline-block w-full mt-2 bg-gradient-to-r from-gray-400 to-gray-600 text-white 
          font-semibold py-2.5 rounded-lg shadow-md 
          hover:from-gray-500 hover:to-gray-700 transition">
          Login Admin
        </a>
      </div>

    </div>
  </div>

</body>
</html>
