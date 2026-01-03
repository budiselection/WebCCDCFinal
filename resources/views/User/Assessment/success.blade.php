@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Assessment Berhasil Dibuat!</h1>
            <p class="text-gray-600 mb-6">
                Assessment Anda telah berhasil dibuat dan menunggu penugasan penilai oleh admin.
            </p>
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold text-blue-800 mb-2">Detail Assessment</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-600">ID Assessment:</span>
                        <p class="font-medium">{{ $assessment->assessment_id }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Status Magang:</span>
                        <p class="font-medium">
                            {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-600">Tanggal Dibuat:</span>
                        <p class="font-medium">{{ $assessment->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-600">Status:</span>
                        <p class="font-medium">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                                Menunggu Penilai
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="mb-6">
                <h3 class="font-semibold text-gray-700 mb-3">Proses Selanjutnya:</h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs mr-3">1</div>
                        <span>Admin akan menugaskan penilai untuk assessment Anda</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-gray-300 rounded-full flex items-center justify-center text-white text-xs mr-3">2</div>
                        <span>Penilai akan mengisi form penilaian</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-gray-300 rounded-full flex items-center justify-center text-white text-xs mr-3">3</div>
                        <span>Hasil assessment akan tersedia untuk dilihat</span>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center space-x-4">
                <a href="{{ route('user.assessment.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Lihat Semua Assessment
                </a>
                <a href="{{ route('home') }}" class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection