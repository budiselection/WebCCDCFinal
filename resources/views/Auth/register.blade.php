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

    <!-- Card Register -->
    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-lg relative z-10">
        <h2 class="text-2xl font-bold text-center mb-6">Register</h2>

        <form method="POST" action="{{ route('user.register') }}">
            @csrf

            <!-- Nama -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-3 py-2 border rounded-lg">
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Username -->
            <div class="mb-4">
                <label for="username" class="block text-gray-700">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required
                       class="w-full px-3 py-2 border rounded-lg">
                @error('username') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- No HP -->
            <div class="mb-4">
                <label for="no_hp" class="block text-gray-700">No HP</label>
                <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" required
                       class="w-full px-3 py-2 border rounded-lg">
                @error('no_hp') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 border rounded-lg">
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-3 py-2 border rounded-lg">
                @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="block text-gray-700">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full px-3 py-2 border rounded-lg">
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                Register
            </button>
        </form>

        <p class="text-center text-gray-500 mt-4">
            Sudah punya akun?
            <a href="{{ route('user.login') }}" class="text-teal-600 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>
