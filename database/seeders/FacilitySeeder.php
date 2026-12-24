<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalDummyData::facilities() as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'category' => $facility['category'],
                    'location' => $facility['location'],
                    'description' => $facility['description'],
                    'image_path' => $facility['image_path'] ?? null,
                ]
            );
        }
    }
}
