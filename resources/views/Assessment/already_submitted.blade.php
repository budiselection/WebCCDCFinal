@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Penilaian Sudah Dikirim</h1>
            <p class="text-gray-600 mb-6">
                Anda sudah mengisi form penilaian untuk assessment ini.
            </p>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold text-yellow-800 mb-2">Detail Penilaian</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Penilai:</span>
                        <p class="font-medium">{{ $assessmentAssessor->assessor->nama }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Mahasiswa:</span>
                        <p class="font-medium">{{ $assessmentAssessor->assessment->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Waktu Submit:</span>
                        <p class="font-medium">{{ $assessmentAssessor->responded_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Status:</span>
                        <p class="font-medium text-green-600">Terkirim</p>
                    </div>
                </div>
            </div>

            <p class="text-gray-500 text-sm mb-6">
                Setiap penilai hanya dapat mengisi form penilaian satu kali untuk setiap assessment.
            </p>

            <div class="space-x-4">
                <a href="{{ url('/') }}" class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                    Kembali ke Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection