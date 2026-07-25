@extends('layouts.app-sidebar')

@section('title', 'Edit Visi - CCDC')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Visi</h1>
        <a href="{{ route('admin.visi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.visi.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul Visi --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Judul Visi</label>
                <input type="text" name="title" value="{{ old('title', $visi->title) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       placeholder="Masukkan judul visi">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konten Visi --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Konten Visi</label>
                <textarea name="teks" id="visi-textarea" rows="8" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                          placeholder="Tulis visi di sini...">{{ old('teks', $visi->teks) }}</textarea>
                
                {{-- Toolbar bantuan --}}
                <div class="mt-2 flex flex-wrap gap-2">
                    <button type="button" onclick="insertTag('&lt;h3&gt;&lt;/h3&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        Heading
                    </button>
                    <button type="button" onclick="insertTag('&lt;ul&gt;\n  &lt;li&gt;&lt;/li&gt;\n  &lt;li&gt;&lt;/li&gt;\n&lt;/ul&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        List
                    </button>
                    <button type="button" onclick="insertTag('&lt;li&gt;&lt;/li&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        List Item
                    </button>
                    <button type="button" onclick="insertTag('&lt;br&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        Baris Baru
                    </button>
                    <button type="button" onclick="insertTag('&lt;strong&gt;&lt;/strong&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        Bold
                    </button>
                    <button type="button" onclick="insertTag('&lt;em&gt;&lt;/em&gt;')" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 text-sm border border-gray-300">
                        Italic
                    </button>
                </div>
                
                <div class="mt-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <p class="text-xs text-blue-700">
                        <span class="font-semibold">💡 Tips menulis Visi:</span><br>
                        • Gunakan heading &lt;h3&gt; untuk sub-judul<br>
                        • Gunakan &lt;ul&gt; dan &lt;li&gt; untuk membuat list<br>
                        • Gunakan &lt;strong&gt; untuk teks tebal<br>
                        • Contoh list:
                    </p>
                    <pre class="text-xs bg-white p-2 rounded mt-2 text-gray-600 overflow-x-auto">
&lt;ul&gt;
  &lt;li&gt;Menjadi pusat inovasi teknologi terkemuka&lt;/li&gt;
  &lt;li&gt;Mencetak lulusan yang kompeten dan berdaya saing&lt;/li&gt;
  &lt;li&gt;Berkontribusi dalam pengembangan teknologi nasional&lt;/li&gt;
&lt;/ul&gt;</pre>
                </div>
                
                @error('teks')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gambar (Opsional) --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Gambar (Opsional)</label>
                @if($visi->image_path)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ asset('storage/' . $visi->image_path) }}" class="h-24 w-24 object-cover rounded-lg border">
                        <span class="text-sm text-gray-500">Gambar saat ini</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $visi->is_active) ? 'checked' : '' }} 
                           class="w-5 h-5 rounded text-teal-600 focus:ring-teal-500">
                    <span class="text-gray-700 font-medium">Aktifkan Visi</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Jika tidak dicentang, visi tidak akan ditampilkan di halaman user.</p>
            </div>

            {{-- Tombol Action --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.visi.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function insertTag(tag) {
    const textarea = document.getElementById('visi-textarea');
    if (!textarea) return;
    
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const before = text.substring(0, start);
    const after = text.substring(end, text.length);
    
    // Cari posisi kursor setelah insert
    let newCursorPos = start + tag.length;
    
    // Jika tag punya closing tag (seperti <h3></h3>), tempatkan kursor di tengah
    if (tag.includes('></') && !tag.includes('/>')) {
        const openTagEnd = tag.indexOf('>') + 1;
        const closeTagStart = tag.lastIndexOf('<');
        newCursorPos = start + openTagEnd;
    }
    
    textarea.value = before + tag + after;
    textarea.focus();
    textarea.selectionStart = newCursorPos;
    textarea.selectionEnd = newCursorPos;
}

// Preview live (opsional)
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('visi-textarea');
    if (textarea) {
        textarea.addEventListener('keyup', function() {
            // Bisa ditambahkan preview realtime jika mau
        });
    }
});
</script>
@endpush