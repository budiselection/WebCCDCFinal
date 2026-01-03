<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - CCDC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/tsu.jpg') }}" alt="Background"
             class="w-full h-full object-cover">
    </div>

   <!-- Overlay tipis -->
<div class="absolute inset-0 bg-black/10"></div>

    <!-- Card Login Transparan -->
    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white/20 backdrop-blur-md shadow-2xl rounded-2xl p-8">
            
            <!-- Judul -->
            <h2 class="text-3xl font-extrabold text-center text-white mb-2">
                Selamat Datang 👋
            </h2>

            <form method="POST" action="{{ route('user.login') }}" class="space-y-5">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-white">Email/Username</label> 
                    <input id="email"  name="login" required autofocus
                    class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
                      focus:border-teal-400 focus:ring focus:ring-teal-300"
                      value="{{ old('login') }}">
                      @error('login') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white">Password</label>
                    <input id="password" type="password" name="password" required
                           class="mt-1 w-full px-3 border rounded-lg border-gray-400/50 bg-white/80 shadow-sm 
                      focus:border-teal-400 focus:ring focus:ring-teal-300">
                       @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-teal-500 to-teal-700 text-white 
                                   font-semibold py-2.5 rounded-lg shadow-md 
                                   hover:from-teal-600 hover:to-teal-800 transition">
                        Login
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-200 text-sm">Belum punya akun?</p>
                <a href="{{ route('user.register') }}" 
                   class="inline-block w-full mt-2 bg-gradient-to-r from-gray-400 to-gray-600 text-white 
                          font-semibold py-2.5 rounded-lg shadow-md 
                          hover:from-gray-500 hover:to-gray-700 transition">
                    Register User
                </a>
            </div>

        </div>
    </div>

</body>
</html>
