<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalContentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_dapat_mengelola_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/news/create')->assertOk();
        $this->actingAs($editor)->post('/admin/news', [
            'title' => 'Berita Uji Coba Baru',
            'excerpt' => 'Ringkasan berita uji coba.',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'status' => 'published',
            'published_at' => '2026-12-24 09:00',
        ])->assertRedirect(route('admin.news.index'));

        $news = News::query()->where('slug', 'berita-uji-coba-baru')->firstOrFail();
        $this->assertSame($editor->id, $news->user_id);

        $this->actingAs($editor)->get("/admin/news/{$news->id}/edit")->assertOk();
        $this->actingAs($editor)->put("/admin/news/{$news->id}", [
            'title' => 'Berita Uji Coba Diperbarui',
            'excerpt' => 'Ringkasan berita diperbarui.',
            'body' => 'Isi berita diperbarui.',
            'status' => 'published',
            'published_at' => '2026-12-24 10:00',
        ])->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertSame('Berita Uji Coba Diperbarui', $news->title);

        $this->actingAs($editor)->delete("/admin/news/{$news->id}")
            ->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);

        $this->actingAs($editor)->get('/admin/announcements/create')->assertOk();
        $this->actingAs($editor)->post('/admin/announcements', [
            'title' => 'Pengumuman Uji Coba',
            'body' => "Paragraf pertama pengumuman.\n\nParagraf kedua.",
            'published_at' => '2026-12-24',
            'expires_at' => '2027-01-24',
            'is_important' => '1',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('slug', 'pengumuman-uji-coba')->firstOrFail();
        $this->assertTrue($announcement->is_important);
        $this->assertSame($editor->id, $announcement->user_id);

        $this->actingAs($editor)->put("/admin/announcements/{$announcement->id}", [
            'title' => 'Pengumuman Uji Coba Diperbarui',
            'body' => 'Isi pengumuman diperbarui.',
            'published_at' => '2026-12-24',
            'expires_at' => '',
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement->refresh();
        $this->assertSame('Pengumuman Uji Coba Diperbarui', $announcement->title);
        $this->assertFalse($announcement->is_important);

        $this->actingAs($editor)->delete("/admin/announcements/{$announcement->id}")
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dapat_mengelola_program_studi_dan_fasilitas(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/study-programs/create')->assertOk();
        $this->actingAs($admin)->post('/admin/study-programs', [
            'name' => 'Teknologi Rekayasa Perangkat Lunak',
            'degree' => 'D4',
            'department' => 'Teknik Elektro',
            'description' => 'Program studi pengujian.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('slug', 'teknologi-rekayasa-perangkat-lunak')->firstOrFail();

        $this->actingAs($admin)->put("/admin/study-programs/{$program->id}", [
            'name' => 'Teknologi Rekayasa Perangkat Lunak Diperbarui',
            'degree' => 'D4',
            'department' => 'Teknik Elektro',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();
        $this->assertSame('Teknologi Rekayasa Perangkat Lunak Diperbarui', $program->name);

        $this->actingAs($admin)->delete("/admin/study-programs/{$program->id}")
            ->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        $this->actingAs($admin)->get('/admin/facilities/create')->assertOk();
        $this->actingAs($admin)->post('/admin/facilities', [
            'name' => 'Laboratorium Uji Kualitas Air',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Teknik Sipil Lt. 2',
            'description' => 'Fasilitas pengujian kualitas air.',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'laboratorium-uji-kualitas-air')->firstOrFail();

        $this->actingAs($admin)->put("/admin/facilities/{$facility->id}", [
            'name' => 'Laboratorium Uji Kualitas Air Diperbarui',
            'category' => 'Laboratorium Riset',
            'location' => 'Gedung Teknik Sipil Lt. 2',
            'description' => 'Deskripsi fasilitas diperbarui.',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Laboratorium Uji Kualitas Air Diperbarui', $facility->name);

        $this->actingAs($admin)->delete("/admin/facilities/{$facility->id}")
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }
}
