@extends('layouts.app-sidebar') {{-- atau layouts.app-sidebar --}}

@section('title','Dashboard Lowongan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Lowongan Aktif</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalActiveVacancies,0,',','.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Draft</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalDraftVacancies,0,',','.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Total Pelamar</h2>
    <p class="mt-2 text-3xl font-bold text-teal-700">{{ number_format($totalApplicantsCount,0,',','.') }}</p>
  </div>
  <div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-sm text-gray-500">Top Lowongan</h2>
    <p class="mt-2 text-lg font-semibold text-teal-700">{{ $topVacancy->judul ?? '—' }} <span class="text-sm text-gray-500">({{ $topVacancy->applications_count ?? 0 }} pelamar)</span></p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Statistik Pendaftar</h3>
    <canvas id="jobsChart" height="140"></canvas>
  </div>

  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold mb-4">Aktivitas Terbaru</h3>
    <ul class="divide-y divide-gray-100 text-sm">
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
    @foreach($latestJobs as $job)
      <div class="p-4 border rounded">
        <div class="font-semibold">{{ $job->judul }}</div>
        <div class="text-xs text-gray-500">{{ $job->company_name }} — {{ $job->created_at->diffForHumans() }}</div>
      </div>
    @endforeach
  </div>
</div>

{{-- Chart.js (CDN quick test) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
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
        options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
    });
});
</script>
@endsection
