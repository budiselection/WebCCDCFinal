@extends('layouts.app-sidebar')

@section('title', 'Edit Berita - ' . config('app.name'))

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Berita</h1>
                <p class="text-gray-600 mt-2">Perbarui informasi berita yang telah dipublikasikan</p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $news->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $news->is_published ? '✓ Published' : 'Draft' }}
                </span>
                <span class="text-gray-500 text-sm">{{ $news->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
        
        <!-- Breadcrumb -->
        <div class="flex items-center text-sm text-gray-500 space-x-2">
            <a href="{{ route('admin.home') }}" class="hover:text-teal-600 transition-colors">Dashboard</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('admin.news.index') }}" class="hover:text-teal-600 transition-colors">Berita</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-medium">Edit</span>
        </div>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Judul -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Judul Berita
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="{{ old('title', $news->title) }}"
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 placeholder-gray-400"
                               placeholder="Masukkan judul berita yang menarik">
                        @error('title')
                            <div class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Konten -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="content" class="block text-sm font-semibold text-gray-700">
                            Konten Berita
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <span class="text-xs text-gray-500" id="charCount">{{ strlen(old('content', $news->content)) }} karakter</span>
                    </div>
                    <div class="border border-gray-300 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-teal-500 focus-within:border-teal-500 transition-all duration-200">
                        <textarea 
                            id="content" 
                            name="content" 
                            rows="12"
                            required
                            oninput="document.getElementById('charCount').textContent = this.value.length + ' karakter'"
                            class="w-full px-4 py-3 resize-none focus:outline-none placeholder-gray-400"
                            placeholder="Tulis konten berita di sini...">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <div class="px-4 pb-3 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Featured Image Preview -->
                @if($news->featured_image)
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Gambar Utama Saat Ini
                    </label>
                    <div class="border border-gray-300 rounded-xl p-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-32 h-32 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                                <img src="{{ asset('storage/' . $news->featured_image) }}" 
                                     alt="Featured Image" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 mb-2">Gambar yang sedang digunakan:</p>
                                <p class="text-xs text-gray-500 truncate">{{ $news->featured_image }}</p>
                                <div class="mt-3">
                                    <label for="remove_image" class="inline-flex items-center">
                                        <input type="checkbox" id="remove_image" name="remove_image" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        <span class="ml-2 text-sm text-gray-700">Hapus gambar ini</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Sidebar Settings -->
            <div class="space-y-6">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="space-y-2">
                        @php
                            $categories = [
                                'news' => ['label' => 'News', 'color' => 'bg-blue-100 text-blue-800', 'icon' => '📰'],
                                'career_tips' => ['label' => 'Career Tips', 'color' => 'bg-green-100 text-green-800', 'icon' => '💼'],
                                'artikel' => ['label' => 'Artikel', 'color' => 'bg-purple-100 text-purple-800', 'icon' => '📝']
                            ];
                        @endphp
                        
                        @foreach($categories as $value => $cat)
                        <label class="flex items-center p-3 border border-gray-300 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors {{ old('category', $news->category) == $value ? 'border-teal-500 bg-teal-50' : '' }}">
                            <input type="radio" 
                                   name="category" 
                                   value="{{ $value }}"
                                   {{ old('category', $news->category) == $value ? 'checked' : '' }}
                                   class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300">
                            <div class="ml-3 flex items-center">
                                <span class="text-lg mr-2">{{ $cat['icon'] }}</span>
                                <span class="text-gray-700">{{ $cat['label'] }}</span>
                            </div>
                            <span class="ml-auto px-2 py-1 text-xs rounded-full {{ $cat['color'] }}">{{ $cat['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('category')
                        <div class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Status Publikasi -->
                <div class="border border-gray-300 rounded-xl p-5 bg-gray-50">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-lg bg-teal-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <h3 class="text-sm font-semibold text-gray-800">Publikasi</h3>
                            <p class="text-sm text-gray-600 mt-1">Atur status visibilitas berita ini</p>
                            <div class="mt-4">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           name="is_published" 
                                           {{ old('is_published', $news->is_published) ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-teal-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-600"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-700">
                                        {{ $news->is_published ? 'Berita dipublikasikan' : 'Simpan sebagai draft' }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Image Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Gambar Utama Baru
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-teal-400 transition-colors cursor-pointer bg-gray-50" 
                         onclick="document.getElementById('featured_image').click()">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">Klik untuk upload gambar</p>
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF maks. 2MB</p>
                        <input type="file" 
                               id="featured_image" 
                               name="featured_image" 
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(event)">
                    </div>
                    <div id="imagePreview" class="mt-3 hidden">
                        <img id="preview" class="w-full h-48 object-cover rounded-lg" alt="Preview">
                        <button type="button" onclick="removePreview()" class="mt-2 text-sm text-red-600 hover:text-red-800">
                            Hapus gambar
                        </button>
                    </div>
                    @error('featured_image')
                        <div class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between space-y-4 sm:space-y-0">
            <div class="space-x-3">
                <a href="{{ route('admin.news.index') }}" 
                   class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
                <a href="{{ route('admin.news.show', $news->id) }}" 
                   target="_blank"
                   class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Preview
                </a>
            </div>
            
            <div class="space-x-3">
                <button type="button" 
                        onclick="if(confirm('Yakin ingin membatalkan perubahan?')) window.location.href='{{ route('admin.news.index') }}'"
                        class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-teal-600 to-teal-500 text-white rounded-xl hover:from-teal-700 hover:to-teal-600 transition-all duration-200 shadow-md hover:shadow-lg font-medium inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Berita
                </button>
            </div>
        </div>
    </form>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center">
        <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-xl">
        <div class="flex items-center mb-2">
            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-medium text-red-800">Perhatikan error berikut:</span>
        </div>
        <ul class="text-sm text-red-700 list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview() {
    const input = document.getElementById('featured_image');
    const previewContainer = document.getElementById('imagePreview');
    
    input.value = '';
    previewContainer.classList.add('hidden');
}

// Character counter for textarea
document.getElementById('content').addEventListener('input', function() {
    const charCount = document.getElementById('charCount');
    charCount.textContent = this.value.length + ' karakter';
    
    if (this.value.length > 5000) {
        charCount.classList.add('text-red-600');
        charCount.classList.remove('text-gray-500');
    } else {
        charCount.classList.remove('text-red-600');
        charCount.classList.add('text-gray-500');
    }
});
</script>

@endsection