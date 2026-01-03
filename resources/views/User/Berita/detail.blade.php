@extends('layouts.app')

@section('title', $berita->title . ' - CCDC')

@section('content')
<!-- Back Button & Breadcrumb -->
<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-4xl mx-auto px-6 py-4">
        <nav class="flex items-center gap-3 text-sm">
            <a href="{{ route('home') }}" class="text-teal-600 hover:text-teal-700 transition-colors">
                Home
            </a>
            <span class="text-gray-400">›</span>
            <a href="{{ route('user.berita.index') }}" class="text-teal-600 hover:text-teal-700 transition-colors">
                {{ $berita->category == 'berita' ? 'Berita' : 'Artikel' }}
            </a>
            <span class="text-gray-400">›</span>
            <span class="text-gray-500 truncate max-w-xs">{{ $berita->title }}</span>
        </nav>
    </div>
</div>

<!-- Article Detail -->
<div class="max-w-4xl mx-auto px-6 py-8">
    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Article Header -->
        <div class="p-8 border-b border-gray-100">
            <!-- Category & Meta -->
            <div class="flex items-center justify-between mb-4">
                <span class="inline-block bg-teal-100 text-teal-700 text-sm font-semibold px-4 py-1 rounded-full capitalize">
                    {{ $berita->category }}
                </span>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $berita->getReadTime() }} min read
                    </span>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 leading-tight mb-4">
                {{ $berita->title }}
            </h1>

            <!-- Meta Info -->
            <div class="flex items-center gap-6 text-sm text-gray-500">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($berita->created_at)->format('d F Y') }}
                </span>
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    @if($berita->administrator)
                        By {{ $berita->administrator->name }}
                    @else
                        By Admin CCDC
                    @endif
                </span>
            </div>
        </div>

        <!-- Featured Image -->
        @if($berita->image_path)
        <div class="w-full h-80 bg-gray-100 overflow-hidden">
            <img src="{{ asset('storage/' . $berita->image_path) }}" 
                 alt="{{ $berita->title }}" 
                 class="w-full h-full object-cover">
        </div>
        @else
        <div class="w-full h-80 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
            <div class="text-center text-white">
                <span class="text-4xl mb-2 block">
                    {{ $berita->category == 'berita' ? '📰' : '📝' }}
                </span>
                <p class="text-lg font-semibold">{{ $berita->category == 'berita' ? 'Berita' : 'Artikel' }}</p>
                <p class="text-sm opacity-80 mt-1">{{ $berita->title }}</p>
            </div>
        </div>
        @endif

        <!-- Article Content -->
        <div class="p-8">
            <div class="prose prose-lg max-w-none">
                <!-- Content dari database -->
                <div class="text-gray-700 leading-relaxed text-lg">
                    {!! $berita->content !!}
                </div>

                <!-- Share Section -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Bagikan artikel ini:</h4>
                            <div class="flex gap-3">
                                @php
                                    $currentUrl = url()->current();
                                    $title = urlencode($berita->title);
                                @endphp
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" 
                                   target="_blank"
                                   class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $title }}" 
                                   target="_blank"
                                   class="w-10 h-10 bg-blue-400 hover:bg-blue-500 text-white rounded-full flex items-center justify-center transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723 10.016 10.016 0 01-3.127 1.184 4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.937 4.937 0 004.604 3.417 9.868 9.868 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.054 0 13.999-7.496 13.999-13.986 0-.209 0-.42-.015-.63a9.936 9.936 0 002.46-2.543l-.047-.02z"/>
                                    </svg>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}" 
                                   target="_blank"
                                   class="w-10 h-10 bg-blue-700 hover:bg-blue-800 text-white rounded-full flex items-center justify-center transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                    </svg>
                                </a>
                                <a href="https://wa.me/?text={{ $title }}%20{{ $currentUrl }}" 
                                   target="_blank"
                                   class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.262-6.209-3.553-8.485"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Articles -->
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">{{ $berita->category == 'berita' ? 'Berita' : 'Artikel' }} Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                // Ambil 3 berita terbaru dengan kategori yang sama
                $relatedNews = \App\Models\News::where('news_id', '!=', $berita->news_id)
                    ->where('category', $berita->category)
                    ->whereNotNull('slug')
                    ->latest()
                    ->limit(3)
                    ->get();
            @endphp
            
            @foreach($relatedNews as $news)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">
                <div class="h-40 bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center relative">
                    <!-- Kategori Badge -->
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/90 text-teal-700 text-xs font-semibold px-2 py-1 rounded-full capitalize">
                            {{ $news->category }}
                        </span>
                    </div>
                    <span class="text-white text-xl">
                        {{ $news->category == 'berita' ? '📰' : '📝' }}
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $news->title }}</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        {{ \Carbon\Carbon::parse($news->created_at)->format('d M Y') }}
                    </p>
                    <a href="{{ route('user.berita.detail', $news->slug) }}" 
                       class="text-teal-600 hover:text-teal-700 font-medium text-sm inline-flex items-center">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7-7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
            
            @if($relatedNews->count() == 0)
            <div class="col-span-full text-center py-8">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9m0 0v3m0-3a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <p class="text-gray-500">Tidak ada {{ $berita->category == 'berita' ? 'berita' : 'artikel' }} lainnya.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.prose {
    line-height: 1.75;
}
.prose p {
    margin-bottom: 1.5em;
}
.prose h2 {
    font-size: 1.5em;
    font-weight: bold;
    margin-top: 2em;
    margin-bottom: 1em;
    color: #1f2937;
}
.prose h3 {
    font-size: 1.25em;
    font-weight: bold;
    margin-top: 1.5em;
    margin-bottom: 0.5em;
    color: #374151;
}
.prose ul, .prose ol {
    margin-bottom: 1.5em;
    padding-left: 1.5em;
}
.prose li {
    margin-bottom: 0.5em;
}
.prose blockquote {
    border-left: 4px solid #0d9488;
    padding-left: 1.5em;
    margin: 2em 0;
    font-style: italic;
    color: #4b5563;
}
.prose img {
    border-radius: 0.5rem;
    margin: 2em 0;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection