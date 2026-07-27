@extends('layouts.app-sidebar')

@section('title', 'Daftar Lowongan')
@section('page_title', 'Kelola Lowongan Pekerjaan')

@push('styles')
<style>
    .job-table {
        min-width: 100%;
    }
    @media (max-width: 768px) {
        .job-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }
    .status-badge {
        @apply px-3 py-1 rounded-full text-xs font-medium inline-flex items-center;
    }
</style>
@endpush

@section('content')
<!-- Header dengan Statistik Cepat -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-teal-100 text-teal-600 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Lowongan</p>
                <p class="text-2xl font-bold text-gray-800">{{ $jobs->total() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Published</p>
                <p class="text-2xl font-bold text-gray-800">{{ $jobs->where('is_published', 1)->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Draft</p>
                <p class="text-2xl font-bold text-gray-800">{{ $jobs->where('is_published', 0)->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Closed</p>
                <p class="text-2xl font-bold text-gray-800">{{ $jobs->where('is_published', 2)->count() }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Header dengan Search & Filter -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-2">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Lowongan</h2>
            <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                {{ $jobs->firstItem() ?? 0 }}-{{ $jobs->lastItem() ?? 0 }} dari {{ $jobs->total() }}
            </span>
        </div>
        
        <div class="flex flex-col md:flex-row gap-3">
            <!-- Search Box -->
            <form method="GET" action="{{ route('admin.jobs.index') }}" class="flex flex-col md:flex-row gap-3 w-full">
                <div class="relative flex-grow">
                    <input type="text" 
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari lowongan..." 
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 w-full">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                
                <!-- Filter Status -->
                <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-teal-500 focus:border-teal-500">
                    <option value="">Semua Status</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Draft</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Published</option>
                    <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Closed</option>
                </select>
                
                <!-- Filter Tipe -->
                <select name="tipe" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-teal-500 focus:border-teal-500">
                    <option value="">Semua Tipe</option>
                    <option value="full-time" {{ request('tipe') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                    <option value="part-time" {{ request('tipe') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                    <option value="internship" {{ request('tipe') == 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="freelance" {{ request('tipe') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                </select>
                
                @if(request('search') || request('status') || request('tipe'))
                <a href="{{ route('admin.jobs.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </form>
            
            <!-- Tombol Tambah -->
            <a href="{{ route('admin.jobs.create') }}" 
               class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex items-center justify-center transition-colors whitespace-nowrap">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Lowongan
            </a>
        </div>
    </div>
</div>

<!-- Tabel Lowongan -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <!-- Desktop Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lowongan</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perusahaan</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Pelamar</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($jobs as $job)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        #{{ $job->job_id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($job->foto_path)
                            <div class="flex-shrink-0 h-10 w-10 mr-3">
                                <img class="h-10 w-10 rounded-lg object-cover" 
                                     src="{{ asset('storage/'.$job->foto_path) }}" 
                                     alt="{{ $job->judul }}">
                            </div>
                            @endif
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $job->judul }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($job->tanggal_mulai)->format('d M') }} - 
                                    {{ \Carbon\Carbon::parse($job->tanggal_selesai)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $job->company_name }}</div>
                        <div class="text-xs text-gray-500">{{ $job->lokasi ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-2.5 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium">
                            {{ $job->applications_count ?? 0 }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @php
                        $statusClasses = [
                            0 => 'bg-gray-100 text-gray-800',
                            1 => 'bg-green-100 text-green-800',
                            2 => 'bg-red-100 text-red-800',
                        ];
                        $statusLabels = [
                            0 => 'Draft',
                            1 => 'Published',
                            2 => 'Closed',
                        ];
                        $statusIcons = [
                            0 => '📝',
                            1 => '✅',
                            2 => '❌',
                        ];
                        @endphp
                        <span class="px-3 py-1.5 rounded-full text-xs font-medium {{ $statusClasses[$job->is_published] ?? 'bg-gray-100' }} inline-flex items-center">
                            <span class="mr-1">{{ $statusIcons[$job->is_published] ?? '📄' }}</span>
                            {{ $statusLabels[$job->is_published] ?? 'Unknown' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @php
                        $tipeLabels = [
                            'full-time' => ['label' => 'Full Time', 'class' => 'bg-blue-100 text-blue-800'],
                            'part-time' => ['label' => 'Part Time', 'class' => 'bg-purple-100 text-purple-800'],
                            'internship' => ['label' => 'Internship', 'class' => 'bg-yellow-100 text-yellow-800'],
                            'freelance' => ['label' => 'Freelance', 'class' => 'bg-orange-100 text-orange-800'],
                        ];
                        $tipe = $tipeLabels[$job->tipe] ?? ['label' => $job->tipe, 'class' => 'bg-gray-100'];
                        @endphp
                        <span class="px-2.5 py-1.5 text-xs font-medium rounded-lg {{ $tipe['class'] }}">
                            {{ $tipe['label'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <!-- Tombol Lihat -->
                            <a href="#" class="p-2 text-gray-500 hover:text-teal-600 transition-colors" title="Lihat Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.jobs.edit', $job->job_id) }}" 
                               class="p-2 text-gray-500 hover:text-teal-600 transition-colors" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            
                            <!-- Tombol Pelamar -->
                            <a href="{{ route('admin.jobs.applicants', $job->job_id) }}" 
                               class="p-2 text-gray-500 hover:text-indigo-600 transition-colors" title="Lihat Pelamar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </a>
                            
                            <!-- Tombol Hapus -->
                            <form action="{{ route('admin.jobs.destroy', $job->job_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan {{ $job->judul }}?')" 
                                  class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition-colors" title="Hapus">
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
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">Belum ada lowongan</p>
                            <a href="{{ route('admin.jobs.create') }}" class="text-teal-600 hover:text-teal-700 font-medium">
                                + Tambah Lowongan Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($jobs->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $jobs->links() }}
    </div>
    @endif
</div>

<!-- Export Section (Opsional) -->
<div class="mt-6 flex justify-end">
    <button class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export Data
    </button>
</div>
@endsection

@push('scripts')
<script>
    // Filter functionality (opsional)
    document.querySelector('input[placeholder="Cari lowongan..."]').addEventListener('keyup', function(e) {
        // Implementasi search live
        console.log('Search:', e.target.value);
    });
    
    document.querySelector('select').addEventListener('change', function(e) {
        // Implementasi filter status
        console.log('Filter status:', e.target.value);
    });
</script>
@endpush