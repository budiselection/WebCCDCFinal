@extends('layouts.app-sidebar')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Hasil Assessment #{{ $assessment->assessment_id }}</h1>
                <p class="text-gray-600">Detail hasil penilaian untuk {{ $assessment->user->name }}</p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('admin.assessments.export-pdf', $assessment) }}" 
                   class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('admin.assessments.show', $assessment) }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="text-green-800">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Pertanyaan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $statistics['total_questions'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Disetujui</p>
                    <p class="text-2xl font-bold text-green-600">{{ $statistics['approved_questions'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $statistics['rejected_questions'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Persetujuan</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $statistics['approval_rate'] }}%</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Competency Level Results --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Level Kompetensi yang Dicapai</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kompetensi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level Dicapai</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($competencyResults as $result)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $result['competency'] }}</td>
                                <td class="px-6 py-4">
                                    @if($result['achieved_level'] == 0)
                                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">Level 0</span>
                                    @elseif($result['achieved_level'] == 1)
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">Level 1</span>
                                    @elseif($result['achieved_level'] == 2)
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">Level 2</span>
                                    @else
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">Level 3</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if($result['achieved_level'] == 0)
                                        Tidak mencapai level 1
                                    @else
                                        Mencapai level {{ $result['achieved_level'] }}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Detailed Questions Results --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Detail Hasil Pertanyaan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosen</th>
                                @if($assessment->isMagang())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mentor</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diri Sendiri</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hasil</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($results as $index => $result)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs">
                                    <div class="max-h-20 overflow-y-auto">
                                        {{ $result['question']->teks }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($result['dosen'])
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $result['dosen']->answer ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $result['dosen']->answer ? 'Setuju' : 'Tidak' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                @if($assessment->isMagang())
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($result['mentor'])
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $result['mentor']->answer ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $result['mentor']->answer ? 'Setuju' : 'Tidak' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($result['diri_sendiri'])
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $result['diri_sendiri']->answer ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $result['diri_sendiri']->answer ? 'Setuju' : 'Tidak' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $result['result'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $result['result'] ? 'Setuju' : 'Tidak' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-6">
            {{-- Assessment Info --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Assessment</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-medium text-gray-500">Mahasiswa:</span>
                        <p class="text-gray-900">{{ $assessment->user->name }}</p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-500">Status Magang:</span>
                        <p class="text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assessment->status_magang == 'magang' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-500">Status:</span>
                        <p class="text-gray-900">
                            @if($assessment->status == 'completed')
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Selesai</span>
                            @else
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Dalam Review</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-500">Tanggal Dibuat:</span>
                        <p class="text-gray-900">{{ $assessment->created_at->format('d M Y H:i') }}</p>
                    </div>
                    @if($assessment->completed_at)
                    <div>
                        <span class="font-medium text-gray-500">Tanggal Selesai:</span>
                        <p class="text-gray-900">{{ $assessment->completed_at->format('d M Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Assessors Progress --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Progress Penilai</h2>
                <div class="space-y-4">
                    @foreach($assessment->assessmentAssessors as $aa)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $aa->assessor->nama }}</p>
                            <p class="text-sm text-gray-500">{{ $aa->assessor->role }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full {{ $aa->has_responded ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $aa->has_responded ? 'Selesai' : 'Menunggu' }}
                        </span>
                    </div>
                    @endforeach
                    
                    <div class="pt-4 border-t border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Response Rate:</span>
                            <span class="font-medium text-gray-900">{{ $statistics['response_rate'] }}%</span>
                        </div>
                    </div>
                </div>

                @if($assessment->status !== 'completed' && $statistics['responded_assessors'] == $statistics['total_assessors'])
                <form action="{{ route('admin.assessments.complete', $assessment) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition-colors">
                        Tandai sebagai Selesai
                    </button>
                </form>
                @endif
            </div>

            {{-- Competency Summary --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Kompetensi</h2>
                <div class="space-y-2 text-sm">
                    @php
                        $levelCounts = [
                            0 => 0, 1 => 0, 2 => 0, 3 => 0
                        ];
                        foreach($competencyResults as $result) {
                            $levelCounts[$result['achieved_level']]++;
                        }
                    @endphp
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Level 3 (Tinggi):</span>
                        <span class="font-medium text-green-600">{{ $levelCounts[3] }}/10</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Level 2 (Menengah):</span>
                        <span class="font-medium text-blue-600">{{ $levelCounts[2] }}/10</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Level 1 (Dasar):</span>
                        <span class="font-medium text-yellow-600">{{ $levelCounts[1] }}/10</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Level 0 (Belum):</span>
                        <span class="font-medium text-red-600">{{ $levelCounts[0] }}/10</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection