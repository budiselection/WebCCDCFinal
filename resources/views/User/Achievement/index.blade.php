@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold flex items-center gap-2">
            📂 Capaian / Project
        </h3>
        <div class="flex space-x-2">
            <a href="{{ route('user.achievements.create') }}" 
               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
               + Tambah Project
            </a>
            <button id="gridBtn" class="px-3 py-1 bg-gray-200 rounded-l">🔲 Grid</button>
            <button id="listBtn" class="px-3 py-1 bg-gray-200 rounded-r">📋 List</button>
        </div>
    </div>

    {{-- Cek jika belum ada project --}}
    @if ($achievements->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg text-yellow-800 text-center">
            Belum ada project yang ditambahkan.
        </div>
    @else

    {{-- GRID VIEW --}}
    <div id="gridView" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($achievements as $achievement)
        <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
            <h4 class="font-bold text-lg">{{ $achievement->title }}</h4>
            <p class="text-sm text-gray-500 mt-1">{{ $achievement->description ?? '-' }}</p>

            <div class="mt-2 text-sm text-gray-700">
                <span class="font-semibold">Semester:</span> {{ $achievement->semester ?? '-' }}
            </div>

            @if($achievement->link)
                <a href="{{ $achievement->link }}" target="_blank" 
                   class="mt-3 block text-center bg-purple-500 hover:bg-purple-600 text-white px-3 py-2 rounded-lg transition">
                   🔗 Demo / Bukti
                </a>
            @endif

            {{-- ACTION BUTTONS --}}
            <div class="mt-4 flex space-x-2">
                <a href="{{ route('user.achievements.edit', $achievement->id) }}" 
                   class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded">Edit</a>
                <form action="{{ route('user.achievements.destroy', $achievement->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin hapus project ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- LIST VIEW --}}
    <div id="listView" class="hidden space-y-4">
        @foreach ($achievements as $achievement)
        <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
            <div class="flex justify-between items-start">
                <div>
                    <h4 class="text-lg font-bold">{{ $achievement->title }}</h4>
                    <p class="text-gray-600">{{ $achievement->description ?? '-' }}</p>
                    <p class="text-sm text-gray-700 mt-2">
                        <span class="font-semibold">Semester:</span> {{ $achievement->semester ?? '-' }}
                    </p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('user.achievements.edit', $achievement->id) }}" 
                       class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded">Edit</a>
                    <form action="{{ route('user.achievements.destroy', $achievement->id) }}" method="POST" 
                          onsubmit="return confirm('Yakin hapus project ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded">Hapus</button>
                    </form>
                </div>
            </div>

            @if($achievement->link)
                <a href="{{ $achievement->link }}" target="_blank" 
                   class="mt-3 inline-block bg-purple-500 hover:bg-purple-600 text-white px-3 py-2 rounded-lg transition">
                   🔗 Demo / Bukti
                </a>
            @endif
        </div>
        @endforeach
    </div>

    @endif
</div>

{{-- SCRIPT SWITCH GRID/LIST --}}
<script>
    const gridBtn = document.getElementById('gridBtn');
    const listBtn = document.getElementById('listBtn');
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');

    gridBtn.addEventListener('click', () => {
        gridView.classList.remove('hidden');
        listView.classList.add('hidden');
    });

    listBtn.addEventListener('click', () => {
        listView.classList.remove('hidden');
        gridView.classList.add('hidden');
    });
</script>
@endsection
