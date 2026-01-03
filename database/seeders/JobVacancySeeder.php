<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class JobVacancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 20; $i++) {
            DB::table('job_vacancy')->insert([
                'judul'          => $faker->jobTitle(),
                'deskripsi'      => $faker->paragraph(4),
                'requirement'    => $faker->sentence(10),
                'foto_path'      => 'jobs/' . $faker->randomElement([
                    'software.png',
                    'designer.png',
                    'marketing.png',
                    'finance.png',
                ]),
                'lokasi'         => $faker->city(),
                'tipe'           => $faker->randomElement(['part-time', 'full-time', 'internship']),
                'jurusan'        => $faker->randomElement(['TI', 'SI', 'DKV', 'Manajemen', 'Akuntansi']),
                'tanggal_mulai'  => $faker->dateTimeBetween('+0 days', '+1 month'),
                'tanggal_selesai'=> $faker->dateTimeBetween('+1 month', '+3 months'),
                'company_name'   => $faker->company(),
                'company_email'  => $faker->companyEmail(),
                'company_phone'  => $faker->phoneNumber(),
                'is_published'   => 1,
                'created_by'     => 1, // bisa diganti dengan user_id yang ada
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}