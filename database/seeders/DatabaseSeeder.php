<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data awal Portal Pusat Inovasi & HKI Nusantara.
     */
    public function run(): void
    {
        $this->call([
            PortalProfileSeeder::class,
            UserSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            InnovationSeeder::class,
        ]);
    }
}
