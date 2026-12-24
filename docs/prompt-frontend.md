# Prompt Implementasi Frontend Publik — Portal Pusat Inovasi dan HKI Poliban

Dokumen ini menjadi acuan teknis dan prompt kerja untuk membangun antarmuka publik **Portal Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin (Poliban)** (Project 28) menggunakan Blade, Tailwind CSS v4, dan Alpine.js pada tahap frontend (Tugas 8), dengan struktur data dummy PHP yang siap diganti ke Eloquent pada Tugas 9.

---

## 1. Tujuan & Acuan Wajib

Bangun seluruh halaman publik portal secara rapi, konsisten, responsif penuh di lebar **360 px** (mobile) hingga **1366 px** (desktop) tanpa scroll horizontal, dan 100% berbahasa **Bahasa Indonesia** yang formal serta komunikatif.

Dokumen acuan:
- `docs/PRD.md` — kebutuhan fitur publik, skema 5 tabel utama, dan matriks hak akses.
- `AGENTS.md` — aturan stack wajib, kompatibilitas MySQL/PostgreSQL, keamanan Blade (`{{ }}`), dan konvensi antarmuka.
- `design/design-system.md` & `design/design-tokens.json` — sumber kanonik token warna, tipografi, spacing, radius, dan motion.
- `design/components/*.html` — acuan komponen (`badge`, `button`, `card`, `input-field`, `table`).
- `design/screens/` — acuan tata letak 7 layar publik hasil ekspor Stitch (`01-beranda-desktop.html`, `02-beranda-mobile.html`, `03-katalog-inovasi-desktop.html`, `04-katalog-inovasi-mobile.html`, `05-detail-inovasi-desktop.html`, `06-detail-inovasi-mobile.html`, `11-profil-layanan-hki.html`).

---

## 2. Stack Frontend Proyek

- **Backend & Template:** Laravel 13 (`13.49.0`) + Blade (`layouts`, anonymous/class components, `pages`).
- **Styling:** **Tailwind CSS v4** melalui plugin `@tailwindcss/vite` (`^4.0.0`).
  - Konfigurasi design token ditulis langsung menggunakan blok **`@theme`** di `resources/css/app.css`.
  - **Jangan** membuat `tailwind.config.js` gaya Tailwind v3 atau memakai `@tailwind base/components/utilities`.
- **Interaktivitas Ringan:** **Alpine.js** (`^3.17.6`) yang di-import dan dijalankan di `resources/js/app.js` (`import Alpine from 'alpinejs'; window.Alpine = Alpine; Alpine.start();`).
- **Font:** Perbarui konfigurasi `fonts` pada `vite.config.js` (menggunakan `bunny(...)` dari `laravel-vite-plugin/fonts` yang sudah terpasang) dari `Instrument Sans` menjadi:
  - `Plus Jakarta Sans` (weights: `500`, `600`, `700`) — heading, navbar, tombol, badge.
  - `Be Vietnam Pro` (weights: `400`, `500`, `600`) — body copy, paragraf, metadata.
  - `Fragment Mono` (weights: `400`) — nomor pendaftaran HKI, kode, dan angka tabular tertentu.
- **Ikon:** Gunakan **ikon SVG inline** ringan (outline 1.5–2px bergaya Heroicons/Lucide) alih-alih memuat font Material Symbols eksternal berukuran besar atau menyalin `<svg>` rumit.
- **Larangan:** Jangan mengganti Blade dengan React, Vue, Next.js, atau Inertia. Jangan gunakan `{!! ... !!}` untuk data dinamis.

---

## 3. Design Tokens Tailwind CSS v4 (`resources/css/app.css`)

Salin nilai token kanonik dari `design/design-system.md` (kontras WCAG lebih tajam dibandingkan draft awal `docs/prompt-desain.md`, khususnya pada teks badge status HKI):

```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';

@theme {
    /* Palet Institusi Poliban */
    --color-deep-navy: #0B2545;
    --color-royal-blue: #134074;
    --color-accent-amber: #D97706;
    --color-accent-amber-soft: #FEF3C7;
    --color-on-accent-amber-soft: #92400E;

    /* Permukaan & Netral (Light Mode Portal Publik) */
    --color-canvas: #F8FAFC;
    --color-surface: #FFFFFF;
    --color-surface-muted: #F1F5F9;
    --color-border-subtle: #E2E8F0;
    --color-border-strong: #CBD5E1;
    --color-ink: #0F172A;
    --color-ink-muted: #475569;
    --color-ink-subtle: #64748B;

    /* Warna Semantik Status HKI (Kanonik Stitch) */
    --color-status-granted-bg: #DCFCE7;
    --color-status-granted-text: #166534;
    --color-status-terdaftar-bg: #DBEAFE;
    --color-status-terdaftar-text: #1E40AF;
    --color-status-diajukan-bg: #FEF3C7;
    --color-status-diajukan-text: #92400E;
    --color-status-draft-bg: #F1F5F9;
    --color-status-draft-text: #475569;
    --color-status-ditolak-bg: #FEE2E2;
    --color-status-ditolak-text: #991B1B;

    /* Tipografi */
    --font-display: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
    --font-sans: 'Be Vietnam Pro', ui-sans-serif, system-ui, sans-serif;
    --font-mono: 'Fragment Mono', ui-monospace, SFMono-Regular, monospace;

    /* Radius */
    --radius-sm: 4px;
    --radius-md: 8px;
    --radius-lg: 12px;
    --radius-xl: 12px;
}
```

### Panduan Pemakaian Visual
- **Canvas & Card:** Background halaman `bg-canvas text-ink font-sans`; card `bg-surface border border-border-subtle rounded-xl shadow-sm`. Hindari drop shadow berat, glow neon, dan glassmorphism.
- **Heading & Angka:** Gunakan `font-display` pada `h1–h3`, navbar, tombol, dan badge. Gunakan `tabular-nums` pada seluruh angka KPI, tahun, serta nomor pendaftaran HKI (`font-mono`).
- **Tombol:**
  - Primer (di atas hero navy): `bg-accent-amber hover:bg-amber-600 text-white rounded-lg` atau primer institusi `bg-deep-navy hover:bg-royal-blue text-white rounded-lg`.
  - Sekunder outline: `bg-surface border border-border-subtle text-deep-navy hover:bg-surface-muted rounded-lg`.
  - Fokus aksesibel: `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2`.
- **Spacing & Grid:** Kontainer `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8` (16 px di mobile 360 px, 24 px–32 px di desktop 1366 px), ritme section `py-12 lg:py-16`.
- **Motion:** Transisi halus `transition-colors duration-150 ease-out` pada tombol, tautan, dan border kartu. Hormati `prefers-reduced-motion`.

### Pemetaan Badge Status HKI (`<x-status-badge>`)

| Nilai `ip_status` | Label Tampil | Kelas Warna |
| :--- | :--- | :--- |
| `granted` | `Granted` | `bg-status-granted-bg text-status-granted-text` |
| `terdaftar` | `Terdaftar` | `bg-status-terdaftar-bg text-status-terdaftar-text` |
| `diajukan` | `Diajukan` | `bg-status-diajukan-bg text-status-diajukan-text` |
| `draft` | `Draft` | `bg-status-draft-bg text-status-draft-text` |
| `ditolak` | `Ditolak` | `bg-status-ditolak-bg text-status-ditolak-text` |

Seluruh badge memakai `inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-display text-xs font-semibold whitespace-nowrap`.

### Pemetaan Label Jenis HKI

| Nilai `ip_type` | Label Tampil |
| :--- | :--- |
| `hak_cipta` | `Hak Cipta` |
| `paten` | `Paten` |
| `paten_sederhana` | `Paten Sederhana` |
| `merek` | `Merek` |
| `desain_industri` | `Desain Industri` |

---

## 4. Arsitektur Route, Controller Publik & Folder Blade

### Route Publik (`routes/web.php`)

| URI | Route Name | Controller & Action | Deskripsi |
| :--- | :--- | :--- | :--- |
| `/` | `home` | `HomeController@index` | Beranda publik |
| `/profil` | `profile` | `ProfileController@index` | Profil, sambutan lengkap, visi-misi, tugas pokok, alur layanan HKI |
| `/inovasi` | `innovations.index` | `InnovationController@index` | Katalog Inovasi & Status HKI (pencarian, filter, paginasi 9/halaman) |
| `/inovasi/{slug}` | `innovations.show` | `InnovationController@show` | Detail inovasi (HTTP `404` bila slug tidak ditemukan) |
| `/berita` | `news.index` | `NewsController@index` | Daftar berita `published` (pencarian judul, paginasi) |
| `/berita/{slug}` | `news.show` | `NewsController@show` | Detail berita (HTTP `404` bila slug tidak ditemukan) |
| `/pengumuman` | `announcements.index` | `AnnouncementController@index` | Daftar pengumuman + penanda `is_important` (paginasi) |
| `/pengumuman/{slug}` | `announcements.show` | `AnnouncementController@show` | Detail pengumuman (HTTP `404` bila slug tidak ditemukan) |
| `/program-studi` | `study-programs.index` | `StudyProgramController@index` | Daftar jurusan & program studi kontributor |
| `/fasilitas` | `facilities.index` | `FacilityController@index` | Daftar fasilitas pendukung inovasi & HKI |

*Catatan tombol "Login Admin" di navbar: sementara pada Tugas 8 arahkan ke `#` atau route placeholder `/login` (halaman informatif singkat) agar tidak menimbulkan error `RouteNotFoundException`; autentikasi penuh dibangun pada Tugas 9.*

### Struktur Folder Target

```text
app/
├── Http/Controllers/Public/
│   ├── HomeController.php
│   ├── ProfileController.php
│   ├── InnovationController.php
│   ├── NewsController.php
│   ├── AnnouncementController.php
│   ├── StudyProgramController.php
│   └── FacilityController.php
└── Support/
    └── PortalDummyData.php          # Sumber data dummy terstruktur sementara (Tugas 8)

resources/views/
├── layouts/
│   └── app.blade.php                # Kerangka utama (head, Vite, navbar, main, footer)
├── components/
│   ├── navbar.blade.php             # Sticky navbar desktop + drawer mobile Alpine.js
│   ├── footer.blade.php             # Footer institusi Poliban
│   ├── status-badge.blade.php       # Badge status HKI konsisten
│   ├── ip-type-tag.blade.php        # Tag jenis HKI ringkas
│   ├── kpi-card.blade.php           # Kartu statistik (Total, Diajukan, Terdaftar, Granted)
│   ├── innovation-card.blade.php    # Kartu inovasi responsif (dipakai di Beranda & Katalog)
│   ├── news-card.blade.php          # Kartu berita dengan placeholder/gambar
│   ├── announcement-item.blade.php  # Baris pengumuman + badge "Penting"
│   ├── page-header.blade.php        # Header halaman dalam + breadcrumb
│   ├── visual-placeholder.blade.php # Placeholder SVG/gradien ringan (tanpa base64)
│   └── empty-state.blade.php        # Tampilan kosong saat pencarian/filter nihil
└── pages/
    ├── home.blade.php
    ├── profile.blade.php
    ├── innovations/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── news/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── announcements/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── study-programs/
    │   └── index.blade.php
    └── facilities/
        └── index.blade.php
```

---

## 5. Spesifikasi Halaman Publik

### 5.1 Beranda (`/`)
Acuan layout: `01-beranda-desktop.html` & `02-beranda-mobile.html`.
Urutan section:
1. **Navbar Sticky:** Logo mark SVG + teks `Pusat Inovasi & HKI Poliban`, tautan: `Beranda`, `Profil`, `Inovasi & HKI`, `Berita`, `Pengumuman`, `Program Studi`, `Fasilitas`, serta tombol ringkas `Login Admin`. Di mobile (`< lg`), ciutkan ke tombol hamburger Alpine.js dengan drawer rapi.
2. **Hero Section:** Gradien `deep-navy` ke `royal-blue`, headline `"Mendorong Inovasi Terapan dan Perlindungan HKI Poliban"`, subheadline singkat, tombol primer `"Jelajahi Katalog Inovasi"` (`route('innovations.index')`), tombol sekunder `"Profil & Layanan HKI"` (`route('profile')`).
3. **4 Kartu KPI (overlapping/tepat di bawah hero):** Urutan wajib seragam: **Total Inovasi**, **Diajukan**, **Terdaftar**, **Granted** (menggunakan `grid-cols-2 lg:grid-cols-4` agar tetap proporsional di 360 px).
4. **Sambutan Kepala Pusat Inovasi & HKI:** Layout 2 kolom desktop (placeholder potret + sambutan singkat, nama pimpinan konsisten dari `PortalDummyData`).
5. **Inovasi Unggulan:** Grid 3 kolom desktop (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`) menampilkan 3 kartu inovasi berlabel `is_featured = true`, lengkap dengan visual placeholder, badge status HKI, tag jenis HKI, tahun, inventor, dan tautan `"Lihat Semua Inovasi"`.
6. **Ringkasan Visi & Misi:** Band ringan berisi visi singkat dan 3 poin misi inti dengan tautan `"Selengkapnya"` ke `/profil`.
7. **Berita Terbaru & Pengumuman Terbaru:** Split layout desktop (`lg:grid-cols-12`, berita 7 kolom + pengumuman 5 kolom). Berita menampilkan 2–3 kartu dengan tanggal Indonesia (`18 Des 2026`); pengumuman menampilkan 3 baris dengan penanda badge amber `"Penting"` untuk `is_important = true`.
8. **Strip Program Studi Kontributor & Fasilitas Pendukung:** 2 kartu/kolom ringkas yang menyoroti daftar singkat prodi & fasilitas unggulan beserta tautan menuju `/program-studi` dan `/fasilitas`.
9. **Footer Deep Navy:** Alamat resmi (`Jl. Brigjen H. Hasan Basri, Komp. Kampus Poliban, Kayutangi, Banjarmasin 70123, Kalimantan Selatan`), kontak (`hki@poliban.ac.id`, `(0511) 3305052`), tautan navigasi cepat, dan hak cipta `© 2026 Pusat Inovasi dan HKI Poliban`.

### 5.2 Katalog Inovasi & Status HKI (`/inovasi`) — Modul Khusus Project 28
Acuan layout: `03-katalog-inovasi-desktop.html` & `04-katalog-inovasi-mobile.html`.
- **Page Header + Breadcrumb:** `Beranda / Inovasi & HKI`, judul `"Katalog Inovasi dan Status HKI"`, deskripsi singkat.
- **Bilah Pencarian & Filter (GET form agar URL bisa di-share/bookmark):**
  - Input pencarian `q` (`"Cari judul inovasi atau inventor..."`) dengan ikon kaca pembesar di kiri.
  - Dropdown `status`: Semua Status, `Granted`, `Terdaftar`, `Diajukan`, `Draft`, `Ditolak`.
  - Dropdown `jenis`: Semua Jenis, `Paten`, `Paten Sederhana`, `Hak Cipta`, `Merek`, `Desain Industri`.
  - Dropdown `tahun`: Semua Tahun, daftar tahun tersedia (mis. `2026`, `2025`, `2024`, `2023`).
  - Tombol `"Terapkan"` dan `"Reset"` (tautan bersih ke `route('innovations.index')`).
  - Di mobile (`360 px`), toggle panel filter dapat dibuka/tutup menggunakan **Alpine.js** (`x-data="{ filterOpen: false }"`), menampilkan jumlah filter aktif.
- **Info Hasil & Chip Filter Aktif:** Mis. `"Menampilkan 1–9 dari 12 inovasi"` + chip untuk menghapus filter tertentu.
- **Grid Kartu Responsif:** `grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6` (9 kartu per halaman dengan `LengthAwarePaginator`). Setiap kartu menampilkan:
  - Visual placeholder 16:9 / 4:3 + badge status HKI di atas/baris meta.
  - Tag jenis HKI & tahun (`tabular-nums`).
  - Judul inovasi (maks. 2 baris rapi / `line-clamp-2`).
  - Nama inventor & program studi terkait.
  - Pratinjau nomor pendaftaran HKI (`font-mono`, bila tersedia) atau `"Belum diterbitkan"`.
- **Empty State:** Muncul ramah dengan tombol `"Reset Filter"` jika pencarian tidak menghasilkan data.
- **Paginasi:** Komponen paginasi Laravel (`->withQueryString()->links()`) bergaya border halus sesuai palet Poliban, rapi di mobile.

### 5.3 Detail Inovasi (`/inovasi/{slug}`)
Acuan layout: `05-detail-inovasi-desktop.html` & `06-detail-inovasi-mobile.html`.
- **Breadcrumb:** `Beranda / Inovasi & HKI / {judul ringkas}`.
- **Layout 2 Kolom Desktop (`lg:grid-cols-12 gap-8`):**
  - **Kolom Kiri (8 kolom):** Visual/poster inovasi besar (rasio 16:9), judul `h1`, ringkasan singkat, lalu bagian deskripsi terstruktur (`Latar Belakang & Permasalahan`, `Keunggulan Teknologi`, `Potensi Penerapan Industri`).
  - **Kolom Kanan (4 kolom, `lg:sticky lg:top-24`):** Kartu metadata `"Informasi Status HKI"` berisi:
    - Badge Status HKI (`<x-status-badge>`).
    - Jenis HKI, Nomor Pendaftaran (`font-mono tabular-nums`), Tahun (`tabular-nums`).
    - Nama Inventor, Program Studi terkait, Kategori Inovasi.
    - Tombol sekunder `"Kembali ke Katalog"` (`route('innovations.index')`).
- **Mobile (`360 px`):** Satu kolom bertumpuk; kartu ringkasan status HKI ditempatkan strategis di atas/setelah judul agar status langsung terbaca tanpa scroll panjang (sesuai `06-detail-inovasi-mobile.html`).
- **Inovasi Terkait (opsional):** 3 kartu inovasi lain dari kategori/status serupa di bagian bawah.

### 5.4 Profil & Layanan HKI (`/profil`)
Acuan layout: `11-profil-layanan-hki.html`.
- **Page Header:** `"Profil & Layanan HKI Poliban"`.
- **Sambutan Lengkap Pimpinan:** Potret placeholder, nama & jabatan konsisten, serta sambutan penuh.
- **Visi & Misi:** Kartu terpisah untuk Visi dan daftar Misi berpenanda ikon.
- **Tugas Pokok & Fungsi:** 3 kartu (`Penelusuran & Audit HKI`, `Pendampingan Penyusunan Dokumen`, `Hilirisasi & Kemitraan Industri`).
- **Alur Layanan Pengajuan HKI:** 5 langkah berurutan responsif (`Konsultasi Awal` → `Penelusuran KI` → `Penyusunan Berkas` → `Pendaftaran DJKI` → `Sertifikat Granted`), vertikal di mobile dan horizontal/grid rapi di desktop.
- **Tautan Terkait:** Blok ringkas menuju `/program-studi`, `/fasilitas`, dan `/inovasi`.

### 5.5 Berita (`/berita` & `/berita/{slug}`)
- **Daftar:** Header, form pencarian judul (`GET`), grid kartu berita berstatus `published` (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`), tanggal Indonesia, ringkasan, dan paginasi.
- **Detail:** Breadcrumb, judul, tanggal terbit, penulis, placeholder/gambar thumbnail, isi berita bertipografi nyaman (`max-w-3xl`), dan tombol `"Kembali ke Daftar Berita"`.

### 5.6 Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)
- **Daftar:** Header, daftar kartu/baris pengumuman lengkap dengan tanggal terbit, masa berlaku (bila ada), badge amber `"Penting"` untuk `is_important = true`, dan paginasi.
- **Detail:** Breadcrumb, badge `"Penting"` (jika penting), judul, tanggal terbit/kedaluwarsa, isi pengumuman rapi, dan tombol `"Kembali ke Daftar Pengumuman"`.

### 5.7 Program Studi (`/program-studi`) & Fasilitas (`/fasilitas`)
- **Program Studi:** Header, daftar jurusan & prodi (`D3`, `D4`, `S2 Terapan`) dalam grid kartu responsif menampilkan jenjang, nama jurusan, deskripsi singkat, dan jumlah inovasi contoh (siap dihubungkan ke relasi `withCount('innovations')` di Tugas 9).
- **Fasilitas:** Header, grid kartu fasilitas pendukung inovasi (`Sentra HKI`, `Laboratorium Riset`, `Ruang Inkubasi`, dll.) berisi visual placeholder rasio 16:9, kategori, lokasi gedung, dan deskripsi singkat.

---

## 6. Strategi Interaksi Alpine.js

Gunakan Alpine.js secara ringan tanpa membangun SPA:
1. **Navigasi Mobile (`x-data="{ menuOpen: false }"`):** Drawer/dropdown menu pada lebar `< lg`, menutup saat klik di luar (`@click.outside`), tombol `Escape` (`@keydown.escape.window`), dan memiliki `aria-expanded`.
2. **Panel Filter Katalog Mobile (`x-data="{ filterOpen: ... }"`):** Terbuka otomatis di desktop (`lg:block`), dapat dilipat di mobile (`360 px`) dengan indikator jumlah filter aktif.
3. **Interaksi Ringan Tambahan (bila diperlukan):**
   - Tombol **Salin Nomor Pendaftaran HKI** pada halaman Detail Inovasi (`navigator.clipboard.writeText(...)` + notifikasi singkat `"Tersalin!"`).
   - Tab atau accordion ringan pada bagian `Alur Layanan HKI` / `Tugas Pokok` bila membantu keterbacaan di mobile.
4. Gunakan `[x-cloak] { display: none !important; }` di `resources/css/app.css` agar tidak terjadi kedipan elemen saat halaman dimuat.

---

## 7. Strategi Aset Visual & Data Dummy Sementara

### 7.1 Aset Visual (Tanpa Base64)
- **Larangan:** Jangan menyalin string `data:image/...;base64,...` dari file `design/screens/*.html` ke Blade, CSS, atau JS.
- Gunakan komponen `<x-visual-placeholder>` berupa kombinasi gradien lembut bertema `deep-navy` / `royal-blue` / `slate` dengan ikon SVG inline sesuai kategori inovasi, berita, atau fasilitas.
- Siapkan prop opsional `imagePath` di komponen kartu agar pada Tugas 9 mudah beralih ke `<img src="{{ Storage::url($item->image_path) }}" alt="..." loading="lazy">` tanpa mengubah tata letak kartu.

### 7.2 Data Dummy Terstruktur (`app/Support/PortalDummyData.php`)
- Simpan seluruh data contoh Bahasa Indonesia bertema Politeknik Negeri Banjarmasin dalam satu class helper statis (`PortalDummyData`) dengan struktur kunci array yang **identik dengan nama kolom skema PRD**:
  - `study_programs`: `id`, `name`, `slug`, `degree`, `department`, `description`.
  - `facilities`: `id`, `name`, `slug`, `category`, `location`, `description`, `image_path` (`null`).
  - `news`: `id`, `author_name`, `title`, `slug`, `excerpt`, `body` (array paragraf agar aman dirender `{{ }}` tanpa `{!! !!}`), `thumbnail_path` (`null`), `status`, `published_at`.
  - `announcements`: `id`, `title`, `slug`, `body` (array paragraf), `published_at`, `expires_at`, `is_important`.
  - `innovations` (minimal **12 item** agar paginasi 9 kartu/halaman benar-benar teruji ke halaman 2): `id`, `study_program_id`, `study_program_name`, `title`, `slug`, `inventors`, `category`, `ip_type`, `registration_number`, `ip_status` (mencakup kelima status: `granted`, `terdaftar`, `diajukan`, `draft`, `ditolak`), `year` (`2023–2026`), `summary`, `description` (terstruktur per bagian), `image_path` (`null`), `is_featured`, `is_published`.
- **Konsistensi nama pimpinan:** Pada layar Stitch terdapat perbedaan nama Kepala Pusat (`Dr. H. Muhammad Ridwan, M.T.` di Beranda Mobile vs `Dr. H. Rahmat Hidayat, S.T., M.T.` di Profil). Gunakan **satu nama konsisten** di `PortalDummyData::profile()` untuk Beranda dan halaman Profil.
- Di `InnovationController@index`, gunakan `Illuminate\Pagination\LengthAwarePaginator` untuk paginasi 9 item/halaman sehingga tampilan `->links()` sudah identik dengan Eloquent saat migrasi di Tugas 9.

---

## 8. Kriteria Selesai & Checklist Responsif (360 px & 1366 px)

Sebelum tahap implementasi kode Tugas 8 dianggap selesai:
- [ ] Seluruh route publik (`/`, `/profil`, `/inovasi`, `/inovasi/{slug}`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`, `/program-studi`, `/fasilitas`) berjalan tanpa error dan mengembalikan HTTP `200`; slug tidak ada mengembalikan HTTP `404`.
- [ ] `npm run build` sukses dengan Tailwind CSS v4 (`@theme` di `resources/css/app.css`) dan Alpine.js terbundel; tidak ada `tailwind.config.js` gaya v3.
- [ ] **360 px (mobile):** Tidak ada scroll horizontal (`document.documentElement.scrollWidth <= window.innerWidth`), menu mobile Alpine.js berfungsi, teks judul/badge/nomor registrasi tidak terpotong atau meluber, tombol mudah ditekan (tinggi sentuh nyaman `>= 40 px`).
- [ ] **1366 px (desktop):** Navbar satu baris rapi, konten berada nyaman di `max-w-7xl`, grid 3 kolom inovasi seimbang, sidebar metadata Detail Inovasi menempel (`sticky`) tanpa bertabrakan dengan footer.
- [ ] Filter pencarian, `Status HKI`, `Jenis HKI`, `Tahun`, dan paginasi 9 kartu/halaman di `/inovasi` bekerja bersama (`withQueryString()`).
- [ ] Tidak ada gambar base64 mentah dari `design/screens/` dan tidak ada `{!! ... !!}` untuk konten dinamis.
- [ ] Seluruh teks, label form, badge, placeholder, dan empty state menggunakan Bahasa Indonesia yang konsisten.
