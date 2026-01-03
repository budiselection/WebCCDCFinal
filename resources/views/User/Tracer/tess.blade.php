@extends('layouts.app')

@section('content')
<body class="bg-gray-100 font-sans text-gray-800 flex flex-col min-h-screen">

{{-- HEADER --}}
<header class="bg-teal-700 text-white py-6 text-center shadow">
  <h1 class="text-3xl font-bold">Tracer Study Alumni</h1>
  <p class="text-gray-200 mt-2">Lengkapi data tracer study untuk mendukung pengembangan kampus</p>
</header>

{{-- LABEL + PROGRESS BAR --}}
@if(isset($open) && $open)
<div class="max-w-6xl mx-auto px-4 py-3">
  <div class="flex justify-between items-center mb-1">
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
      <i class="fas fa-clock mr-1"></i> In Progress
    </span>
    <span class="text-sm font-semibold text-gray-700">{{ $pct }}%</span>
  </div>
  <div class="w-full bg-gray-200 rounded-full h-2.5">
    <div class="bg-teal-600 h-2.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $pct }}%"></div>
  </div>
  <p class="text-right text-xs text-gray-600 mt-1">{{ $done }}/{{ $total }} bagian selesai</p>
</div>
@endif

{{-- SECTION INDICATOR --}}
<div class="max-w-4xl mx-auto px-4 py-2 text-sm text-gray-600">
  Bagian: <span class="font-semibold">{{ $section }}</span> ({{ $done }}/{{ $total }} selesai)
</div>

<main class="flex-grow max-w-4xl mx-auto px-4 py-8">
  <form method="POST" action="{{ route('user.submit', ['section' => $section]) }}"
        onsubmit="this.querySelector('button[type=submit]').disabled=true">
    @csrf

    {{-- SECTION A -------------------------------------------------------- --}}
    @if($section === 'A')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">A. IDENTITAS & KONDISI AWAL</h2>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
          <div class="flex items-center">
            <i class="fas fa-info-circle text-blue-500 text-lg mr-3"></i>
            <div>
              <h3 class="text-sm font-medium text-blue-800">Data dari Profil Anda</h3>
              <p class="text-sm text-blue-700">Data yang sudah terisi otomatis dapat diedit jika diperlukan</p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($questions as $question)
            @php
              $autoFillValue = ''; $isAutoFilled = false; $fieldType = 'text';
              switch($question->code) {
                case 'A1': $autoFillValue = $user->name ?? ''; $isAutoFilled = true; break;
                case 'A2': $autoFillValue = $user->nim ?? ''; $isAutoFilled = true; break;
                case 'A3': $autoFillValue = $user->nomor_ijazah ?? ''; $isAutoFilled = false; break;
                case 'A4': $autoFillValue = $user->jurusan ?? ''; $isAutoFilled = true; break;
                case 'A5': $autoFillValue = $user->graduation_year ?? ''; $isAutoFilled = true; break;
                case 'A6': $autoFillValue = $user->domisili ?? ''; $isAutoFilled = false; break;
                case 'A7': $autoFillValue = $user->email ?? ''; $isAutoFilled = true; $fieldType = 'email'; break;
                case 'A8': $autoFillValue = $user->media_sosial ?? ''; $isAutoFilled = false; break;
              }
              $finalValue = old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? $autoFillValue);
            @endphp
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-sm font-medium text-gray-700">
                  {{ $question->question }}
                  @if($question->is_required) <span class="text-red-500">*</span> @endif
                </label>
                @if($isAutoFilled)
                  <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                    <i class="fas fa-user-circle mr-1"></i>Auto
                  </span>
                @endif
              </div>
              <input type="{{ $fieldType }}" name="question_{{ $question->question_id }}" value="{{ $finalValue }}"
                     class="w-full p-3 rounded-lg border {{ $isAutoFilled ? 'border-blue-300 bg-blue-50' : 'border-gray-300' }} focus:ring-2 focus:ring-teal-500"
                     @required($question->is_required)>
              @error('question_'.$question->question_id)
                <p class="text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
          @endforeach
        </div>

        <div class="mt-8 flex justify-end">
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Status Saat Ini <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
        <a href="{{ route('user.tracer.export') }}" class="bg-green-600 text-white px-4 py-2 rounded">
          <i class="fas fa-file-excel mr-2"></i>Export Excel
        </a>
      </section>

    {{-- SECTION B -------------------------------------------------------- --}}
    @elseif($section === 'B')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">B. STATUS SAAT INI</h2>
        @foreach($questions as $question)
          <div class="space-y-4">
            <label class="block text-lg font-medium text-gray-900 mb-4">
              {{ $question->question }} <span class="text-red-500">*</span>
            </label>
            <div class="space-y-3">
              @foreach([
                'Bekerja' => 'Bekerja penuh-waktu → lanjut ke bagian C1',
                'Wiraswasta' => 'Wirausaha → lanjut ke bagian C2',
                'Melanjutkan Studi' => 'Studi lanjut → lanjut ke bagian C3',
                'Belum Bekerja' => 'Belum bekerja / sedang mencari kerja → lanjut ke bagian C4'
              ] as $value => $label)
                <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                  <input type="radio" name="question_{{ $question->question_id }}" value="{{ $value }}"
                         class="mt-1 text-teal-600 focus:ring-teal-500"
                         @required($question->is_required)
                         {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == $value ? 'checked' : '' }}>
                  <div class="ml-3 flex-1">
                    <span class="font-medium text-gray-900">{{ $value }}</span>
                    <p class="text-sm text-gray-600 mt-1">{{ $label }}</p>
                  </div>
                </label>
              @endforeach
            </div>
          </div>
        @endforeach

        <div class="mt-8 flex justify-between">
          <a href="{{ route('user.section', ['section' => 'A']) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Identitas
          </a>
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Detail <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </section>

    {{-- SECTION C1 ------------------------------------------------------- --}}
    @elseif($section === 'C1')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">C1. RINCIAN PEKERJAAN PENUH-WAKTU</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($questions as $question)
            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">
                {{ $question->question }}
                @if($question->is_required) <span class="text-red-500">*</span> @endif
              </label>

              {{-- Gaji --}}
              @if(in_array($question->code, ['C1_7','C1_8']))
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Range Gaji</option>
                  <option value="<3 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '<3 jt' ? 'selected' : '' }}>&lt; Rp 3 juta</option>
                  <option value="3-5 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '3-5 jt' ? 'selected' : '' }}>Rp 3-5 juta</option>
                  <option value="5-8 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '5-8 jt' ? 'selected' : '' }}>Rp 5-8 juta</option>
                  <option value="8-12 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '8-12 jt' ? 'selected' : '' }}>Rp 8-12 juta</option>
                  <option value="12-15 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '12-15 jt' ? 'selected' : '' }}>Rp 12-15 juta</option>
                  <option value=">15 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '>15 jt' ? 'selected' : '' }}>&gt; Rp 15 juta</option>
                </select>

              {{-- Skala 1-5 --}}
              @elseif(in_array($question->code, ['C1_9','C1_10']))
               <div x-data="{ selected: {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '0') }}, open: false }" class="relative">
    
    {{-- Hidden radio inputs --}}
    @for($i = 1; $i <= 5; $i++)
        <input type="radio" 
               name="question_{{ $question->question_id }}" 
               value="{{ $i }}" 
               x-model="selected"
               class="hidden"
               {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == $i ? 'checked' : '' }}
               @required($question->is_required)>
    @endfor
    
    {{-- Dropdown Trigger --}}
    <button type="button" 
            @click="open = !open"
            :class="selected ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 text-gray-400'"
            class="w-full min-h-[60px] px-4 py-3 border-2 rounded-lg text-left flex items-center justify-between transition-all duration-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
        
        <div class="flex-1">
            <div x-show="selected" class="flex items-center space-x-3">
                <span class="font-bold text-xl text-teal-600" x-text="selected"></span>
                <span class="font-medium" x-text="
                    selected == 1 ? 'Sangat Tidak Sesuai' :
                    selected == 2 ? 'Tidak Sesuai' :
                    selected == 3 ? 'Netral' :
                    selected == 4 ? 'Sesuai' :
                    selected == 5 ? 'Sangat Sesuai' : ''
                "></span>
            </div>
            <div x-show="!selected" class="text-gray-500">
                Pilih penilaian...
            </div>
        </div>
        
        <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    
    {{-- Dropdown Menu --}}
    <div x-show="open" 
         @click.outside="open = false" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
        
        @for($i = 1; $i <= 5; $i++)
            <button type="button"
                    @click="selected = {{ $i }}; open = false"
                    :class="selected == {{ $i }} ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50 text-gray-700'"
                    class="w-full px-4 py-3 flex items-center space-x-3 border-b border-gray-100 last:border-b-0 transition-colors duration-150">
                
                <div :class="selected == {{ $i }} ? 'bg-teal-600 text-white' : 'bg-gray-100 text-gray-600'" 
                     class="w-10 h-10 rounded-full flex items-center justify-center font-bold">
                    {{ $i }}
                </div>
                
                <div class="text-left">
                    <div class="font-medium">
                        @if($i == 1) Sangat Tidak Sesuai
                        @elseif($i == 2) Tidak Sesuai
                        @elseif($i == 3) Netral
                        @elseif($i == 4) Sesuai
                        @elseif($i == 5) Sangat Sesuai
                        @endif
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        @if($i == 1) Pilihan terendah
                        @elseif($i == 2) Kurang sesuai
                        @elseif($i == 3) Rata-rata
                        @elseif($i == 4) Cukup sesuai
                        @elseif($i == 5) Pilihan tertinggi
                        @endif
                    </div>
                </div>
                
                <div class="ml-auto">
                    <svg x-show="selected == {{ $i }}" class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </button>
        @endfor
        
        {{-- Clear selection --}}
        <button type="button"
                @click="selected = 0; open = false"
                x-show="selected"
                class="w-full px-4 py-2 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 border-t border-gray-100 transition-colors duration-150 flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Hapus pilihan
        </button>
    </div>
</div>

{{-- Error message --}}
@error('question_'.$question->question_id)
    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror

              {{-- Saran --}}
              @elseif($question->code === 'C1_15')
                <textarea name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500 h-24" placeholder="Masukkan saran (maks. 300 karakter)" @required($question->is_required)>{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}</textarea>

              {{-- Text biasa --}}
              @else
                <input type="text" name="question_{{ $question->question_id }}" value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
              @endif

              @error('question_'.$question->question_id)
                <p class="text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
          @endforeach
        </div>

        <div class="mt-8 flex justify-between">
          <a href="{{ route('user.section', ['section' => 'B']) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Status
          </a>
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Evaluasi <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </section>

    {{-- SECTION C2 ------------------------------------------------------- --}}
    @elseif($section === 'C2')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">C2. WIRAUSAHA</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($questions as $question)
            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">
                {{ $question->question }}
                @if($question->is_required) <span class="text-red-500">*</span> @endif
              </label>

              @if($question->code === 'C2_6')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Range Omset</option>
                  <option value="<2 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '<2 jt' ? 'selected' : '' }}>&lt; Rp 2 juta</option>
                  <option value="2-6 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '2-6 jt' ? 'selected' : '' }}>Rp 2-6 juta</option>
                  <option value="6-10 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '6-10 jt' ? 'selected' : '' }}>Rp 6-10 juta</option>
                  <option value="10-14 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '10-14 jt' ? 'selected' : '' }}>Rp 10-14 juta</option>
                  <option value="14-18 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '14-18 jt' ? 'selected' : '' }}>Rp 14-18 juta</option>
                  <option value=">18 jt" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '>18 jt' ? 'selected' : '' }}>&gt; Rp 18 juta</option>
                </select>
              @elseif($question->code === 'C2_4')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Bentuk Usaha</option>
                  <option value="Pemilik Tunggal" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Pemilik Tunggal' ? 'selected' : '' }}>Pemilik Tunggal</option>
                  <option value="Kemitraan" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Kemitraan' ? 'selected' : '' }}>Kemitraan</option>
                  <option value="PT" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'PT' ? 'selected' : '' }}>PT</option>
                  <option value="CV" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'CV' ? 'selected' : '' }}>CV</option>
                </select>
              @elseif($question->code === 'C2_5')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Jumlah Karyawan</option>
                  <option value="1-4" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '1-4' ? 'selected' : '' }}>1-4 orang</option>
                  <option value="5-9" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '5-9' ? 'selected' : '' }}>5-9 orang</option>
                  <option value="10-19" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '10-19' ? 'selected' : '' }}>10-19 orang</option>
                  <option value="20-49" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '20-49' ? 'selected' : '' }}>20-49 orang</option>
                  <option value="50+" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == '50+' ? 'selected' : '' }}>50+ orang</option>
                </select>
              @elseif($question->code === 'C2_7')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Hubungan Bidang</option>
                  <option value="Ya" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Ya' ? 'selected' : '' }}>Ya</option>
                  <option value="Tidak" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
              @else
                <input type="text" name="question_{{ $question->question_id }}" value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
              @endif

              @error('question_'.$question->question_id)
                <p class="text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
          @endforeach
        </div>

        <div class="mt-8 flex justify-between">
          <a href="{{ route('user.section', ['section' => 'B']) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Status
          </a>
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Evaluasi <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </section>

    {{-- SECTION C3 ------------------------------------------------------- --}}
    @elseif($section === 'C3')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">C3. STUDI LANJUT</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($questions as $question)
            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">
                {{ $question->question }}
                @if($question->is_required) <span class="text-red-500">*</span> @endif
              </label>

              @if($question->code === 'C3_3')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Jenjang</option>
                  <option value="S1" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'S1' ? 'selected' : '' }}>S1</option>
                  <option value="S2" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'S2' ? 'selected' : '' }}>S2</option>
                  {{-- <option value="S3" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'S3' ? 'selected' : '' }}>S3</option>
                  <option value="Profesi" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Profesi' ? 'selected' : '' }}>Profesi</option> --}}
                </select>
              @elseif($question->code === 'C3_5')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Sumber Biaya</option>
                  <option value="Beasiswa LPDP" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Beasiswa LPDP' ? 'selected' : '' }}>Beasiswa LPDP</option>
                  <option value="Beasiswa Internal Kampus" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Beasiswa Internal Kampus' ? 'selected' : '' }}>Beasiswa Internal Kampus</option>
                  <option value="Beasiswa Pemerintah" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Beasiswa Pemerintah' ? 'selected' : '' }}>Beasiswa Pemerintah</option>
                  <option value="Biaya Sendiri" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Biaya Sendiri' ? 'selected' : '' }}>Biaya Sendiri</option>
                  <option value="Lainnya" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
              @elseif($question->code === 'C3_7')
<div x-data="{ 
    open: false, 
    selected: '{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}',
    options: [
        { value: '1', label: '1 - Sangat Tidak Relevan', description: 'Tidak relevan sama sekali', icon: '❌', color: 'bg-red-100 text-red-700' },
        { value: '2', label: '2 - Tidak Relevan', description: 'Kurang relevan', icon: '👎', color: 'bg-orange-100 text-orange-700' },
        { value: '3', label: '3 - Netral', description: 'Cukup relevan', icon: '🤷', color: 'bg-yellow-100 text-yellow-700' },
        { value: '4', label: '4 - Relevan', description: 'Cukup relevan', icon: '👍', color: 'bg-lime-100 text-lime-700' },
        { value: '5', label: '5 - Sangat Relevan', description: 'Sangat relevan', icon: '✅', color: 'bg-green-100 text-green-700' }
    ],
    get displaySelected() {
        const option = this.options.find(opt => opt.value === this.selected);
        return option ? `${option.icon} ${option.label}` : 'Pilih Skala Relevansi';
    }
}" class="relative">
    
    <input type="hidden" name="question_{{ $question->question_id }}" x-model="selected" @required($question->is_required)>
    
    <button type="button" 
            @click="open = !open"
            :class="selected ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 text-gray-400'"
            class="w-full min-h-[60px] px-4 py-3 border-2 rounded-lg text-left flex items-center justify-between transition-all duration-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
        
        <div class="flex-1">
            <div class="flex items-center space-x-3">
                <span x-html="displaySelected" class="font-medium"></span>
            </div>
        </div>
        
        <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    
    <div x-show="open" 
         @click.outside="open = false" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
        
        <template x-for="(option, index) in options" :key="index">
            <button type="button"
                    @click="selected = option.value; open = false"
                    :class="selected === option.value ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50 text-gray-700'"
                    class="w-full px-4 py-3 flex items-center space-x-3 border-b border-gray-100 last:border-b-0 transition-colors duration-150">
                
                <div class="flex-shrink-0">
                    <div :class="['w-10 h-10 rounded-full flex items-center justify-center font-bold', option.color]">
                        <span class="text-lg" x-text="option.icon"></span>
                    </div>
                </div>
                
                <div class="text-left flex-1">
                    <div class="font-medium" x-text="option.label"></div>
                    <div class="text-xs text-gray-500 mt-1" x-text="option.description"></div>
                </div>
                
                <div class="ml-auto">
                    <svg x-show="selected === option.value" class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </button>
        </template>
        
        {{-- Clear selection button --}}
        <div x-show="selected" class="border-t border-gray-100">
            <button type="button"
                    @click="selected = ''; open = false"
                    class="w-full px-4 py-3 text-sm text-gray-600 hover:text-gray-800 hover:bg-gray-50 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus pilihan
            </button>
        </div>
    </div>
</div>
@else
                <input type="text" name="question_{{ $question->question_id }}" value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
              @endif

              @error('question_'.$question->question_id)
                <p class="text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
          @endforeach
        </div>

        <div class="mt-8 flex justify-between">
          <a href="{{ route('user.section', ['section' => 'B']) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Status
          </a>
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Evaluasi <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </section>

    {{-- SECTION C4 ------------------------------------------------------- --}}
    @elseif($section === 'C4')
      <section class="bg-white shadow-md rounded-xl p-6 mb-6">
        <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">C4. BELUM BEKERJA / MENCARI KERJA</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          @foreach($questions as $question)
            <div class="space-y-2">
              <label class="block text-sm font-medium text-gray-700">
                {{ $question->question }}
                @if($question->is_required) <span class="text-red-500">*</span> @endif
              </label>

              @if($question->code === 'C4_2')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih Kendala</option>
                  <option value="Kurang pengalaman" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Kurang pengalaman' ? 'selected' : '' }}>Kurang pengalaman</option>
                  <option value="Lowongan tidak sesuai" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Lowongan tidak sesuai' ? 'selected' : '' }}>Lowongan tidak sesuai</option>
                  <option value="Lokasi tidak sesuai" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Lokasi tidak sesuai' ? 'selected' : '' }}>Lokasi tidak sesuai</option>
                  <option value="Gaji tidak sesuai" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Gaji tidak sesuai' ? 'selected' : '' }}>Gaji tidak sesuai</option>
                  <option value="Kompetisi tinggi" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Kompetisi tinggi' ? 'selected' : '' }}>Kompetisi tinggi</option>
                </select>
              @elseif($question->code === 'C4_4')
                <select name="question_{{ $question->question_id }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
                  <option value="" disabled selected>Pilih</option>
                  <option value="Ya" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Ya' ? 'selected' : '' }}>Ya</option>
                  <option value="Tidak" {{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                </select>
              @else
                <input type="text" name="question_{{ $question->question_id }}" value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-teal-500" @required($question->is_required)>
              @endif

              @error('question_'.$question->question_id)
                <p class="text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
          @endforeach
        </div>

        <div class="mt-8 flex justify-between">
          <a href="{{ route('user.section', ['section' => 'B']) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Status
          </a>
          <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium">
            Simpan & Lanjut ke Evaluasi <i class="fas fa-arrow-right ml-2"></i>
          </button>
        </div>
      </section>

    {{-- SECTION D, E, G -------------------------------------------------- --}}
  @elseif(in_array($section, ['D','E','G']))
<section class="bg-white shadow-md rounded-xl p-6 mb-6">
    <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">
        {{ $section }}. {{ $section === 'D' ? 'EVALUASI KUALITAS PENDIDIKAN' : ($section === 'E' ? 'JEJARING & KONTAK' : 'PENUTUP') }}
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($questions as $question)
            @php
                $type = match(true) {
                    str_ends_with($question->code, '11') && $section === 'D' => 'textarea',
                    $question->code === 'E4' => 'select',
                    $question->code === 'G1' => 'radio-yes-no',
                    default => in_array($question->code, ['D1','D2','D3','D4','D5','D6','D7','D8','D9','D10','E1','E2','E3']) 
                        ? (in_array($question->code, ['E1','E2','E3']) ? 'radio-yes-no' : 'scale-1-5') 
                        : 'text'
                };
            @endphp
            
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">
                    {{ $question->question }}
                    @if($question->is_required) <span class="text-red-500">*</span> @endif
                </label>

                @if($type === 'scale-1-5')
                <div x-data="{ 
                    open: false, 
                    selected: '{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}',
                    options: [
                        { value: '1', label: '1 - Sangat Buruk', description: 'Paling tidak memuaskan', icon: '😞', color: 'bg-red-100 text-red-700' },
                        { value: '2', label: '2 - Buruk', description: 'Tidak memuaskan', icon: '🙁', color: 'bg-orange-100 text-orange-700' },
                        { value: '3', label: '3 - Netral', description: 'Cukup memuaskan', icon: '😐', color: 'bg-yellow-100 text-yellow-700' },
                        { value: '4', label: '4 - Baik', description: 'Memuaskan', icon: '🙂', color: 'bg-lime-100 text-lime-700' },
                        { value: '5', label: '5 - Sangat Baik', description: 'Sangat memuaskan', icon: '😊', color: 'bg-green-100 text-green-700' }
                    ],
                    get displaySelected() {
                        const option = this.options.find(opt => opt.value === this.selected);
                        return option ? `${option.icon} ${option.label}` : 'Pilih Skala';
                    }
                }" class="relative">
                    
                    <input type="hidden" name="question_{{ $question->question_id }}" x-model="selected" @required($question->is_required)>
                    
                    <button type="button" 
                            @click="open = !open"
                            :class="selected ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 text-gray-400'"
                            class="w-full min-h-[60px] px-4 py-3 border-2 rounded-lg text-left flex items-center justify-between transition-all duration-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <span x-html="displaySelected" class="font-medium"></span>
                            </div>
                        </div>
                        
                        <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="open" 
                         @click.outside="open = false" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
                        
                        <template x-for="(option, index) in options" :key="index">
                            <button type="button"
                                    @click="selected = option.value; open = false"
                                    :class="selected === option.value ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50 text-gray-700'"
                                    class="w-full px-4 py-3 flex items-center space-x-3 border-b border-gray-100 last:border-b-0 transition-colors duration-150">
                                
                                <div class="flex-shrink-0">
                                    <div :class="['w-10 h-10 rounded-full flex items-center justify-center font-bold', option.color]">
                                        <span class="text-lg" x-text="option.icon"></span>
                                    </div>
                                </div>
                                
                                <div class="text-left flex-1">
                                    <div class="font-medium" x-text="option.label"></div>
                                    <div class="text-xs text-gray-500 mt-1" x-text="option.description"></div>
                                </div>
                                
                                <div class="ml-auto">
                                    <svg x-show="selected === option.value" class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                @elseif($type === 'textarea')
                <div class="relative">
                    <textarea name="question_{{ $question->question_id }}" 
                              id="textarea-{{ $question->question_id }}"
                              x-data="{ charCount: {{ strlen(old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '')) }} }"
                              x-init="$watch('charCount', value => {
                                  if (value > 500) {
                                      $el.value = $el.value.substring(0, 500);
                                      charCount = 500;
                                  }
                              })"
                              @input="charCount = $el.value.length"
                              class="w-full min-h-[120px] px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition resize-none"
                              placeholder="Tulis saran Anda di sini..."
                              @required($question->is_required)>{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}</textarea>
                    
                    <div class="absolute bottom-2 right-2 text-xs text-gray-400 bg-white px-2 py-1 rounded">
                        <span x-text="charCount"></span>/500
                    </div>
                </div>

                @elseif($type === 'radio-yes-no')
                <div x-data="{ selected: '{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}' }" class="space-y-3">
                    <input type="hidden" name="question_{{ $question->question_id }}" x-model="selected" @required($question->is_required)>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <button type="button"
                                @click="selected = 'Ya'"
                                :class="selected === 'Ya' ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 hover:bg-gray-50 text-gray-700'"
                                class="min-h-[80px] p-4 border-2 rounded-lg flex items-center justify-center transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div :class="selected === 'Ya' ? 'bg-teal-100 text-teal-600' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'"
                                     class="w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-semibold">Ya</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        @if($question->code === 'G1')
                                            Setuju dengan pernyataan
                                        @else
                                            Jawaban afirmatif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button"
                                @click="selected = 'Tidak'"
                                :class="selected === 'Tidak' ? 'border-red-500 bg-red-50 text-red-700' : 'border-gray-300 hover:bg-gray-50 text-gray-700'"
                                class="min-h-[80px] p-4 border-2 rounded-lg flex items-center justify-center transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div :class="selected === 'Tidak' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'"
                                     class="w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-semibold">Tidak</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        @if($question->code === 'G1')
                                            Tidak setuju dengan pernyataan
                                        @else
                                            Jawaban negatif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                @elseif($type === 'select' && $question->code === 'E4')
                <div x-data="{ 
                    open: false, 
                    selected: '{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}',
                    options: [
                        { value: 'WhatsApp', label: 'WhatsApp', description: 'Media pesan instan', icon: '💬', color: 'bg-green-100' },
                        { value: 'LinkedIn', label: 'LinkedIn', description: 'Jaringan profesional', icon: '👔', color: 'bg-blue-100' },
                        { value: 'Email', label: 'Email', description: 'Surat elektronik', icon: '📧', color: 'bg-red-100' }
                    ],
                    get displaySelected() {
                        const option = this.options.find(opt => opt.value === this.selected);
                        return option ? `${option.icon} ${option.label}` : 'Pilih Media';
                    }
                }" class="relative">
                    
                    <input type="hidden" name="question_{{ $question->question_id }}" x-model="selected" @required($question->is_required)>
                    
                    <button type="button" 
                            @click="open = !open"
                            :class="selected ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 text-gray-400'"
                            class="w-full min-h-[60px] px-4 py-3 border-2 rounded-lg text-left flex items-center justify-between transition-all duration-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <span x-html="displaySelected" class="font-medium"></span>
                            </div>
                        </div>
                        
                        <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="open" 
                         @click.outside="open = false" 
                         x-transition
                         class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden">
                        
                        <template x-for="(option, index) in options" :key="index">
                            <button type="button"
                                    @click="selected = option.value; open = false"
                                    :class="selected === option.value ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50 text-gray-700'"
                                    class="w-full px-4 py-3 flex items-center space-x-3 border-b border-gray-100 last:border-b-0 transition-colors">
                                
                                <div :class="['w-10 h-10 rounded-full flex items-center justify-center', option.color]">
                                    <span class="text-xl" x-text="option.icon"></span>
                                </div>
                                
                                <div class="text-left flex-1">
                                    <div class="font-medium" x-text="option.label"></div>
                                    <div class="text-xs text-gray-500 mt-1" x-text="option.description"></div>
                                </div>
                                
                                <div class="ml-auto">
                                    <svg x-show="selected === option.value" class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                @else
                <div class="relative">
                    <input type="text" 
                           name="question_{{ $question->question_id }}" 
                           value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" 
                           class="w-full min-h-[60px] px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"
                           placeholder="Tulis jawaban Anda..."
                           @required($question->is_required)>
                </div>
                @endif

                @error('question_'.$question->question_id)
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex justify-between">
        <a href="{{ route('user.section', ['section' => $prevSection[$section] ?? 'A']) }}" 
           class="inline-flex items-center bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <button type="submit" 
                class="inline-flex items-center bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
            Simpan & Lanjut
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>

@elseif($section === 'F')
<section class="bg-white shadow-md rounded-xl p-6 mb-6">
    <h2 class="text-xl font-semibold text-teal-700 mb-6 border-b pb-3">F. KUESIONER TAMBAHAN</h2>
    
    <div class="space-y-6">
        @foreach($questions as $question)
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">
                    {{ $question->question }}
                    @if($question->is_required) <span class="text-red-500">*</span> @endif
                </label>

                @if($question->code === 'F2' || $question->code === 'F3')
                <div x-data="{ selected: '{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}' }" class="space-y-3">
                    <input type="hidden" name="question_{{ $question->question_id }}" x-model="selected" @required($question->is_required)>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <button type="button"
                                @click="selected = 'Ya'"
                                :class="selected === 'Ya' ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-gray-300 hover:bg-gray-50 text-gray-700'"
                                class="min-h-[80px] p-4 border-2 rounded-lg flex items-center justify-center transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div :class="selected === 'Ya' ? 'bg-teal-100 text-teal-600' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'"
                                     class="w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-semibold">Ya</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        @if($question->code === 'F2')
                                            Sudah mengikuti sertifikasi
                                        @elseif($question->code === 'F3')
                                            Mengajar di perguruan tinggi
                                        @else
                                            Jawaban afirmatif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button"
                                @click="selected = 'Tidak'"
                                :class="selected === 'Tidak' ? 'border-red-500 bg-red-50 text-red-700' : 'border-gray-300 hover:bg-gray-50 text-gray-700'"
                                class="min-h-[80px] p-4 border-2 rounded-lg flex items-center justify-center transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div :class="selected === 'Tidak' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-400 group-hover:bg-gray-200'"
                                     class="w-10 h-10 rounded-full flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="font-semibold">Tidak</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        @if($question->code === 'F2')
                                            Belum mengikuti sertifikasi
                                        @elseif($question->code === 'F3')
                                            Tidak mengajar di perguruan tinggi
                                        @else
                                            Jawaban negatif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </button>
                    </div>
                    
                    {{-- Display selected value (optional) --}}
                    <div x-show="selected" class="pt-2">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Dipilih: <span class="font-medium ml-1" x-text="selected"></span>
                        </div>
                    </div>
                </div>
                @else
                <div class="relative">
                    <input type="text" 
                           name="question_{{ $question->question_id }}" 
                           value="{{ old('question_'.$question->question_id, $existingAnswers[$question->question_id]->answer_text ?? '') }}" 
                           class="w-full min-h-[60px] px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"
                           placeholder="Tulis jawaban Anda..."
                           @required($question->is_required)>
                </div>
                @endif

                @error('question_'.$question->question_id)
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        @endforeach
    </div>

  <div class="mt-8 flex justify-between">
        <a href="{{ route('user.section', ['section' => $prevSection[$section] ?? 'A']) }}" 
           class="inline-flex items-center bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-lg font-medium transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        
        <button type="submit" 
                class="inline-flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
            Simpan & Lanjut ke Penutup
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>
@endif
  </form>
</main>
@endsection