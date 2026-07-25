@extends('layouts.app-sidebar')

@section('title', 'Detail Jawaban Alumni')
@section('page_title', 'Detail Jawaban Tracer Study')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.tracer.alumni') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Data Alumni
        </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">Detail Jawaban: {{ $user->name }}</span>
    </div>

    <!-- Profile Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start gap-4">
            <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-teal-700 font-bold text-xl">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2">
                    <p class="text-sm text-gray-600">
                        <span class="font-medium w-24 inline-block">NIM:</span> {{ $user->nim ?? '-' }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium w-24 inline-block">Email:</span> {{ $user->email }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium w-24 inline-block">Jurusan:</span> {{ $user->jurusan ?? '-' }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-medium w-24 inline-block">Angkatan:</span> {{ $user->angkatan ?? '-' }}
                    </p>
                </div>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                    {{ $answersBySection->count() }} Section Terisi
                </span>
            </div>
        </div>
    </div>

    <!-- Jawaban per Section -->
    @forelse($answersBySection as $section => $answers)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-4">
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <span class="w-6 h-6 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 text-sm font-bold mr-2">
                    {{ $section }}
                </span>
                Section {{ $section }}
            </h3>
            <span class="text-xs text-gray-500">{{ $answers->count() }} jawaban</span>
        </div>
        <div class="p-6">
            <table class="min-w-full">
                <tbody class="divide-y divide-gray-200">
                    @foreach($answers as $answer)
                    <tr>
                        <td class="py-3 pr-4 w-1/3 align-top">
                            <p class="text-sm font-medium text-gray-700">{{ $answer->question->code }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $answer->question->question }}</p>
                            @if($answer->question->is_required)
                                <span class="text-xs text-red-500">*wajib</span>
                            @endif
                        </td>
                        <td class="py-3 align-top">
                            <div class="text-sm text-gray-800 bg-gray-50 p-2 rounded">
                                {{ $answer->answer_text ?? '-' }}
                            </div>
                            @if($answer->created_at)
                            <p class="text-xs text-gray-400 mt-1">
                                Diisi: {{ $answer->created_at->format('d/m/Y H:i') }}
                            </p>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-gray-500 text-lg">Belum ada jawaban dari alumni ini</p>
    </div>
    @endforelse

    <!-- Tombol Kembali -->
    <div class="mt-6">
        <a href="{{ route('admin.tracer.alumni') }}" 
           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Alumni
        </a>
    </div>
</div>
@endsection