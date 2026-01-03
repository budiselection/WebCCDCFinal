{{-- resources/views/User/Assessment/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Assessment Saya</h1>
        <p class="text-gray-600">Riwayat assessment yang telah Anda buat</p>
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

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Magang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penilai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($assessments as $assessment)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #{{ $assessment->assessment_id }}
                        @if($assessment->isRetry())
                            <span class="ml-2 text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Retry</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assessment->status_magang == 'magang' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($assessment->status == 'draft')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Draft</span>
                        @elseif($assessment->status == 'in_review')
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">In Review</span>
                        @else
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Completed</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @php
                            $respondedCount = $assessment->assessmentAssessors->where('has_responded', true)->count();
                            $totalAssessors = $assessment->assessmentAssessors->count();
                        @endphp
                        {{ $respondedCount }}/{{ $totalAssessors }} responded
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $assessment->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        {{-- 🎯 LOGIC TOMBOL BERDASARKAN STATUS --}}
                        @if($assessment->status == 'draft')
                            {{-- TOMBOL "ISI ASSESSMENT" untuk yang masih draft --}}
                            <a href="{{ route('user.assessment.fill', $assessment->assessmentAssessors->first()->token ?? '#') }}" 
                               class="text-green-600 hover:text-green-900 font-medium">
                                Isi Assessment
                            </a>
                        @elseif($assessment->status == 'completed' || $assessment->status == 'in_review')
                            {{-- TOMBOL "LIHAT DETAIL" untuk yang sudah completed/in_review --}}
                            <a href="{{ route('user.assessment.show', $assessment) }}" 
                               class="text-blue-600 hover:text-blue-900">
                                Lihat Detail
                            </a>
                        @else
                            {{-- Default fallback --}}
                            <a href="{{ route('user.assessment.show', $assessment) }}" 
                               class="text-gray-600 hover:text-gray-900">
                                Lihat
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $assessments->links() }}
    </div>

    {{-- Create New Assessment Button --}}
    <div class="mt-8">
        <a href="{{ route('user.assessment.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Assessment Baru
        </a>
    </div>
</div>
@endsection