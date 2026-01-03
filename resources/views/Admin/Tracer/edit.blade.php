@extends('layouts.app-sidebar')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow mt-6">
  <h2 class="text-xl font-semibold mb-4">Atur Jadwal Tracer Study</h2>

  <form method="POST" action="{{ route('admin.tracer.update') }}">
    @csrf @method('PUT')

    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700">Buka tanggal & jam</label>
      <input type="datetime-local" name="open_at"
             value="{{ old('open_at', \Carbon\Carbon::parse($set->open_at)->format('Y-m-d\TH:i')) }}"
             class="w-full p-2 border rounded-lg" required>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700">Tutup tanggal & jam</label>
      <input type="datetime-local" name="close_at"
             value="{{ old('close_at', \Carbon\Carbon::parse($set->close_at)->format('Y-m-d\TH:i')) }}"
             class="w-full p-2 border rounded-lg" required>
    </div>

    <div class="mb-6">
      <label class="inline-flex items-center">
        <input type="checkbox" name="is_open" value="1" class="mr-2" {{ $set->is_open ? 'checked' : '' }}>
        <span class="text-sm text-gray-700">Buka sekarang</span>
      </label>
    </div>

    <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
      Simpan Jadwal
    </button>
  </form>

  @if(session('success'))
    <p class="text-green-600 text-sm mt-3">{{ session('success') }}</p>
  @endif
</div>
@endsection