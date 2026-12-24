<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_mengakses_halaman_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/innovations')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_login_berhasil_untuk_admin_dan_editor(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.uji@nusantara-hki.test',
            'password' => 'rahasia12345',
        ]);

        $this->post('/login', [
            'email' => 'admin.uji@nusantara-hki.test',
            'password' => 'rahasia12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $editor = User::factory()->editor()->create([
            'email' => 'editor.uji@nusantara-hki.test',
            'password' => 'rahasia12345',
        ]);

        $this->post('/login', [
            'email' => 'editor.uji@nusantara-hki.test',
            'password' => 'rahasia12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor.uji@nusantara-hki.test',
            'password' => 'rahasia12345',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'editor.uji@nusantara-hki.test',
            'password' => 'password-salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
