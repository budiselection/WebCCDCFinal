@extends('layouts.app-sidebar')

@section('title', 'Edit Berita - ' . $news->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.home') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        Dashboard
                    </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.news.index') }}" class="hover:text-teal-600">Berita</a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">Edit: {{ Str::limit($news->title, 30) }}</span>
    </div>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Berita
            </h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi berita yang sudah ada</p>
        </div>
        
        <div class="flex items-center gap-3">
            <!-- Status Badge -->
            @php
                $statusClass = $news->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700';
                $statusIcon = $news->is_published ? '✅' : '📝';
                $statusText = $news->is_published ? 'Published' : 'Draft';
            @endphp
            <span class="px-3 py-1.5 {{ $statusClass }} rounded-lg text-sm font-medium flex items-center gap-1">
                <span>{{ $statusIcon }}</span>
                {{ $statusText }}
            </span>
            
            <!-- Tanggal -->
            <span class="text-sm text-gray-500 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Dibuat: {{ $news->created_at->format('d M Y') }}
            </span>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian form:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.news.update', $news->news_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

            <!-- Header Form -->
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    Edit Informasi Berita
                </h3>
            </div>

            <div class="p-6 space-y-6">
                <!-- Judul -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Judul Berita <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           value="{{ old('title', $news->title) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('title') border-red-500 @enderror"
                           placeholder="Masukkan judul berita"
                           required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('category') border-red-500 @enderror"
                            required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="berita" {{ old('category', $news->category) == 'berita' ? 'selected' : '' }}>📰 Berita</option>
                        <option value="career_tips" {{ old('category', $news->category) == 'career_tips' ? 'selected' : '' }}>💼 Career Tips</option>
                        <option value="artikel" {{ old('category', $news->category) == 'artikel' ? 'selected' : '' }}>📝 Artikel</option>
                    </select>
                    @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konten -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-sm font-medium text-gray-700">
                            Konten Berita <span class="text-red-500">*</span>
                        </label>
                        <span class="text-xs text-gray-500" id="charCount">{{ strlen(old('content', $news->content)) }} karakter</span>
                    </div>
                    <textarea name="content" 
                              id="content"
                              rows="10" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('content') border-red-500 @enderror"
                              placeholder="Tulis konten berita di sini..."
                              required>{{ old('content', $news->content) }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">💡 Anda bisa menggunakan HTML untuk formatting teks.</p>
                </div>

                <!-- Gambar Saat Ini -->
                @if($news->image_path)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Gambar Saat Ini
                    </label>
                    <div class="flex items-start gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $news->image_path) }}" 
                             alt="Current image" 
                             class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-2">Gambar yang sedang digunakan</p>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700">Hapus gambar ini</span>
                            </label>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Upload Gambar Baru -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Ganti Gambar (Opsional)
                    </label>
                    <div class="mt-1 flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div id="preview-container" class="hidden">
                                <img id="preview-image" src="#" alt="Preview" class="h-20 w-20 rounded-lg object-cover border-2 border-gray-200">
                            </div>
                            <div id="placeholder-icon" class="h-20 w-20 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300 {{ $news->image_path ? 'hidden' : '' }}">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="relative">
                                <input type="file" 
                                       name="image" 
                                       id="image"
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <button type="button" class="w-full bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-600 hover:border-teal-500 hover:text-teal-600 transition-colors">
                                    <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <span>Klik untuk pilih gambar baru</span>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Publikasi -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" 
                               name="is_published" 
                               value="1"
                               class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500"
                               {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Publikasikan berita ini</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-7">
                        Jika dicentang, berita akan tampil di halaman publik. Jika tidak, akan tetap sebagai draft.
                    </p>
                </div>
            </div>

            <!-- Footer dengan tombol -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.news.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Update Berita
                </button>
            </div>
        </form>
    </div>

    {{-- <!-- Tombol Preview -->
    <div class="mt-4 flex justify-end">
        <a href="{{ route('news.show', $news->slug ?? $news->id) }}" 
           target="_blank"
           class="inline-flex items-center px-4 py-2 text-sm text-teal-600 hover:text-teal-700 gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Lihat Preview
        </a>
    </div> --}}
</div>
@endsection

@push('scripts')
<script>
    // Preview image sebelum upload
    document.getElementById('image')?.addEventListener('change', function(e) {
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

    // Character counter
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    
    if (contentTextarea && charCount) {
        contentTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length + ' karakter';
        });
    }
</script>
@endpush