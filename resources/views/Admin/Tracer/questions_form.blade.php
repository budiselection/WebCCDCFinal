@extends('layouts.app-sidebar')

@section('title', isset($question) ? 'Edit Pertanyaan' : 'Tambah Pertanyaan')
@section('page_title', isset($question) ? 'Edit Pertanyaan' : 'Tambah Pertanyaan Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-4 flex items-center text-sm text-gray-600">
        <a href="{{ route('admin.tracer.questions') }}" class="hover:text-teal-600 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Daftar Pertanyaan
        </a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-gray-800 font-medium">{{ isset($question) ? 'Edit' : 'Tambah' }} Pertanyaan</span>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ isset($question) ? route('admin.tracer.questions.update', $question->question_id) : route('admin.tracer.questions.store') }}" 
              method="POST">
            @csrf
            @if(isset($question))
                @method('PUT')
            @endif

            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-teal-50 to-teal-100/50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    {{ isset($question) ? 'Edit Pertanyaan' : 'Informasi Pertanyaan Baru' }}
                </h3>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-6">
                <!-- Section -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Section <span class="text-red-500">*</span>
                    </label>
                    <select name="section" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('section') border-red-500 @enderror"
                            required>
                        <option value="">-- Pilih Section --</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec }}" 
                                {{ old('section', isset($question) ? $question->section : request('section')) == $sec ? 'selected' : '' }}>
                                Section {{ $sec }}
                            </option>
                        @endforeach
                    </select>
                    @error('section')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kode Pertanyaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Pertanyaan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="code" 
                           value="{{ old('code', isset($question) ? $question->code : $nextCode) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('code') border-red-500 @enderror font-mono"
                           placeholder="Contoh: A1, B2, C1"
                           required>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">💡 Gunakan format yang konsisten, misal: A1, A2, B1, dst.</p>
                </div>

                <!-- Pertanyaan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pertanyaan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="question" 
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('question') border-red-500 @enderror"
                              placeholder="Tulis pertanyaan tracer study di sini..."
                              required>{{ old('question', isset($question) ? $question->question : '') }}</textarea>
                    @error('question')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Wajib Diisi -->
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" 
                               name="is_required" 
                               value="1"
                               class="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500"
                               {{ old('is_required', isset($question) ? $question->is_required : true) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Wajib diisi oleh alumni</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1 ml-7">
                        Jika dicentang, alumni harus menjawab pertanyaan ini sebelum melanjutkan ke section berikutnya.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.tracer.questions', ['section' => old('section', isset($question) ? $question->section : request('section'))]) }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    {{ isset($question) ? 'Update' : 'Simpan' }} Pertanyaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection