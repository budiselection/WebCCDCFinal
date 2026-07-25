@extends('layouts.app')

@section('title', 'Tracer Study - CCDC TSU')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-teal-700 to-teal-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-6 text-center">
        {{-- Tampilkan pesan error jika ada --}}
        @if(session('error'))
        <div class="max-w-2xl mx-auto mb-8">
            <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg text-left">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <h1 class="text-4xl md:text-5xl font-bold mb-4">TRACER STUDY</h1>
        <p class="text-xl md:text-2xl mb-8">Lacak Jejak Karir Alumni Tiga Serangkai University</p>
        
        {{-- Tampilkan info periode jika ada --}}
        @if(isset($setting) && $setting->open_at && $setting->close_at)
        <div class="text-sm text-teal-100 mb-4">
            Periode: {{ \Carbon\Carbon::parse($setting->open_at)->format('d M Y H:i') }} - 
            {{ \Carbon\Carbon::parse($setting->close_at)->format('d M Y H:i') }}
        </div>
        @endif
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.section', ['section' => 'A']) }}" 
               class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-8 py-3 rounded-lg transition duration-300">
                Isi Tracer Sekarang
            </a>
            <a href="#panduan" class="border-2 border-white hover:bg-white hover:text-teal-900 font-semibold px-8 py-3 rounded-lg transition duration-300">
                Lihat Panduan
            </a>
        </div>
    </div>
</div>

<!-- Apa Itu Tracer Study -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-teal-800 mb-4">Apa Itu Tracer Study?</h2>
            <div class="w-24 h-1 bg-teal-600 mx-auto"></div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div>
                <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                    <strong>Tracer Study</strong> adalah studi penelusuran alumni yang dilakukan untuk 
                    mengetahui outcome pendidikan dalam bentuk transisi dari dunia pendidikan 
                    tinggi ke dunia kerja.
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="bg-teal-100 text-teal-700 rounded-full p-2 mt-1">
                            <i class="fas fa-target text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-teal-800">Tujuan Tracer Study</h4>
                            <p class="text-gray-600 text-sm">Mengevaluasi proses pendidikan dan meningkatkan kualitas lulusan</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="bg-teal-100 text-teal-700 rounded-full p-2 mt-1">
                            <i class="fas fa-chart-line text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-teal-800">Manfaat Bagi Almamater</h4>
                            <p class="text-gray-600 text-sm">Data untuk akreditasi, pengembangan kurikulum, dan peningkatan pelayanan</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="bg-teal-100 text-teal-700 rounded-full p-2 mt-1">
                            <i class="fas fa-users text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-teal-800">Manfaat Bagi Alumni</h4>
                            <p class="text-gray-600 text-sm">Jaringan alumni yang kuat dan kontribusi bagi pengembangan kampus</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-teal-50 rounded-2xl p-8">
                <h3 class="text-xl font-bold text-teal-800 mb-4">Data yang Dikumpulkan</h3>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Status pekerjaan saat ini</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Nama perusahaan & posisi</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Gaji pertama</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Relevansi pendidikan dengan pekerjaan</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Waktu tunggu mendapatkan pekerjaan</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-check text-teal-600"></i>
                        <span class="text-gray-700">Kepuasan terhadap pendidikan di TSU</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Cara Mengisi Tracer Study -->
<section id="panduan" class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-teal-800 mb-4">Cara Mengisi Tracer Study</h2>
            <p class="text-gray-600">Ikuti langkah-langkah mudah berikut untuk mengisi kuesioner tracer study</p>
            <div class="w-24 h-1 bg-teal-600 mx-auto mt-4"></div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Step 1 -->
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    1
                </div>
                <h3 class="font-semibold text-teal-800 mb-3">Akses Portal</h3>
                <p class="text-gray-600 text-sm">
                    Buka website CCDC TSU dan klik menu "Tracer Study" 
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    2
                </div>
                <h3 class="font-semibold text-teal-800 mb-3">Login/Registrasi</h3>
                <p class="text-gray-600 text-sm">
                    Login menggunakan NIM dan password. Jika belum registrasi, lakukan pendaftaran terlebih dahulu
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    3
                </div>
                <h3 class="font-semibold text-teal-800 mb-3">Isi Kuesioner</h3>
                <p class="text-gray-600 text-sm">
                    Jawab semua pertanyaan dengan jujur dan lengkap. Data Anda sangat berharga bagi kami
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    4
                </div>
                <h3 class="font-semibold text-teal-800 mb-3">Submit Data</h3>
                <p class="text-gray-600 text-sm">
                    Setelah selesai, klik submit. Anda akan mendapatkan konfirmasi dan dapat melihat statistik alumni
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-teal-800 mb-4">Pertanyaan Umum</h2>
            <div class="w-24 h-1 bg-teal-600 mx-auto"></div>
        </div>

        <div class="space-y-6">
            <!-- FAQ 1 -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-semibold text-teal-800 text-lg mb-2">Siapa yang harus mengisi tracer study?</h3>
                <p class="text-gray-600">
                    Semua alumni Tiga Serangkai University yang telah wisuda wajib mengisi tracer study. Data ini penting untuk akreditasi dan pengembangan kampus.
                </p>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-semibold text-teal-800 text-lg mb-2">Berapa lama waktu yang dibutuhkan?</h3>
                <p class="text-gray-600">
                    Pengisian kuesioner membutuhkan waktu sekitar 10-15 menit, tergantung kelengkapan data yang Anda miliki.
                </p>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-semibold text-teal-800 text-lg mb-2">Apakah data saya akan dijaga kerahasiaannya?</h3>
                <p class="text-gray-600">
                    Ya, semua data yang Anda berikan akan dijaga kerahasiaannya dan hanya digunakan untuk kepentingan akademik dan pengembangan kampus.
                </p>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-semibold text-teal-800 text-lg mb-2">Kapan saya harus mengisi tracer study?</h3>
                <p class="text-gray-600">
                    Anda dapat mengisi kapan saja, namun disarankan mengisi dalam 6 bulan setelah wisuda untuk data yang lebih akurat.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->

    

<section id="isi-tracer" class="py-16 bg-gradient-to-r from-teal-700 to-teal-900 text-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Mengisi Tracer Study?</h2>
        <p class="text-xl mb-8 opacity-90">
            Kontribusi Anda sangat berarti bagi pengembangan almamater tercinta
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.section',['section' => 'section']) }}" class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold px-8 py-4 rounded-lg text-lg transition duration-300">
                Isi Tracer Study Sekarang
            </a>
            <a href="{{ route('user.login') }}" class="border-2 border-white hover:bg-white hover:text-teal-900 font-semibold px-8 py-4 rounded-lg text-lg transition duration-300">
                Login Alumni
            </a>
        </div>
        <p class="mt-4 text-sm opacity-80">
            Butuh bantuan? Hubungi kami di <strong>tracer@tsu.ac.id</strong> atau <strong>+62 271 716500</strong>
        </p>
    </div>
</section>
@endsection