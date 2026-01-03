@extends('layouts.app')

@section('title', 'Our Partners')

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Our Trusted Partners</h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                We proudly collaborate with leading institutions and companies to deliver exceptional experiences.
            </p>
        </div>

        @if($partners->isEmpty())
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                          d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-medium text-gray-600 mb-2">No partners yet</h3>
            <p class="text-gray-500">Partners will be displayed here soon</p>
        </div>
        @else
        <!-- Stats Section - WARNA TEAL -->
        <div class="mb-12">
            <div class="bg-gradient-to-r from-teal-600 to-teal-600 rounded-2xl p-8 text-white shadow-xl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-center">
                    <!-- Stat 1: Total Partners -->
                    <div class="space-y-3">
                        <div class="text-5xl font-bold tracking-tight">{{ $partners->count() }}+</div>
                        <div class="text-teal-100 text-xl font-semibold">Total Partners</div>
                        <p class="text-teal-200 text-sm opacity-90">Growing network of collaborators</p>
                    </div>
                    
                    <!-- Stat 2: Years Experience -->
                    <div class="space-y-3">
                        <div class="text-5xl font-bold tracking-tight">{{ now()->year - 2020 }}+</div>
                        <div class="text-teal-100 text-xl font-semibold">Years of Excellence</div>
                        <p class="text-teal-200 text-sm opacity-90">Trusted since 2020</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partners Grid - NAMA DI TENGAH -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($partners as $partner)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 group flex flex-col">
                
                <!-- Logo Container -->
                <div class="h-48 flex items-center justify-center p-6 bg-gray-50 group-hover:bg-gray-100 transition-colors">
                    @if($partner->image_path)
                        <img src="{{ asset('storage/' . $partner->image_path) }}" 
                             alt="{{ $partner->title }}"
                             class="max-h-32 max-w-full object-contain transition-transform group-hover:scale-105 duration-300"
                             onerror="this.onerror=null; this.src='https://via.placeholder.com/200x100?text=LOGO'">
                    @else
                        <div class="text-center text-gray-400 group-hover:text-gray-500 transition-colors">
                            <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" 
                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-sm">No Logo</p>
                        </div>
                    @endif
                </div>
                
                <!-- Partner Info - SEMUA DI TENGAH -->
                <div class="p-6 flex flex-col items-center text-center flex-grow">
                    <!-- Nama Partner DI TENGAH -->
                    <h3 class="font-bold text-gray-800 text-lg mb-3 group-hover:text-teal-700 transition-colors text-center w-full">
                        {{ $partner->title }}
                    </h3>
                    
                    <!-- Link Website - juga di tengah -->
                    @if($partner->link_url)
                    <div class="mt-auto pt-4">
                        <a href="{{ $partner->link_url }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center text-teal-600 hover:text-teal-800 text-sm font-medium mx-auto">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Visit Website
                        </a>
                    </div>
                    @endif
                </div>
                
            </div>
            @endforeach
        </div>
        @endif

        <!-- CTA Section - TEAL -->
        <div class="mt-16 text-center">
            <div class="bg-gradient-to-r from-teal-50 to-teal-100 rounded-2xl p-8 border border-teal-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Want to Partner With Us?</h2>
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
                    Join our network of partners and explore collaborative opportunities.
                </p>
                <a href="mailto:partnership@ccdc.ac.id"
                   class="inline-flex items-center px-6 py-3 bg-teal-600 text-white font-medium rounded-lg hover:bg-teal-700 transition-colors duration-200 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Contact Partnership Team
                </a>
            </div>
        </div>

    </div>
</div>
@endsection