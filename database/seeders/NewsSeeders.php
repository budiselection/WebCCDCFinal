<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $faker = \Faker\Factory::create('id_ID');

        $categories = ['berita', 'artikel', 'career_tips'];

        foreach ($categories as $category) {
            for ($i = 1; $i <= 20; $i++) {
                DB::table('news')->insert([
                    'title'       => ucfirst($category) . " - " . $faker->sentence(6),
                    'content'     => $faker->paragraphs(5, true),
                    'image_path'  => "images/news/" . Str::random(10) . ".jpg",
                    'category'    => $category,
                    'is_published'=> $faker->boolean(80), // 80% published
                    'created_by'  => 1, // bisa diganti user_id admin
                    'created_at'  => Carbon::now()->subDays(rand(0, 365)),
                    'updated_at'  => Carbon::now(),
                ]);
            }
        }
    }
}