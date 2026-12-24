<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->firstOrFail();

        foreach (PortalDummyData::announcements() as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'user_id' => $admin->id,
                    'title' => $announcement['title'],
                    'body' => implode("\n\n", $announcement['body']),
                    'published_at' => $announcement['published_at'],
                    'expires_at' => $announcement['expires_at'],
                    'is_important' => $announcement['is_important'],
                ]
            );
        }
    }
}
