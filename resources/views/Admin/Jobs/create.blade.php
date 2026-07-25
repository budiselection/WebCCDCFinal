@extends('layouts.app-sidebar')

@section('title', 'Tambah Lowongan Baru')
@section('page_title', 'Buat Lowongan Pekerjaan Baru')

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
        <span class="text-gray-800 font-medium">Tambah Lowongan</span>
    </div>

    <!-- Progress Steps (Opsional) -->
    <div class="mb-6">
        <div class="flex items-center justify-between max-w-2xl mx-auto">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-teal-600 text-white rounded-full flex items-center justify-center text-sm font-bold">1</div>
                <div class="ml-2 text-sm font-medium text-teal-600">Informasi Dasar</div>
            </div>
            <div class="flex-1 h-0.5 mx-4 bg-teal-200"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-bold">2</div>
                <div class="ml-2 text-sm font-medium text-gray-500">Detail & Persyaratan</div>
            </div>
            <div class="flex-1 h-0.5 mx-4 bg-gray-200"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-sm font-bold">3</div>
                <div class="ml-2 text-sm font-medium text-gray-500">Kontak & Status</div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.jobs.store') }}" method="POST" enctype="multipart/form-data" id="jobForm">
        @csrf
        
        <!-- Card 1: Informasi Dasar Perusahaan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <span class="w-6 h-6 bg-teal-600 text-white rounded-full flex items-center justify-center text-sm mr-2">1</span>
                        Informasi Perusahaan
                    </h3>
                    <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded-full">Langkah 1/3</span>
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
                                   value="{{ old('company_name') }}"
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
                                <div id="preview-container" class="hidden">
                                    <img id="preview-image" src="#" alt="Preview" class="h-16 w-16 rounded-lg object-cover border-2 border-gray-200">
                                </div>
                                <div id="placeholder-icon" class="h-16 w-16 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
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
                                        <span>Klik untuk upload</span>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max. 2MB)</p>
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
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <span class="w-6 h-6 bg-teal-600 text-white rounded-full flex items-center justify-center text-sm mr-2">2</span>
                        Detail Lowongan
                    </h3>
                    <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded-full">Langkah 2/3</span>
                </div>
            </div>
            
            <div class="p-6">
                <!-- Judul Lowongan (Full Width) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Judul Lowongan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="judul" 
                           value="{{ old('judul') }}"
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
                                   value="{{ old('lokasi') }}"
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
                                   value="{{ old('jurusan') }}"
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
                            <option value="">Pilih Tipe</option>
                            <option value="full-time" {{ old('tipe') == 'full-time' ? 'selected' : '' }}>⏰ Full Time</option>
                            <option value="part-time" {{ old('tipe') == 'part-time' ? 'selected' : '' }}>🕒 Part Time</option>
                            <option value="internship" {{ old('tipe') == 'internship' ? 'selected' : '' }}>📚 Internship</option>
                            <option value="freelance" {{ old('tipe') == 'freelance' ? 'selected' : '' }}>💻 Freelance</option>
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
                                   value="{{ old('salary') }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="5.000.000">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Periode & Deskripsi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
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
                               value="{{ old('tanggal_mulai') }}"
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
                               value="{{ old('tanggal_selesai') }}"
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
                              placeholder="Jelaskan detail pekerjaan, tanggung jawab, dan hal-hal yang perlu diketahui pelamar...">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Requirement -->
                {{-- Requirement dengan fitur list --}}
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Persyaratan <span class="text-red-500">*</span>
    </label>
    
    <textarea name="requirement" 
              id="requirement-textarea"
              rows="6"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 font-mono"
              placeholder="Tulis persyaratan dalam format list di sini...">{{ old('requirement') }}</textarea>
    
    {{-- Toolbar untuk list --}}
    <div class="mt-3 flex flex-wrap gap-2">
        <button type="button" onclick="insertRequirementList()" class="px-4 py-2 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 text-sm border border-teal-200 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            Buat List Persyaratan
        </button>
    </div>

    {{-- Preview hasil --}}
    <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
        <p class="text-sm font-medium text-gray-700 mb-2">👁️ Preview Persyaratan:</p>
        <div id="requirement-preview" class="prose max-w-none text-sm"></div>
    </div>

    @error('requirement')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
            </div>
        </div>

        <!-- Card 4: Kontak & Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <span class="w-6 h-6 bg-teal-600 text-white rounded-full flex items-center justify-center text-sm mr-2">3</span>
                        Kontak & Status
                    </h3>
                    <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded-full">Langkah 3/3</span>
                </div>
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
                                   value="{{ old('company_email') }}"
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
                                   value="{{ old('company_phone') }}"
                                   class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                   placeholder="021-1234567">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status Lowongan <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative flex items-center justify-center p-3 border rounded-lg cursor-pointer transition-all hover:bg-gray-50 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50">
                                <input type="radio" name="is_published" value="draft" class="sr-only" {{ old('is_published') == 'draft' ? 'checked' : '' }}>
                                <span class="flex flex-col items-center">
                                    <span class="text-2xl mb-1">📝</span>
                                    <span class="text-sm font-medium text-gray-700">Draft</span>
                                </span>
                            </label>
                            <label class="relative flex items-center justify-center p-3 border rounded-lg cursor-pointer transition-all hover:bg-gray-50 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50">
                                <input type="radio" name="is_published" value="published" class="sr-only" {{ old('is_published') == 'published' ? 'checked' : '' }}>
                                <span class="flex flex-col items-center">
                                    <span class="text-2xl mb-1">✅</span>
                                    <span class="text-sm font-medium text-gray-700">Published</span>
                                </span>
                            </label>
                            {{-- <label class="relative flex items-center justify-center p-3 border rounded-lg cursor-pointer transition-all hover:bg-gray-50 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50">
                                <input type="radio" name="is_published" value="closed" class="sr-only" {{ old('is_published') == 'closed' ? 'checked' : '' }}>
                                <span class="flex flex-col items-center">
                                    <span class="text-2xl mb-1">❌</span>
                                    <span class="text-sm font-medium text-gray-700">Closed</span>
                                </span>
                            </label> --}}
                        </div>
                        @error('is_published')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="col-span-2 md:col-span-1 bg-teal-50 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-teal-800 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informasi Status
                        </h4>
                        <ul class="text-xs text-teal-700 space-y-1">
                            <li>• <span class="font-medium">Draft:</span> Hanya tersimpan, tidak tampil di publik</li>
                            <li>• <span class="font-medium">Published:</span> Langsung dipublikasikan</li>
                            <li>• <span class="font-medium">Closed:</span> Lowongan ditutup</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.jobs.index') }}" 
               class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Batal
            </a>
            
            <div class="flex items-center space-x-3">
                <button type="button" 
                        onclick="resetForm()"
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                    Reset
                </button>
                
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white rounded-lg hover:from-teal-700 hover:to-teal-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all shadow-md hover:shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Simpan Lowongan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Preview image sebelum upload
    document.getElementById('foto_path').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview-image');
                preview.src = e.target.result;
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('placeholder-icon').classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // Reset form
    function resetForm() {
        if (confirm('Reset form? Semua data yang belum disimpan akan hilang.')) {
            document.getElementById('jobForm').reset();
            document.getElementById('preview-container').classList.add('hidden');
            document.getElementById('placeholder-icon').classList.remove('hidden');
        }
    }

    // Validasi tanggal
    document.querySelector('input[name="tanggal_selesai"]').addEventListener('change', function() {
        const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]').value;
        const tanggalSelesai = this.value;
        
        if (tanggalMulai && tanggalSelesai && tanggalSelesai < tanggalMulai) {
            alert('Tanggal selesai harus setelah atau sama dengan tanggal mulai');
            this.value = '';
        }
    });

    // Styling untuk radio button yang dipilih
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('input[name="is_published"]').forEach(r => {
                r.closest('label').classList.remove('border-teal-600', 'bg-teal-50');
            });
            if (this.checked) {
                this.closest('label').classList.add('border-teal-600', 'bg-teal-50');
            }
        });
        
        // Set initial state
        if (radio.checked) {
            radio.closest('label').classList.add('border-teal-600', 'bg-teal-50');
        }
    });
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
</script>
@endpush