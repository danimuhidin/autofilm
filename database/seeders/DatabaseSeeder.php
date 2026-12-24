<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            AdminUserSeeder::class,
            BioSeeder::class,
            ContactSeeder::class,
            GallerySeeder::class,
            HeroSeeder::class,
            JumbotronSeeder::class,
            MissionSeeder::class,
            OutletSeeder::class,
            PartnerSeeder::class,
            PostSeeder::class,
            ProductSeeder::class,
            TestimonialSeeder::class,
            VisionSeeder::class,
            YoutubeSeeder::class,
        ]);
    }
}
