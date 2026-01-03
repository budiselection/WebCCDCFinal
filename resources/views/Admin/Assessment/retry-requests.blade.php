@extends('layouts.app-sidebar')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Permintaan Pengulangan Assessment</h1>
            <p class="text-gray-600">Kelola permintaan pengulangan dari mahasiswa</p>
        </div>
        <div class="text-sm text-gray-500">
            Total: {{ $pendingRequests->total() }} permintaan
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="text-green-800">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($pendingRequests->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Assessment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Magang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alasan Pengulangan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Request</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pendingRequests as $request)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            #{{ $request->assessment_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $request->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $request->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $request->status_magang == 'magang' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $request->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 max-w-xs">
                            <div class="max-h-20 overflow-y-auto">
                                {{ $request->retry_reason ?: 'Tidak ada alasan' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $request->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="{{ route('admin.assessments.show', $request) }}" 
                               class="text-blue-600 hover:text-blue-900">Detail</a>
                            
                            <form action="{{ route('admin.assessments.approve-retry', $request) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="text-green-600 hover:text-green-900"
                                        onclick="return confirm('Setujui permintaan pengulangan?')">
                                    Setujui
                                </button>
                            </form>
                            
                            <button type="button" 
                                    class="text-red-600 hover:text-red-900"
                                    onclick="showRejectionForm({{ $request->assessment_id }})">
                                Tolak
                            </button>
                        </td>
                    </tr>

                    {{-- Form rejection (hidden) --}}
                    <tr id="rejection-form-{{ $request->assessment_id }}" class="hidden bg-yellow-50">
                        <td colspan="6" class="px-6 py-4">
                            <form action="{{ route('admin.assessments.reject-retry', $request) }}" method="POST">
                                @csrf
                                <div class="flex items-start space-x-4">
                                    <div class="flex-1">
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                                            Alasan Penolakan *
                                        </label>
                                        <textarea name="rejection_reason" id="rejection_reason" 
                                                  rows="3" 
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                                  placeholder="Berikan alasan penolakan..."
                                                  required></textarea>
                                    </div>
                                    <div class="flex flex-col space-y-2 pt-7">
                                        <button type="submit" 
                                                class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                                            Konfirmasi Tolak
                                        </button>
                                        <button type="button" 
                                                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors"
                                                onclick="hideRejectionForm({{ $request->assessment_id }})">
                                            Batal
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pendingRequests->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada permintaan pengulangan</h3>
            <p class="text-gray-500">Belum ada mahasiswa yang mengajukan permintaan pengulangan assessment.</p>
        </div>
    @endif
</div>

<script>
function showRejectionForm(assessmentId) {
    document.getElementById('rejection-form-' + assessmentId).classList.remove('hidden');
}

function hideRejectionForm(assessmentId) {
    document.getElementById('rejection-form-' + assessmentId).classList.add('hidden');
}
</script>
@endsection