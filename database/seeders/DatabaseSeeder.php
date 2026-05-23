<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       \App\Models\User::create([
        'name' => 'admin Amikom',
        'email' => 'admin@amikom.ac.id',
        'password' => bcrypt('password'),
        'role' => 'admin',
       ]);

       $category = \App\models\Category::create([
        'name' => 'Seminar IT',
        'slug' => 'seminar-it',
       ]);

       $category2 = \App\Models\Category::firstorCreate([
        'name' => 'Entertaiment',
        'slug' => 'entertaiment',
       ]);

       $category3 = \App\Models\Category::firstorCreate([
        'name' => 'Mentoring',
        'slug' => 'mentoring',
       ]);

       \App\Models\Event::create([
        'category_id' => $category2->id,
        'title' => 'Jazz night 2025',
        'description' => 'Nikmati malam yang indah dengan alunan musik.',
        'date' => '2026-05-10 19:00:00',
        'location' => 'amikom Baru',
        'price' => 50000,
        'stock' => 100,
        'poster_path' => 'posters/event-1.png',
       ]);

       \App\Models\Event::create([
        'category_id' => $category->id,
        'title' => 'AI Summit & Expo 2026',
        'description' => 'Jelajahi tren terkini dalam bidang Artificial Intelligence',
        'date' => '2026-05-01 13:00:00',
        'location' => 'Ruang Cinema',
        'price' => 45000,
        'stock' => 150,
        'poster_path' => 'posters/event-2.png',
       ]);

       \App\Models\Event::create([
        'category_id' => $category3->id,
        'title' => 'Mentoring UI/UX Masterclass',
        'description' => 'Pelatihan design UI/UX',
        'date' => '2026-04-01 15:00:00',
        'location' => 'Ruang Cinema',
        'price' => 55000,
        'stock' => 100,
        'poster_path' => 'posters/event-3.png',
       ]);

       \App\Models\Event::create([
        'category_id' => $category2->id,
        'title' => 'Music Fun Fast',
        'description' => 'Hiburan Musik Dan Hiburan Menyenangkan',
        'date' => '2026-10-25 20:00:00',
        'location' => 'Ruang Kelas 2.4.3',
        'price' => 5000,
        'stock' => 40,
        'poster_path' => 'posters/event-4.png',
       ]);

       \App\Models\Event::create([
        'category_id' => $category->id,
        'title' => 'Cyber Defense',
        'description' => 'Strategi Fundamental Dalam Menjaga keamanan Data Pribadi',
        'date' => '2026-08-21 7:00:00',
        'location' => 'Gedung serba guna Amikom',
        'price' => 75000,
        'stock' => 180,
        'poster_path' => 'posters/event-5.png',
       ]);

       \App\Models\Event::create([
        'category_id' => $category->id,
        'title' => 'Tech Career',
        'description' => 'Tips Kuasai Skill Pribadi',
        'date' => '2026-12-30 11:00:00',
        'location' => 'Aula amikom',
        'price' => 65000,
        'stock' => 200,
        'poster_path' => 'posters/event-6.png',
       ]);

       // Seed Partner data
       $this->call(PartnerSeeder::class);
    }
}
