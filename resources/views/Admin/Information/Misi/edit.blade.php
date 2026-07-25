@extends('layouts.app-sidebar')

@section('title', 'Edit Misi - CCDC')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Misi</h1>
        <a href="{{ route('admin.misi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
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
        <form action="{{ route('admin.misi.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Judul Misi</label>
                <input type="text" name="title" value="{{ old('title', $misi->title) }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       placeholder="Masukkan judul misi">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Konten Misi</label>
                <textarea name="teks" id="misi-textarea" rows="10" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 font-mono"
                          placeholder="Tulis misi dalam format list di sini...">{{ old('teks', $misi->teks) }}</textarea>
                
                {{-- Toolbar bantuan untuk list --}}
                <div class="mt-3 flex flex-wrap gap-2">
                    <button type="button" onclick="insertList()" class="px-4 py-2 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 text-sm border border-teal-200 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        Buat List
                    </button>
                    <button type="button" onclick="insertListItem()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm border border-gray-300 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Item
                    </button>
                    <button type="button" onclick="wrapWithTag('&lt;strong&gt;', '&lt;/strong&gt;')" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm border border-gray-300">
                        Bold
                    </button>
                    <button type="button" onclick="wrapWithTag('&lt;em&gt;', '&lt;/em&gt;')" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm border border-gray-300">
                        Italic
                    </button>
                </div>

                {{-- Contoh dan template --}}
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-blue-800 mb-2">📋 Contoh Format List:</p>
                        <pre class="text-xs bg-white p-2 rounded text-gray-600 overflow-x-auto">
&lt;ul class="list-disc pl-5 space-y-2"&gt;
  &lt;li&gt;Mengembangkan sumber daya manusia yang kompeten&lt;/li&gt;
  &lt;li&gt;Menciptakan inovasi teknologi yang bermanfaat&lt;/li&gt;
  &lt;li&gt;Membangun kolaborasi dengan industri&lt;/li&gt;
  &lt;li&gt;Menyelenggarakan pelatihan teknologi terkini&lt;/li&gt;
&lt;/ul&gt;</pre>
                    </div>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-green-800 mb-2">🔄 Template Siap Pakai:</p>
                        <div class="flex gap-2 flex-wrap">
                            <button type="button" onclick="useTemplate1()" class="px-3 py-1 bg-white text-green-700 rounded text-xs border border-green-300 hover:bg-green-100">
                                Template 1
                            </button>
                            <button type="button" onclick="useTemplate2()" class="px-3 py-1 bg-white text-green-700 rounded text-xs border border-green-300 hover:bg-green-100">
                                Template 2
                            </button>
                            <button type="button" onclick="useTemplate3()" class="px-3 py-1 bg-white text-green-700 rounded text-xs border border-green-300 hover:bg-green-100">
                                Template 3
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Preview hasil --}}
                <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-sm font-medium text-gray-700 mb-2">👁️ Preview:</p>
                    <div id="preview" class="prose max-w-none text-sm">
                        {{-- Preview akan diisi oleh JavaScript --}}
                    </div>
                </div>

                @error('teks')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Gambar (Opsional)</label>
                @if($misi->image_path)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ asset('storage/' . $misi->image_path) }}" class="h-24 w-24 object-cover rounded-lg border">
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

            <div class="mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $misi->is_active) ? 'checked' : '' }} 
                           class="w-5 h-5 rounded text-teal-600 focus:ring-teal-500">
                    <span class="text-gray-700 font-medium">Aktifkan Misi</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Jika tidak dicentang, misi tidak akan ditampilkan di halaman user.</p>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.misi.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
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
const textarea = document.getElementById('misi-textarea');
const preview = document.getElementById('preview');

// Update preview saat teks berubah
textarea.addEventListener('keyup', updatePreview);
textarea.addEventListener('change', updatePreview);

function updatePreview() {
    preview.innerHTML = textarea.value || '<span class="text-gray-400">Belum ada konten</span>';
}

// Panggil sekali saat halaman dimuat
updatePreview();

// Fungsi untuk menyisipkan teks di posisi kursor
function insertText(insertText) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const before = text.substring(0, start);
    const after = text.substring(end, text.length);
    
    textarea.value = before + insertText + after;
    textarea.focus();
    textarea.selectionStart = start + insertText.length;
    textarea.selectionEnd = start + insertText.length;
    
    updatePreview();
}

// Fungsi untuk membungkus teks terpilih dengan tag
function wrapWithTag(openTag, closeTag) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selectedText = textarea.value.substring(start, end);
    const text = textarea.value;
    const before = text.substring(0, start);
    const after = text.substring(end, text.length);
    
    textarea.value = before + openTag + selectedText + closeTag + after;
    textarea.focus();
    textarea.selectionStart = start + openTag.length;
    textarea.selectionEnd = end + openTag.length;
    
    updatePreview();
}

// Fungsi untuk membuat list
function insertList() {
    const listTemplate = `<ul class="list-disc pl-5 space-y-2">
  <li>Misi pertama</li>
  <li>Misi kedua</li>
  <li>Misi ketiga</li>
</ul>`;
    insertText(listTemplate);
}

// Fungsi untuk menambah item list
function insertListItem() {
    insertText('<li>Item baru</li>\n');
}

// Template 1: Misi Organisasi
function useTemplate1() {
    textarea.value = `<ul class="list-disc pl-5 space-y-2">
  <li>Meningkatkan kualitas sumber daya manusia di bidang teknologi</li>
  <li>Mengembangkan inovasi dan riset yang bermanfaat bagi masyarakat</li>
  <li>Membangun jaringan kerjasama dengan industri dan institusi pendidikan</li>
  <li>Menyelenggarakan pelatihan, workshop, dan seminar teknologi terkini</li>
  <li>Menciptakan lingkungan yang kondusif untuk belajar dan berkarya</li>
</ul>`;
    updatePreview();
}

// Template 2: Misi Pendidikan
function useTemplate2() {
    textarea.value = `<ul class="list-disc pl-5 space-y-2">
  <li>Menyelenggarakan pendidikan teknologi yang berkualitas dan relevan</li>
  <li>Mencetak lulusan yang kompeten, inovatif, dan berdaya saing global</li>
  <li>Mengembangkan kurikulum yang adaptif terhadap perkembangan industri</li>
  <li>Meningkatkan kemampuan soft skill dan hard skill mahasiswa</li>
  <li>Mendorong mahasiswa untuk aktif dalam penelitian dan pengabdian masyarakat</li>
</ul>`;
    updatePreview();
}

// Template 3: Misi Pengembangan
function useTemplate3() {
    textarea.value = `<ul class="list-disc pl-5 space-y-2">
  <li>Mengembangkan pusat inovasi dan teknologi terapan</li>
  <li>Mendorong terciptanya startup dan produk teknologi dari mahasiswa</li>
  <li>Meningkatkan kolaborasi dengan berbagai pihak untuk pengembangan teknologi</li>
  <li>Melakukan riset dan publikasi ilmiah di bidang teknologi informasi</li>
  <li>Berkontribusi dalam pemecahan masalah masyarakat melalui teknologi</li>
</ul>`;
    updatePreview();
}

// Keyboard shortcut: Ctrl+B untuk bold, Ctrl+I untuk italic
textarea.addEventListener('keydown', function(e) {
    if (e.ctrlKey || e.metaKey) {
        if (e.key === 'b') {
            e.preventDefault();
            wrapWithTag('<strong>', '</strong>');
        } else if (e.key === 'i') {
            e.preventDefault();
            wrapWithTag('<em>', '</em>');
        }
    }
});
</script>
@endpush