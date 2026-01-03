@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header dengan Action Buttons --}}
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Hasil Assessment #{{ $assessment->assessment_id }}</h1>
            <p class="text-gray-600">Detail hasil assessment Anda</p>
        </div>
        <div class="flex space-x-3">
            {{-- Export PDF Button --}}
            @if($assessment->status == 'completed')
            <a href="{{ route('user.assessment.export-pdf', $assessment) }}" 
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export PDF
            </a>
            @endif
            <a href="{{ route('user.assessment.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors">
                ← Kembali
            </a>
        </div>
    </div>

    {{-- Assessment Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Status Magang</p>
                    <p class="text-lg font-semibold text-gray-900">
                        {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 {{ $assessment->status == 'completed' ? 'bg-green-100' : ($assessment->status == 'in_review' ? 'bg-blue-100' : 'bg-yellow-100') }} rounded-lg flex items-center justify-center mr-4">
                    @if($assessment->status == 'completed')
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @elseif($assessment->status == 'in_review')
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    @else
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Status Assessment</p>
                    <p class="text-lg font-semibold {{ $assessment->status == 'completed' ? 'text-green-600' : ($assessment->status == 'in_review' ? 'text-blue-600' : 'text-yellow-600') }}">
                        @if($assessment->status == 'draft')
                            Draft
                        @elseif($assessment->status == 'in_review')
                            Dalam Review
                        @else
                            Selesai
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Tanggal Dibuat</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $assessment->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 🎯 BUTTON PENGAJUAN PENGGULANGAN --}}
    @if($assessment->canRequestRetry())
        @php
            $retrySlots = $assessment->getAvailableRetrySlots();
            $availableSlots = array_filter($retrySlots);
            $usedSlots = 2 - count($availableSlots);
        @endphp

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">🎯 Ajukan Pengulangan Assessment</h3>
            
            {{-- Info Retry Slots --}}
            <div class="bg-white rounded-lg p-4 mb-4 border">
                <h4 class="font-medium text-gray-800 mb-2">Kuota Pengulangan Anda:</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="flex items-center">
                        @if($retrySlots['tidak_magang'])
                            <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                            <span class="text-green-700">Tidak Magang: ✅ Tersedia</span>
                        @else
                            <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                            <span class="text-red-700">Tidak Magang: ❌ Terpakai</span>
                        @endif
                    </div>
                    <div class="flex items-center">
                        @if($retrySlots['magang'])
                            <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                            <span class="text-green-700">Magang: ✅ Tersedia</span>
                        @else
                            <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                            <span class="text-red-700">Magang: ❌ Terpakai</span>
                        @endif
                    </div>
                </div>
                <p class="text-xs text-gray-600 mt-2">
                    💡 Anda dapat mengajukan pengulangan maksimal 2 kali: 1x saat tidak magang dan 1x saat magang.
                    Sisa kuota: <strong>{{ count($availableSlots) }}/2</strong>
                </p>
            </div>

            {{-- Form pengajuan --}}
            @if($assessment->canRetryForMagangStatus($assessment->status_magang))
                <form action="{{ route('user.assessment.retry-request', $assessment) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="retry_reason" class="block text-sm font-medium text-gray-700 mb-2">
                            Alasan pengulangan (opsional):
                        </label>
                        <textarea 
                            name="retry_reason" 
                            id="retry_reason" 
                            rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Jelaskan alasan Anda ingin mengulang assessment..."
                        ></textarea>
                    </div>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Ajukan Pengulangan untuk Status {{ $assessment->status_magang == 'magang' ? 'Magang' : 'Tidak Magang' }}
                    </button>
                </form>
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-yellow-800">
                        ❌ Anda sudah menggunakan kuota pengulangan untuk status <strong>{{ $assessment->status_magang == 'magang' ? 'magang' : 'tidak magang' }}</strong>.
                    </p>
                </div>
            @endif
        </div>
    @elseif($assessment->isRetryPending())
        {{-- Status pending --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-yellow-800">Permintaan Pengulangan Dikirim</h3>
                    <p class="text-yellow-700">Permintaan Anda sedang menunggu persetujuan admin.</p>
                    @if($assessment->retry_reason)
                        <p class="text-sm text-yellow-600 mt-1">
                            <strong>Alasan:</strong> {{ $assessment->retry_reason }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @elseif($assessment->isRetryApproved())
        {{-- Status approved --}}
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-green-800">Pengulangan Disetujui!</h3>
                    <p class="text-green-700">Silakan lanjutkan untuk mengisi assessment pengulangan.</p>
                    <a href="{{ route('user.assessment.create') }}" 
                       class="inline-block mt-3 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                        Mulai Assessment Pengulangan
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Detail Hasil Kompetensi --}}
    @if(isset($competencyResults) && count($competencyResults) > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Detail Level Kompetensi</h2>
                <span class="text-sm text-gray-500">Total: {{ count($competencyResults) }} kompetensi</span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($competencyResults as $result)
                    <div class="border border-gray-200 rounded-lg p-5 hover:shadow-lg transition-shadow">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-medium text-gray-900 text-lg">{{ $result['competency'] }}</h3>
                            <span class="px-3 py-1 rounded-full text-sm font-medium 
                                {{ $result['achieved_level'] == 3 ? 'bg-green-100 text-green-800' : 
                                   ($result['achieved_level'] == 2 ? 'bg-blue-100 text-blue-800' : 
                                   ($result['achieved_level'] == 1 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')) }}">
                                Level {{ $result['achieved_level'] }}/3
                            </span>
                        </div>
                        
                        {{-- Progress bar --}}
                        <div class="mb-3">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Dasar</span>
                                <span>Maksimal</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full 
                                    {{ $result['achieved_level'] == 3 ? 'bg-green-600' : 
                                       ($result['achieved_level'] == 2 ? 'bg-blue-600' : 
                                       ($result['achieved_level'] == 1 ? 'bg-yellow-600' : 'bg-red-600')) }}"
                                    style="width: {{ ($result['achieved_level'] / 3) * 100 }}%">
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-sm text-gray-600">
                            @if($result['achieved_level'] == 3)
                                <div class="flex items-center text-green-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Kompetensi sudah mencapai level maksimal
                                </div>
                            @elseif($result['achieved_level'] == 2)
                                <div class="flex items-center text-blue-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    Kompetensi sudah mencapai level menengah
                                </div>
                            @elseif($result['achieved_level'] == 1)
                                <div class="flex items-center text-yellow-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Kompetensi masih di level dasar
                                </div>
                            @else
                                <div class="flex items-center text-red-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Kompetensi belum mencapai level dasar
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center mb-8">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data hasil</h3>
            <p class="text-gray-600">Assessment masih dalam proses atau belum memiliki hasil.</p>
        </div>
    @endif
</div>
@endsection