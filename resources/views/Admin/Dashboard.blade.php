@extends('layouts.app-sidebar')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
{{-- Statistik angka --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
  <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
    <h2 class="text-sm font-semibold text-gray-500">Total Mahasiswa</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalMahasiswa, 0, ',', '.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
    <h2 class="text-sm font-semibold text-gray-500">Total Alumni</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalAlumni, 0, ',', '.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
    <h2 class="text-sm font-semibold text-gray-500">Lowongan Aktif</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($lowonganAktif, 0, ',', '.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
    <h2 class="text-sm font-semibold text-gray-500">Event Mendatang</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($eventMendatang, 0, ',', '.') }}</p>
  </div>
</div>

{{-- Statistik Chart + Aktivitas --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Statistik Pendaftar Lowongan</h3>
    <canvas id="jobsChart" height="120"></canvas>
  </div>

  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Aktivitas Terbaru</h3>
    <ul class="divide-y divide-gray-100 text-sm">
      @forelse ($aktivitas as $activity)
        <li class="py-2">{!! $activity['message'] !!}</li>
      @empty
        <li class="py-2 text-gray-400">Belum ada aktivitas terbaru</li>
      @endforelse
    </ul>
  </div>
</div>

{{-- Lowongan terbaru --}}
<div class="mt-6 bg-white p-6 rounded-xl shadow w-full overflow-hidden">
  <div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">Lowongan Terbaru</h3>
    <a href="#"
       class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">
       Kelola Lowongan
    </a>
  </div>

  <div class="overflow-x-auto -mx-6">
    <table class="min-w-full border border-gray-200 text-sm">
      <thead class="bg-gray-50 text-gray-600">
        <tr>
          <th class="px-4 py-2 border">#</th>
          <th class="px-4 py-2 border text-left">Posisi</th>
          <th class="px-4 py-2 border text-left">Perusahaan</th>
          <th class="px-4 py-2 border text-center">Deadline</th>
          <th class="px-4 py-2 border text-center">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse ($lowonganTerbaru as $i => $job)
        <tr>
          <td class="px-4 py-2 border text-center">{{ $i+1 }}</td>
          <td class="px-4 py-2 border">{{ $job->judul }}</td>
          <td class="px-4 py-2 border">{{ $job->company_name }}</td>
          <td class="px-4 py-2 border text-center">{{ \Carbon\Carbon::parse($job->tanggal_selesai)->format('d/m/Y') }}</td>
          <td class="px-4 py-2 border text-center">
            @if($job->is_published)
              <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Aktif</span>
            @else
              <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Draft</span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="px-4 py-2 text-center text-gray-400">Tidak ada data</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Chart Script --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('jobsChart').getContext('2d');

    const labels = @json($labels);
    const applicants = @json($applicants);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Pelamar',
                data: applicants,
                backgroundColor: 'rgba(13, 148, 136, 0.6)',
                borderColor: 'rgba(13, 148, 136, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endsection
