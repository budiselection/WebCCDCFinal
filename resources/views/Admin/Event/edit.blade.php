@extends('layouts.app-sidebar')

@section('title', 'Edit Event - ' . $event->judul)
@section('page_title', 'Edit Event')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.events.index') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Daftar Event
        </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">Edit: {{ Str::limit($event->judul, 30) }}</span>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.events.update', $event->event_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Event
                </h3>
            </div>

            <div class="p-6 space-y-6">
                <!-- Judul -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Judul Event <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="judul" 
                           value="{{ old('judul', $event->judul) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           placeholder="Masukkan judul event"
                           required>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi Event <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" 
                              rows="6" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                              placeholder="Jelaskan tentang event ini..."
                              required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                <!-- Lokasi & Kuota -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Lokasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="lokasi" 
                               value="{{ old('lokasi', $event->lokasi) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               placeholder="Contoh: Jakarta / Online"
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kuota Peserta <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="kuota" 
                               value="{{ old('kuota', $event->kuota) }}"
                               min="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               placeholder="Contoh: 50"
                               required>
                    </div>
                </div>

                <!-- Tanggal Mulai & Selesai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_mulai" 
                               value="{{ old('tgl_mulai', \Carbon\Carbon::parse($event->tgl_mulai)->format('Y-m-d')) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tgl_selesai" 
                               value="{{ old('tgl_selesai', \Carbon\Carbon::parse($event->tgl_selesai)->format('Y-m-d')) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               required>
                    </div>
                </div>

                <!-- Status Online & Published -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tipe Event
                        </label>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_online" value="0" 
                                       class="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500"
                                       {{ old('is_online', $event->is_online) == 0 ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Offline</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_online" value="1" 
                                       class="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500"
                                       {{ old('is_online', $event->is_online) == 1 ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Online</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status Publikasi
                        </label>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_published" value="0" 
                                       class="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500"
                                       {{ old('is_published', $event->is_published) == 0 ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Draft</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_published" value="1" 
                                       class="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500"
                                       {{ old('is_published', $event->is_published) == 1 ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700">Published</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Foto Saat Ini -->
                @if($event->foto_path)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Saat Ini
                    </label>
                    <div class="flex items-start gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <img src="{{ asset('jobs/' . $event->foto_path) }}" 
                             alt="Current foto" 
                             class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200">
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-2">Foto yang sedang digunakan</p>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="remove_foto" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700">Hapus foto ini</span>
                            </label>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Upload Foto Baru -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Ganti Foto (Opsional)
                    </label>
                    <div class="mt-1 flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div id="preview-container" class="hidden">
                                <img id="preview-image" src="#" alt="Preview" class="h-24 w-24 rounded-lg object-cover border-2 border-gray-200">
                            </div>
                            <div id="placeholder-icon" class="h-24 w-24 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300 {{ $event->foto_path ? 'hidden' : '' }}">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="relative">
                                <input type="file" 
                                       name="foto" 
                                       id="foto"
                                       accept="image/jpeg,image/png,image/jpg"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <button type="button" class="w-full bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-600 hover:border-teal-500 hover:text-teal-600 transition-colors">
                                    <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <span>Klik untuk pilih foto baru</span>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.events.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Update Event
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function(e) {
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
</script>
@endpush
@endsection