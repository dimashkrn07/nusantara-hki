<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Innovation;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seluruh_halaman_publik_utama_merender_200_dari_database(): void
    {
        $urls = ['/', '/profil', '/berita', '/pengumuman', '/program-studi', '/fasilitas', '/inovasi'];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Pusat Inovasi');
        }

        $this->get('/')->assertSee('Sistem Monitoring Kualitas Air Tambak Berbasis IoT Surya');
        $this->get('/program-studi')->assertSee('Teknik Informatika');
        $this->get('/fasilitas')->assertSee('Sentra HKI');
    }

    public function test_halaman_detail_publik_merender_200_dan_slug_tidak_ditemukan_404(): void
    {
        $innovation = Innovation::query()->published()->firstOrFail();
        $article = News::query()->published()->firstOrFail();
        $announcement = Announcement::query()->firstOrFail();

        $this->get('/inovasi/'.$innovation->slug)->assertOk()->assertSee($innovation->title);
        $this->get('/berita/'.$article->slug)->assertOk()->assertSee($article->title);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee($announcement->title);

        $this->get('/inovasi/slug-tidak-ada')->assertNotFound();
        $this->get('/berita/slug-tidak-ada')->assertNotFound();
        $this->get('/pengumuman/slug-tidak-ada')->assertNotFound();
    }

    public function test_filter_status_hki_dan_pencarian_inventor_bekerja(): void
    {
        $this->get('/inovasi?status=granted')
            ->assertOk()
            ->assertSee('Sistem Monitoring Kualitas Air Tambak Berbasis IoT Surya')
            ->assertDontSee('Briket Biomassa Sekam Padi');

        $this->get('/inovasi?q=Dimas')
            ->assertOk()
            ->assertSee('Sistem Informasi Geografis Wisata Susur Sungai');
    }

    public function test_berita_draft_dan_inovasi_tersembunyi_tidak_tampil_di_publik(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        News::query()->create([
            'user_id' => $admin->id,
            'title' => 'Berita Masih Draft Internal',
            'slug' => 'berita-masih-draft-internal',
            'excerpt' => 'Belum untuk publik.',
            'body' => 'Isi berita draft.',
            'status' => News::STATUS_DRAFT,
            'published_at' => null,
        ]);

        Innovation::query()->create([
            'user_id' => $admin->id,
            'title' => 'Inovasi Belum Dipublikasikan',
            'slug' => 'inovasi-belum-dipublikasikan',
            'inventors' => 'Tim Peneliti',
            'category' => 'Riset',
            'ip_type' => 'hak_cipta',
            'registration_number' => null,
            'ip_status' => 'draft',
            'year' => 2026,
            'summary' => 'Ringkasan.',
            'description' => 'Deskripsi.',
            'is_featured' => false,
            'is_published' => false,
        ]);

        $this->get('/berita')->assertOk()->assertDontSee('Berita Masih Draft Internal');
        $this->get('/berita/berita-masih-draft-internal')->assertNotFound();

        $this->get('/inovasi')->assertOk()->assertDontSee('Inovasi Belum Dipublikasikan');
        $this->get('/inovasi/inovasi-belum-dipublikasikan')->assertNotFound();
    }
}
