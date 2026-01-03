<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MinibootcampEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('minibootcamp_event')->insert([
            [
                'judul' => 'Bootcamp Web Development',
                'deskripsi' => 'Pelatihan intensif membangun aplikasi web dengan Laravel.',
                'foto_path' => 'uploads/events/webdev.jpg',
                'lokasi' => 'Jakarta',
                'tgl_mulai' => '2025-12-01',
                'tgl_selesai' => '2025-12-05',
                'kuota' => 50,
                'is_online' => 0,
                'is_published' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'judul' => 'Data Science Mini Bootcamp',
                'deskripsi' => 'Belajar dasar analisis data dan machine learning.',
                'foto_path' => 'uploads/events/datascience.jpg',
                'lokasi' => 'Online',
                'tgl_mulai' => '2026-01-10',
                'tgl_selesai' => '2026-01-14',
                'kuota' => 100,
                'is_online' => 1,
                'is_published' => 1,
                'created_by' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'judul' => 'UI/UX Design Workshop',
                'deskripsi' => 'Pelatihan intensif desain antarmuka dan pengalaman pengguna.',
                'foto_path' => 'uploads/events/uiux.jpg',
                'lokasi' => 'Bandung',
                'tgl_mulai' => '2026-02-15',
                'tgl_selesai' => '2026-02-18',
                'kuota' => 40,
                'is_online' => 0,
                'is_published' => 0,
                'created_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
    
}