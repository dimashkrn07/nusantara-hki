<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use App\Support\PortalDummyData;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->firstOrFail();
        $editor = User::query()->where('role', User::ROLE_EDITOR)->first() ?? $admin;

        foreach (PortalDummyData::news() as $article) {
            $isAdminAuthor = str_contains(strtolower($article['author_name']), 'admin');

            News::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'user_id' => $isAdminAuthor ? $admin->id : $editor->id,
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'body' => implode("\n\n", $article['body']),
                    'thumbnail_path' => $article['thumbnail_path'] ?? null,
                    'status' => $article['status'],
                    'published_at' => $article['published_at'],
                ]
            );
        }
    }
}
