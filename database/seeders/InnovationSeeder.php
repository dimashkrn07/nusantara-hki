<?php

namespace Database\Seeders;

use App\Models\Innovation;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class InnovationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->firstOrFail();
        $editor = User::query()->where('role', User::ROLE_EDITOR)->first() ?? $admin;

        $programIds = StudyProgram::query()->pluck('id', 'name');

        foreach (PortalDummyData::innovations() as $index => $innovation) {
            $programId = $programIds[$innovation['study_program_name']] ?? null;

            Innovation::query()->updateOrCreate(
                ['slug' => $innovation['slug']],
                [
                    'user_id' => $index % 2 === 0 ? $admin->id : $editor->id,
                    'study_program_id' => $programId,
                    'title' => $innovation['title'],
                    'inventors' => $innovation['inventors'],
                    'category' => $innovation['category'],
                    'ip_type' => $innovation['ip_type'],
                    'registration_number' => $innovation['registration_number'],
                    'ip_status' => $innovation['ip_status'],
                    'year' => $innovation['year'],
                    'summary' => $innovation['summary'],
                    'description' => json_encode($innovation['description'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'image_path' => $innovation['image_path'] ?? null,
                    'is_featured' => $innovation['is_featured'],
                    'is_published' => $innovation['is_published'],
                ]
            );
        }
    }
}
