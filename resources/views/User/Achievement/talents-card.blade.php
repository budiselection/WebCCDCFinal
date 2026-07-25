{{-- talents-card.blade.php --}}
<div class="bg-white border rounded-2xl shadow-sm p-6 mb-10">
    {{-- Debug: cek apakah relasi terload --}}

    {{-- Header Profil --}}
    <div class="flex items-start space-x-6 mb-6">
        @if($user->profile)
            <img src="{{ asset('storage/' . $user->profile) }}" 
                 alt="Profile {{ $user->name }}"
                 class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 group-hover:opacity-75 transition">
        @else
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-teal-500 to-cyan-500 flex items-center justify-center text-white font-bold text-2xl border-2 border-gray-200 group-hover:opacity-75 transition">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        
        {{-- Optional: Tambahkan icon edit jika ingin --}}
        @if(false) {{-- Ganti dengan kondisi jika ingin menampilkan icon edit --}}
        <label for="photo" 
               class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full opacity-0 group-hover:opacity-100 transition cursor-pointer">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </label>
        <input type="file" id="photo" class="hidden">
        @endif
             <div class="flex-1">
        
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
        
                <p class="text-gray-600 text-lg">{{ $user->jurusan ?? 'Mahasiswa Informatika' }}</p>
                    
                {{-- Hard Skills --}}

                <div class="mb-4">

                    <div class="flex flex-wrap gap-2">
                        @php
                        $hardSkills = $user->skills->where('type', 'hard');
                        @endphp
                        @if($hardSkills->isNotEmpty())
                        @foreach($hardSkills as $skill)
                        <span class="px-4 py-1.5 bg-teal-50 text-teal-700 rounded-lg text-sm font-medium border border-teal-100 hover:bg-teal-100 transition duration-200">
                            {{ $skill->name }}
                        </span>
                        @endforeach
                        @else
                        <span class="px-4 py-1.5 bg-gray-50 text-gray-400 rounded-lg text-sm border border-gray-200">
                            Belum ada skill
                        </span>
                        @endif
                    </div>
                </div>
                {{-- Soft Skills --}}
                <div>
                    <div class="flex flex-wrap gap-2">
                        @php
                        $softSkills = $user->skills->where('type', 'soft');
                        @endphp
                        @if($softSkills->isNotEmpty())
                        @foreach($softSkills as $skill)
                        <span class="px-4 py-1.5 bg-orange-50 text-orange-700 rounded-lg text-sm font-medium border border-orange-100 hover:bg-orange-100 transition duration-200">
                            {{ $skill->name }}
                        </span>
                        @endforeach
                        @else<span class="px-4 py-1.5 bg-gray-50 text-gray-400 rounded-lg text-sm border border-gray-200">
                            Belum ada skill
                        </span>
                        @endif
                    </div>
                </div>


            {{-- Kontak --}}
            <div class="flex flex-wrap gap-3 mt-6">
                <a href="mailto:{{ $user->email }}" 
                   class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-lg text-gray-700 text-sm hover:bg-gray-50 transition duration-200">
                   <span class="text-lg">📧</span>
                   Email
                </a>
                @if($user->linkedin)
                    <a href="{{ e($user->linkedin) }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-lg text-gray-700 text-sm hover:bg-gray-50 transition duration-200">
                       <span class="text-lg">🔗</span>
                       LinkedIn
                    </a>
                @endif
                @if($user->github)
                    <a href="{{ e($user->github) }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="flex items-center gap-2 border border-gray-300 px-4 py-2 rounded-lg text-gray-700 text-sm hover:bg-gray-50 transition duration-200">
                       <span class="text-lg">🐙</span>
                       GitHub
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Projects --}}
    <h3 class="text-xl font-semibold flex items-center mb-6 text-gray-800">
        <span class="text-purple-600 text-2xl mr-3">📂</span> 
        Projects 
        <span class="ml-2 bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
            {{ $user->achievements->count() }}
        </span>
    </h3>

@if($user->achievements->isNotEmpty())
<div class="relative">
    {{-- Container horizontal scroll --}}
    <div class="flex space-x-6 pb-4 overflow-x-auto scrollbar-hide">
        @foreach($user->achievements as $project)
        <div class="flex-shrink-0 w-80"> {{-- Fixed width untuk konsistensi --}}
            <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition duration-300 bg-white relative h-full">
                {{-- Like Button --}}
                <div class="absolute top-4 right-4">
                    <button class="like-btn flex items-center gap-1 bg-white border border-gray-300 rounded-full px-3 py-2 hover:bg-red-50 transition duration-200"
                            data-project-id="{{ $project->id }}"
                            data-liked="{{ $project->isLikedByUser() ? 'true' : 'false' }}">
                        <span class="like-icon {{ $project->isLikedByUser() ? 'text-red-500' : 'text-gray-400' }}">
                            ❤️
                        </span>
                        <span class="like-count text-sm font-medium {{ $project->isLikedByUser() ? 'text-red-500' : 'text-gray-600' }}">
                            {{ $project->likes_count }}
                        </span>
                    </button>
                </div>

                <h4 class="font-bold text-xl text-gray-800 mb-3 pr-16">{{ $project->title }}</h4>
                <p class="text-gray-600 text-base leading-relaxed mb-4">
                  {{ Str::limit(strip_tags($project->description ?? 'No description available'), 120, '...') }}
                </p>

                @if($project->semester)
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-sm text-gray-500">📚 Semester</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $project->semester }}
                        </span>
                    </div>
                @endif

                {{-- Tags / Skills Project --}}
                @if(!empty($project->tags_array))
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach($project->tags_array as $tag)
                        @if(trim($tag))
                        <span class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded-full border">
                            {{ trim($tag) }}
                        </span>
                        @endif
                    @endforeach
                </div>
                @endif

                {{-- Buttons --}}
                <div class="flex gap-3 mt-auto">
                    @if($project->repo)
                        <a href="{{ e($project->repo) }}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="flex items-center gap-2 flex-1 border border-gray-300 py-3 rounded-lg text-center text-sm font-medium text-gray-700 hover:bg-gray-50 transition duration-200 justify-center">
                           <span class="text-lg">🐙</span>
                           Repo
                        </a>
                    @endif
                    @if($project->link)
                        <a href="{{ e($project->link) }}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="flex items-center gap-2 flex-1 bg-gradient-to-r from-indigo-500 to-purple-500 text-white py-3 rounded-lg text-center text-sm font-medium hover:from-indigo-600 hover:to-purple-600 transition duration-200 justify-center">
                           <span class="text-lg">🔗</span>
                           Demo
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-xl">
    <div class="text-4xl mb-3">💼</div>
    <p class="text-gray-500 text-lg">Belum ada project</p>
</div>
@endif
</div>