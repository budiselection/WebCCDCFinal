@extends('layouts.app')

@section('title', 'About Me')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp
<!-- resources/views/about-me/index.blade.php -->
<div class="max-w-4xl mx-auto px-6 py-8">
    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Article Header -->
        <div class="p-8 border-b border-gray-100">
            <!-- Category & Meta -->
            <div class="flex items-center justify-between mb-4">
                <span class="inline-block bg-teal-100 text-teal-700 text-sm font-semibold px-4 py-1 rounded-full capitalize">
                    About Me
                </span>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @php
                            // Hitung read time langsung di view
                            $wordCount = str_word_count(strip_tags($aboutMe->teks ?? ''));
                            $readTime = max(1, ceil($wordCount / 200));
                        @endphp
                        {{ $readTime }} min read
                    </span>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight mb-4">
                {{ $aboutMe->title ?? 'Tentang Kami' }}
            </h1>

            <!-- Meta Info -->
            <div class="flex items-center gap-6 text-sm text-gray-500">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($aboutMe->created_at ?? now())->format('d F Y') }}
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    @if(isset($aboutMe->admin) && $aboutMe->admin)
                        By {{ $aboutMe->admin->name ?? 'Admin CCDC' }}
                    @else
                        By Admin CCDC
                    @endif
                </span>
            </div>
        </div>

        <!-- Featured Image -->
        @if(isset($aboutMe->image_path) && $aboutMe->image_path)
        <div class="w-full h-80 overflow-hidden rounded-lg border border-gray-200">
  <img src="{{ asset('storage/' . $aboutMe->image_path) }}" 
       alt="{{ $aboutMe->title }}" 
       class="w-full h-full object-contain">
</div>  
        @else
        <div class="w-full h-80 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
            <div class="text-center text-white">
                <span class="text-4xl mb-2 block">👨‍💼</span>
                <p class="text-lg font-semibold">About Me</p>
                <p class="text-sm opacity-80 mt-1">{{ $aboutMe->title ?? 'Tentang Kami' }}</p>
            </div>
        </div>
        @endif

        <!-- Article Content -->
        <div class="p-8">
            <div class="text-gray-700 leading-relaxed text-lg space-y-4 text-justify">
                @php
                    // ✅ FIX: Gunakan 'teks' bukan 'content'
                    $paragraphs = preg_split('/\n\s*\n/', trim($aboutMe->teks ?? ''));
                @endphp

                @forelse ($paragraphs as $p)
                    <p>{!! $p !!}</p> {{-- ✅ Gunakan {!! !!} untuk render HTML --}}
                @empty
                    <p class="text-gray-500 italic">Data tentang kami belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </article>
</div>
@endsection