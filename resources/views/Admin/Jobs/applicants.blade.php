@extends('layouts.app-sidebar')
@section('content')
<a href="{{ route('admin.jobs.export_applicants', $job->job_id) }}" 
   class="px-4 py-2 bg-emerald-600 text-white rounded-lg">
   📥 Export Excel
</a>
<h2 class="text-xl font-semibold mb-4">Pelamar: {{ $job->judul }}</h2>

<table class="min-w-full text-sm bg-white rounded shadow">
  <thead class="bg-gray-50">
    <tr>
      <th class="p-3">#</th>
      <th class="p-3">Nama</th>
      <th class="p-3">Email</th>
      <th class="p-3">Tanggal Apply</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($applications as $i => $app)
    <tr class="border-t">
      <td class="p-3">{{ $i+1 }}</td>
      <td class="p-3">{{ $app->user->name }}</td>
      <td class="p-3">{{ $app->user->email }}</td>
      <td class="p-3">{{ $app->created_at->format('d M Y H:i') }}</td>
      <td class="p-3">
        <a href="#" class="text-teal-600">Detail</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="mt-4">{{ $applications->links() }}</div>
@endsection
