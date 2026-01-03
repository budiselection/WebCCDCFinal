@extends('layouts.app-sidebar')

@section('title', 'Peserta - ' . ($event->judul ?? 'Event'))

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-teal-700">Daftar Peserta</h1>
                <p class="text-gray-600 mt-1">{{ $event->judul ?? 'Event' }}</p>
                <div class="flex items-center gap-4 mt-3 text-sm">
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded">
                        Terdaftar: {{ $participants->where('status', 'registered')->count() }}
                    </span>
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded">
                        Hadir: {{ $participants->where('status', 'attended')->count() }}
                    </span>
                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded">
                        Total: {{ $participants->count() }}/{{ $event->kuota }}
                    </span>
                </div>
            </div>
            
            <!-- Di bagian header (setelah tombol kembali) -->
<div class="flex gap-3">
    <a href="{{ route('admin.events.index') }}"
       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        ← Kembali
    </a>
    
    <!-- Tombol Export Excel -->
    <a href="{{ route('admin.events.export.attendance', $event->event_id) }}"
       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Export Excel
    </a>
</div>
            
        </div>
        
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded border border-red-300">
            {{ session('error') }}
        </div>
    @endif

    <!-- Participants List -->
    <div class="space-y-3">
        @forelse($participants as $participant)
        <div class="bg-white p-4 rounded-lg border hover:shadow transition">
            <div class="flex justify-between items-center">
                <!-- Info Peserta -->
                <div class="flex-1">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                            <span class="text-teal-700 font-bold">
                                {{ substr($participant->name ?? 'GU', 0, 2) }}
                            </span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $participant->name ?? 'Guest' }}</h3>
                            <p class="text-gray-600 text-sm">{{ $participant->email ?? 'No email' }}</p>
                            <p class="text-gray-500 text-xs mt-1">
                                Daftar: {{ \Carbon\Carbon::parse($participant->created_at)->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Status Dropdown -->
                <form action="{{ route('admin.events.participants.update', ['eventId' => $event->event_id, 'regId' => $participant->reg_id]) }}" 
                      method="POST">
                    @csrf
                    @method('PUT')
                    <select name="status" 
                            onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded border text-sm focus:ring-2 focus:ring-teal-600
                                   {{ $participant->status === 'registered' ? 'bg-blue-100 text-blue-800 border-blue-300' : 
                                      ($participant->status === 'attended' ? 'bg-green-100 text-green-800 border-green-300' : 
                                      'bg-red-100 text-red-800 border-red-300') }}">
                        <option value="registered" {{ $participant->status === 'registered' ? 'selected' : '' }}>
                            Terdaftar
                        </option>
                        <option value="attended" {{ $participant->status === 'attended' ? 'selected' : '' }}>
                            Hadir
                        </option>
                        <option value="cancelled" {{ $participant->status === 'cancelled' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-8 rounded-lg border text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <p class="mt-4 text-lg text-gray-600">Belum ada peserta yang mendaftar</p>
        </div>
        @endforelse
    </div>

</div>
@endsection