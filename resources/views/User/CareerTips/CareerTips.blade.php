@extends('layouts.app')

@section('title', 'Career Tips - CCDC')

@section('content')
<div class="bg-gradient-to-r from-teal-700 to-teal-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Career Tips</h1>
        <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto">
            Tips dan trik untuk mengembangkan karir Anda, dari persiapan interview hingga pengembangan soft skill.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-12">
    <!-- Filter & Search Section -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Search -->
            <div class="relative flex-1">
                <input type="text" 
                       id="searchInput"
                       placeholder="Cari career tips..." 
                       class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 bg-white text-gray-700 focus:border-teal-600 focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
                </svg>
            </div>

            <!-- Filter Kategori -->
            <div x-data="{ open: false, selected: 'Semua Kategori' }" class="relative">
                <button @click="open = !open"
                        class="w-48 flex justify-between items-center border border-gray-300 rounded-lg px-4 py-3 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <span x-text="selected"></span>
                    <svg :class="{ 'rotate-180': open }"
                         class="w-5 h-5 text-gray-400 transform transition-transform duration-200"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <ul x-show="open" @click.away="open = false"
                    x-transition
                    class="absolute mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden z-50">
                    <li @click="selected = 'Semua Kategori'; filterCategory('semua')"
                        class="px-4 py-2 hover:bg-teal-50 cursor-pointer transition">Semua Kategori</li>
                    <li @click="selected = 'Karir'; filterCategory('karir')"
                        class="px-4 py-2 hover:bg-teal-50 cursor-pointer transition">Karir</li>
                    <li @click="selected = 'Interview'; filterCategory('interview')"
                        class="px-4 py-2 hover:bg-teal-50 cursor-pointer transition">Interview</li>
                    <li @click="selected = 'Resume'; filterCategory('resume')"
                        class="px-4 py-2 hover:bg-teal-50 cursor-pointer transition">Resume</li>
                    <li @click="selected = 'Soft Skill'; filterCategory('softskill')"
                        class="px-4 py-2 hover:bg-teal-50 cursor-pointer transition">Soft Skill</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Daftar Career Tips -->
    @if($career_tips->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="tipsContainer">
            @foreach($career_tips as $item)
            <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                @if($item->image_path)
                <a href="{{ route('user.career_tips.detail', $item->news_id) }}" class="block overflow-hidden h-48">
                    <img src="{{ asset('storage/' . $item->image_path) }}" 
                         alt="{{ $item->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </a>
                @else
                <div class="h-48 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                @endif
                
                <div class="p-5">
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <span>📅 {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</span>
                        @if(isset($readTime))
                        <span>• {{ $readTime }} menit</span>
                        @endif
                    </div>
                    
                    <h2 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-teal-600 transition-colors">
                        <a href="{{ route('user.career_tips.detail', $item->news_id) }}">
                            {{ $item->title }}
                        </a>
                    </h2>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ Str::limit(strip_tags($item->content), 120) }}
                    </p>
                    
                    <a href="{{ route('user.career_tips.detail', $item->news_id) }}" 
                       class="inline-flex items-center text-teal-600 font-medium hover:text-teal-700 transition-colors">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $career_tips->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-xl shadow">
            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            <p class="text-gray-500 text-xl font-medium mb-2">Belum ada career tips</p>
            <p class="text-gray-400">Silakan kunjungi kembali nanti untuk tips karir terbaru</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
    // Simple search functionality (client-side)
    const searchInput = document.getElementById('searchInput');
    const tipsContainer = document.getElementById('tipsContainer');
    const tipCards = document.querySelectorAll('#tipsContainer article');
    
    searchInput?.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        tipCards.forEach(card => {
            const title = card.querySelector('h2 a').textContent.toLowerCase();
            const content = card.querySelector('p').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || content.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
    
    // Filter function
    window.filterCategory = function(category) {
        // This would typically make an AJAX request
        // For now, just reload with category parameter
        if (category !== 'semua') {
            window.location.href = '{{ route("user.career_tips.index") }}?category=' + category;
        } else {
            window.location.href = '{{ route("user.career_tips.index") }}';
        }
    };
</script>
@endpush

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection