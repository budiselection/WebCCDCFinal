{{-- Button untuk ajukan pengulangan --}}
@if($assessment->canRequestRetry())
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-blue-800 mb-2">
                    🎯 Ajukan Pengulangan Assessment
                </h3>
                <p class="text-blue-700 mb-4">
                    Beberapa kompetensi Anda belum mencapai level maksimal. 
                    Anda dapat mengajukan pengulangan untuk meningkatkan level kompetensi.
                </p>
                
                {{-- List kompetensi yang belum level 3 --}}
                @php
                    $incompleteCompetencies = collect($competencyResults)->where('achieved_level', '<', 3);
                @endphp
                
                @if($incompleteCompetencies->count() > 0)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-blue-800 mb-2">Kompetensi yang dapat ditingkatkan:</p>
                        <ul class="text-sm text-blue-700 space-y-1">
                            @foreach($incompleteCompetencies as $competency)
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                    {{ $competency['competency'] }} (Level {{ $competency['achieved_level'] }}) 
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Form ajukan pengulangan --}}
        <form action="{{ route('user.assessment.retry-button', $assessment) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="retry_reason" class="block text-sm font-medium text-blue-800 mb-2">
                    Alasan pengulangan (opsional):
                </label>
                <textarea 
                    name="retry_reason" 
                    id="retry_reason" 
                    rows="3" 
                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Jelaskan alasan Anda ingin mengulang assessment..."
                ></textarea>
            </div>
            
            <div class="flex items-center justify-between">
                <p class="text-xs text-blue-600">
                    ⏰ Pengulangan dapat diajukan setiap semester
                </p>
                <button 
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Ajukan Pengulangan
                </button>
            </div>
        </form>
    </div>

@elseif($assessment->isRetryPending())
    {{-- Status pending --}}
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-yellow-800">Permintaan Pengulangan Dikirim</h3>
                <p class="text-yellow-700">Permintaan Anda sedang menunggu persetujuan admin.</p>
                @if($assessment->retry_reason)
                    <p class="text-sm text-yellow-600 mt-1">
                        <strong>Alasan:</strong> {{ $assessment->retry_reason }}
                    </p>
                @endif
            </div>
        </div>
    </div>

@elseif($assessment->isRetryApproved())
    {{-- Status approved --}}
    <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-6">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-green-800">Pengulangan Disetujui!</h3>
                <p class="text-green-700">Silakan lanjutkan untuk mengisi assessment pengulangan.</p>
                <a 
                    href="{{ route('user.assessment.create') }}" 
                    class="inline-block mt-3 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors"
                >
                    Mulai Assessment Pengulangan
                </a>
            </div>
        </div>
    </div>
@endif