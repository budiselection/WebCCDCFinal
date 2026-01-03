@extends('layouts.app')

@section('title', 'Incubator Talents')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

  <!-- Header -->
  <div class="mb-8 text-center">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Incubator Talents</h1>
    <p class="text-gray-500 text-lg">Showcase project, hard skill, dan soft skill mahasiswa & alumni</p>
  </div>

  <!-- Filter & Search -->
  <form method="GET" action="{{ route('talent.index') }}" class="flex flex-wrap gap-3 justify-center mb-8">
    <input type="text" name="search" value="{{ request('search') }}" 
      placeholder="Cari nama atau jurusan..."
      class="border border-gray-200 rounded-lg px-4 py-2 w-64 focus:ring-2 focus:ring-teal-300 focus:outline-none">

    <input type="text" name="skill" value="{{ request('skill') }}" 
      placeholder="Cari skill..."
      class="border border-gray-200 rounded-lg px-4 py-2 w-56 focus:ring-2 focus:ring-teal-300 focus:outline-none">

    <select name="type" class="border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-300">
      <option value="">Semua Tipe</option>
      <option value="hard" {{ request('type') === 'hard' ? 'selected' : '' }}>Hard Skill</option>
      <option value="soft" {{ request('type') === 'soft' ? 'selected' : '' }}>Soft Skill</option>
    </select>

    <button type="submit" 
      class="bg-teal-500 hover:bg-teal-600 text-white px-5 py-2 rounded-lg transition">
      Filter
    </button>
  </form>

  <!-- Daftar Talent -->
  @forelse($users as $user)
  <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-6 mb-8">
    <div class="flex flex-col md:flex-row gap-6">
      
      <!-- Avatar -->
      <div class="w-24 h-24 rounded-full bg-teal-100 flex items-center justify-center text-2xl font-semibold text-teal-600">
        {{ strtoupper(substr($user->name, 0, 2)) }}
      </div>

      <!-- Info -->
      <div class="flex-1">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $user->name }}</h2>
        <p class="text-teal-600 font-medium mb-4">{{ $user->role ?? 'Mahasiswa' }}</p>

        <!-- Hard Skills -->
        @php $hardSkills = $user->skills->where('type', 'hard'); @endphp
        @if($hardSkills->count())
          <div class="flex flex-wrap gap-2 mb-3">
            @foreach($hardSkills as $skill)
              <span class="bg-teal-100 text-teal-700 px-3 py-1 rounded-full text-sm">{{ $skill->name }}</span>
            @endforeach
          </div>
        @endif

        <!-- Soft Skills -->
        @php $softSkills = $user->skills->where('type', 'soft'); @endphp
        @if($softSkills->count())
          <div class="flex flex-wrap gap-2 mb-4">
            @foreach($softSkills as $skill)
              <span class="border border-teal-200 text-teal-700 px-3 py-1 rounded-full text-sm">{{ $skill->name }}</span>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <!-- Projects -->
    @if($user->achievements->count())
    <div class="mt-6 border-t border-gray-200 pt-6">
      <div class="flex justify-between items-center mb-3">
        <h3 class="text-lg font-semibold text-gray-800">Project</h3>
        <span class="text-sm text-gray-400">{{ $user->achievements->count() }} total</span>
      </div>

      <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-teal-300 scrollbar-track-gray-100">
        @foreach($user->achievements as $project)
        <div class="min-w-[260px] bg-teal-50 border border-teal-100 rounded-xl p-4 hover:shadow-md transition-all">
          <h4 class="font-semibold text-gray-800 mb-1">{{ $project->title }}</h4>
          <p class="text-gray-600 text-sm mb-3">{{ $project->description }}</p>

          <div class="flex gap-2 mb-3">
            @foreach(explode(',', $project->semester ?? '') as $tag)
              <span class="border text-xs px-2 py-1 rounded">{{ trim($tag) }}</span>
            @endforeach
          </div>

          <div class="flex justify-between items-center">
            <button 
              onclick="openModal(`{{ $project->title }}`, `{{ $project->description }}`, `{{ $project->link ?? '#' }}`)" 
              class="text-teal-600 text-sm hover:underline">
              Detail
            </button>
            <a href="{{ $project->link ?? '#' }}" target="_blank" 
              class="bg-teal-500 hover:bg-teal-600 text-white text-sm px-3 py-1 rounded transition">
              Demo
            </a>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
  @empty
  <div class="text-center text-gray-500 mt-12">
    <p>Tidak ada talent yang ditemukan.</p>
  </div>
  @endforelse
</div>

<!-- Modal -->
<div id="detailModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl p-8 relative border border-gray-100">
    <button id="closeModal" class="absolute top-4 right-4 text-gray-500 hover:text-teal-500 text-2xl leading-none transition">×</button>
    <div class="text-center">
      <h2 id="modalTitle" class="text-3xl font-bold text-gray-800 mb-3">Judul Project</h2>
      <p id="modalDescription" class="text-gray-600 mb-8 text-base leading-relaxed">Deskripsi project akan tampil di sini.</p>
      <div class="flex justify-center gap-6">
        <button id="btnKembali" class="border border-teal-200 px-6 py-2 rounded-lg text-teal-700 font-medium hover:bg-teal-50 transition">
          Kembali
        </button>
        <a id="btnDemo" href="#" target="_blank" class="bg-teal-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-teal-600 transition">
          Demo
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  const modal = document.getElementById('detailModal');
  const closeModal = document.getElementById('closeModal');
  const btnKembali = document.getElementById('btnKembali');

  function openModal(title, description, link) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalDescription').textContent = description;
    document.getElementById('btnDemo').href = link || '#';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModalFn() {
    modal.classList.add('hidden');
  }

  closeModal.addEventListener('click', closeModalFn);
  btnKembali.addEventListener('click', closeModalFn);
</script>
@endsection
