<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CCDC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/tsu.jpg') }}" alt="Background"
             class="w-full h-full object-cover">
    </div>

    <!-- Overlay tipis -->
    <div class="absolute inset-0 bg-black/10"></div>

    <!-- Card Register -->
    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white/20 backdrop-blur-md shadow-2xl rounded-2xl p-8">

            <!-- Judul -->
            <h2 class="text-3xl font-extrabold text-center text-white mb-2">
                Register ✍️
            </h2>
            <p class="text-center text-gray-200 mb-6">
                Buat akun baru untuk Mahasiswa / Alumni / Umum
            </p>

            <!-- Form Register -->
            <form method="POST" action="{{ route('user.register.store') }}" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-sm font-medium text-white">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-teal-400 focus:ring focus:ring-teal-300">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-teal-400 focus:ring focus:ring-teal-300">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-white">Password</label>
                    <input id="password" type="password" name="password" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-teal-400 focus:ring focus:ring-teal-300">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-white">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-teal-400 focus:ring focus:ring-teal-300">
                </div>

                <!-- Tombol Register -->
                <div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-teal-500 to-teal-700 text-white
                               font-semibold py-2.5 rounded-lg shadow-md
                               hover:from-teal-600 hover:to-teal-800 transition">
                        Register
                    </button>
                </div>

                <!-- Link balik ke Login -->
                <p class="text-center text-gray-200 text-sm mt-4">
                    Sudah punya akun?
                    <a href="{{ route('userlogin') }}" class="text-yellow-400 hover:underline font-semibold">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
