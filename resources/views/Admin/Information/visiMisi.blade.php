@extends('layouts.app')

@section('title', 'Visi & Misi - CCDC')

@section('content')
<div class="container mx-auto px-6 py-10">
    {{-- Header --}}
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-2">Visi & Misi</h1>
        <div class="w-24 h-1 bg-teal-500 mx-auto"></div>
        <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
            Komitmen CCDC dalam mengembangkan inovasi dan sumber daya manusia di bidang teknologi
        </p>
    </div>

    <div class="max-w-5xl mx-auto">
       {{-- Visi Section --}}
@if($visi && $visi->is_active)
<div class="mb-16 bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
    <div class="flex flex-col md:flex-row">
        @if($visi->image_path)
        <div class="md:w-2/5">
            <img src="{{ asset('storage/' . $visi->image_path) }}" 
                 alt="Visi CCDC" 
                 class="w-full h-full object-cover">
        </div>
        @endif
        <div class="p-8 {{ $visi->image_path ? 'md:w-3/5' : 'w-full' }}">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $visi->title ?? 'Visi' }}</h2>
            </div>
            <div class="prose max-w-none text-gray-600 text-lg leading-relaxed">
                {!! $visi->teks !!}
            </div>
        </div>
    </div>
</div>
@endif

{{-- Misi Section --}}
@if($misi && $misi->is_active)
<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
    <div class="flex flex-col md:flex-row-reverse">
        @if($misi->image_path)
        <div class="md:w-2/5">
            <img src="{{ asset('storage/' . $misi->image_path) }}" 
                 alt="Misi CCDC" 
                 class="w-full h-full object-cover">
        </div>
        @endif
        <div class="p-8 {{ $misi->image_path ? 'md:w-3/5' : 'w-full' }}">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-teal-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $misi->title ?? 'Misi' }}</h2>
            </div>
            <div class="prose max-w-none text-gray-600">
                {!! $misi->teks !!}
            </div>
        </div>
    </div>
</div>
@endif

        {{-- Jika tidak ada data --}}
        @if((!$visi || !$visi->is_active) && (!$misi || !$misi->is_active))
        <div class="text-center py-16 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
            <div class="text-6xl mb-4">🎯</div>
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">Visi & Misi Belum Tersedia</h3>
            <p class="text-gray-500">Saat ini belum ada informasi visi dan misi yang ditampilkan.</p>
        </div>
        @endif
    </div>
</div>
@endsection