@extends('layouts.app-sidebar')

@section('content')

<div class="max-w-6xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold text-teal-700">Daftar Event</h1>
        
        <a href="{{ route('admin.events.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">
            + Tambah Event
        </a>
    </div>

    <table class="w-full border rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Judul</th>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Lokasi</th>
                <th class="p-3 text-left">Kuota</th>
                <th class="p-3 text-left">Online?</th>
                <th class="p-3 text-left">Published?</th>
                <th class="p-3 text-left">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($events as $event)
            <tr class="border-b">
                <td class="p-3">{{ $event->judul }}</td>

                <!-- Format tanggal -->
                <td class="p-3">
                    {{ \Carbon\Carbon::parse($event->tgl_mulai)->format('d M Y') }}
                    -
                    {{ \Carbon\Carbon::parse($event->tgl_selesai)->format('d M Y') }}
                </td>

                <td class="p-3">{{ $event->lokasi }}</td>

                <td class="p-3">{{ $event->kuota }}</td>

                <td class="p-3">
                    @if ($event->is_online)
                        <span class="text-green-600 font-semibold">Online</span>
                    @else
                        <span class="text-gray-600">Offline</span>
                    @endif
                </td>

                <td class="p-3">
                    @if ($event->is_published)
                        <span class="text-green-600 font-semibold">Published</span>
                    @else
                        <span class="text-red-600 font-semibold">Hidden</span>
                    @endif
                </td>

                <td class="p-3 flex gap-2">
                    <a href="{{ route('admin.events.edit', $event->event_id) }}"
                       class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                       Edit
                    </a>

                    <a href="{{ route('admin.events.participants', $event->event_id) }}"
                        class="px-3 py-1 bg-purple-500 text-white rounded hover:bg-purple-600">
                        Peserta ({{ $event->registrations_count ?? 0 }})
                    </a>
                    
                    <form action="{{ route('admin.events.destroy', $event->event_id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>

@endsection
