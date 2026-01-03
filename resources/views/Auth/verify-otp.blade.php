<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="w-full max-w-sm p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-xl font-bold text-center mb-4">Verifikasi OTP</h2>

        @if(session('error'))
            <p class="text-red-500 text-sm mb-2">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('user.auth.verify-otp') }}" id="otpForm">
            @csrf
            <div class="flex justify-between mb-6">
                @for ($i = 1; $i <= 6; $i++)
                    <input type="text" 
                        maxlength="1" 
                        pattern="[0-9]*" 
                        inputmode="numeric"
                        class="otp-input w-10 h-12 text-center border rounded-md text-lg focus:ring-2 focus:ring-teal-500"
                        required>
                @endfor
                <input type="hidden" name="otp" id="otpValue">
            </div>

            @error('otp')
                <p class="text-red-500 text-sm mt-1 text-center">{{ $message }}</p>
            @enderror

            <button type="submit" 
                class="w-full bg-teal-500 text-white py-2 rounded hover:bg-teal-600 transition">
                Verifikasi
            </button>
        </form>

        <div class="mt-4 text-center">
            <form method="POST" action="{{ route('user.auth.resend-otp') }}">
                @csrf
                <button type="submit" class="text-sm text-teal-600 hover:underline">
                    Kirim Ulang OTP
                </button>
            </form>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        const otpValue = document.getElementById('otpValue');
        const form = document.getElementById('otpForm');

        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if(input.value.length === 1 && index < inputs.length - 1){
                    inputs[index + 1].focus();
                }
                updateOtp();
            });

            input.addEventListener('keydown', (e) => {
                if(e.key === "Backspace" && input.value === "" && index > 0){
                    inputs[index - 1].focus();
                }
            });
        });

        function updateOtp(){
            let otp = "";
            inputs.forEach(input => {
                otp += input.value;
            });
            otpValue.value = otp;
        }

        form.addEventListener('submit', (e) => {
            updateOtp();
            if(otpValue.value.length !== 6){
                e.preventDefault();
                alert("OTP harus 6 digit angka!");
            }
        });
    </script>
</body>
</html>
