@extends('layouts.app-sidebar')

@section('title', 'Pelamar - ' . $job->judul)
@section('page_title', 'Daftar Pelamar')

@section('content')
<!-- Header dengan judul dan tombol export -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            {{ $job->judul }}
        </h2>
        <p class="text-sm text-gray-500 mt-1">Total Pelamar: {{ $applications->total() }} orang</p>
    </div>
    
    <a href="{{ route('admin.jobs.export_applicants', $job->job_id) }}" 
       class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors shadow-sm gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export Excel
    </a>
</div>

<!-- Info Lowongan Card -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase">Perusahaan</p>
        <p class="text-lg font-semibold text-gray-800 mt-1">{{ $job->company_name }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase">Lokasi</p>
        <p class="text-lg font-semibold text-gray-800 mt-1">{{ $job->lokasi ?? '-' }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase">Tipe</p>
        <p class="text-lg font-semibold text-gray-800 mt-1">{{ $job->tipe }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase">Status</p>
        @php
            $statusClass = $job->is_published == 1 ? 'text-green-600' : ($job->is_published == 2 ? 'text-red-600' : 'text-gray-600');
            $statusLabel = $job->status_label ?? ($job->is_published == 1 ? 'Published' : ($job->is_published == 2 ? 'Closed' : 'Draft'));
        @endphp
        <p class="text-lg font-semibold {{ $statusClass }} mt-1">{{ $statusLabel }}</p>
    </div>
</div>

<!-- Statistik Pelamar -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100">
        <p class="text-sm text-indigo-600 font-medium">Total Pelamar</p>
        <p class="text-3xl font-bold text-indigo-700">{{ $applications->total() }}</p>
    </div>
    <div class="bg-teal-50 p-4 rounded-lg border border-teal-100">
        <p class="text-sm text-teal-600 font-medium">Hari Ini</p>
        <p class="text-3xl font-bold text-teal-700">{{ $applications->where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
    <div class="bg-purple-50 p-4 rounded-lg border border-purple-100">
        <p class="text-sm text-purple-600 font-medium">Minggu Ini</p>
        <p class="text-3xl font-bold text-purple-700">{{ $applications->where('created_at', '>=', now()->startOfWeek())->count() }}</p>
    </div>
</div>

<!-- Tabel Pelamar -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pelamar</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Apply</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">CV</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Surat Lamaran</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($applications as $i => $app)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $applications->firstItem() + $i }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8 bg-teal-100 rounded-full flex items-center justify-center">
                                <span class="text-teal-700 font-medium text-sm">
                                    {{ substr($app->user->name, 0, 1) }}
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $app->user->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600">{{ $app->user->email }}</span>
                            {{-- Logo Email yang bisa diklik --}}
                            <a href="mailto:{{ $app->user->email }}?subject=Pendaftaran%20Lowongan%20{{ urlencode($job->judul) }}&body=Yth.%20{{ urlencode($app->user->name) }}%2C%0A%0AKami%20dari%20tim%20{{ urlencode($job->company_name) }}..." 
                               class="p-1.5 text-gray-400 hover:text-teal-600 hover:bg-teal-50 rounded-full transition-colors"
                               title="Kirim Email ke {{ $app->user->name }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $app->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $app->created_at->format('H:i') }} WIB</div>
                    </td>
                    
                    {{-- Kolom CV --}}
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($app->cv_path)
                            <a href="{{ asset('storage/' . $app->cv_path) }}" 
                               target="_blank"
                               class="inline-flex items-center px-3 py-1.5 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 transition-colors gap-1 text-xs font-medium"
                               title="Lihat CV">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                    
                    {{-- Kolom Surat Lamaran --}}
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($app->cover_letter_path)
                            <a href="{{ asset('storage/' . $app->cover_letter_path) }}" 
                               target="_blank"
                               class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition-colors gap-1 text-xs font-medium"
                               title="Lihat Surat Lamaran">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Lihat
                            </a>
                        @else
                            <span class="text-xs text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">Belum ada pelamar</p>
                            <p class="text-gray-400 text-sm">Lowongan ini belum mendapatkan pendaftar</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($applications->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $applications->links() }}
    </div>
    @endif
</div>

<!-- Tombol Kembali -->
<div class="mt-6">
    <a href="{{ route('admin.jobs.index') }}" 
       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Lowongan
    </a>
</div>
@endsection