@extends('layouts.app-sidebar')

@section('title', 'Daftar Berita - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Daftar Berita</h1>
                <p class="text-gray-600 mt-2">Kelola semua berita, artikel, dan tips karir yang dipublikasikan</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="flex items-center space-x-2 px-4 py-2 bg-white border border-gray-300 rounded-xl hover:border-teal-400 transition-colors cursor-pointer"
                         onclick="document.getElementById('categoryFilter').classList.toggle('hidden')">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span class="text-gray-700 text-sm font-medium">Filter</span>
                    </div>
                    <div id="categoryFilter" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-10">
                        <a href="{{ request()->fullUrlWithQuery(['category' => '']) }}" 
                           class="block px-4 py-2 text-sm hover:bg-gray-50 {{ !request('category') ? 'text-teal-600 bg-teal-50' : 'text-gray-700' }}">
                            Semua Kategori
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'news']) }}" 
                           class="block px-4 py-2 text-sm hover:bg-gray-50 {{ request('category') == 'news' ? 'text-teal-600 bg-teal-50' : 'text-gray-700' }}">
                            📰 News
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'career_tips']) }}" 
                           class="block px-4 py-2 text-sm hover:bg-gray-50 {{ request('category') == 'career_tips' ? 'text-teal-600 bg-teal-50' : 'text-gray-700' }}">
                            💼 Career Tips
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['category' => 'artikel']) }}" 
                           class="block px-4 py-2 text-sm hover:bg-gray-50 {{ request('category') == 'artikel' ? 'text-teal-600 bg-teal-50' : 'text-gray-700' }}">
                            📝 Artikel
                        </a>
                    </div>
                </div>
                
                <a href="{{ route('admin.news.create') }}" 
                   class="px-4 py-2.5 bg-gradient-to-r from-teal-600 to-teal-500 text-white rounded-xl hover:from-teal-700 hover:to-teal-600 transition-all duration-200 shadow-md hover:shadow-lg font-medium inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Berita
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Berita</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $news->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-teal-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Published</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $news->where('is_published', true)->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Draft</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $news->where('is_published', false)->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Terbaru</p>
                    <p class="text-lg font-bold text-gray-800 mt-1">
                        {{ $news->count() > 0 ? $news->first()->created_at->diffForHumans() : '-' }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center animate-fade-in">
        <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="text-green-800">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    <!-- News Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                Judul Berita
                                <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($news as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Judul -->
                        <td class="px-6 py-4">
                            <div class="flex items-start space-x-4">
                                @if($item->featured_image)
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100">
                                        <img src="{{ asset('storage/' . $item->featured_image) }}" 
                                             alt="{{ $item->title }}" 
                                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                                    </div>
                                </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-medium text-gray-900 truncate max-w-md">
                                            {{ $item->title }}
                                        </p>
                                        @if($item->is_featured)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Featured
                                        </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                        {{ Str::limit(strip_tags($item->content), 120) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Kategori -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $categoryStyles = [
                                    'news' => 'bg-blue-100 text-blue-800',
                                    'career_tips' => 'bg-green-100 text-green-800',
                                    'artikel' => 'bg-purple-100 text-purple-800'
                                ];
                                $categoryIcons = [
                                    'news' => '📰',
                                    'career_tips' => '💼',
                                    'artikel' => '📝'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $categoryStyles[$item->category] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $categoryIcons[$item->category] ?? '' }} {{ ucfirst(str_replace('_', ' ', $item->category)) }}
                            </span>
                        </td>
                        
                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $item->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                @if($item->is_published)
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Published
                                @else
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Draft
                                @endif
                            </span>
                        </td>
                        
                        <!-- Tanggal -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex flex-col">
                                <span>{{ $item->created_at->format('d M Y') }}</span>
                                <span class="text-xs text-gray-400">{{ $item->created_at->format('H:i') }}</span>
                            </div>
                        </td>
                        
                        <!-- Aksi -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.news.edit', $item->news_id) }}" 
                                   class="text-teal-600 hover:text-teal-900 p-2 hover:bg-teal-50 rounded-lg transition-colors"
                                   title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                
                                {{-- <a href="{{ route('admin.news.show', $item->news_id) }}" 
                                   target="_blank"
                                   class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded-lg transition-colors"
                                   title="Preview">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a> --}}
                                
                                <form action="{{ route('admin.news.destroy', $item->news_id) }}" 
                                      method="POST" 
                                      class="inline"
                                      x-data="{ open: false }"
                                      @submit.prevent="if(confirm('Yakin ingin menghapus berita ini?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="button" 
                                            @click="open = true"
                                            class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                                <p class="text-gray-500 text-lg font-medium">Belum ada berita</p>
                                <p class="text-gray-400 mt-2">Mulai dengan membuat berita pertama Anda</p>
                                <a href="{{ route('admin.news.create') }}" 
                                   class="mt-4 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Berita Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($news->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $news->links() }}
        </div>
        @endif
    </div>

    <!-- Quick Stats -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-r from-teal-50 to-white p-5 rounded-xl border border-teal-100">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-teal-100 flex items-center justify-center mr-4">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Most Popular Category</p>
                    @php
                        $categoryCounts = $news->countBy('category');
                        $mostPopular = $categoryCounts->isNotEmpty() ? $categoryCounts->sortDesc()->keys()->first() : 'N/A';
                    @endphp
                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        {{ ucfirst(str_replace('_', ' ', $mostPopular)) }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-blue-50 to-white p-5 rounded-xl border border-blue-100">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">This Month</p>
                    @php
                        $thisMonth = $news->where('created_at', '>=', now()->startOfMonth())->count();
                    @endphp
                    <p class="text-lg font-semibold text-gray-800 mt-1">{{ $thisMonth }} Berita</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-50 to-white p-5 rounded-xl border border-green-100">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Avg. per Month</p>
                    @php
                        $avgPerMonth = $news->count() > 0 ? round($news->count() / max(1, $news->min('created_at')->diffInMonths(now())), 1) : 0;
                    @endphp
                    <p class="text-lg font-semibold text-gray-800 mt-1">{{ $avgPerMonth }}/bulan</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
// Toggle filter dropdown
function toggleFilter() {
    document.getElementById('categoryFilter').classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const filter = document.getElementById('categoryFilter');
    const button = event.target.closest('[onclick*="categoryFilter"]');
    
    if (!filter.contains(event.target) && !button) {
        filter.classList.add('hidden');
    }
});

// Auto-remove success message after 5 seconds
setTimeout(() => {
    const successMsg = document.querySelector('.animate-fade-in');
    if (successMsg) {
        successMsg.style.opacity = '0';
        successMsg.style.transform = 'translateY(-10px)';
        setTimeout(() => successMsg.remove(), 300);
    }
}, 5000);
</script>
@endsection