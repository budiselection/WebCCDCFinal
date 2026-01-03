<!DOCTYPE html>
<html lang="id" x-data="{ step: 1, submitted: false }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tracer Study Alumni</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 flex flex-col min-h-screen">

  <!-- HEADER -->
  <header class="bg-teal-700 text-white py-6 text-center shadow" x-show="!submitted">
    <h1 class="text-3xl font-bold">Tracer Study Alumni</h1>
    <p class="text-gray-200 mt-2">Lengkapi data tracer study untuk mendukung pengembangan kampus</p>
  </header>

  <!-- FORM BERTAHAP -->
  <main class="flex-grow max-w-4xl mx-auto px-4 py-10" x-show="!submitted">

    <!-- STEP 1: Data Pribadi -->
    <section x-show="step === 1" x-cloak class="bg-white shadow-md rounded-xl p-6">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">A. Data Pribadi</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" placeholder="Nama Lengkap" class="required-step1 border rounded-lg p-3">
        <input type="text" placeholder="NIM" class="required-step1 border rounded-lg p-3">
        <input type="text" placeholder="Program Studi" class="required-step1 border rounded-lg p-3">
        <input type="text" placeholder="Tahun Lulus" class="required-step1 border rounded-lg p-3">
        <input type="email" placeholder="Email Aktif" class="required-step1 border rounded-lg p-3">
        <input type="text" placeholder="Nomor HP" class="required-step1 border rounded-lg p-3">
      </div>
      <div class="mt-6 text-right">
        <button class="bg-teal-600 text-white px-6 py-2 rounded-lg"
                @click="if(validateStep(1)){ step = 2 }">Lanjut</button>
      </div>
    </section>

    <!-- STEP 2: Aktivitas Setelah Lulus -->
    <section x-show="step === 2" x-cloak class="bg-white shadow-md rounded-xl p-6" x-data="{ aktivitas: '' }">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">B. Aktivitas Setelah Lulus</h2>
      <div class="space-y-2">
        <label><input type="radio" name="aktivitas" class="required-step2"> Bekerja</label><br>
        <label><input type="radio" name="aktivitas" class="required-step2"> Wirausaha</label><br>
        <label><input type="radio" name="aktivitas" class="required-step2"> Studi Lanjut</label><br>
        <label><input type="radio" name="aktivitas" class="required-step2"> Belum Bekerja</label>
      </div>
      <div class="mt-6 flex justify-between">
        <button class="px-6 py-2 bg-gray-400 text-white rounded-lg" @click="step = 1">Kembali</button>
        <button class="px-6 py-2 bg-teal-600 text-white rounded-lg"
                @click="if(validateStep(2)){ step = 3 }">Lanjut</button>
      </div>
    </section>

    <!-- STEP 3: Pekerjaan Pertama -->
    <section x-show="step === 3" x-cloak class="bg-white shadow-md rounded-xl p-6">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">C. Pekerjaan Pertama Setelah Lulus</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" placeholder="Nama Perusahaan/Instansi" class="required-step3 border rounded-lg p-3">
        <input type="text" placeholder="Jabatan/Posisi" class="required-step3 border rounded-lg p-3">
        <input type="text" placeholder="Bidang Industri" class="required-step3 border rounded-lg p-3">
        <select class="required-step3 border rounded-lg p-3">
          <option value="">Waktu Tunggu Mendapatkan Pekerjaan</option>
          <option>< 3 bulan</option>
          <option>3 - 6 bulan</option>
          <option>6 - 12 bulan</option>
          <option>> 12 bulan</option>
        </select>
      </div>
      <div class="mt-6 flex justify-between">
        <button class="px-6 py-2 bg-gray-400 text-white rounded-lg" @click="step = 2">Kembali</button>
        <button class="px-6 py-2 bg-teal-600 text-white rounded-lg"
                @click="if(validateStep(3)){ step = 4 }">Lanjut</button>
      </div>
    </section>

    <!-- STEP 4: Pekerjaan Saat Ini -->
    <section x-show="step === 4" x-cloak class="bg-white shadow-md rounded-xl p-6">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">D. Pekerjaan Saat Ini</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" placeholder="Nama Perusahaan/Instansi" class="required-step4 border rounded-lg p-3">
        <input type="text" placeholder="Jabatan/Posisi" class="required-step4 border rounded-lg p-3">
        <input type="text" placeholder="Bidang Industri" class="required-step4 border rounded-lg p-3">
        <input type="text" placeholder="Pendapatan (opsional)" class="border rounded-lg p-3">
      </div>
      <div class="mt-6 flex justify-between">
        <button class="px-6 py-2 bg-gray-400 text-white rounded-lg" @click="step = 3">Kembali</button>
        <button class="px-6 py-2 bg-teal-600 text-white rounded-lg"
                @click="if(validateStep(4)){ step = 5 }">Lanjut</button>
      </div>
    </section>

    <!-- STEP 5: Relevansi Pendidikan -->
    <section x-show="step === 5" x-cloak class="bg-white shadow-md rounded-xl p-6">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">E. Relevansi Pendidikan dengan Dunia Kerja</h2>
      <div class="space-y-4">
        <textarea placeholder="Mata kuliah/kompetensi yang paling berguna dalam pekerjaan" class="required-step5 w-full border rounded-lg p-3"></textarea>
        <textarea placeholder="Mata kuliah/kompetensi yang sebaiknya ditambah/diperbaiki" class="required-step5 w-full border rounded-lg p-3"></textarea>
      </div>
      <div class="mt-6 flex justify-between">
        <button class="px-6 py-2 bg-gray-400 text-white rounded-lg" @click="step = 4">Kembali</button>
        <button class="px-6 py-2 bg-teal-600 text-white rounded-lg"
                @click="if(validateStep(5)){ step = 6 }">Lanjut</button>
      </div>
    </section>

    <!-- STEP 6: Evaluasi Pendidikan -->
    <section x-show="step === 6" x-cloak class="bg-white shadow-md rounded-xl p-6">
      <h2 class="text-xl font-semibold text-teal-700 mb-4">F. Evaluasi Pendidikan</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <select class="required-step6 border rounded-lg p-3">
          <option value="">Apakah kurikulum sesuai kebutuhan dunia kerja?</option>
          <option>Ya</option>
          <option>Tidak</option>
        </select>
        <input type="text" placeholder="Fasilitas apa yang paling membantu selama kuliah?" class="required-step6 border rounded-lg p-3">
      </div>
      <div class="mt-4">
        <select class="required-step6 border rounded-lg p-3 w-full">
          <option value="">Kegiatan mana yang paling bermanfaat untuk dunia kerja?</option>
          <option>Magang/Praktik Kerja</option>
          <option>Organisasi Mahasiswa</option>
          <option>Penelitian</option>
          <option>Kuliah Lapangan</option>
        </select>
      </div>
      <textarea placeholder="Masukan/Saran untuk kampus agar lebih baik" class="required-step6 w-full border rounded-lg p-3 mt-4"></textarea>
      <div class="mt-6 flex justify-between">
        <button class="px-6 py-2 bg-gray-400 text-white rounded-lg" @click="step = 5">Kembali</button>
        <button class="px-6 py-2 bg-green-600 text-white rounded-lg"
                @click="if(validateStep(6)){ submitted = true }">Kirim</button>
      </div>
    </section>
  </main>

  <!-- TERIMA KASIH -->
  <main class="flex-grow max-w-2xl mx-auto px-4 py-20 text-center" x-show="submitted" x-cloak>
    <div class="bg-white shadow-md rounded-xl p-10">
      <h2 class="text-2xl font-bold text-teal-700 mb-4">Terima Kasih 🙏</h2>
      <p class="text-gray-700">Jawabanmu sudah terkirim.</p>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-teal-700 text-white py-4 text-center">
    <p>© 2025 CCDC - Tiga Serangkai University | Tracer Study</p>
  </footer>

  <script>
    function validateStep(step) {
      let requiredFields = document.querySelectorAll('.required-step' + step);
      let isValid = true;

      requiredFields.forEach(field => {
        if (field.type === "radio") {
          let group = document.querySelectorAll('input[name="' + field.name + '"]:checked');
          if (group.length === 0) isValid = false;
        } else if (field.tagName === "SELECT") {
          if (field.value === "") isValid = false;
        } else {
          if (!field.value.trim()) isValid = false;
        }
      });

      if (!isValid) {
        alert("⚠️ Harap lengkapi semua pertanyaan wajib sebelum lanjut.");
        return false;
      }
      return true;
    }
  </script>

</body>
</html>
