@component('mail::message')
# Halo, {{ $user->name }}

Terima kasih sudah mendaftar di **CCDC** 🎉  
Untuk menyelesaikan proses pendaftaran, silakan masukkan kode OTP berikut:

@component('mail::panel')
## {{ $otp }}
@endcomponent

Kode OTP ini berlaku selama **5 menit**.  
Jika Anda tidak meminta kode ini, abaikan email ini.

Terima kasih,  
Tim **CCDC TSU**
@endcomponent
