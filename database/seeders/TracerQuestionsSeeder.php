<?php
// database/seeders/TracerQuestionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TracerQuestionsSeeder extends Seeder
{
    public function run()
    {
        $questions = [
            // SECTION A: IDENTITAS & KONDISI AWAL
            ['section' => 'A', 'code' => 'A1', 'question' => 'Nama lengkap', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A2', 'question' => 'NIM', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A3', 'question' => 'Nomor ijazah', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A4', 'question' => 'Program studi & jenjang (S1/D3)', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A5', 'question' => 'Tahun masuk – Tahun lulus', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A6', 'question' => 'Domisili saat ini (kota, provinsi, negara)', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A7', 'question' => 'Email & nomor WhatsApp (aktif, untuk follow-up)', 'is_required' => 1],
            ['section' => 'A', 'code' => 'A8', 'question' => 'Media sosial (opsional, untuk jejaring alumni)', 'is_required' => 0],

            // SECTION B: STATUS SAAT INI
            ['section' => 'B', 'code' => 'B1', 'question' => 'Status saat ini', 'is_required' => 1],

            // SECTION C1: RINCIAN PEKERJAAN PENUH-WAKTU
            ['section' => 'C1', 'code' => 'C1_1', 'question' => 'Nama perusahaan / instansi', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_2', 'question' => 'Bidang usaha (pilih kode KBLI)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_3', 'question' => 'Jabatan / posisi saat ini', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_4', 'question' => 'Level organisasi (staff/supervisor/manager/direktur/dll.)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_5', 'question' => 'Tanggal mulai bekerja (bulan/tahun)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_6', 'question' => 'Time-to-first-job (berapa bulan setelah wisuda)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_7', 'question' => 'Gaji nett pertama', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_8', 'question' => 'Gaji nett saat ini', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_9', 'question' => 'Kesesuaian bidang studi (skala 1–5)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_10', 'question' => 'Kesesuaian level pendidikan (skala 1–5)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_11', 'question' => 'Sumber lowongan (job portal / kampus / relasi / magang / dll.)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_12', 'question' => 'Apakah perusahaan bekerja sama dengan kampus? (Ya/Tidak)', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_13', 'question' => '3 kompetensi teknis terpenting di posisi Anda', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_14', 'question' => '3 kompetensi non-teknis (soft skill) terpenting di posisi Anda', 'is_required' => 0],
            ['section' => 'C1', 'code' => 'C1_15', 'question' => 'Saran perbaikan kurikulum (teks terbuka, 300 char)', 'is_required' => 0],

            // SECTION C2: WIRAUSAHA
            ['section' => 'C2', 'code' => 'C2_1', 'question' => 'Nama usaha & brand', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_2', 'question' => 'Bidang usaha (KBLI)', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_3', 'question' => 'Tahun mulai usaha', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_4', 'question' => 'Status kepemilikan (pemilik tunggal/kemitraan/PT/CV)', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_5', 'question' => 'Jumlah karyawan', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_6', 'question' => 'Omset bulanan rata-rata', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_7', 'question' => 'Apakah usaha berkaitan dengan bidang studi? (Ya/Tidak)', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_8', 'question' => 'Peran kampus dalam mendukung wirausaha (seminar, mata kuliah kewirausahaan, dsb.)', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_9', 'question' => 'Hambatan utama saat memulai usaha', 'is_required' => 0],
            ['section' => 'C2', 'code' => 'C2_10', 'question' => 'Dukungan apa yang masih dibutuhkan dari kampus', 'is_required' => 0],

            // SECTION C3: STUDI LANJUT
            ['section' => 'C3', 'code' => 'C3_1', 'question' => 'Nama institusi lanjut', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_2', 'question' => 'Program studi lanjut', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_3', 'question' => 'Jenjang lanjut (S1/S2)', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_4', 'question' => 'Negara tempat studi', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_5', 'question' => 'Sumber biaya (beasiswa internal/Beasiswa LPDP/dll.)', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_6', 'question' => 'Alasan melanjutkan studi (karier/ilmu/minat pribadi)', 'is_required' => 0],
            ['section' => 'C3', 'code' => 'C3_7', 'question' => 'Relevansi kurikulum kampus sebelumnya dengan studi lanjut (skala 1–5)', 'is_required' => 0],

            // SECTION C4: BELUM BEKERJA
            ['section' => 'C4', 'code' => 'C4_1', 'question' => 'Berapa lama sudah mencari kerja (bulan)', 'is_required' => 0],
            ['section' => 'C4', 'code' => 'C4_2', 'question' => 'Kendala utama (kurang pengalaman/lowongan tidak sesuai/lokasi/gaji)', 'is_required' => 0],
            ['section' => 'C4', 'code' => 'C4_3', 'question' => 'Dukungan yang diharapkan dari kampus (pelatihan, job fair, bursa kerja, dsb.)', 'is_required' => 0],
            ['section' => 'C4', 'code' => 'C4_4', 'question' => 'Apakah sedang mempertimbangkan studi lanjut / wirausaha? (Ya/Tidak)', 'is_required' => 0],

            // SECTION D: EVALUASI KUALITAS PENDIDIKAN
            ['section' => 'D', 'code' => 'D1', 'question' => 'Kemampuan dan dedikasi dosen dalam mengajar', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D2', 'question' => 'Materi kuliah sesuai dengan tuntutan pekerjaan', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D3', 'question' => 'Ketersediaan fasilitas laboratorium / studio / praktikum', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D4', 'question' => 'Kemudahan akses e-journal & perpustakaan digital', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D5', 'question' => 'Manfaat program magang/PKL untuk karier', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D6', 'question' => 'Peningkatan kemampuan bahasa Inggris saya', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D7', 'question' => 'Kemampuan komunikasi & presentasi yang saya miliki', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D8', 'question' => 'Kemampuan berpikir kritis & menyelesaikan masalah', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D9', 'question' => 'Dukungan Career Center dalam persiapan karier', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D10', 'question' => 'Manfaat kegiatan ekstra & organisasi kampus', 'is_required' => 1],
            ['section' => 'D', 'code' => 'D11', 'question' => 'Saran terbuka untuk peningkatan kualitas (teks 500 char)', 'is_required' => 0],

            // SECTION E: JEJARING & KONTAK
            ['section' => 'E', 'code' => 'E1', 'question' => 'Bersedia menjadi narasumber (webinar / mentoring / dosen tamu)? (Ya/Tidak)', 'is_required' => 1],
            ['section' => 'E', 'code' => 'E2', 'question' => 'Bersedia menerima lowongan kerja dari perusahaan rekanan kampus? (Ya/Tidak)', 'is_required' => 1],
            ['section' => 'E', 'code' => 'E3', 'question' => 'Bersedia diundang ke Alumni Homecoming / Graduate Gathering? (Ya/Tidak)', 'is_required' => 1],
            ['section' => 'E', 'code' => 'E4', 'question' => 'Media komunikasi pilihan (WhatsApp / LinkedIn / e-mail)', 'is_required' => 1],
            ['section' => 'E', 'code' => 'E5', 'question' => 'Alamat domisili ter-update (opsional, untuk pengiriman merchandise / undangan)', 'is_required' => 0],

            // SECTION F: KUESIONER TAMBAHAN
            ['section' => 'F', 'code' => 'F1', 'question' => 'Sertifikasi profesi apa yang Anda miliki?', 'is_required' => 0],
            ['section' => 'F', 'code' => 'F2', 'question' => 'Apakah Anda terdaftar di BPJS Ketenagakerjaan?', 'is_required' => 0],
            ['section' => 'F', 'code' => 'F3', 'question' => 'Apakah Anda bersedia diwawancarai lebih lanjut untuk studi lanjutan?', 'is_required' => 0],

            // SECTION G: PENUTUP
            ['section' => 'G', 'code' => 'G1', 'question' => 'Pernyataan persetujuan penggunaan data sesuai GDPR/PDP Law', 'is_required' => 1],
        ];

        foreach ($questions as $question) {
            DB::table('tracer_questions')->insert($question);
        }
    }
}