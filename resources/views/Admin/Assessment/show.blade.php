@extends('layouts.app-sidebar')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manage Assessment #{{ $assessment->assessment_id }}</h1>
                <p class="text-gray-600">Kelola penilai dan lihat progress</p>
            </div>
            <a href="{{ route('admin.assessments.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                ← Back to List
            </a>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column - Assessment Info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Assessment Details --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Assessment Details</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Mahasiswa</label>
                        <p class="text-gray-900">{{ $assessment->user->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-gray-900">{{ $assessment->user->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status Magang</label>
                        <p class="text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assessment->status_magang == 'magang' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $assessment->status_magang == 'magang' ? 'Sedang Magang' : 'Tidak Magang' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status Assessment</label>
                        <p class="text-gray-900">
                            @if($assessment->status == 'draft')
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Draft</span>
                            @elseif($assessment->status == 'in_review')
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">In Review</span>
                            @else
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Completed</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Tanggal Dibuat</label>
                        <p class="text-gray-900">{{ $assessment->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Terakhir Update</label>
                        <p class="text-gray-900">{{ $assessment->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            {{-- Assign Assessors Form --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Assign Penilai</h2>
                
                <form action="{{ route('admin.assessments.assign', $assessment) }}" method="POST">
                    @csrf
                    
                    <div class="space-y-4">
                        {{-- Dosen Pembimbing --}}
<div x-data="{ 
    search: '', 
    open: false, 
    selectedDosen: null,
    dosens: {{ json_encode($availableDosens) }},
    
    get filteredDosens() {
        if (!this.search) return this.dosens;
        return this.dosens.filter(dosen => 
            dosen.nama.toLowerCase().includes(this.search.toLowerCase()) ||
            dosen.email.toLowerCase().includes(this.search.toLowerCase())
        );
    }
}" class="mb-4">
    
    <label class="block text-sm font-medium text-gray-700 mb-2">Dosen Pembimbing *</label>
    
    {{-- Input untuk menampilkan yang dipilih --}}
    <input type="hidden" name="dosen_id" x-model="selectedDosen?.assessor_id" required>
    
    <div class="relative">
        {{-- Trigger button --}}
        <button @click="open = !open" type="button"
                class="w-full text-left border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <template x-if="selectedDosen">
                <span x-text="selectedDosen.nama + ' (' + selectedDosen.email + ')'"></span>
            </template>
            <template x-if="!selectedDosen">
                <span class="text-gray-400">Pilih Dosen Pembimbing</span>
            </template>
        </button>
        
        {{-- Dropdown dengan search --}}
        <div x-show="open" @click.outside="open = false"
             class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg">
            
            {{-- Search input --}}
            <div class="p-2 border-b">
                <input type="text" x-model="search" 
                       placeholder="Cari dosen..." 
                       class="w-full px-3 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            {{-- List dosen --}}
            <div class="max-h-60 overflow-y-auto">
                <template x-for="dosen in filteredDosens" :key="dosen.assessor_id">
                    <button type="button"
                            @click="selectedDosen = dosen; open = false"
                            class="w-full text-left px-3 py-2 hover:bg-blue-50">
                        <div class="font-medium" x-text="dosen.nama"></div>
                        <div class="text-sm text-gray-500" x-text="dosen.email"></div>
                    </button>
                </template>
                
                <div x-show="filteredDosens.length === 0" 
                     class="px-3 py-2 text-gray-500 text-center">
                    Dosen tidak ditemukan
                </div>
            </div>
        </div>
    </div>
</div>

                        {{-- Mentor --}}
                        @if($assessment->isMagang())
                        <div x-data="{ 
    search: '', 
    open: false, 
    selectedMentor: null,
    mentors: {{ json_encode($availableMentors) }},
    
    get filteredMentors() {
        if (!this.search) return this.mentors;
        return this.mentors.filter(mentor => 
            mentor.nama.toLowerCase().includes(this.search.toLowerCase()) ||
            mentor.email.toLowerCase().includes(this.search.toLowerCase())
        );
    }
}" class="mb-4">
    
    <label class="block text-sm font-medium text-gray-700 mb-2">Mentor Magang *</label>
    
    {{-- Input untuk menampilkan yang dipilih --}}
    <input type="hidden" name="mentor_id" x-model="selectedMentor?.assessor_id" required>
    
    <div class="relative">
        {{-- Trigger button --}}
        <button @click="open = !open" type="button"
                class="w-full text-left border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <template x-if="selectedMentor">
                <span x-text="selectedMentor.nama + ' (' + selectedMentor.email + ')'"></span>
            </template>
            <template x-if="!selectedMentor">
                <span class="text-gray-400">Pilih Mentor Magang</span>
            </template>
        </button>
        
        {{-- Dropdown dengan search --}}
        <div x-show="open" @click.outside="open = false"
             class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg">
            
            {{-- Search input --}}
            <div class="p-2 border-b">
                <input type="text" x-model="search" 
                       placeholder="Cari mentor..." 
                       class="w-full px-3 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            {{-- List mentor --}}
            <div class="max-h-60 overflow-y-auto">
                <template x-for="mentor in filteredMentors" :key="mentor.assessor_id">
                    <button type="button"
                            @click="selectedMentor = mentor; open = false"
                            class="w-full text-left px-3 py-2 hover:bg-blue-50">
                        <div class="font-medium" x-text="mentor.nama"></div>
                        <div class="text-sm text-gray-500" x-text="mentor.email"></div>
                    </button>
                </template>
                
                <div x-show="filteredMentors.length === 0" 
                     class="px-3 py-2 text-gray-500 text-center">
                    Mentor tidak ditemukan
                </div>
            </div>
        </div>
    </div>
</div>
                        @endif

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-blue-800 text-sm">
                                    @if($assessment->isMagang())
                                        Sistem akan menugaskan 3 penilai: Dosen, Mentor, dan Diri Sendiri
                                    @else
                                        Sistem akan menugaskan 2 penilai: Dosen dan Diri Sendiri
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                                Assign Penilai
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column - Assessors List --}}
        <div class="space-y-6">
            {{-- Current Assessors --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Penilai yang Ditugaskan</h2>
                
                @if($assessment->assessmentAssessors->count() > 0)
                    <div class="space-y-3">
                        @foreach($assessment->assessmentAssessors as $assessmentAssessor)
                        <div class="border border-gray-200 rounded-lg p-3">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $assessmentAssessor->assessor->nama }}</h4>
                                    <p class="text-sm text-gray-500">{{ $assessmentAssessor->assessor->role }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full {{ $assessmentAssessor->has_responded ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $assessmentAssessor->has_responded ? 'Sudah Mengisi' : 'Belum Mengisi' }}
                                </span>
                            </div>
                            @if($assessmentAssessor->has_responded)
                                <p class="text-xs text-gray-500">Diisi pada: {{ $assessmentAssessor->responded_at->format('d M Y H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-500">Token: {{ $assessmentAssessor->token }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada penilai yang ditugaskan.</p>
                @endif
            </div>

            {{-- Status Update --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h2>
                <form action="{{ route('admin.assessments.update-status', $assessment) }}" method="POST">
                    @csrf
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="draft" {{ $assessment->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="in_review" {{ $assessment->status == 'in_review' ? 'selected' : '' }}>In Review</option>
                        <option value="completed" {{ $assessment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <button type="submit" class="w-full px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection