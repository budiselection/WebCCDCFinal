@extends('layouts.app')

@section('title', 'Landing Page - CCDC')

@section('content')
{{-- HERO BANNER --}}
@if($banners->count() > 0)
<section x-data="bannerCarousel()" class="relative w-full h-[350px] md:h-[450px] lg:h-[550px] overflow-hidden">
    <!-- Banner Carousel -->
    <template x-for="(banner, index) in banners" :key="index">
        <div x-show="activeSlide === index" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0">
            <img :src="banner.image_path ? '{{ asset('storage/') }}/' + banner.image_path : '{{ asset('images/default-banner.jpg') }}'" 
                 :alt="banner.title" 
                 class="w-full h-full object-cover">
            <!-- Konten di pojok kiri bawah -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent p-6 md:p-10 lg:p-12">
                <div class="max-w-6xl">
                    <!-- Title bold -->
                   <h2 x-text="banner.title" class="text-lg md:text-2xl lg:text-3xl font-bold text-white mb-2"></h2>
<!-- Teks -->
<p x-text="banner.teks" class="text-sm md:text-base lg:text-lg text-white/90 mb-3 max-w-3xl"></p>
                    <template x-if="banner.link_url">
                        <a :href="banner.link_url" class="bg-teal-600 text-white px-8 py-3 rounded-lg hover:bg-teal-700 transition inline-block text-lg font-semibold">
                            Selengkapnya
                        </a>
                    </template>
                </div>
            </div>
        </div>
    </template>

    <!-- Navigation -->
    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2">
        <template x-for="(_, index) in banners.length" :key="index">
            <button @click="goToSlide(index)" 
                    class="w-3 h-3 rounded-full transition-all"
                    :class="activeSlide === index ? 'bg-white w-8' : 'bg-white/50'"></button>
        </template>
    </div>

    <!-- Navigation Arrows -->
    <button @click="prevSlide()" class="absolute left-6 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 text-white p-3 rounded-full transition">
        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    <button @click="nextSlide()" class="absolute right-6 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 text-white p-3 rounded-full transition">
        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>
</section>
@else
{{-- Default Banner --}}
<section class="relative w-full h-[250px] md:h-[350px] lg:h-[450px] overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-teal-600 to-teal-800">
        <!-- Konten default di pojok kiri bawah -->
        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10 lg:p-12">
            <div class="max-w-6xl">
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white mb-4">Character & Career Development Center</h1>
                <p class="text-xl md:text-2xl lg:text-3xl text-white/90 mb-6 max-w-4xl">
                    Mendukung pengembangan karier mahasiswa dan alumni Tiga Serangkai University
                </p>
                <a href="{{ route('user.about.me') }}" class="bg-white text-teal-700 font-semibold px-8 py-3 rounded-lg hover:bg-gray-100 transition inline-block text-lg">
                    Tentang Kami
                </a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Layout Utama --}}
<div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6 px-4 py-12">
    {{-- Sidebar Kiri --}}
    <div class="md:col-span-1 flex flex-col gap-6">
        {{-- Event --}}
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition flex flex-col h-full">
            <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Upcoming Event</h3>
            <ul class="divide-y divide-gray-200 flex-grow">
                @forelse($events as $event)
                    <li class="p-4 hover:bg-gray-50">
                        <div class="font-medium text-gray-800">{{ $event->title }}</div>
                        <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($event->start_date)->format('d F Y') }}</div>
                    </li>
                @empty
                    <li class="p-4 text-gray-500 text-center">Belum ada event</li>
                @endforelse
            </ul>
            <div class="text-right px-4 py-3 bg-gray-50 mt-auto">
                <a href="{{ route('user.events.index') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
            </div>
        </div>

        {{-- Tips Karir --}}
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition flex flex-col h-full">
            <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Career Tips</h3>
            <ul class="divide-y divide-gray-200 flex-grow">
                @forelse($careerTips as $tips)
                    <li class="p-4 hover:bg-gray-50">
                        <div class="font-medium text-gray-800">{{ $tips->title }}</div>
                        @if(isset($tips->created_at))
                        <div class="text-xs text-gray-500 mt-1">{{ $tips->created_at->diffForHumans() }}</div>
                        @endif
                    </li>
                @empty
                    <li class="p-4 text-gray-500 text-center">Belum ada tips</li>
                @endforelse
            </ul>
            <div class="text-right px-4 py-3 bg-gray-50 mt-auto">
                <a href="{{ route('user.career.index') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
            </div>
        </div>
    </div>

    {{-- Konten Lowongan (Tengah) --}}
    <div class="md:col-span-2">
        <div class="bg-white shadow-md rounded-xl p-6 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition h-full">
            <h2 class="text-xl font-bold text-teal-700 mb-4">Lowongan Terbaru</h2>

            @forelse($vacancies as $job)
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <h3 class="text-lg font-semibold text-blue-700 hover:text-blue-800">
                        <a href="{{ route('user.career.detail', ['job_id' => $job->job_id]) }}">
                            {{ $job->judul }}
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">Perusahaan: {{ $job->company_name }}</p>
                    <p class="mt-2">
                        Posisi: <span class="font-medium text-gray-800">{{ $job->tipe }}</span>
                        @if($job->is_new)
                            <span class="ml-2 bg-yellow-400 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">New</span>
                        @endif
                    </p>

                    @php
                        $deadline = \Carbon\Carbon::parse($job->tanggal_selesai);
                        $now = now();
                        $diffSeconds = $deadline->getTimestamp() - $now->getTimestamp();

                        if ($diffSeconds <= 0) {
                            $sisaWaktu = 'Sudah lewat';
                            $warnaText = 'text-red-600';
                        } else {
                            $days = intdiv($diffSeconds, 86400);
                            $hours = intdiv($diffSeconds % 86400, 3600);
                            $minutes = intdiv($diffSeconds % 3600, 60);

                            $parts = [];
                            if ($days > 0) $parts[] = $days . ' hari';
                            if ($hours > 0) $parts[] = $hours . ' jam';
                            if ($days === 0 && $hours === 0 && $minutes > 0) {
                                $parts[] = $minutes . ' menit';
                            }
                            $sisaWaktu = implode(' ', $parts);
                            $warnaText = $days <= 3 ? 'text-orange-600' : 'text-gray-500';
                        }
                    @endphp

                    <p class="text-sm {{ $warnaText }} mt-2">
                        <span class="font-medium">Batas:</span> 
                        {{ $deadline->translatedFormat('d F Y H:i') }}
                        ({{ $sisaWaktu }})
                    </p>
                    <a href="{{ route('user.career.detail', ['job_id' => $job->job_id]) }}" 
                       class="inline-block mt-3 text-teal-700 text-sm font-medium hover:underline hover:text-teal-800">
                        Selengkapnya »
                    </a>
                </div>
            @empty
                <div class="text-center py-8">
                    <p class="text-gray-500 text-lg">Belum ada lowongan tersedia</p>
                    <p class="text-gray-400 text-sm mt-2">Silakan cek kembali nanti</p>
                </div>
            @endforelse

            @if($vacancies->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-200">
                {{ $vacancies->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Sidebar Kanan --}}
    <div class="md:col-span-1 flex flex-col gap-6">
        {{-- Berita --}}
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition flex flex-col h-full">
            <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Berita Terbaru</h3>
            <ul class="divide-y divide-gray-200 flex-grow">
                @forelse($news as $item)
                    <li class="p-4 hover:bg-gray-50">
                        <div class="font-medium text-gray-800">{{ $item->title }}</div>
                        @if(isset($item->created_at))
                        <div class="text-xs text-gray-500 mt-1">{{ $item->created_at->diffForHumans() }}</div>
                        @endif
                    </li>
                @empty
                    <li class="p-4 text-gray-500 text-center">Belum ada berita</li>
                @endforelse
            </ul>
            <div class="text-right px-4 py-3 bg-gray-50 mt-auto">
                <a href="{{ route('user.berita.index') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
            </div>
        </div>

        {{-- Artikel --}}
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-500/20 transition flex flex-col h-full">
            <h3 class="bg-teal-700 text-white px-4 py-3 font-semibold">Artikel Terbaru</h3>
            <ul class="divide-y divide-gray-200 flex-grow">
                @forelse($articles as $article)
                    <li class="p-4 hover:bg-gray-50">
                        <div class="font-medium text-gray-800">{{ $article->title }}</div>
                        @if(isset($article->created_at))
                        <div class="text-xs text-gray-500 mt-1">{{ $article->created_at->diffForHumans() }}</div>
                        @endif
                    </li>
                @empty
                    <li class="p-4 text-gray-500 text-center">Belum ada artikel</li>
                @endforelse
            </ul>
            <div class="text-right px-4 py-3 bg-gray-50 mt-auto">
                <a href="{{ route('user.berita.index') }}" class="text-teal-700 font-medium hover:underline">Selengkapnya »</a>
            </div>
        </div>
    </div>
</div>

{{-- Statistik --}}
<div class="flex flex-col md:flex-row gap-4 justify-between w-full max-w-7xl mx-auto px-4 mb-12">
    <!-- Statistik items tetap sama -->
</div>

{{-- PARTNER CAROUSEL --}}
@if($partners->count() > 0)
<section class="bg-gray-50 border-t border-gray-200 py-8 overflow-hidden"> 
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold text-teal-700 mb-6">Partner Kami</h2> 

        <div x-data="partnerCarousel()" class="relative">
            {{-- Carousel Container --}}
            <div class="flex justify-center items-center h-32 relative"> 
                <template x-for="(_, index) in 7" :key="index">
                    <div
                        x-show="true"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-x-full"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-500"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform -translate-x-full"
                        :class="{
                            'scale-110 z-20': getPositionClass(index) === 'center',
                            'scale-100 opacity-90': getPositionClass(index) === 'side',
                            'scale-90 opacity-70': getPositionClass(index) === 'far'
                        }"
                        class="absolute transition-all duration-500"
                        :style="getPositionStyle(index)"
                    >
                        <template x-if="getPartner(index)">
                            <div class="partner-item">
                                <template x-if="getPartner(index).link_url">
                                    <a :href="getPartner(index).link_url" target="_blank" rel="noopener" class="block">
                                        <div 
                                            :class="{
                                                'border-2 border-teal-500 shadow-lg': getPositionClass(index) === 'center',
                                                'shadow-md': getPositionClass(index) === 'side',
                                                'shadow-sm': getPositionClass(index) === 'far'
                                            }"
                                            class="bg-white rounded-xl p-3 transition-all duration-300 w-28" {{-- ✅ Reduced p-4 to p-3, w-32 to w-28 --}}
                                        >
                                            <div class="h-14 flex items-center justify-center mb-2"> {{-- ✅ Reduced h-16 to h-14 --}}
                                                <template x-if="getPartner(index).image_path">
                                                    <img 
                                                        :src="'{{ asset('storage/') }}/' + getPartner(index).image_path" 
                                                        :alt="getPartner(index).title" 
                                                        class="max-h-8 max-w-full object-contain" {{-- ✅ Reduced max-h-10 to max-h-8 --}}
                                                    >
                                                </template>
                                                <template x-if="!getPartner(index).image_path">
                                                    <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center"> {{-- ✅ Reduced w-12 h-12 to w-10 h-10 --}}
                                                        <span class="text-lg">🏢</span> 
                                                    </div>
                                                </template>
                                            </div>
                                            <span class="text-xs text-gray-600 font-medium block truncate" x-text="getPartner(index).title"></span>
                                            <template x-if="getPositionClass(index) === 'center'">
                                                <div class="mt-1">
                                                    <span class="inline-block w-2 h-2 bg-teal-500 rounded-full animate-pulse"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </a>
                                </template>
                                <template x-if="!getPartner(index).link_url">
                                    <div class="block">
                                        <div 
                                            :class="{
                                                'border-2 border-teal-500 shadow-lg': getPositionClass(index) === 'center',
                                                'shadow-md': getPositionClass(index) === 'side',
                                                'shadow-sm': getPositionClass(index) === 'far'
                                            }"
                                            class="bg-white rounded-lg p-2 shadow hover:shadow-md transition w-24" {{-- ✅ Reduced p-3 to p-2, w-28 to w-24 --}}
                                        >
                                            <div class="h-14 flex items-center justify-center mb-2"> {{-- ✅ Reduced h-16 to h-14 --}}
                                                <template x-if="getPartner(index).image_path">
                                                    <img 
                                                        :src="'{{ asset('storage/') }}/' + getPartner(index).image_path" 
                                                        :alt="getPartner(index).title" 
                                                        class="max-h-8 max-w-full object-contain" {{-- ✅ Reduced max-h-10 to max-h-8 --}}
                                                    >
                                                </template>
                                                <template x-if="!getPartner(index).image_path">
                                                    <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center"> {{-- ✅ Reduced w-12 h-12 to w-10 h-10 --}}
                                                        <span class="text-lg">🏢</span> {{-- ✅ Reduced text-xl to text-lg --}}
                                                    </div>
                                                </template>
                                            </div>
                                            <span class="text-xs text-gray-600 font-medium block truncate" x-text="getPartner(index).title"></span>
                                            <template x-if="getPositionClass(index) === 'center'">
                                                <div class="mt-1">
                                                    <span class="inline-block w-2 h-2 bg-teal-500 rounded-full animate-pulse"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            {{-- Dot Navigation --}}
            <div class="flex justify-center mt-6 space-x-2"> {{-- ✅ Reduced mt-8 to mt-6 --}}
                <template x-for="(_, index) in partners.length" :key="index">
                    <button 
                        @click="goToSlide(index)"
                        class="w-2 h-2 rounded-full transition-all duration-300" {{-- ✅ Reduced w-3 h-3 to w-2 h-2 --}}
                        :class="currentCenter === index ? 'bg-teal-600 w-4' : 'bg-gray-300'" {{-- ✅ Reduced w-6 to w-4 --}}
                    ></button>
                </template>
            </div>
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
// Banner Carousel Function
function bannerCarousel() {
    return {
        activeSlide: 0,
        banners: @json($banners),
        interval: null,
        
        init() {
            this.startAutoSlide();
        },
        
        startAutoSlide() {
            this.interval = setInterval(() => {
                this.nextSlide();
            }, 5000); 
        },
        
        stopAutoSlide() {
            if (this.interval) {
                clearInterval(this.interval);
            }
        },
        
        nextSlide() {
            this.activeSlide = (this.activeSlide + 1) % this.banners.length;
        },
        
        prevSlide() {
            this.activeSlide = (this.activeSlide - 1 + this.banners.length) % this.banners.length;
        },
        
        goToSlide(index) {
            this.activeSlide = index;
            this.stopAutoSlide();
            this.startAutoSlide();
        }
    }
}

// Partner Carousel Function (tetap sama)
function partnerCarousel() {
    return {
        storagePath: "{{ asset('storage') }}",
        currentCenter: 2, // ✅ Changed from 3 to 2 for 5 items
        partners: @json($partners),
        interval: null,
        
        init() {
            this.startAutoSlide();
        },
        
        startAutoSlide() {
            this.interval = setInterval(() => {
                this.currentCenter = (this.currentCenter + 1) % this.partners.length;
            }, 3000);
        },
        
        stopAutoSlide() {
            clearInterval(this.interval);
        },
        
        goToSlide(index) {
            this.currentCenter = index;
            this.stopAutoSlide();
            this.startAutoSlide();
        },
        
        getPartner(position) {
            const partnerIndex = (this.currentCenter - 2 + position + this.partners.length) % this.partners.length;
            return this.partners[partnerIndex];
        },
        
        getPositionClass(position) {
            if (position === 2) return 'center'; // ✅ Center is now position 2
            if ([1,3].includes(position)) return 'side'; // ✅ Sides are positions 1 and 3
            return 'far'; // ✅ Far are positions 0 and 4
        },
        
        getPositionStyle(position) {
            const positions = {
                0: { left: '5%', transform: 'translateX(-80px) scale(0.7)' },   // ✅ Tighter spacing
                1: { left: '25%', transform: 'translateX(-40px) scale(0.85)' }, // ✅ Tighter spacing
                2: { left: '50%', transform: 'translateX(-50%) scale(1)' },     // ✅ Center
                3: { left: '75%', transform: 'translateX(40px) scale(0.85)' },  // ✅ Tighter spacing
                4: { left: '95%', transform: 'translateX(80px) scale(0.7)' }    // ✅ Tighter spacing
            };
            return positions[position];
        }
    }
}
</script>
@endpush