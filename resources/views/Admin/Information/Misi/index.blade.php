@extends('layouts.app-sidebar')

@section('title', 'Misi - CCDC')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Misi</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.misi.edit') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Misi
            </a>
            <form action="{{ route('admin.misi.toggle') }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                    {{ $misi->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center justify-between">
            <span>✅ {{ session('success') }}</span>
            <button type="button" class="text-green-700" onclick="this.parentElement.remove()">✖</button>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center gap-2 text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="font-medium">Misi CCDC</span>
                @if($misi->is_active)
                    <span class="ml-2 bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Aktif</span>
                @else
                    <span class="ml-2 bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">Tidak Aktif</span>
                @endif
            </div>
        </div>
        
        <div class="p-6">
            @if($misi->image_path)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $misi->image_path) }}" alt="Misi Image" class="max-h-64 w-auto rounded-lg border">
                </div>
            @endif

            <div class="mb-4">
                <h2 class="text-xl font-semibold text-gray-800 mb-3">{{ $misi->title }}</h2>
                <div class="prose max-w-none bg-gray-50 p-6 rounded-lg">
                    {!! $misi->teks !!}
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex items-center text-sm text-gray-500">
                @if($misi->admin)
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-bold">
                            {{ strtoupper(substr($misi->admin->name, 0, 1)) }}
                        </div>
                        <span>Diperbarui oleh: <span class="font-medium">{{ $misi->admin->name }}</span></span>
                    </div>
                @endif
                <span class="ml-auto">Terakhir diperbarui: {{ $misi->updated_at ? $misi->updated_at->format('d M Y H:i') : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection