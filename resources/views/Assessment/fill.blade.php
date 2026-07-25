@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Form Penilaian Assessment</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                <div>
                    <span class="font-medium">Penilai:</span>
                    {{ $assessmentAssessor->assessor->nama }} ({{ $assessmentAssessor->assessor->role }})
                </div>
                <div>
                    <span class="font-medium">Mahasiswa:</span>
                    {{ $assessmentAssessor->assessment->user->name }}
                </div>
                <div>
                    <span class="font-medium">Status Magang:</span>
                    {{ $assessmentAssessor->assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                </div>
            </div>
        </div>

        {{-- Progress & Instructions --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <h3 class="font-semibold text-blue-800 mb-2">Petunjuk Pengisian</h3>
                    <p class="text-blue-700 text-sm mb-3">
                        Penilaian dibagi dalam <strong>10 kategori kompetensi</strong>. Setiap kategori memiliki 3 level pertanyaan.
                        <strong>Jika menjawab "Tidak Setuju" pada suatu level, maka level-level di atasnya tidak dapat diisi.</strong>
                    </p>
                    <div class="flex flex-wrap gap-4 text-xs">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-1"></div>
                            <span>Level 1 (Wajib)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-1"></div>
                            <span>Level 2 (Membutuhkan Level 1 Setuju)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-1"></div>
                            <span>Level 3 (Membutuhkan Level 2 Setuju)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Competency Categories Navigation --}}
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex overflow-x-auto space-x-2 pb-2">
                @php
                    $competencies = [
                        'A. Integrity' => [1, 2, 3],
                        'B. Communication' => [4, 5, 6],
                        'C. Innovation & Creativity' => [7, 8, 9],
                        'D. Teamwork' => [10, 11, 12],
                        'E. Customer Orientation' => [13, 14, 15],
                        'F. Leadership' => [16, 17, 18],
                        'G. Business Acumen' => [19, 20, 21],
                        'H. Problem Solving & Decision Making' => [22, 23, 24],
                        'I. Achievement Orientation' => [25, 26, 27],
                        'J. Strategic Thinking' => [28, 29, 30]
                    ];
                @endphp
                
                @foreach($competencies as $competencyName => $questionIds)
                <button type="button" 
                        onclick="showCompetency('{{ $competencyName }}')"
                        class="competency-btn px-4 py-2 rounded-lg border transition-colors whitespace-nowrap
                               {{ $loop->first ? 'bg-blue-100 border-blue-300 text-blue-800' : 'bg-gray-100 border-gray-300 text-gray-700 hover:bg-gray-200' }}"
                        data-competency="{{ $competencyName }}">
                    {{ $competencyName }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Assessment Form --}}
        <form action="{{ route('user.assessment.fill', $assessmentAssessor->token) }}" method="POST" id="assessmentForm">
            @csrf

            {{-- Competency Cards --}}
            @php
                $competencyIndex = 0;
            @endphp
            
            @foreach($competencies as $competencyName => $questionIds)
            <div class="competency-card bg-white rounded-lg shadow-md p-6 mb-6 {{ $competencyIndex == 0 ? '' : 'hidden' }}" 
                 id="card-{{ $competencyName }}"
                 data-competency="{{ $competencyName }}">
                
                {{-- Card Header --}}
                <div class="border-b border-gray-200 pb-4 mb-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $competencyName }}</h2>
                            <p class="text-gray-600">Jawab pertanyaan secara berurutan dari Level 1 ke Level 3</p>
                        </div>
                        <div class="text-sm text-gray-500">
                            Kategori {{ $loop->iteration }}/10
                        </div>
                    </div>
                </div>

                {{-- Dependency Status --}}
                <div class="mb-4 dependency-alert hidden">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-yellow-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div>
                                <p class="text-yellow-800 text-sm">
                                    <span class="font-medium">Perhatian:</span> 
                                    Karena menjawab "Tidak Setuju" pada level sebelumnya, level di atasnya tidak dapat diisi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Questions --}}
                <div class="space-y-6">
                    @foreach($questionIds as $levelIndex => $questionId)
                    @php
                        $question = $questions->where('question_id', $questionId)->first();
                        $levelNumber = $levelIndex + 1;
                        $levelNames = ['Level 1 ', 'Level 2', 'Level 3'];
                        $levelColors = ['bg-yellow-100 border-yellow-300', 'bg-blue-100 border-blue-300', 'bg-green-100 border-green-300'];
                        $levelTextColors = ['text-yellow-800', 'text-blue-800', 'text-green-800'];
                        $dependencyLevel = $levelNumber;
                    @endphp
                    
                    @if($question)
                    <div class="question-card border rounded-lg p-6 transition-all hover:shadow-md
                              {{ $levelColors[$levelIndex] }} 
                              {{ $levelNumber > 1 ? 'dependency-level-' . $levelNumber : '' }}"
                         data-question-id="{{ $question->question_id }}"
                         data-level="{{ $levelNumber }}"
                         data-competency="{{ $competencyName }}">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-start space-x-4 flex-1">
                                <div class="w-10 h-10 {{ $levelColors[$levelIndex] }} {{ $levelTextColors[$levelIndex] }} rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                                    Lvl {{ $levelNumber }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <span class="px-2 py-1 {{ $levelTextColors[$levelIndex] }} bg-white text-xs font-medium rounded border">
                                            {{ $levelNames[$levelIndex] }}
                                            @if($levelNumber > 1)
                                            <span class="ml-1 text-gray-500 text-xs">
                                                (Membutuhkan Level {{ $levelNumber-1 }} Setuju)
                                            </span>
                                            @endif
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900">{{ $question->teks }}</h3>
                                </div>
                            </div>
                        </div>

                        {{-- Answer Options --}}
                        <div class="flex space-x-6">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" 
                                       name="answers[{{ $question->question_id }}]" 
                                       value="1" 
                                       {{ $levelNumber == 1 ? 'required' : '' }}
                                       class="answer-radio w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300"
                                       data-level="{{ $levelNumber }}"
                                       data-competency="{{ $competencyName }}"
                                       {{ $levelNumber > 1 ? 'disabled' : '' }}>
                                <span class="text-green-600 font-medium flex items-center">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Saya Sudah Mencapai Level Kompetensi Ini
                                </span>
                            </label>

                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" 
                                       name="answers[{{ $question->question_id }}]" 
                                       value="0"
                                       {{ $levelNumber == 1 ? 'required' : '' }}
                                       class="answer-radio w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300"
                                       data-level="{{ $levelNumber }}"
                                       data-competency="{{ $competencyName }}"
                                       {{ $levelNumber > 1 ? 'disabled' : '' }}>
                                <span class="text-red-600 font-medium flex items-center">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                     Saya Belum Mencapai Level Kompetensi Ini
                                </span>
                            </label>
                        </div>

                        {{-- Status Message --}}
                        @if($levelNumber > 1)
                        <div class="mt-3 status-message text-xs text-gray-500 italic">
                            🔒 Tunggu sampai Level {{ $levelNumber-1 }} dijawab "Setuju"
                        </div>
                        @endif
                    </div>
                    @endif
                    @endforeach
                </div>

                {{-- Navigation Buttons --}}
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        @if(!$loop->first)
                        <button type="button" onclick="previousCompetency()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition-colors">
                            ← Sebelumnya
                        </button>
                        @else
                        <div></div>
                        @endif

                        @if(!$loop->last)
                        <button type="button" onclick="nextCompetency()" class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                            Selanjutnya →
                        </button>
                        @else
                        <button type="submit" class="px-6 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition-colors">
                            ✅ Submit Semua Penilaian
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @php $competencyIndex++; @endphp
            @endforeach

            {{-- Hidden field untuk menyimpan dependency state --}}
            <input type="hidden" name="dependency_state" id="dependencyState" value="">
        </form>
    </div>
</div>

<script>
// Competency Navigation
const competencies = {!! json_encode(array_keys($competencies)) !!};
let currentCompetencyIndex = 0;

// Store dependency state
const dependencyState = {};

function showCompetency(competencyName) {
    // Hide all cards
    document.querySelectorAll('.competency-card').forEach(card => {
        card.classList.add('hidden');
    });
    
    // Show selected card
    const currentCard = document.getElementById(`card-${competencyName}`);
    currentCard.classList.remove('hidden');
    
    // Update navigation buttons
    updateNavigation(competencyName);
    
    // Update active button
    document.querySelectorAll('.competency-btn').forEach(btn => {
        if (btn.dataset.competency === competencyName) {
            btn.classList.add('bg-blue-100', 'border-blue-300', 'text-blue-800');
            btn.classList.remove('bg-gray-100', 'border-gray-300', 'text-gray-700');
        } else {
            btn.classList.remove('bg-blue-100', 'border-blue-300', 'text-blue-800');
            btn.classList.add('bg-gray-100', 'border-gray-300', 'text-gray-700');
        }
    });
    
    // Update current index
    currentCompetencyIndex = competencies.indexOf(competencyName);
    
    // Update dependency status for this competency
    updateDependencyStatus(competencyName);
}

function nextCompetency() {
    if (currentCompetencyIndex < competencies.length - 1) {
        showCompetency(competencies[currentCompetencyIndex + 1]);
    }
}

function previousCompetency() {
    if (currentCompetencyIndex > 0) {
        showCompetency(competencies[currentCompetencyIndex - 1]);
    }
}

function updateNavigation(competencyName) {
    currentCompetencyIndex = competencies.indexOf(competencyName);
}

// Dependency Management Functions
function setupCompetencyDependencies() {
    // Add event listeners to all radio buttons
    document.querySelectorAll('.answer-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const competency = this.dataset.competency;
            const level = parseInt(this.dataset.level);
            const value = this.value;
            
            // Store the answer
            if (!dependencyState[competency]) {
                dependencyState[competency] = {};
            }
            dependencyState[competency][level] = value;
            
            // Update dependency state in hidden field
            document.getElementById('dependencyState').value = JSON.stringify(dependencyState);
            
            // Update UI based on answer
            updateDependencyUI(competency, level, value);
        });
    });
}

function updateDependencyUI(competency, level, value) {
    const currentCard = document.getElementById(`card-${competency}`);
    
    // If "Tidak Setuju" (0) is selected
    if (value === '0') {
        // Disable all higher levels in this competency
        for (let i = level + 1; i <= 3; i++) {
            disableLevel(competency, i);
            
            // Also uncheck any previously checked higher level radios
            const higherRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${i}"]:checked`);
            higherRadios.forEach(radio => {
                radio.checked = false;
                // Remove from dependency state
                if (dependencyState[competency] && dependencyState[competency][i]) {
                    delete dependencyState[competency][i];
                }
            });
        }
        
        // Show dependency alert
        const alertDiv = currentCard.querySelector('.dependency-alert');
        if (alertDiv) {
            alertDiv.classList.remove('hidden');
        }
    } 
    // If "Setuju" (1) is selected
    else if (value === '1') {
        // Enable the next level if it exists
        const nextLevel = level + 1;
        if (nextLevel <= 3) {
            enableLevel(competency, nextLevel);
        }
        
        // Hide dependency alert if all levels are "Setuju" or it's level 3
        if (level === 3 || areAllPreviousLevelsAgree(competency, level)) {
            const alertDiv = currentCard.querySelector('.dependency-alert');
            if (alertDiv) {
                alertDiv.classList.add('hidden');
            }
        }
    }
    
    // Update status messages
    updateStatusMessages(competency);
}

function disableLevel(competency, level) {
    const currentCard = document.getElementById(`card-${competency}`);
    const levelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level}"]`);
    const levelCard = currentCard.querySelector(`.question-card[data-level="${level}"]`);
    
    // Disable radio buttons
    levelRadios.forEach(radio => {
        radio.disabled = true;
    });
    
    // Visual feedback - make card look disabled
    if (levelCard) {
        levelCard.classList.add('opacity-60', 'bg-gray-50');
        levelCard.classList.remove('hover:shadow-md');
        
        // Update status message
        const statusMsg = levelCard.querySelector('.status-message');
        if (statusMsg) {
            statusMsg.innerHTML = '❌ <span class="text-red-600">Tidak dapat diisi karena level sebelumnya "Tidak Setuju"</span>';
        }
    }
}

function enableLevel(competency, level) {
    const currentCard = document.getElementById(`card-${competency}`);
    const levelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level}"]`);
    const levelCard = currentCard.querySelector(`.question-card[data-level="${level}"]`);
    
    // Only enable if previous level is "Setuju"
    const prevLevel = level - 1;
    const prevRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${prevLevel}"]:checked`);
    const isPrevAgree = Array.from(prevRadios).some(radio => radio.value === '1');
    
    if (isPrevAgree) {
        // Enable radio buttons
        levelRadios.forEach(radio => {
            radio.disabled = false;
        });
        
        // Remove disabled visual feedback
        if (levelCard) {
            levelCard.classList.remove('opacity-60', 'bg-gray-50');
            levelCard.classList.add('hover:shadow-md');
            
            // Update status message
            const statusMsg = levelCard.querySelector('.status-message');
            if (statusMsg) {
                statusMsg.innerHTML = '✅ <span class="text-green-600">Sekarang dapat diisi</span>';
                // Clear message after 2 seconds
                setTimeout(() => {
                    statusMsg.innerHTML = '';
                }, 2000);
            }
        }
    }
}

function areAllPreviousLevelsAgree(competency, currentLevel) {
    const currentCard = document.getElementById(`card-${competency}`);
    
    for (let i = 1; i < currentLevel; i++) {
        const levelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${i}"]:checked`);
        const isLevelAgree = Array.from(levelRadios).some(radio => radio.value === '1');
        
        if (!isLevelAgree) {
            return false;
        }
    }
    
    return true;
}

function updateDependencyStatus(competency) {
    const currentCard = document.getElementById(`card-${competency}`);
    
    // Check each level and update UI accordingly
    for (let level = 1; level <= 3; level++) {
        const levelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level}"]:checked`);
        
        if (levelRadios.length > 0) {
            const value = levelRadios[0].value;
            updateDependencyUI(competency, level, value);
        } else if (level > 1) {
            // If no answer yet, check if previous level is answered and "Setuju"
            const prevLevelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level-1}"]:checked`);
            const isPrevAnswered = prevLevelRadios.length > 0;
            const isPrevAgree = isPrevAnswered && prevLevelRadios[0].value === '1';
            
            if (!isPrevAgree && level > 1) {
                disableLevel(competency, level);
            }
        }
    }
}

function updateStatusMessages(competency) {
    const currentCard = document.getElementById(`card-${competency}`);
    
    for (let level = 2; level <= 3; level++) {
        const levelCard = currentCard.querySelector(`.question-card[data-level="${level}"]`);
        if (!levelCard) continue;
        
        const statusMsg = levelCard.querySelector('.status-message');
        if (!statusMsg) continue;
        
        const prevLevelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level-1}"]:checked`);
        const isPrevAnswered = prevLevelRadios.length > 0;
        
        if (!isPrevAnswered) {
            statusMsg.innerHTML = '🔒 <span class="text-gray-600">Tunggu sampai Level ' + (level-1) + ' dijawab</span>';
        } else if (prevLevelRadios[0].value === '0') {
            statusMsg.innerHTML = '❌ <span class="text-red-600">Tidak dapat diisi karena Level ' + (level-1) + ' "Tidak Setuju"</span>';
        } else {
            statusMsg.innerHTML = '✅ <span class="text-green-600">Sekarang dapat diisi</span>';
        }
    }
}

// Form validation
document.getElementById('assessmentForm').addEventListener('submit', function(e) {
    let isValid = true;
    const errorMessages = [];
    const missingLevel1 = [];
    
    // Check each competency
    competencies.forEach(competency => {
        const currentCard = document.getElementById(`card-${competency}`);
        
        // Level 1 is always required
        const level1Radios = currentCard.querySelectorAll(`.answer-radio[data-level="1"]`);
        const level1Checked = Array.from(level1Radios).some(radio => radio.checked);
        
        if (!level1Checked) {
            isValid = false;
            missingLevel1.push(competency);
        }
        
        // Check if higher levels are answered when they shouldn't be
        for (let level = 2; level <= 3; level++) {
            const prevLevelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level-1}"]:checked`);
            const currentLevelRadios = currentCard.querySelectorAll(`.answer-radio[data-level="${level}"]:checked`);
            
            // If previous level is "Tidak Setuju", current level should not be answered
            if (prevLevelRadios.length > 0 && prevLevelRadios[0].value === '0' && currentLevelRadios.length > 0) {
                isValid = false;
                errorMessages.push(`- ${competency}: Level ${level} tidak boleh diisi karena Level ${level-1} "Tidak Setuju"`);
            }
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        let message = '⚠️ Penilaian belum lengkap!\n\n';
        
        if (missingLevel1.length > 0) {
            message += '📋 Kategori yang belum dijawab Level 1:\n';
            missingLevel1.forEach((c, idx) => {
                message += `   ${idx + 1}. ${c}\n`;
            });
            message += '\n';
        }
        
        if (errorMessages.length > 0) {
            message += '❌ Kesalahan pengisian:\n';
            errorMessages.forEach(msg => {
                message += `   ${msg}\n`;
            });
            message += '\n';
        }
        
        message += 'Silakan lengkapi semua penilaian sebelum submit.';
        alert(message);
        
        // Go to first competency with error
        if (missingLevel1.length > 0) {
            showCompetency(missingLevel1[0]);
        } else if (errorMessages.length > 0) {
            const firstError = errorMessages[0];
            const competencyMatch = firstError.match(/^-\s(.+?):/);
            if (competencyMatch) {
                showCompetency(competencyMatch[1]);
            }
        }
        return false;
    }
    
    // Show confirmation before submit
    const confirmed = confirm('Apakah Anda yakin semua penilaian sudah benar dan ingin mengirimkan hasil assessment?');
    if (!confirmed) {
        e.preventDefault();
        return false;
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize first competency
    showCompetency(competencies[0]);
    
    // Setup dependency system
    setupCompetencyDependencies();
    
    // Initialize dependency state for all competencies
    competencies.forEach(competency => {
        dependencyState[competency] = {};
    });
});

// Prevent form resubmission
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>

<style>
.competency-card {
    transition: all 0.3s ease;
}
.hidden {
    display: none;
}
.question-card.disabled {
    opacity: 0.6;
    background-color: #f9fafb;
    pointer-events: none;
}
.answer-radio:disabled {
    cursor: not-allowed;
    opacity: 0.5;
}
</style>
@endsection