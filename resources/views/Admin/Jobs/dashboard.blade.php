@extends('layouts.app-sidebar')

@section('title','Dashboard Lowongan')
@section('page_title','Dashboard Lowongan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Lowongan Aktif</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalActiveVacancies) }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Draft</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalDraftVacancies) }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Total Pelamar</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalApplicantsCount) }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Top Lowongan</h2>
    @if($topVacancy)
      <p class="mt-2 text-lg font-semibold text-teal-700">{{ $topVacancy->judul }} <span class="text-sm text-gray-500">({{ $topVacancy->applications_count ?? 0 }} pelamar)</span></p>
    @else
      <p class="mt-2 text-lg font-semibold text-gray-400">—</p>
    @endif
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Statistik Pendaftar</h3>
    @if(count($chartLabels) > 0)
      <canvas id="jobsChart" height="140"></canvas>
    @else
      <div class="h-40 flex items-center justify-center bg-gray-50 rounded-lg">
        <p class="text-gray-400">Belum ada data pelamar</p>
      </div>
    @endif
  </div>

  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Aktivitas Terbaru</h3>
    <ul class="divide-y divide-gray-100 text-sm max-h-80 overflow-y-auto">
      @forelse($activities as $act)
        <li class="py-3">
          <div class="text-sm">{!! $act['message'] !!}</div>
          <div class="text-xs text-gray-400 mt-1">{{ $act['time_human'] }}</div>
        </li>
      @empty
        <li class="py-3 text-gray-400">Belum ada aktivitas</li>
      @endforelse
    </ul>
  </div>
</div>

<div class="mt-6 bg-white p-6 rounded-xl shadow">
  <h3 class="text-lg font-semibold mb-4">Lowongan Terbaru</h3>
  <div class="grid md:grid-cols-2 gap-4">
    @forelse($latestJobs as $job)
      <div class="p-4 border rounded hover:shadow transition">
        <div class="font-semibold">{{ $job->judul }}</div>
        <div class="text-xs text-gray-500 mt-1">{{ $job->company_name }} — {{ $job->created_at->diffForHumans() }}</div>
      </div>
    @empty
      <div class="col-span-2 text-center py-4 text-gray-400">Belum ada lowongan terbaru</div>
    @endforelse
  </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(count($chartLabels) > 0)
    const ctx = document.getElementById('jobsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Jumlah Pelamar',
                data: @json($chartData),
                backgroundColor: 'rgba(14,165,145,0.7)',
                borderColor: 'rgba(14,165,145,1)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            }, 
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
    @endif
});
</script>
@endsection