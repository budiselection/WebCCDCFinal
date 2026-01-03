@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Terima Kasih!</h1>
            <p class="text-gray-600 mb-6">
                Penilaian Anda untuk <strong>{{ $assessmentAssessor->assessment->user->name }}</strong> telah berhasil disimpan.
            </p>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold text-green-800 mb-2">Detail Penilaian</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">Penilai:</span>
                        <p class="font-medium">{{ $assessmentAssessor->assessor->nama }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Role:</span>
                        <p class="font-medium">{{ $assessmentAssessor->assessor->role }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Mahasiswa:</span>
                        <p class="font-medium">{{ $assessmentAssessor->assessment->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Waktu Submit:</span>
                        <p class="font-medium">{{ now()->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="text-sm text-gray-500 mb-6">
                <p>Data penilaian Anda telah tercatat dalam sistem dan akan diproses lebih lanjut.</p>
            </div>

            <div class="space-y-3">
                <p class="text-gray-500 text-sm">Link ini sudah tidak dapat digunakan kembali.</p>
            </div>
        </div>
    </div>
</div>
@endsection