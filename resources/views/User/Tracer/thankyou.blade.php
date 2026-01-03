@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8 text-center">
        <div class="mb-6">
            <svg class="w-16 h-16 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Terima Kasih! 🙏</h2>
        <p class="text-gray-600 mb-6">Data tracer study Anda telah berhasil disimpan.</p>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 text-left">
            <p class="text-sm text-blue-800">
                Informasi yang Anda berikan sangat berharga untuk pengembangan kampus dan peningkatan kualitas pendidikan.
            </p>
        </div>

        <div class="space-y-3">
            <a href="{{ url('/') }}" class="block w-full bg-teal-600 hover:bg-teal-700 text-white py-3 px-4 rounded-lg font-medium transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection