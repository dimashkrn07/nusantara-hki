<?php

namespace Tests\Feature;

use App\Models\Innovation;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InnovationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_validasi_server_menolak_data_inovasi_kosong(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), [])
            ->assertSessionHasErrors([
                'title',
                'inventors',
                'category',
                'ip_type',
                'ip_status',
                'year',
                'summary',
                'description',
            ]);

        $this->assertDatabaseCount('innovations', 0);
    }

    public function test_dua_inovasi_dengan_judul_sama_menghasilkan_slug_berbeda(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = $this->validPayload();

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $payload)
            ->assertRedirect(route('admin.innovations.index'));

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $payload)
            ->assertRedirect(route('admin.innovations.index'));

        $first = Innovation::query()->orderBy('id')->firstOrFail();
        $second = Innovation::query()->orderByDesc('id')->firstOrFail();

        $this->assertSame('inovasi-uji-slug', $first->slug);
        $this->assertSame('inovasi-uji-slug-2', $second->slug);
        $this->assertNotSame($first->slug, $second->slug);
    }

    public function test_editor_dapat_membuat_mengubah_dan_menghapus_inovasi(): void
    {
        Storage::fake(config('filesystems.default'));

        $editor = User::factory()->editor()->create();
        $program = StudyProgram::query()->create([
            'name' => 'Teknik Informatika',
            'slug' => 'd3-teknik-informatika',
            'degree' => 'D3',
            'department' => 'Teknik Elektro',
            'description' => 'Program studi pengujian.',
        ]);

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $this->validPayload([
                'study_program_id' => $program->id,
                'image' => UploadedFile::fake()->image('poster.jpg', 1200, 800)->size(500),
            ]))
            ->assertRedirect(route('admin.innovations.index'));

        $innovation = Innovation::query()->firstOrFail();
        $this->assertNotNull($innovation->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($innovation->image_path);

        $this->actingAs($editor)
            ->get(route('admin.innovations.edit', $innovation))
            ->assertOk()
            ->assertSee('Inovasi Uji Slug');

        $this->actingAs($editor)
            ->put(route('admin.innovations.update', $innovation), $this->validPayload([
                'title' => 'Judul Inovasi Diperbarui',
                'ip_status' => 'granted',
                'registration_number' => 'P00202600001',
                'is_published' => '1',
            ]))
            ->assertRedirect(route('admin.innovations.index'));

        $innovation->refresh();
        $this->assertSame('Judul Inovasi Diperbarui', $innovation->title);
        $this->assertSame('judul-inovasi-diperbarui', $innovation->slug);
        $this->assertSame('granted', $innovation->ip_status);

        $this->actingAs($editor)
            ->delete(route('admin.innovations.destroy', $innovation))
            ->assertRedirect(route('admin.innovations.index'));

        $this->assertDatabaseMissing('innovations', ['id' => $innovation->id]);
        Storage::disk(config('filesystems.default'))->assertMissing($innovation->image_path);
    }

    public function test_inovasi_publik_tampil_dan_yang_tersembunyi_menghasilkan_404(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $this->validPayload([
                'title' => 'Inovasi Tampil Publik',
                'is_published' => '1',
            ]))
            ->assertRedirect(route('admin.innovations.index'));

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $this->validPayload([
                'title' => 'Inovasi Tersembunyi',
                'is_published' => '0',
            ]))
            ->assertRedirect(route('admin.innovations.index'));

        $this->get('/inovasi')
            ->assertOk()
            ->assertSee('Inovasi Tampil Publik')
            ->assertDontSee('Inovasi Tersembunyi');

        $published = Innovation::query()->where('title', 'Inovasi Tampil Publik')->firstOrFail();
        $hidden = Innovation::query()->where('title', 'Inovasi Tersembunyi')->firstOrFail();

        $this->get('/inovasi/'.$published->slug)->assertOk()->assertSee('Inovasi Tampil Publik');
        $this->get('/inovasi/'.$hidden->slug)->assertNotFound();
    }

    public function test_unggahan_gambar_inovasi_dibatasi_tipe_dan_ukuran(): void
    {
        Storage::fake(config('filesystems.default'));

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $this->validPayload([
                'image' => UploadedFile::fake()->create('brosur.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('image');

        $this->actingAs($editor)
            ->post(route('admin.innovations.store'), $this->validPayload([
                'image' => UploadedFile::fake()->image('besar.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors('image');
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Inovasi Uji Slug',
            'study_program_id' => '',
            'inventors' => 'Dr. Ahmad Fauzi, M.T., Rizki Pratama',
            'category' => 'IoT & Akuakultur',
            'ip_type' => 'paten',
            'registration_number' => 'P00202600001',
            'ip_status' => 'diajukan',
            'year' => 2026,
            'summary' => 'Ringkasan inovasi untuk keperluan pengujian otomatis.',
            'description' => "Latar belakang inovasi.\n\nKeunggulan teknologi.\n\nPotensi penerapan industri.",
            'is_featured' => '0',
            'is_published' => '1',
        ], $overrides);
    }
}
