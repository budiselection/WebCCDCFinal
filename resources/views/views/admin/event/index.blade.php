<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Incubator</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

  <main class="flex-1 pt-20 pb-12">
    <div class="container mx-auto px-4">

      <!-- Header -->
      <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold mb-2">Incubator</h1>
        <p class="text-xl text-gray-500">Showcase project dan profil mahasiswa berbakat</p>
      </div>

      <!-- Loop User -->
      <div class="space-y-8">
        @foreach($talents as $talent)
          <div class="bg-white shadow rounded-2xl overflow-hidden">
            <div class="p-6 flex flex-col md:flex-row gap-6">

              <!-- Avatar -->
              <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center text-xl font-semibold">
                @if($talent->avatar)
                  <img src="{{ asset('storage/'.$talent->avatar) }}" alt="{{ $talent->name }}" class="w-full h-full object-cover">
                @else
                  {{ strtoupper(substr($talent->name, 0, 2)) }}
                @endif
              </div>

              <!-- Profile Info -->
              <div class="flex-1">
                <h2 class="text-2xl font-bold mb-2">{{ $talent->name }}</h2>
                <p class="text-lg text-gray-500 mb-4">{{ $talent->role ?? 'Mahasiswa Berbakat' }}</p>

                <!-- Skills -->
                @if(!empty($talent->skills))
                  <div class="flex flex-wrap gap-2 mb-4">
                    @foreach(json_decode($talent->skills) as $skill)
                      <span class="bg-gray-100 text-gray-700 px-2 py-1 text-sm rounded">{{ $skill }}</span>
                    @endforeach
                  </div>
                @endif

                <!-- Contact -->
                <div class="flex flex-wrap gap-3">
                  @if($talent->email)
                    <a href="mailto:{{ $talent->email }}" class="border px-3 py-1 rounded text-sm flex items-center gap-2">Email</a>
                  @endif
                  @if($talent->linkedin)
                    <a href="{{ $talent->linkedin }}" target="_blank" class="border px-3 py-1 rounded text-sm">LinkedIn</a>
                  @endif
                  @if($talent->github)
                    <a href="{{ $talent->github }}" target="_blank" class="border px-3 py-1 rounded text-sm">GitHub</a>
                  @endif
                  @if($talent->website)
                    <a href="{{ $talent->website }}" target="_blank" class="border px-3 py-1 rounded text-sm">Website</a>
                  @endif
                </div>
              </div>
            </div>

            <!-- Projects -->
            @if($talent->achievements->count())
              <div class="border-t p-6">
                <div class="flex items-center gap-2 mb-4">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7" />
                  </svg>
                  <h3 class="text-lg font-semibold">Projects ({{ $talent->achievements->count() }})</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  @foreach($talent->achievements as $achievement)
                    <div class="bg-white border rounded-lg p-4 hover:shadow-md transition-all">
                      <h4 class="text-lg font-semibold mb-1">{{ $achievement->title }}</h4>
                      <p class="text-gray-500 mb-2 text-sm">{{ $achievement->description }}</p>

                      @if(!empty($achievement->tech_stack))
                        <div class="flex flex-wrap gap-2 mb-4">
                          @foreach(json_decode($achievement->tech_stack) as $tech)
                            <span class="border text-xs px-2 py-1 rounded">{{ $tech }}</span>
                          @endforeach
                        </div>
                      @endif

                      <div class="flex gap-2">
                        @if($achievement->repo_link)
                          <a href="{{ $achievement->repo_link }}" target="_blank" class="border px-3 py-1 rounded text-sm flex-1 text-center">Repo</a>
                        @endif
                        @if($achievement->demo_link)
                          <a href="{{ $achievement->demo_link }}" target="_blank" class="bg-blue-500 text-white px-3 py-1 rounded text-sm flex-1 text-center">Demo</a>
                        @endif
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif
          </div>
        @endforeach
      </div>

      <!-- CTA -->
      <div class="mt-8 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-2xl text-center py-12">
        <h3 class="text-2xl font-bold mb-4">Punya Project Menarik?</h3>
        <p class="text-lg mb-6 opacity-90">Showcase project Anda dan tampilkan keahlian Anda kepada dunia!</p>
        <a href="#" class="bg-white text-gray-900 px-6 py-3 rounded-lg font-semibold">Tambah Profile & Project</a>
      </div>

    </div>
  </main>

</body>
</html>
