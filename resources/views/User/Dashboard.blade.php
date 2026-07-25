@extends('layouts.app')

@section('title', 'Dashboard Saya')
@section('page_title', 'Dashboard Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-600 mt-2">Lihat status lamaran pekerjaan dan pendaftaran event kamu di sini</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total Lamaran</p>
                    <p class="text-2xl font-bold text-teal-600">{{ $jobApplications->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total Event</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $eventRegistrations->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="text-green-800">{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
    @endif

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="tabs" role="tablist">
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 rounded-t-lg active-tab" 
                        id="jobs-tab" 
                        data-tab="jobs" 
                        type="button" 
                        role="tab">💼 Lamaran Pekerjaan</button>
            </li>
            <li class="mr-2" role="presentation">
                <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300" 
                        id="events-tab" 
                        data-tab="events" 
                        type="button" 
                        role="tab">📅 Pendaftaran Event</button>
            </li>
        </ul>
    </div>

    <!-- Tab Content -->
    <div id="tab-content">
<!-- Jobs Tab -->
<div id="jobs-content" class="tab-pane active">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Lamaran Pekerjaan</h3>
        </div>
        
        @if($jobApplications->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lowongan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">CV</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Surat Lamaran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Lamar</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($jobApplications as $application)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                {{-- Perbaikan route detail lowongan --}}
                                <a href="{{ route('user.career.detail', $application->job->job_id) }}" 
                                   class="text-teal-600 hover:text-teal-800 font-medium">
                                    {{ $application->job->judul }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $application->job->company_name }}
                            </td>
<td class="px-6 py-4">
    @if($application->cv_path)
        <button onclick="window.open('{{ asset('storage/' . $application->cv_path) }}', '_blank')"
                class="text-teal-600 hover:text-teal-800 text-sm flex items-center gap-1 bg-transparent border-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Lihat CV
        </button>
    @else
        <span class="text-gray-400 text-sm">-</span>
    @endif
</td>

<td class="px-6 py-4">
    @if($application->coverletter_path)
        <button onclick="window.open('{{ asset('storage/' . $application->coverletter_path) }}', '_blank')"
                class="text-indigo-600 hover:text-indigo-800 text-sm flex items-center gap-1 bg-transparent border-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Lihat Surat
        </button>
    @else
        <span class="text-gray-400 text-sm">-</span>
    @endif
</td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $application->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- Perbaikan route cancel job --}}
                                <form action="{{ route('user.job.cancel', $application->application_id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin membatalkan lamaran ini?')"
                                      class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Batalkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500 text-lg">Belum ada lamaran pekerjaan</p>
                {{-- Perbaikan route cari lowongan --}}
                <a href="{{ route('user.career.index') }}" class="text-teal-600 hover:text-teal-700 mt-2 inline-block">
                    Cari Lowongan →
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Events Tab -->
<div id="events-content" class="tab-pane hidden">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Pendaftaran Event</h3>
        </div>
        
        @if($eventRegistrations->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sertifikat</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($eventRegistrations as $registration)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                {{-- Perbaikan route detail event --}}
                                <a href="{{ route('user.events.show', $registration->event->event_id) }}" 
                                   class="text-teal-600 hover:text-teal-800 font-medium">
                                    {{ $registration->event->judul }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $registration->event->lokasi }}
                                @if($registration->event->is_online)
                                    <span class="ml-1 px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-xs">Online</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($registration->event->tgl_mulai)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'registered' => 'bg-green-100 text-green-700',
                                        'attended' => 'bg-blue-100 text-blue-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                    $statusLabels = [
                                        'registered' => 'Terdaftar',
                                        'attended' => 'Hadir',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[$registration->status] ?? 'bg-gray-100' }}">
                                    {{ $statusLabels[$registration->status] ?? $registration->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($registration->certificate_path)
                                    <a href="{{ asset('storage/' . $registration->certificate_path) }}" 
                                       target="_blank"
                                       class="text-yellow-600 hover:text-yellow-800 text-sm flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Sertifikat
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($registration->status == 'registered')
                                {{-- Perbaikan route cancel event --}}
                                <form action="{{ route('user.event.cancel', $registration->reg_id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin membatalkan pendaftaran event ini?')"
                                      class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Batalkan
                                    </button>
                                </form>
                                @else
                                <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500 text-lg">Belum ada pendaftaran event</p>
                {{-- Perbaikan route lihat event --}}
                <a href="{{ route('user.events.index') }}" class="text-teal-600 hover:text-teal-700 mt-2 inline-block">
                    Lihat Event →
                </a>
            </div>
        @endif
    </div>
</div>
    </div>
</div>

<script>
    // Simple tab functionality
    document.querySelectorAll('[data-tab]').forEach(button => {
        button.addEventListener('click', () => {
            // Remove active classes from all tabs
            document.querySelectorAll('[data-tab]').forEach(btn => {
                btn.classList.remove('border-teal-600', 'text-teal-600', 'active-tab');
                btn.classList.add('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
            });
            
            // Add active class to clicked tab
            button.classList.add('border-teal-600', 'text-teal-600', 'active-tab');
            button.classList.remove('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
            
            // Hide all tab panes
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.add('hidden');
            });
            
            // Show selected tab pane
            const tabId = button.dataset.tab;
            document.getElementById(tabId + '-content').classList.remove('hidden');
        });
    });
</script>

<style>
    .active-tab {
        border-bottom-color: #0d9488 !important;
        color: #0d9488 !important;
    }
</style>
@endsection