@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Buat Assessment Baru</h1>

        {{-- Assessment Status --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Status Assessment Anda</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="text-center p-4 border rounded-lg {{ $assessmentCount['tidak_magang'] > 0 ? 'bg-green-50 border-green-200' : 'bg-blue-50 border-blue-200' }}">
                    <div class="text-2xl font-bold {{ $assessmentCount['tidak_magang'] > 0 ? 'text-green-600' : 'text-blue-600' }}">
                        {{ $assessmentCount['tidak_magang'] }}/1
                    </div>
                    <div class="text-sm text-gray-600">Tidak Magang</div>
                    @if($assessmentCount['tidak_magang'] > 0)
                        <div class="text-xs text-green-600 mt-1">✅ Sudah dibuat</div>
                    @else
                        <div class="text-xs text-blue-600 mt-1">🟢 Bisa dibuat</div>
                    @endif
                </div>
                
                <div class="text-center p-4 border rounded-lg {{ $assessmentCount['magang'] > 0 ? 'bg-green-50 border-green-200' : 'bg-blue-50 border-blue-200' }}">
                    <div class="text-2xl font-bold {{ $assessmentCount['magang'] > 0 ? 'text-green-600' : 'text-blue-600' }}">
                        {{ $assessmentCount['magang'] }}/1
                    </div>
                    <div class="text-sm text-gray-600">Magang</div>
                    @if($assessmentCount['magang'] > 0)
                        <div class="text-xs text-green-600 mt-1">✅ Sudah dibuat</div>
                    @else
                        <div class="text-xs text-blue-600 mt-1">🟢 Bisa dibuat</div>
                    @endif
                </div>
            </div>

            {{-- Info Message --}}
            @if($assessmentCount['magang'] >= 1 && $assessmentCount['tidak_magang'] >= 1)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <span class="text-yellow-800">
                            Anda sudah mencapai batas maksimal assessment (1x magang + 1x tidak magang).
                        </span>
                    </div>
                </div>
            @else
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-blue-700 text-sm">
                            Setiap mahasiswa dapat membuat maksimal 2 assessment: 1 untuk status magang dan 1 untuk tidak magang.
                        </span>
                    </div>
                </div>
            @endif
        </div>

        {{-- Create Form (Hanya tampil jika belum mencapai limit) --}}
        @if(!($assessmentCount['magang'] >= 1 && $assessmentCount['tidak_magang'] >= 1))
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Pilih Status Magang</h2>
            
            <form action="{{ route('user.assessment.store') }}" method="POST">
                @csrf
                
                <div class="space-y-4">
                    {{-- Option: Tidak Magang --}}
                    @if($assessmentCount['tidak_magang'] == 0)
                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-colors">
                        <input type="radio" name="status_magang" value="tidak" required class="w-5 h-5 text-blue-600 mr-3">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">Tidak Sedang Magang</div>
                            <div class="text-sm text-gray-600 mt-1">
                                Pilih jika Anda tidak sedang menjalani magang/kuliah sambil kerja.
                            </div>
                        </div>
                        <div class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                            Available
                        </div>
                    </label>
                    @else
                    <div class="flex items-center p-4 border border-gray-200 rounded-lg bg-gray-50">
                        <div class="flex-1">
                            <div class="font-medium text-gray-500">Tidak Sedang Magang</div>
                            <div class="text-sm text-gray-400 mt-1">Sudah dibuat sebelumnya</div>
                        </div>
                        <div class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                            Used
                        </div>
                    </div>
                    @endif

                    {{-- Option: Magang --}}
                    @if($assessmentCount['magang'] == 0)
                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-colors">
                        <input type="radio" name="status_magang" value="magang" required class="w-5 h-5 text-blue-600 mr-3">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">Sedang Magang</div>
                            <div class="text-sm text-gray-600 mt-1">
                                Pilih jika Anda sedang menjalani program magang/kuliah sambil kerja.
                            </div>
                        </div>
                        <div class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                            Available
                        </div>
                    </label>
                    @else
                    <div class="flex items-center p-4 border border-gray-200 rounded-lg bg-gray-50">
                        <div class="flex-1">
                            <div class="font-medium text-gray-500">Sedang Magang</div>
                            <div class="text-sm text-gray-400 mt-1">Sudah dibuat sebelumnya</div>
                        </div>
                        <div class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                            Used
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Submit Button --}}
                <div class="mt-6">
                    <button type="submit" 
                            class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Buat Assessment Baru
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection