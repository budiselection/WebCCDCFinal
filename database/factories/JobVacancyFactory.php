<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class JobVacancyFactory extends Factory
{
    public function definition(): array
    {
        $tipe = $this->faker->randomElement(['full', 'internship']);
        $jurusan = $this->faker->randomElement([
            'Informatika', 'Sistem Informasi', 'DKV', 'Marketing', 'Manajemen', 'Teknik Industri'
        ]);

        return [
            'judul'         => $this->faker->jobTitle(),
            'deskripsi'     => $this->faker->paragraph(5),
            'requirement'   => $this->faker->sentence(10),
            'foto_path'     => 'jobs/' . $this->faker->randomElement([
                'software.png', 'designer.png', 'marketing.png', 'engineer.png', 'analyst.png'
            ]),
            'lokasi'        => $this->faker->city(),
            'tipe'          => $tipe,
            'jurusan'       => $jurusan,
            'tanggal_mulai' => Carbon::now()->addDays(rand(7, 30)),
            'tanggal_selesai' => Carbon::now()->addMonths(rand(2, 6)),
            'company_name'  => $this->faker->company(),
            'company_email' => $this->faker->companyEmail(),
            'company_phone' => $this->faker->phoneNumber(),
            'is_published'  => 1,
            'created_by'    => 1,
            'created_at'    => now(),
            'updated_at'    => now(),
        ];
    }
}