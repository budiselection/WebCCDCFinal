@extends('layouts.app-sidebar')

@section('title', 'Pengaturan Periode Tracer')
@section('page_title', 'Pengaturan Periode Tracer Study')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.tracer.index') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard Tracer
        </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">Pengaturan Periode</span>
    </div>

    <!-- Info Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-medium text-blue-800">Informasi Periode</h3>
                <p class="text-xs text-blue-700 mt-1">
                    Atur jadwal kapan tracer study dapat diakses oleh alumni. 
                    Alumni hanya dapat mengisi tracer study dalam rentang waktu yang ditentukan.
                </p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.tracer.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Atur Periode Pengisian
                </h3>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-6">
                <!-- Status Buka/Tutup -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" 
                               name="is_open" 
                               value="1"
                               class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500"
                               {{ old('is_open', $setting->is_open ?? false) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Buka Tracer Study</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-7">
                        Jika dicentang, tracer study dapat diakses oleh alumni dalam rentang waktu yang ditentukan.
                    </p>
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           name="open_at" 
                           value="{{ old('open_at', isset($setting) && $setting->open_at ? \Carbon\Carbon::parse($setting->open_at)->format('Y-m-d\TH:i') : '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('open_at') border-red-500 @enderror"
                           required>
                    @error('open_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" 
                           name="close_at" 
                           value="{{ old('close_at', isset($setting) && $setting->close_at ? \Carbon\Carbon::parse($setting->close_at)->format('Y-m-d\TH:i') : '') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('close_at') border-red-500 @enderror"
                           required>
                    @error('close_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Periode Saat Ini -->
                @if(isset($setting) && $setting->open_at && $setting->close_at)
                <div class="bg-teal-50 p-4 rounded-lg border border-teal-200">
                    <p class="text-sm font-medium text-teal-800 mb-2">Periode Saat Ini:</p>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-teal-700">Mulai: {{ \Carbon\Carbon::parse($setting->open_at)->format('d M Y H:i') }}</span>
                        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                        <span class="text-teal-700">Selesai: {{ \Carbon\Carbon::parse($setting->close_at)->format('d M Y H:i') }}</span>
                    </div>
                    @php
                        $now = now();
                        $isActive = $setting->is_open && $now->between($setting->open_at, $setting->close_at);
                    @endphp
                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-xs font-medium">Status:</span>
                        @if($isActive)
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">Sedang Aktif</span>
                        @elseif($setting->is_open && $now->lt($setting->open_at))
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Belum Dimulai</span>
                        @elseif($setting->is_open && $now->gt($setting->close_at))
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">Sudah Berakhir</span>
                        @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.tracer.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection