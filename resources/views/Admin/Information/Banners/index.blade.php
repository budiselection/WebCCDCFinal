@extends('layouts.app-sidebar')

@section('title', 'Kelola Banner')

@section('content')
<div class="container-fluid px-4">
  <div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Banner</h1>
    <p class="text-gray-600">Kelola semua banner website</p>
  </div>

  <!-- Success Message -->
  @if(session('success'))
  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
  </div>
  @endif

  <!-- Header dengan Tombol Tambah -->
  <div class="flex justify-between items-center mb-6">
    <div class="flex space-x-4">
      <a href="{{ route('admin.banners.create') }}"
        class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Banner
      </a>
    </div>
  </div>

  <!-- Table Banner -->
  <div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @forelse($banners as $banner)
        <tr class="hover:bg-gray-50">
          <!-- Gambar -->
          <td class="px-6 py-4 whitespace-nowrap">
            @if($banner->image_path)
            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}"
              class="w-16 h-12 object-cover rounded">
            @else
            <div class="w-16 h-12 bg-gray-200 rounded flex items-center justify-center">
              <span class="text-gray-400 text-sm">No Image</span>
            </div>
            @endif
          </td>

          <!-- Judul -->
          <td class="px-6 py-4">
            <div class="text-sm font-medium text-gray-900">{{ $banner->title }}</div>
            @if($banner->teks) {{-- ✅ FIX: 'content' → 'teks' --}}
            <div class="text-sm text-gray-500 truncate max-w-xs">{{ strip_tags($banner->teks) }}</div> {{-- ✅ FIX --}}
            @endif
          </td>

          <!-- Tipe -->
          <td class="px-6 py-4 whitespace-nowrap">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $banner->type == 'banner' ? 'bg-blue-100 text-blue-800' : 
                                       ($banner->type == 'partner' ? 'bg-green-100 text-green-800' : 
                                       'bg-gray-100 text-gray-800') }}">
              {{ $banner->type }}
            </span>
          </td>

          <!-- Status -->
          <td class="px-6 py-4 whitespace-nowrap">
            <form action="{{ route('admin.banners.toggle-status', $banner->banner_id) }}" method="POST" class="inline">
              @csrf
              <button type="submit"
                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full cursor-pointer
                                           {{ $banner->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
              </button>
            </form>
          </td>

          <!-- Tanggal -->
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
            {{ $banner->created_at->format('d/m/Y') }}
          </td>

          <!-- Aksi -->
          <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
            <a href="{{ route('admin.banners.edit', $banner->banner_id) }}"
              class="text-blue-600 hover:text-blue-900">Edit</a>

            <form action="{{ route('admin.banners.destroy', $banner->banner_id) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-red-600 hover:text-red-900"
                onclick="return confirm('Apakah Anda yakin ingin menghapus banner ini?')">
                Hapus
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="px-6 py-4 text-center text-gray-500">
            Belum ada banner
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection