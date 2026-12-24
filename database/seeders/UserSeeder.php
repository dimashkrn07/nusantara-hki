<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Pusat Inovasi Nusantara',
                'email' => env('PORTAL_ADMIN_EMAIL', 'admin@nusantara-hki.test'),
                'password' => env('PORTAL_ADMIN_PASSWORD', 'admin12345'),
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Editor Konten Pusat Inovasi Nusantara',
                'email' => env('PORTAL_EDITOR_EMAIL', 'editor@nusantara-hki.test'),
                'password' => env('PORTAL_EDITOR_PASSWORD', 'editor12345'),
                'role' => User::ROLE_EDITOR,
            ],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
