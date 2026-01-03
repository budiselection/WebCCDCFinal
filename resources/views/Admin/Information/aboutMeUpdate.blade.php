@extends('layouts.app-sidebar')

@section('title', 'Edit About Me')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit About Me</h1>
            <p class="text-gray-600">Kelola konten halaman About Me</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.about-me.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            @csrf
            @method('PUT')

            <!-- Status Aktif -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" 
                           {{ old('is_active', $aboutMe->is_active ?? 1) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <span class="ml-2 text-gray-700">Tampilkan di website</span>
                </label>
            </div>

            <!-- Judul -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <input type="text" name="title" id="title" 
                       value="{{ old('title', $aboutMe->title ?? '') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       placeholder="Masukkan judul About Me" required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                
                <!-- Preview Gambar -->
                @if(isset($aboutMe->image_path) && $aboutMe->image_path)
                <div class="mb-3">
                    <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $aboutMe->image_path) }}" 
                         alt="Preview" 
                         class="h-40 w-auto rounded-lg border border-gray-200">
                </div>
                @endif

                <input type="file" name="image" id="image" 
                       accept="image/*"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                <p class="mt-1 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF. Maksimal: 2MB</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konten -->
            <div class="mb-6">
                <label for="teks" class="block text-sm font-medium text-gray-700 mb-2">Konten</label> {{-- ✅ FIX: teks --}}
                <textarea name="teks" id="teks" rows="15" {{-- ✅ FIX: name dan id jadi 'teks' --}}
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                          placeholder="Tulis konten About Me di sini...">{{ old('teks', $aboutMe->teks ?? '') }}</textarea> {{-- ✅ FIX: teks --}}
                @error('teks') {{-- ✅ FIX: error untuk 'teks' --}}
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.home') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <!-- Preview Section -->
        <div class="mt-12 bg-gray-50 rounded-lg border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Preview</h2>
 @if(isset($aboutMe->image_path) && $aboutMe->image_path)
        <div class="w-full h-80 overflow-hidden rounded-lg border border-gray-200">
  <img src="{{ asset('storage/' . $aboutMe->image_path) }}" 
       alt="{{ $aboutMe->title }}" 
       class="w-full h-full object-contain">
</div>  
        @else
        <div class="w-full h-80 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
            <div class="text-center text-white">
                <span class="text-4xl mb-2 block">👨‍💼</span>
                <p class="text-lg font-semibold">About Me</p>
                <p class="text-sm opacity-80 mt-1">{{ $aboutMe->title ?? 'Tentang Kami' }}</p>
            </div>
        </div>
        @endif

        <!-- Article Content -->
        <div class="p-8">
            <div class="text-gray-700 leading-relaxed text-lg space-y-4 text-justify">
                @php
                    // ✅ FIX: Gunakan 'teks' bukan 'content'
                    $paragraphs = preg_split('/\n\s*\n/', trim($aboutMe->teks ?? ''));
                @endphp

                @forelse ($paragraphs as $p)
                    <p>{!! $p !!}</p> {{-- ✅ Gunakan {!! !!} untuk render HTML --}}
                @empty
                    <p class="text-gray-500 italic">Data tentang kami belum tersedia.</p>
                @endforelse
            </div>
        </div>
        </div>
    </div>
</div>

<!-- Script untuk Live Preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const teksTextarea = document.getElementById('teks'); // ✅ FIX: teks bukan content
    const imageInput = document.getElementById('image');
    
    // Update preview judul
    titleInput.addEventListener('input', function() {
        document.querySelector('[class*="line-clamp-2"]').textContent = this.value || 'Judul About Me';
    });
    
    // Update preview konten
    teksTextarea.addEventListener('input', function() { // ✅ FIX: teks bukan content
        const previewContent = this.value ? 
            this.value.replace(/<[^>]*>/g, '').substring(0, 100) + '...' : 
            'Konten about me akan muncul di sini...';
        document.querySelector('[class*="line-clamp-3"]').textContent = previewContent;
    });
    
    // Preview gambar baru
// imageInput.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (ev) {
        // Buat / replace img element
        let img = document.getElementById('preview-img');
        if (!img) {
            img = document.createElement('img');
            img.id = 'preview-img';
            img.className = 'w-full h-full object-cover';
        }
        img.src = ev.target.result;

        // Kosongkan dummy kalau ada
        const dummy = document.getElementById('preview-dummy');
        if (dummy) dummy.remove();

        // Isi card
        const card = document.getElementById('preview-card');
        card.innerHTML = ''; // bersihkan
        card.appendChild(img);

        // Tambahkan label kecil di pojok kiri-atas (opsional)
        const label = document.createElement('div');
        label.className = 'absolute top-3 left-3';
        label.innerHTML = `
            <span class="bg-white/90 text-teal-700 text-xs font-semibold px-2 py-1 rounded-full capitalize">
                About Me
            </span>
        `;
        card.style.position = 'relative';
        card.appendChild(label);
    };
    reader.readAsDataURL(file);
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

@endsection