<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_mendapat_403_pada_manajemen_pengguna_program_studi_dan_fasilitas(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/innovations')->assertOk();
        $this->actingAs($editor)->get('/admin/news')->assertOk();
        $this->actingAs($editor)->get('/admin/announcements')->assertOk();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/profile')->assertForbidden();
    }

    public function test_admin_dapat_mengakses_dan_mengelola_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru Nusantara',
            'email' => 'editor.baru@nusantara-hki.test',
            'role' => 'editor',
            'password' => 'passwordbaru123',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor.baru@nusantara-hki.test')->firstOrFail();
        $this->assertSame('editor', $created->role);

        $this->actingAs($admin)->get("/admin/users/{$created->id}/edit")->assertOk();

        $this->actingAs($admin)->put("/admin/users/{$created->id}", [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@nusantara-hki.test',
            'role' => 'admin',
            'password' => 'passwordbaru456',
        ])->assertRedirect(route('admin.users.index'));

        $created->refresh();
        $this->assertSame('admin', $created->role);
        $this->assertSame('Editor Diperbarui', $created->name);

        $this->actingAs($admin)->delete("/admin/users/{$created->id}")
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akunnya_sendiri_yang_sedang_aktif(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_dapat_membuka_semua_modul_dan_memperbarui_profil(): void
    {
        $admin = User::factory()->admin()->create();

        $urls = [
            '/admin',
            '/admin/news',
            '/admin/news/create',
            '/admin/announcements',
            '/admin/announcements/create',
            '/admin/innovations',
            '/admin/innovations/create',
            '/admin/study-programs',
            '/admin/study-programs/create',
            '/admin/facilities',
            '/admin/facilities/create',
            '/admin/users',
            '/admin/users/create',
            '/admin/profile',
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->put('/admin/profile', [
            'unit_name' => 'Pusat Inovasi & HKI Nusantara',
            'institution' => 'Pusat Inovasi & HKI Nusantara',
            'address' => 'Jl. Cakrawala Inovasi No. 17, Kawasan Riset Nusantara 70123',
            'email' => 'hki@nusantara-hki.test',
            'phone' => '(021) 555-0177',
            'hours' => 'Senin - Jumat, 08.00 - 16.00 WIB',
            'leader_name' => 'Dr. H. Muhammad Ridwan, M.T.',
            'leader_title' => 'Kepala Pusat Inovasi & HKI Nusantara',
            'welcome_short' => 'Sambutan singkat.',
            'welcome_leader' => 'Sambutan pimpinan.',
            'welcome_full' => "Paragraf pertama.\nParagraf kedua.",
            'vision' => 'Visi institusi.',
            'missions' => "Misi pertama.\nMisi kedua.",
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('portal_profiles', [
            'unit_name' => 'Pusat Inovasi & HKI Nusantara',
            'vision' => 'Visi institusi.',
        ]);
    }
}
