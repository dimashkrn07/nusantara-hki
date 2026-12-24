# AGENTS.md — Panduan Kerja Agen AI

> **Catatan pembaruan (24 Desember 2026):** Nama institusi pada aplikasi telah diperbarui dari "Poliban" menjadi nama institusi fiktif "Pusat Inovasi & HKI Nusantara"; desain di folder `design/` dan nama repo tetap dipertahankan sebagai riwayat proyek.

## Konteks Proyek
Aplikasi ini adalah **Portal Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin (Poliban)** untuk UAS Praktik Web (Project 28).
Dokumen acuan utama berada di:
- `docs/PRD.md` (kebutuhan fitur, hak akses, skema data, kriteria selesai)
- `docs/prompt-desain.md` (panduan visual & catatan revisi desain)
- `design/` (hasil ekspor desain dari Google Stitch via MCP)

## Stack Wajib (Jangan Diganti)
- Laravel 13, Blade templates, Tailwind CSS, Alpine.js
- Database lokal: MySQL (XAMPP)
- Database & Storage cloud: PostgreSQL di Supabase + Supabase Storage (Data API nonaktif)
- Hosting: Vercel
- **Larangan:** Jangan mengganti Blade dengan React, Vue, Next.js, atau Inertia tanpa perintah eksplisit.

## Aturan Database & Kompatibilitas Cloud
1. Wajib menjaga kompatibilitas antara **MySQL** dan **PostgreSQL**:
   - Jangan gunakan tipe kolom SQL `enum()`. Gunakan `string()` dan validasi di server memakai `Rule::in([...])`.
   - Hindari fungsi SQL khusus MySQL (seperti `IFNULL`, `YEAR()`, `GROUP_CONCAT`). Gunakan Eloquent dan Query Builder standar Laravel.
2. Semua unggahan gambar (thumbnail berita, foto fasilitas, foto inovasi) wajib memakai abstraksi `Storage` berbasis `FILESYSTEM_DISK` (jangan hardcode path lokal `public/uploads` di controller atau view).
3. Sediakan `Seeder` realistis berbahasa Indonesia bertema Politeknik Negeri Banjarmasin untuk semua tabel, termasuk contoh inovasi di beberapa status HKI (`diajukan`, `terdaftar`, `granted`, `draft`).

## Aturan Keamanan & Kode
1. **Jangan pernah** membaca, mencetak, mengubah ke kode publik, atau meng-commit isi `.env`, API key, token, atau password asli.
2. Gunakan `FormRequest` atau `$request->validate()` untuk validasi sisi server di semua aksi simpan dan perbarui data.
3. Gunakan middleware/policy role (`admin`, `editor`) sesuai matriks hak akses di `docs/PRD.md`. Pastikan `editor` selalu menerima HTTP `403` pada manajemen pengguna (`/admin/users`), program studi, dan fasilitas.
4. Selalu gunakan `@csrf` pada form dan `{{ ... }}` pada Blade agar aman dari XSS. Hindari `{!! ... !!}`.
5. Buat slug otomatis dan unik untuk setiap data publik (`news`, `announcements`, `study_programs`, `facilities`, `innovations`).
6. Gunakan paginasi pada seluruh halaman daftar publik dan tabel admin.

## Aturan Antarmuka (UI/UX)
1. Bahasa seluruh tampilan aplikasi, label form, pesan validasi, dan tombol: **Bahasa Indonesia** yang jelas dan formal.
2. Terapkan desain *mobile-first* yang rapi tanpa scroll horizontal pada lebar **360 px** dan **1366 px**.
3. Gunakan Alpine.js untuk interaksi ringan (menu mobile, dropdown filter, modal konfirmasi hapus).
4. Tampilkan badge status HKI yang konsisten dan mudah dibedakan warnanya.

## Alur Kerja, Testing & Penjelasan
1. Kerjakan bertahap per modul (jangan mengubah terlalu banyak bagian sekaligus).
2. Setelah menyelesaikan fitur backend, selalu jalankan `php artisan test` dan pastikan seluruh test hijau (minimal 5 feature test sesuai PRD).
3. **Jangan** menghapus atau melemahkan test agar terlihat lulus; perbaiki kode aplikasinya.
4. Minta konfirmasi sebelum menjalankan perintah destruktif (seperti `migrate:fresh` pada database cloud, menghapus folder besar, atau memasang paket pihak ketiga tambahan).
5. Di akhir setiap langkah besar, tulis ringkasan singkat file apa saja yang berubah dan cara kerjanya agar mahasiswa mudah memahami dan menjelaskannya saat demo.
