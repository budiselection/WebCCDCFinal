@extends('layouts.app-sidebar')

@section('title', 'Daftar Lowongan')

@push('styles')
<style>
    @media(max-width:640px){.job-table{display:block;overflow-x:auto;white-space:nowrap}}
</style>
@endpush

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Lowongan</h2>
    <a href="{{ route('admin.jobs.create') }}"
       class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded shadow">
        + Tambah Lowongan
    </a>
</div>

<!-- Card -->
<div class="bg-white rounded-lg shadow">
    <!-- Desktop Table -->
    <div class="hidden sm:block overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Perusahaan</th>
                    <th class="p-3 text-center">Pelamar</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jobs as $job)
                <tr class="hover:bg-gray-50">
                    <td class="p-3">{{ $job->job_id }}</td>
                    <td class="p-3 font-medium">{{ $job->judul }}</td>
                    <td class="p-3">{{ $job->company_name }}</td>
                    <td class="p-3 text-center">
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full text-xs">
                            {{ $job->applications_count }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        @if($job->is_published)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aktif</span>
                        @else
                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs">Draft</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.jobs.edit', $job->job_id) }}"
                               class="text-teal-600 hover:underline">Edit</a>
                            <a href="{{ route('admin.jobs.applicants', $job->job_id) }}"
                               class="text-indigo-600 hover:underline">Pelamar</a>
                            <form action="{{ route('admin.jobs.destroy', $job->job_id) }}" method="POST"
                                  onsubmit="return confirm('Hapus lowongan ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        Belum ada lowongan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden p-4 space-y-4">
        @forelse($jobs as $job)
        <div class="border rounded-lg p-4 shadow-sm">
            <div class="flex justify-between items-start mb-2">
                <span class="font-semibold text-gray-800">{{ $job->judul }}</span>
                <span class="text-xs px-2 py-1 rounded-full
                    {{ $job->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $job->is_published ? 'Aktif' : 'Draft' }}
                </span>
            </div>
            <div class="text-sm text-gray-600 mb-1">{{ $job->company_name }}</div>
            <div class="text-sm text-gray-600 mb-3">
                Pelamar: <span class="font-medium">{{ $job->applications_count }}</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.jobs.edit', $job->job_id) }}"
                   class="text-teal-600 hover:underline text-sm">Edit</a>
                <a href="{{ route('admin.jobs.applicants', $job->job_id) }}"
                   class="text-indigo-600 hover:underline text-sm">Pelamar</a>
                <form action="{{ route('admin.jobs.destroy', $job->job_id) }}" method="POST"
                      onsubmit="return confirm('Hapus lowongan ini?')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500 py-6">Belum ada lowongan.</div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($jobs->hasPages())
    <div class="p-4 border-t bg-gray-50">
        {{ $jobs->links() }}
    </div>
    @endif
</div>
@endsection