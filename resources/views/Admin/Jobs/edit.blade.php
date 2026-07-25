@extends('layouts.app-sidebar')

@section('title', 'Edit Lowongan')
@section('page_title', 'Edit Lowongan: ' . $job->judul)

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.jobs.index') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Daftar Lowongan
        </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">Edit: {{ $job->judul }}</span>
    </div>

    <!-- Status Alert jika sudah melewati tanggal selesai -->
    @php
        $today = \Carbon\Carbon::today();
        $tanggalSelesai = \Carbon\Carbon::parse($job->tanggal_selesai);
    @endphp
    
    @if($tanggalSelesai->lessThan($today) && $job->is_published == 1)
    <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <span class="font-medium">Perhatian!</span> Lowongan ini sudah melewati tanggal selesai ({{ $tanggalSelesai->format('d M Y') }}). Pertimbangkan untuk mengubah status menjadi "Closed" atau memperpanjang tanggal.
                </p>
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.jobs.update', $job->job_id) }}" method="POST" enctype="multipart/form-data" id="jobForm">
        @csrf
        @method('PUT')
        
        <!-- Card 1: Informasi Dasar Perusahaan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-teal-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Informasi Perusahaan
                    </h3>
                    <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-1 rounded-full">ID: #{{ $job->job_id }}</span>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Perusahaan -->
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Perusahaan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </span>
                            <input type="text" 
                                   name="company_name" 
                                   value="{{ old('company_name', $job->company_name) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('company_name') border-red-500 @enderror"
                                   placeholder="PT. Contoh Abadi">
                        </div>
                        @error('company_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logo/Poster -->
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Logo / Poster Lowongan
                        </label>
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                @if($job->foto_path)
                                <div id="current-image" class="relative group">
                                    <img src="{{ asset('storage/'.$job->foto_path) }}" 
                                         alt="Current logo" 
                                         class="h-16 w-16 rounded-lg object-cover border-2 border-gray-200">
                                    <div class="absolute inset-0 bg-black bg-opacity-50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span class="text-white text-xs">Current</span>
                                    </div>
                                </div>
                                @endif
                                <div id="preview-container" class="{{ $job->foto_path ? 'hidden' : '' }}">
                                    <img id="preview-image" src="#" alt="Preview" class="h-16 w-16 rounded-lg object-cover border-2 border-gray-200 hidden">
                                </div>
                                <div id="placeholder-icon" class="h-16 w-16 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300 {{ $job->foto_path ? 'hidden' : '' }}">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="relative">
                                    <input type="file" 
                                           name="foto_path" 
                                           id="foto_path"
                                           accept="image/jpeg,image/png,image/jpg"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    <button type="button" class="w-full bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-600 hover:border-teal-500 hover:text-teal-600 transition-colors">
                                        <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>Ganti Foto</span>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max. 2MB). Kosongkan jika tidak ingin mengubah.</p>
                                @if($job->foto_path)
                                <div class="mt-2 flex items-center">
                                    <input type="checkbox" name="remove_foto" id="remove_foto" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                    <label for="remove_foto" class="ml-2 text-xs text-red-600">Hapus foto saat ini</label>
                                </div>
                                @endif
                            </div>
                        </div>
                        @error('foto_path')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Detail Lowongan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-teal-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Detail Lowongan
                </h3>
            </div>
            
            <div class="p-6">
                <!-- Judul Lowongan (Full Width) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Judul Lowongan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="judul" 
                           value="{{ old('judul', $job->judul) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('judul') border-red-500 @enderror"
                           placeholder="Contoh: Web Developer, UI/UX Designer, dll">
                    @error('judul')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Lokasi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Lokasi <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">📍</span>
                            <input type="text" 
                                   name="lokasi" 
                                   value="{{ old('lokasi', $job->lokasi) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="Jakarta, Remote, dll">
                        </div>
                    </div>

                    <!-- Jurusan (Opsional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jurusan (Opsional)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">🎓</span>
                            <input type="text" 
                                   name="jurusan" 
                                   value="{{ old('jurusan', $job->jurusan) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="Teknik Informatika">
                        </div>
                    </div>

                    <!-- Tipe Pekerjaan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tipe Pekerjaan <span class="text-red-500">*</span>
                        </label>
                        <select name="tipe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                            <option value="full-time" {{ old('tipe', $job->tipe) == 'full-time' ? 'selected' : '' }}>⏰ Full Time</option>
                            <option value="part-time" {{ old('tipe', $job->tipe) == 'part-time' ? 'selected' : '' }}>🕒 Part Time</option>
                            <option value="internship" {{ old('tipe', $job->tipe) == 'internship' ? 'selected' : '' }}>📚 Internship</option>
                            <option value="freelance" {{ old('tipe', $job->tipe) == 'freelance' ? 'selected' : '' }}>💻 Freelance</option>
                        </select>
                        @error('tipe')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salary -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Salary (Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">💰</span>
                            <input type="number" 
                                   name="salary" 
                                   value="{{ old('salary', $job->salary) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="5.000.000">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Periode & Deskripsi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-teal-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Periode & Deskripsi
                </h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Tanggal Mulai -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_mulai" 
                               value="{{ old('tanggal_mulai', optional($job->tanggal_mulai)->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        @error('tanggal_mulai')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Selesai -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_selesai" 
                               value="{{ old('tanggal_selesai', optional($job->tanggal_selesai)->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        @error('tanggal_selesai')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi Pekerjaan
                    </label>
                    <textarea name="deskripsi" 
                              rows="5"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                              placeholder="Jelaskan detail pekerjaan, tanggung jawab, dan hal-hal yang perlu diketahui pelamar...">{{ old('deskripsi', $job->deskripsi) }}</textarea>
                </div>

                <!-- Requirement -->
                {{-- Requirement dengan fitur list seperti di misi --}}
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Persyaratan <span class="text-red-500">*</span>
    </label>
    
    <textarea name="requirement" 
              id="requirement-textarea"
              rows="6"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 font-mono"
              placeholder="Tulis persyaratan dalam format list di sini...">{{ old('requirement', $job->requirement) }}</textarea>
    
    {{-- Toolbar untuk list --}}
    <div class="mt-3 flex flex-wrap gap-2">
        <button type="button" onclick="insertRequirementList()" class="px-4 py-2 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 text-sm border border-teal-200 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            Buat List Persyaratan
        </button>
    </div>

    {{-- Contoh format --}}
    <div class="mt-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
        <p class="text-xs font-semibold text-blue-800 mb-2">📋 Contoh format:</p>
        <pre class="text-xs bg-white p-2 rounded text-gray-600">
&lt;ul class="list-disc pl-5 space-y-2"&gt;
  &lt;li&gt;Pendidikan minimal S1 Teknik Informatika&lt;/li&gt;
  &lt;li&gt;Menguasai Laravel & PHP&lt;/li&gt;
  &lt;li&gt;Pengalaman kerja minimal 2 tahun&lt;/li&gt;
  &lt;li&gt;Menguasai database MySQL&lt;/li&gt;
  &lt;li&gt;Bisa bekerja dalam tim&lt;/li&gt;
&lt;/ul&gt;</pre>
    </div>

    {{-- Preview hasil --}}
    <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <p class="text-sm font-medium text-gray-700 mb-2">👁️ Preview Persyaratan:</p>
        <div id="requirement-preview" class="prose max-w-none text-sm">
            {{-- Preview akan diisi JavaScript --}}
        </div>
    </div>

    <p class="text-xs text-gray-500 mt-2">
        💡 Tips: Klik tombol "Buat List Persyaratan" untuk template, lalu edit sesuai kebutuhan.
    </p>
    
    @error('requirement')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
            </div>
        </div>

        <!-- Card 4: Kontak & Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-teal-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Kontak & Status
                </h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Email Perusahaan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Perusahaan
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">📧</span>
                            <input type="email" 
                                   name="company_email" 
                                   value="{{ old('company_email', $job->company_email) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="hrd@company.com">
                        </div>
                    </div>

                    <!-- Telepon Perusahaan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Telepon Perusahaan
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-400">📞</span>
                            <input type="text" 
                                   name="company_phone" 
                                   value="{{ old('company_phone', $job->company_phone) }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="021-1234567">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Status Lowongan <span class="text-red-500">*</span>
                        </label>
                        
                        @php
                        $statusLabels = [
                            'draft' => ['label' => 'Draft', 'icon' => '📝', 'desc' => 'Tersimpan, tidak tampil di publik', 'color' => 'gray'],
                            'published' => ['label' => 'Published', 'icon' => '✅', 'desc' => 'Tampil di publik', 'color' => 'green'],
                            'closed' => ['label' => 'Closed', 'icon' => '❌', 'desc' => 'Lowongan ditutup', 'color' => 'red'],
                        ];
                        @endphp
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach(['draft', 'published', 'closed'] as $status)
                            @php $s = $statusLabels[$status]; @endphp
                            <label class="relative flex items-center p-4 border rounded-lg cursor-pointer transition-all hover:shadow-md 
                                {{ old('is_published', $job->is_published) == $status 
                                    ? 'border-teal-600 bg-teal-50 ring-2 ring-teal-600 ring-opacity-20' 
                                    : 'border-gray-200 hover:border-teal-200' }}">
                                <input type="radio" name="is_published" value="{{ $status }}" 
                                       class="sr-only"
                                       {{ old('is_published', $job->is_published) == $status ? 'checked' : '' }}>
                                <div class="flex items-start space-x-3">
                                    <span class="text-2xl">{{ $s['icon'] }}</span>
                                    <div>
                                        <span class="block font-medium text-gray-800">{{ $s['label'] }}</span>
                                        <span class="text-xs text-gray-500">{{ $s['desc'] }}</span>
                                    </div>
                                </div>
                                @if(old('is_published', $job->is_published) == $status)
                                <div class="absolute top-2 right-2">
                                    <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                @endif
                            </label>
                            @endforeach
                        </div>
                        @error('is_published')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Tambahan: Dibuat & Diupdate -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6 border border-gray-200">
            <div class="flex flex-wrap items-center justify-between text-sm text-gray-600">
                <div class="flex items-center space-x-4">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Dibuat: {{ $job->created_at ? $job->created_at->format('d M Y H:i') : '-' }}
                    </span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Terakhir update: {{ $job->updated_at ? $job->updated_at->format('d M Y H:i') : '-' }}
                    </span>
                </div>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                        Total Pelamar: {{ $job->applications_count ?? 0 }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.jobs.index') }}" 
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
            
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.jobs.index', $job->job_id) }}" 
                   class="px-6 py-3 border border-teal-300 rounded-lg text-teal-700 bg-teal-50 hover:bg-teal-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Preview
                </a>
                
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white rounded-lg hover:from-teal-700 hover:to-teal-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all shadow-md hover:shadow-lg inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Update Lowongan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Script untuk requirement list
const reqTextarea = document.getElementById('requirement-textarea');
const reqPreview = document.getElementById('requirement-preview');

// Update preview
function updateRequirementPreview() {
    reqPreview.innerHTML = reqTextarea.value || '<span class="text-gray-400">Belum ada persyaratan</span>';
}

reqTextarea.addEventListener('keyup', updateRequirementPreview);
reqTextarea.addEventListener('change', updateRequirementPreview);
updateRequirementPreview();

// Fungsi insert template list untuk requirement
function insertRequirementList() {
    const listTemplate = `<ul class="list-disc pl-5 space-y-2">
  <li>Pendidikan minimal S1 Teknik Informatika</li>
  <li>Menguasai Laravel & PHP</li>
  <li>Pengalaman kerja minimal 2 tahun</li>
  <li>Menguasai database MySQL</li>
  <li>Bisa bekerja dalam tim</li>
  <li>Memiliki kemampuan komunikasi yang baik</li>
</ul>`;
    
    const start = reqTextarea.selectionStart;
    const end = reqTextarea.selectionEnd;
    const text = reqTextarea.value;
    const before = text.substring(0, start);
    const after = text.substring(end, text.length);
    
    reqTextarea.value = before + listTemplate + after;
    reqTextarea.focus();
    reqTextarea.selectionStart = start + listTemplate.length;
    reqTextarea.selectionEnd = start + listTemplate.length;
    
    updateRequirementPreview();
}
    // Preview image sebelum upload
    document.getElementById('foto_path')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview-image');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('current-image')?.classList.add('hidden');
                document.getElementById('placeholder-icon')?.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // Handle remove foto checkbox
    document.getElementById('remove_foto')?.addEventListener('change', function(e) {
        if (this.checked) {
            document.getElementById('current-image')?.classList.add('opacity-50');
        } else {
            document.getElementById('current-image')?.classList.remove('opacity-50');
        }
    });

    // Validasi tanggal
    document.querySelector('input[name="tanggal_selesai"]').addEventListener('change', function() {
        const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]').value;
        const tanggalSelesai = this.value;
        
        if (tanggalMulai && tanggalSelesai && tanggalSelesai < tanggalMulai) {
            alert('Tanggal selesai harus setelah atau sama dengan tanggal mulai');
            this.value = '';
        }
    });

    // Konfirmasi sebelum update jika status closed
    document.getElementById('jobForm').addEventListener('submit', function(e) {
        const selectedStatus = document.querySelector('input[name="is_published"]:checked')?.value;
        const currentStatus = '{{ $job->is_published }}';
        
        if (selectedStatus === 'closed' && currentStatus !== 'closed') {
            if (!confirm('Mengubah status menjadi "Closed" akan menutup lowongan ini. Lanjutkan?')) {
                e.preventDefault();
            }
        }
    });

    // Styling untuk radio button yang dipilih
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="is_published"]').forEach(r => {
                r.closest('label').classList.remove('border-teal-600', 'bg-teal-50', 'ring-2', 'ring-teal-600', 'ring-opacity-20');
                const checkIcon = r.closest('label')?.querySelector('.absolute.top-2.right-2');
                if (checkIcon) checkIcon.remove();
            });
            
            if (this.checked) {
                const label = this.closest('label');
                label.classList.add('border-teal-600', 'bg-teal-50', 'ring-2', 'ring-teal-600', 'ring-opacity-20');
                
                // Tambah icon check
                const checkIcon = document.createElement('div');
                checkIcon.className = 'absolute top-2 right-2';
                checkIcon.innerHTML = '<svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>';
                label.appendChild(checkIcon);
            }
        });
    });
</script>
@endpush