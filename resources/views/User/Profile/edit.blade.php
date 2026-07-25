@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
  <div class="bg-white shadow-sm rounded-xl p-6">

    <!-- Tombol Back -->
    <div class="mb-6">
      <a href="{{ session('last_list', route('user.dashboard')) }}"
         class="inline-flex items-center text-teal-600 hover:text-teal-800 font-medium transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form dengan enctype untuk upload file -->
    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')


      <!-- Header & Upload Foto -->
<div class="flex items-start space-x-6 mb-8">
    <!-- Preview Foto -->
    <div class="relative group">
        @if($user->profile)
            <img id="preview" 
                 src="{{ asset('storage/' . $user->profile) }}"
                 class="w-24 h-24 rounded-full border-2 border-gray-200 object-cover group-hover:opacity-75 transition">
        @else
            <div id="preview" 
                 class="w-24 h-24 rounded-full border-2 border-gray-200 bg-teal-100 flex items-center justify-center text-teal-700 font-bold text-2xl group-hover:opacity-75 transition">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        
        <!-- Label upload (muncul saat hover) -->
        <label for="photo" 
               class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full opacity-0 group-hover:opacity-100 transition cursor-pointer">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </label>
        
        <input type="file" 
               id="photo" 
               name="profil" 
               accept="image/jpeg,image/png,image/jpg"
               class="hidden">
    </div>
    
    <!-- Info User -->
    <div>
        <h2 class="text-2xl font-semibold text-gray-800">{{ $user->name }}</h2>
        <p class="text-gray-500">{{ $user->email }}</p>
        <p class="text-xs text-gray-400 mt-2">Klik foto untuk mengubah. Format: JPG, PNG. Maksimal 2 MB</p>
        
        <!-- Pesan error foto -->
        @error('profil')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
        
        <!-- Pesan sukses upload -->
        @if(session('photo_success'))
            <p class="text-sm text-green-600 mt-2">✅ {{ session('photo_success') }}</p>
        @endif
    </div>
</div>

      <!-- Progress bar upload -->
      <div id="upload-progress" class="hidden mb-4">
        <div class="bg-gray-200 rounded-full h-2">
          <div id="progress-bar" class="bg-teal-600 h-2 rounded-full" style="width: 0%"></div>
        </div>
        <p id="progress-text" class="text-sm text-gray-600 mt-1">Mengupload...</p>
      </div>

      <!-- Sisa form Anda tetap sama -->
      <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Full Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        @error('name')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        @error('email')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        @error('username')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">No. HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        @error('no_hp')
          <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div x-data="{ 
          open: false, 
          selectedGender: '{{ old('gender', $user->gender) }}',
          options: [
              { value: 'L', label: 'Laki-laki', icon: '👨' },
              { value: 'P', label: 'Perempuan', icon: '👩' }
          ],
          
          get displaySelected() {
              const selected = this.options.find(opt => opt.value === this.selectedGender);
              return selected ? `${selected.icon} ${selected.label}` : 'Pilih Gender';
          }
      }" class="space-y-2">
        
        <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
        
        <input type="hidden" name="gender" x-model="selectedGender">
        
        <div class="relative">
          <!-- Trigger button -->
          <button @click="open = !open" type="button"
                  :class="selectedGender ? 'text-gray-900' : 'text-gray-400'"
                  class="w-full text-left border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white hover:bg-gray-50 transition">
              <span x-text="displaySelected"></span>
              <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                  </svg>
              </span>
          </button>
          
          <!-- Dropdown -->
          <div x-show="open" @click.outside="open = false" x-transition
               class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg overflow-hidden">
              
              <template x-for="option in options" :key="option.value">
                  <button type="button"
                          @click="selectedGender = option.value; open = false"
                          :class="selectedGender === option.value ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50'"
                          class="w-full text-left px-4 py-3 flex items-center transition-colors">
                      <svg x-show="selectedGender === option.value" class="w-5 h-5 mr-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                      <span class="mr-3 text-lg" x-text="option.icon"></span>
                      <span class="font-medium" x-text="option.label"></span>
                  </button>
              </template>
          </div>
        </div>
        
        @error('gender')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div x-data="{ 
          search: '', 
          open: false, 
          selectedJurusan: '{{ old('jurusan', $user->jurusan) }}',
          jurusanList: [
              'S1 Informatika',
              'S1 Sistem Informasi', 
              'S1 Rekayasa Komputer',
              'S1 Psikologi',
              'S1 Manajemen',
              'S1 Pendidikan Guru Sekolah Dasar',
              'D3 Sistem Informasi',
              'D3 Teknologi Informasi',
              'D3 Desain Komunikasi Visual',
              'D3 Desain Produk Tekstil'
          ],
          
          get filteredJurusan() {
              if (!this.search) return this.jurusanList;
              return this.jurusanList.filter(jurusan => 
                  jurusan.toLowerCase().includes(this.search.toLowerCase())
              );
          },
          
          get displaySelected() {
              return this.selectedJurusan || 'Pilih Jurusan';
          }
      }" class="space-y-2">
        
        <label class="block text-sm font-medium text-gray-700">Jurusan *</label>
        
        <input type="hidden" name="jurusan" x-model="selectedJurusan" required>
        
        <div class="relative">
          <button @click="open = !open" type="button"
                  :class="selectedJurusan ? 'text-gray-900' : 'text-gray-400'"
                  class="w-full text-left border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white hover:bg-gray-50 transition">
              <span x-text="displaySelected"></span>
              <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                  </svg>
              </span>
          </button>
          
          <div x-show="open" @click.outside="open = false" x-transition
               class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg overflow-hidden">
              
              <div class="p-3 border-b border-gray-200">
                  <input type="text" x-model="search" 
                         placeholder="Cari jurusan..." 
                         class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"
                         @click.stop>
              </div>
              
              <div class="max-h-60 overflow-y-auto">
                  <template x-for="jurusan in filteredJurusan" :key="jurusan">
                      <button type="button"
                              @click="selectedJurusan = jurusan; open = false; search = ''"
                              :class="selectedJurusan === jurusan ? 'bg-teal-50 text-teal-700' : 'hover:bg-gray-50'"
                              class="w-full text-left px-4 py-3 flex items-center transition-colors border-b border-gray-100 last:border-b-0">
                          <svg x-show="selectedJurusan === jurusan" class="w-5 h-5 mr-3 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                          </svg>
                          <span class="font-medium" x-text="jurusan"></span>
                      </button>
                  </template>
                  
                  <div x-show="filteredJurusan.length === 0" 
                       class="px-4 py-3 text-gray-500 text-center">
                      Jurusan tidak ditemukan
                  </div>
              </div>
              
              <div x-show="selectedJurusan" class="p-3 border-t border-gray-200">
                  <button type="button"
                          @click="selectedJurusan = ''; open = false"
                          class="w-full text-center text-red-600 hover:text-red-800 text-sm font-medium py-1 transition-colors">
                      Hapus Pilihan
                  </button>
              </div>
          </div>
        </div>
        
        @error('jurusan')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="space-y-2">
          <label for="alamat" class="block text-sm font-medium text-gray-700">
              Alamat Lengkap
              <span class="text-red-500">*</span>
          </label>
          
          <div class="relative">
              <textarea 
                  name="alamat" 
                  id="alamat"
                  rows="4"
                  placeholder="Contoh: Jl. K.H Samanhudi No.84-86, Purwosari, Laweyan, Surakarta 16128"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white resize-none transition"
                  >{{ old('alamat', $user->alamat) }}</textarea>
              
              <div class="absolute bottom-2 right-2 text-xs text-gray-400 bg-white px-2 py-1 rounded">
                  <span id="alamat-counter">0</span>/500
              </div>
          </div>
          
          <p class="text-xs text-gray-500">
              Masukkan alamat lengkap termasuk nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos.
          </p>
          
          @error('alamat')
              <p class="text-sm text-red-600">{{ $message }}</p>
          @enderror
      </div>

      <div class="space-y-2">
          <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
          <input type="number" name="graduation_year" value="{{ old('graduation_year', $user->graduation_year) }}"
                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
          @error('graduation_year')
            <p class="text-sm text-red-600">{{ $message }}</p>
          @enderror
      </div>

      <!-- Hard Skill -->
      <div x-data="skillInput('hard')" class="bg-gray-50 p-5 rounded-xl space-y-3">
        <h3 class="font-semibold text-gray-800">Hard Skill</h3>

        <div class="flex flex-wrap gap-2">
          <template x-for="(skill, index) in skills" :key="index">
            <div class="flex items-center gap-2 border border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm">
              <span x-text="skill.name" class="text-sm text-gray-700"></span>
              <button type="button" @click="removeSkill(index)" class="text-red-500 hover:text-red-700 transition-colors text-sm">✖</button>
            </div>
          </template>
        </div>

        <input type="text" x-model="newSkill" @keydown.enter.prevent="addSkill"
               placeholder="Tambah hard skill lalu tekan Enter"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">

        <!-- Kirim skill aktif -->
        <template x-for="(skill, i) in skills" :key="i">
          <input type="hidden" name="hard_skills[]" :value="skill.name">
        </template>

        <!-- Kirim skill yang dihapus -->
        <template x-for="(id, i) in deletedSkills" :key="i">
          <input type="hidden" name="deleted_hard_skills[]" :value="id">
        </template>
      </div>

      <!-- Soft Skill -->
      <div x-data="skillInput('soft')" class="bg-gray-50 p-5 rounded-xl space-y-3">
        <h3 class="font-semibold text-gray-800">Soft Skill</h3>

        <div class="flex flex-wrap gap-2">
          <template x-for="(skill, index) in skills" :key="index">
            <div class="flex items-center gap-2 border border-gray-300 rounded-full px-4 py-2 bg-white shadow-sm">
              <span x-text="skill.name" class="text-sm text-gray-700"></span>
              <button type="button" @click="removeSkill(index)" class="text-red-500 hover:text-red-700 transition-colors text-sm">✖</button>
            </div>
          </template>
        </div>

        <input type="text" x-model="newSkill" @keydown.enter.prevent="addSkill"
               placeholder="Tambah soft skill lalu tekan Enter"
               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">

        <!-- Kirim skill aktif -->
        <template x-for="(skill, i) in skills" :key="i">
          <input type="hidden" name="soft_skills[]" :value="skill.name">
        </template>

        <!-- Kirim skill yang dihapus -->
        <template x-for="(id, i) in deletedSkills" :key="i">
          <input type="hidden" name="deleted_soft_skills[]" :value="id">
        </template>
      </div>

      <div class="flex justify-end pt-4">
        <button type="submit" class="px-6 py-3 rounded-lg bg-teal-600 text-white font-medium hover:bg-teal-700 transition-colors">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function skillInput(type) {
  const data = {
    hard: @json($user->skills->where('type', 'hard')->map(fn($s) => ['id' => $s->skill_id, 'name' => $s->name])->values()),
    soft: @json($user->skills->where('type', 'soft')->map(fn($s) => ['id' => $s->skill_id, 'name' => $s->name])->values())
  };

  return {
    skills: data[type] || [],
    newSkill: '',
    deletedSkills: [],
    addSkill() {
      const s = this.newSkill.trim();
      if (s && !this.skills.some(skill => skill.name === s)) {
        this.skills.push({ id: null, name: s });
        this.newSkill = '';
      }
    },
    removeSkill(index) {
      const skill = this.skills[index];
      if (skill.id) this.deletedSkills.push(skill.id);
      this.skills.splice(index, 1);
    }
  };
}

// Upload foto dengan preview dan validasi
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (!file) return;
    
    // Validasi tipe file
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!validTypes.includes(file.type)) {
        alert('Format gambar harus JPG atau PNG');
        this.value = '';
        return;
    }
    
    // Validasi ukuran (2 MB)
    const maxSize = 2 * 1024 * 1024;
    if (file.size > maxSize) {
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        alert(`Ukuran foto terlalu besar (${sizeMB} MB). Maksimal 2 MB`);
        this.value = '';
        return;
    }
    
    // Preview gambar
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('preview').src = e.target.result;
    };
    reader.readAsDataURL(file);
    
    // Tampilkan progress bar
    document.getElementById('upload-progress').classList.remove('hidden');
    
    // Auto upload via AJAX (opsional, bisa juga submit form biasa)
    autoUploadPhoto(file);
});

function autoUploadPhoto(file) {
    const formData = new FormData();
    formData.append('profil', file);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Simulasi progress
    let progress = 0;
    const interval = setInterval(() => {
        progress += 10;
        document.getElementById('progress-bar').style.width = progress + '%';
        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(() => {
                document.getElementById('upload-progress').classList.add('hidden');
            }, 500);
        }
    }, 100);
    
    // Upload ke server
    fetch('{{ route("user.profile.update") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Tampilkan pesan sukses
            const alert = document.createElement('div');
            alert.className = 'fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg z-50';
            alert.innerHTML = '✅ ' + data.message;
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<style>
/* Animasi untuk upload progress */
#upload-progress {
    transition: all 0.3s ease;
}

#progress-bar {
    transition: width 0.3s ease;
}
</style>

@endsection