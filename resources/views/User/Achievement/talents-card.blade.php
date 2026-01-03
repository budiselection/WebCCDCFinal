{{-- talents-card.blade.php --}}
<div class="bg-white border rounded-2xl shadow-sm p-6 mb-10">
    {{-- Header Profil --}}
    <div class="flex items-start space-x-6 mb-6">
        
        <img src="{{ $user->profile_photo_url ?? asset('images/1.1.jpeg') }}" 
             alt="Profile {{ $user->name }}"
             class="w-20 h-20 rounded-full object-cover border">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
            <p class="text-gray-600 text-lg">{{ $user->job_title ?? 'Mahasiswa Informatika' }}</p>

            {{-- Skill Tags --}}
            <div class="flex flex-wrap gap-2 mt-4">
                @if(isset($user->skills) && is_array($user->skills))
                    @foreach($user->skills as $skill)
                        @if(is_array($skill) && isset($skill['name']))
                            <span class="px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full text-sm font-semibold shadow-sm">
                                {{ $skill['name'] }}
                            </span>
                        @elseif(is_string($skill))
                            <span class="px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full text-sm font-semibold shadow-sm">
                                {{ $skill }}
                            </span>
                        @endif
                    @endforeach
                @elseif(isset($user->skills) && is_string($user->skills))
                    @foreach(explode(',', $user->skills) as $skill)
                        @if(trim($skill))
                            <span class="px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full text-sm font-semibold shadow-sm">
                                {{ trim($skill) }}
                            </span>
                        @endif
                    @endforeach
                @else
                    <span class="px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full text-sm font-semibold shadow-sm">
                        Laravel
                    </span>
                    <span class="px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-full text-sm font-semibold shadow-sm">
                        React
                    </span>
                    <span class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full text-sm font-semibold shadow-sm">
                        Problem Solving
                    </span>
                @endif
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