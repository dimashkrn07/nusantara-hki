# PRD — Portal Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin (Poliban)

> **Catatan pembaruan (24 Desember 2026):** Nama institusi pada aplikasi telah diperbarui dari "Poliban" menjadi nama institusi fiktif "Pusat Inovasi & HKI Nusantara"; desain di folder `design/` dan nama repo tetap dipertahankan sebagai riwayat proyek.

## 1. Identitas Proyek
- **Nama Proyek:** Portal Pusat Inovasi dan HKI Poliban
- **Nomor Project / Absen:** 28
- **Institusi:** Pusat Inovasi dan HKI — Politeknik Negeri Banjarmasin (Poliban)
- **Modul Khusus:** Katalog Inovasi dan Status HKI (`innovations`)
- **Mata Kuliah / Prodi:** WEB — Teknik Informatika (Semester III)
- **Dosen Pengampu:** Arifin Noor Asyikin
- **Mahasiswa:** Dimas Hatrik Kurniawan (NIM: C030325120)
- **Batas Pengumpulan:** 29 Desember 2026

## 2. Latar Belakang & Tujuan
Pusat Inovasi dan HKI Poliban membutuhkan portal web resmi yang mudah diakses oleh sivitas akademika, mitra industri, dan masyarakat umum. Portal ini menyajikan informasi profil institusi, berita, pengumuman, program studi, fasilitas, serta menjadi etalase utama **Katalog Inovasi dan Status HKI** agar luaran riset dosen dan mahasiswa terdokumentasi rapi, mudah dicari, dan status perlindungan kekayaan intelektualnya transparan.

## 3. Stack Teknologi Wajib
- **Backend & Template:** Laravel 13, Blade
- **Frontend:** Tailwind CSS, Alpine.js
- **Database Lokal:** MySQL (XAMPP)
- **Database & Storage Online:** PostgreSQL (Supabase) + Supabase Storage (Data API nonaktif)
- **Deployment:** Vercel
- **Alat Bantu Desain & Agen:** Google Stitch, Antigravity IDE (MCP Stitch), OpenCode

## 4. Fitur Publik (Tanpa Login)
Semua halaman wajib responsif pada lebar layar **360 px** (mobile) dan **1366 px** (desktop) tanpa scroll horizontal.

1. **Beranda (`/`):**
   - Hero section dengan judul utama, ringkasan singkat, dan tombol menuju Katalog Inovasi serta Profil.
   - Sambutan Kepala Pusat Inovasi dan HKI Poliban.
   - Statistik ringkas inovasi dan status HKI (Total Inovasi, Diajukan, Terdaftar, Granted).
   - Cuplikan inovasi unggulan (diambil dari `innovations` yang ditandai unggulan).
   - Daftar berita terbaru dan pengumuman terbaru.
   - Footer berisi alamat/kontak kampus Poliban, tautan navigasi cepat, dan hak cipta.
2. **Profil & Visi-Misi (`/profil`):**
   - Sambutan lengkap pimpinan, Visi, Misi, dan tugas pokok Pusat Inovasi dan HKI.
3. **Berita (`/berita` & `/berita/{slug}`):**
   - Daftar berita berstatus `published` dengan pencarian judul dan paginasi.
   - Halaman detail berita menggunakan `slug` unik.
4. **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`):**
   - Daftar pengumuman dengan penanda penting (`is_important`) dan paginasi.
   - Halaman detail pengumuman menggunakan `slug` unik.
5. **Program Studi (`/program-studi`):**
   - Daftar jurusan dan program studi Poliban yang berpartisipasi dalam kegiatan inovasi dan HKI.
6. **Fasilitas (`/fasilitas`):**
   - Daftar fasilitas pendukung inovasi (mis. sentra HKI, laboratorium riset, ruang inkubasi) lengkap dengan foto dan lokasi.
7. **Modul Khusus — Katalog Inovasi & Status HKI (`/inovasi` & `/inovasi/{slug}`):**
   - Pencarian berdasarkan judul inovasi atau nama inventor.
   - Filter berdasarkan **Status HKI** (`draft`, `diajukan`, `terdaftar`, `granted`, `ditolak`), **Jenis HKI** (`hak_cipta`, `paten`, `paten_sederhana`, `merek`, `desain_industri`), dan **Tahun**.
   - Paginasi rapi (9 kartu per halaman).
   - Badge warna berbeda untuk setiap status HKI.
   - Halaman detail inovasi: foto/poster, judul, inventor, program studi terkait, kategori inovasi, jenis HKI, nomor pendaftaran HKI, status HKI, tahun, ringkasan, dan deskripsi lengkap.

## 5. Fitur Admin (`/admin`)
- **Autentikasi:** Login dan Logout berbasis session Laravel (`/login`, `/logout`). Tidak ada registrasi publik.
- **Dashboard (`/admin`):** Ringkasan jumlah inovasi per status HKI, jumlah berita, pengumuman, program studi, fasilitas, dan pintasan tambah data.
- **CRUD Berita:** Tambah, lihat, ubah, hapus berita; upload thumbnail; pilih status `draft`/`published`; slug otomatis dan unik.
- **CRUD Pengumuman:** Tambah, lihat, ubah, hapus pengumuman; tanggal terbit/kedaluwarsa; penanda penting; slug otomatis dan unik.
- **CRUD Program Studi:** Tambah, lihat, ubah, hapus program studi; slug otomatis dan unik.
- **CRUD Fasilitas:** Tambah, lihat, ubah, hapus fasilitas; upload foto fasilitas; slug otomatis dan unik.
- **CRUD Katalog Inovasi & HKI (Modul Khusus):** Tambah, lihat, ubah, hapus inovasi; relasi ke `study_programs`; pilih jenis HKI, nomor pendaftaran, status HKI, tahun, daftar inventor, upload foto/poster, tanda unggulan dan status tampil publik; slug otomatis dan unik.
- **Manajemen Pengguna (`/admin/users`):** Khusus role `admin` — lihat daftar user, tambah akun admin/editor, ubah role/password, dan hapus akun (admin tidak dapat menghapus akunnya sendiri yang sedang aktif).

## 6. Hak Akses (Role-Based Access Control)
Terdapat 2 role pada tabel `users`: `admin` dan `editor` (default `editor`).

| Fitur / Rute | Tamu (Guest) | Editor | Admin |
| :--- | :---: | :---: | :---: |
| Semua halaman publik (`/`, `/profil`, `/berita`, `/pengumuman`, `/program-studi`, `/fasilitas`, `/inovasi`) | Boleh | Boleh | Boleh |
| Login / Logout & Dashboard `/admin` | Redirect `/login` | Boleh | Boleh |
| CRUD Berita (`/admin/news`) | Redirect `/login` | Boleh | Boleh |
| CRUD Pengumuman (`/admin/announcements`) | Redirect `/login` | Boleh | Boleh |
| CRUD Katalog Inovasi & HKI (`/admin/innovations`) | Redirect `/login` | Boleh | Boleh |
| CRUD Program Studi (`/admin/study-programs`) | Redirect `/login` | Ditolak (403) | Boleh |
| CRUD Fasilitas (`/admin/facilities`) | Redirect `/login` | Ditolak (403) | Boleh |
| Manajemen Pengguna (`/admin/users`) | Redirect `/login` | Ditolak (403) | Boleh |

## 7. Skema Data (5 Tabel Utama Selain `users`)
*Catatan kompatibilitas MySQL & PostgreSQL: Gunakan tipe `string` (dengan validasi `Rule::in(...)` di server) alih-alih SQL `enum` agar migrasi ke PostgreSQL Supabase berjalan mulus.*

1. **`users`**
   - `id`, `name` (string), `email` (string, unique), `password` (string, hashed), `role` (string: `admin` | `editor`, default `editor`), `remember_token`, `timestamps`.
2. **`study_programs`**
   - `id`, `name` (string), `slug` (string, unique), `degree` (string: `D3` | `D4` | `S2 Terapan`), `department` (string), `description` (text, nullable), `timestamps`.
3. **`facilities`**
   - `id`, `name` (string), `slug` (string, unique), `category` (string), `location` (string), `description` (text), `image_path` (string, nullable), `timestamps`.
4. **`news`**
   - `id`, `user_id` (FK -> `users.id`), `title` (string), `slug` (string, unique), `excerpt` (text), `body` (longText), `thumbnail_path` (string, nullable), `status` (string: `draft` | `published`, default `draft`), `published_at` (timestamp, nullable), `timestamps`.
5. **`announcements`**
   - `id`, `user_id` (FK -> `users.id`), `title` (string), `slug` (string, unique), `body` (longText), `published_at` (date), `expires_at` (date, nullable), `is_important` (boolean, default false), `timestamps`.
6. **`innovations`** *(Tabel Modul Khusus)*
   - `id`, `user_id` (FK -> `users.id`), `study_program_id` (FK -> `study_programs.id`, nullable, `nullOnDelete`), `title` (string), `slug` (string, unique), `inventors` (string), `category` (string), `ip_type` (string: `hak_cipta` | `paten` | `paten_sederhana` | `merek` | `desain_industri`), `registration_number` (string, nullable), `ip_status` (string: `draft` | `diajukan` | `terdaftar` | `granted` | `ditolak`), `year` (integer), `summary` (text), `description` (longText), `image_path` (string, nullable), `is_featured` (boolean, default false), `is_published` (boolean, default true), `timestamps`.

## 8. Aturan Validasi, Keamanan & Performa
- Semua form wajib memakai validasi di sisi server (`FormRequest` atau `$request->validate()`).
- Slug dibuat otomatis dari judul; bila sudah ada di database, sistem menambahkan akhiran unik agar tidak bentrok.
- Unggahan gambar dibatasi format `jpg, jpeg, png, webp` dengan ukuran maksimal `2048 KB`, dan disimpan melalui abstraksi `Storage` (`FILESYSTEM_DISK`) agar mudah dipindah dari disk lokal ke Supabase Storage.
- Seluruh daftar konten publik dan tabel CRUD admin menggunakan paginasi.
- Keamanan dasar Laravel aktif: `@csrf`, hashing password, escaping output Blade (`{{ }}`), dan middleware role.
- File `.env`, API key, token, dan password tidak boleh diunggah ke GitHub.

## 9. Rencana Pengujian Otomatis (Minimal 5 Feature Test)
1. **Akses publik:** Beranda, berita, pengumuman, profil, prodi, fasilitas, dan katalog inovasi (termasuk filter status HKI dan detail via slug) merespons `200`.
2. **Validasi & slug unik:** Menambah inovasi dengan data kosong menghasilkan error validasi; dua inovasi berjudul sama menghasilkan slug yang berbeda.
3. **Proteksi autentikasi:** Tamu yang membuka `/admin` atau `/admin/innovations` diarahkan ke `/login`.
4. **Otorisasi Editor (wajib):** User ber-role `editor` dapat mengakses `/admin/innovations`, tetapi mendapat status **`403`** saat mengakses `/admin/users` (serta `/admin/study-programs` dan `/admin/facilities`).
5. **Akses Admin:** User ber-role `admin` dapat membuka `/admin/users` dan melakukan CRUD pada modul inovasi (`innovations`).
6. **Slug tidak ditemukan (tambahan):** Mengakses `/inovasi/slug-tidak-ada` mengembalikan status `404`.

## 10. Kriteria Selesai (Definition of Done)
- [ ] `docs/PRD.md`, `AGENTS.md`, dan `docs/prompt-desain.md` lengkap dan konsisten.
- [ ] Desain antarmuka dibuat di Google Stitch dengan minimal 2 kali revisi, API key dibuat (disamarkan di bukti), dan desain diekspor lewat MCP ke folder `design/`.
- [ ] Proyek Laravel 13 berjalan di lokal menggunakan Blade, Tailwind CSS, Alpine.js, dan MySQL XAMPP, terhubung dengan Git.
- [ ] Seluruh halaman publik (termasuk modul Katalog Inovasi & HKI) rapi pada lebar `360 px` dan `1366 px`.
- [ ] Migration, seeder realistis Poliban, login, role `admin` & `editor`, dan CRUD seluruh modul berfungsi dengan validasi server, paginasi, dan slug unik.
- [ ] `php artisan test` lulus 100% (minimal 5 feature test termasuk uji `403` editor pada manajemen pengguna).
- [ ] Database berhasil dimigrasikan ke PostgreSQL Supabase, Data API dinonaktifkan, dan unggahan gambar pindah ke Supabase Storage.
- [ ] Aplikasi ter-deploy di Vercel, bisa diakses publik dan admin secara online, repositori GitHub bersih tanpa `.env`/rahasia, dan akun admin uji disiapkan terpisah.
- [ ] Laporan PDF (`Laporan_UAS_WEB_NAMA_NIM.pdf`) dan video demo YouTube (5–8 menit) siap dikumpulkan sebelum 29 Desember 2026.
