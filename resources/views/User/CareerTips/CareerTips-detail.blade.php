@extends('layouts.app')

@section('title', $career_tips->title . ' - Career Tips')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="flex items-center flex-wrap gap-2">
            <li>
                <a href="{{ route('home') }}" class="hover:text-teal-600 transition-colors">Beranda</a>
            </li>
            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('user.career_tips.index') }}" class="hover:text-teal-600 transition-colors">Career Tips</a>
            </li>
            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-700 font-medium truncate max-w-xs">{{ $career_tips->title }}</span>
            </li>
        </ol>
    </nav>

    <!-- Artikel Card -->
    <article class="bg-white rounded-xl shadow-lg overflow-hidden">
        @if($career_tips->image_path)
        <div class="w-full h-64 md:h-96 overflow-hidden">
            <img src="{{ asset('storage/' . $career_tips->image_path) }}" 
                 alt="{{ $career_tips->title }}"
                 class="w-full h-full object-cover">
        </div>
        @endif

        <div class="p-6 md:p-8">
            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($career_tips->created_at)->format('d F Y') }}
                </span>
                
                @if(isset($readTime))
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $readTime }} menit membaca
                </span>
                @endif

                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                    💼 Career Tips
                </span>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">{{ $career_tips->title }}</h1>

            <!-- Content -->
            <div class="prose prose-lg max-w-none prose-headings:text-teal-800 prose-a:text-teal-600 hover:prose-a:text-teal-700">
                {!! $career_tips->content !!}
            </div>

            <!-- Share Buttons -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-gray-700">Bagikan:</span>
                        <div class="flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank"
                               class="p-2 bg-gray-100 hover:bg-blue-100 rounded-lg transition-colors"
                               title="Bagikan ke Facebook">
                                <svg class="w-5 h-5 text-gray-600 hover:text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($career_tips->title) }}"
                               target="_blank"
                               class="p-2 bg-gray-100 hover:bg-blue-100 rounded-lg transition-colors"
                               title="Bagikan ke Twitter">
                                <svg class="w-5 h-5 text-gray-600 hover:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($career_tips->title) }}"
                               target="_blank"
                               class="p-2 bg-gray-100 hover:bg-blue-100 rounded-lg transition-colors"
                               title="Bagikan ke LinkedIn">
                                <svg class="w-5 h-5 text-gray-600 hover:text-blue-700" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
                                    <circle cx="4" cy="4" r="2" fill="currentColor"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Tips -->
    @if(isset($relatedTips) && $relatedTips->count() > 0)
    <div class="mt-12">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Tips Karir Lainnya</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedTips as $related)
            <a href="{{ route('user.career_tips.detail', $related->news_id) }}" 
               class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 group">
                @if($related->image_path)
                <div class="h-40 overflow-hidden">
                    <img src="{{ asset('storage/' . $related->image_path) }}" 
                         alt="{{ $related->title }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <div class="p-4">
                    <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition-colors line-clamp-2">
                        {{ $related->title }}
                    </h4>
                    <p class="text-xs text-gray-500 mt-2">{{ $related->created_at->format('d M Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Tombol Kembali -->
    <div class="mt-8 flex justify-center">
        <a href="{{ route('user.career_tips.index') }}" 
           class="inline-flex items-center px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Career Tips
        </a>
    </div>
</div>

@push('styles')
<style>
    .prose {
        max-width: 100%;
    }
    .prose ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin-top: 1rem;
        margin-bottom: 1rem;
    }
    .prose ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin-top: 1rem;
        margin-bottom: 1rem;
    }
    .prose li {
        margin-bottom: 0.25rem;
    }
    .prose h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #115e59;
    }
    .prose h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        color: #115e59;
    }
    .prose p {
        margin-bottom: 1rem;
        line-height: 1.7;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection