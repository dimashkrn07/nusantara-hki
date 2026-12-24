<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalDummyData::studyPrograms() as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'department' => $program['department'],
                    'description' => $program['description'],
                ]
            );
        }
    }
}
