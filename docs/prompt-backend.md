Proyek Laravel 13 ini (Portal Pusat Inovasi & HKI Poliban — Project UAS No. 28) sudah menyelesaikan Tugas 8 (frontend halaman publik + data dummy). Sekarang kerjakan Tugas 9 (Backend) secara penuh mengacu pada docs/PRD.md dan AGENTS.md.

Sebelum menulis kode:
- Baca docs/PRD.md, AGENTS.md, routes/web.php, phpunit.xml, app/Support/PortalDummyData.php, seluruh 7 controller di app/Http/Controllers/Public/, serta layout dan komponen Blade yang sudah ada.
- Ikuti nama tabel, kolom, status, pembagian hak akses admin vs editor, dan alur bisnis yang tertulis di docs/PRD.md.

Kerjakan langkah-langkah berikut:
1. Database Migrations (kompatibel dengan MySQL lokal DAN PostgreSQL Supabase untuk Tugas 11):
   - Tambahkan kolom role ('admin' | 'editor', default 'editor') pada tabel users (atau tabel migrasi terpisah yang aman).
   - Buat minimal 4 tabel utama selain users sesuai PRD, wajib mencakup tabel modul khusus `innovations` (katalog inovasi & status HKI) serta tabel portal dasar (seperti profil/pengaturan institusi, study_programs, facilities, news, announcements).
   - Pastikan semua konten publik memiliki kolom `slug` unik, indeks yang wajar, dan hindari sintaks SQL khusus MySQL saja agar mudah dimigrasi ke PostgreSQL nanti.

2. Eloquent Models & Seeders:
   - Buat Model untuk setiap tabel dengan `$fillable`, casts, relasi, dan scope yang bersih.
   - Buat DatabaseSeeder (atau seeder terpisah per tabel) yang mengisi data awal selaras dengan PortalDummyData.php (termasuk 12 inovasi: 4 Granted, 3 Terdaftar, 3 Diajukan, 1 Draft, 1 Ditolak).
   - Buat 2 akun uji lokal (1 admin dan 1 editor) di seeder memakai env() dengan fallback khusus lokal/dev, dan tuliskan alamat email serta peran akun uji itu hanya di ringkasan akhir terminal (jangan hardcoded secret produksi di dokumentasi publik GitHub).

3. Autentikasi & Otorisasi (2 Role):
   - Ganti route `/login` placeholder menjadi login asli (Auth::attempt, session regenerate, validasi, rate limit/pesan error aman berbahasa Indonesia) plus route `/logout` (POST). Tidak perlu register publik kecuali diminta PRD.
   - Buat middleware/Policy/Gate untuk membedakan `admin` (semua modul, termasuk manajemen pengguna) dan `editor` (hanya konten yang diizinkan di docs/PRD.md). Pastikan `editor` mendapat respons HTTP 403 ketika mengakses manajemen pengguna atau modul khusus admin.

4. Panel & CRUD Admin (Blade + Tailwind CSS v4 + Alpine.js):
   - Buat layout panel admin (`resources/views/layouts/admin.blade.php` atau sesuai konvensi proyek) yang rapi, konsisten dengan palet Poliban, dan responsif tanpa overflow horizontal pada lebar 360 px dan 1366 px.
   - Bangun dashboard ringkasan + CRUD lengkap (index dengan pencarian/paginasi, create, store, edit, update, destroy) untuk modul khusus `innovations`, seluruh konten portal dasar sesuai PRD, dan manajemen pengguna (khusus admin).
   - Terapkan validasi di sisi server (FormRequest atau `$request->validate`), pembuatan/validasi slug unik otomatis, CSRF, pesan flash sukses/error, konfirmasi hapus, dan output aman `{{ }}` (tanpa `{!! !!}` untuk input user).
   - Jika ada unggahan gambar, gunakan Laravel `Storage` melalui disk yang dapat dikonfigurasi (misal `config('filesystems.default')` atau disk khusus yang mudah diarahkan ke S3/Supabase Storage di Tugas 11), validasi tipe & ukuran file, dan tampilkan placeholder aman jika file gambar tidak ada.

5. Integrasi Halaman Publik ke Database:
   - Ubah seluruh 7 controller publik di app/Http/Controllers/Public/ agar membaca data nyata dari Model Eloquent (MySQL), bukan dari PortalDummyData.php lagi. Pertahankan URL route, filter, paginasi, status 200/404, serta tampilan responsif Tugas 8.

6. Feature Tests (minimal 5 test, pastikan tidak merusak database MySQL lokal):
   - Cek konfigurasi phpunit.xml agar test memakai database terpisah/SQLite in-memory bila memungkinkan (atau beri tahu dulu sebelum menjalankan test yang bisa mereset MySQL).
   - Tulis minimal 6 feature test mencakup:
     1) Guest dialihkan ke /login saat mengakses halaman admin.
     2) Login berhasil (admin/editor) dan gagal (password salah).
     3) Editor DITOLAK (HTTP 403) saat mengakses manajemen pengguna (wajib).
     4) Admin dapat mengakses manajemen pengguna dan mengelola data user.
     5) CRUD modul khusus `innovations` (validasi server, slug unik, buat/ubah/hapus) serta tampil/sembunyi yang tepat di halaman publik.
     6) Halaman publik utama & detail merender HTTP 200 dari database dan mengembalikan 404 untuk slug tidak ditemukan.

Batasan keamanan:
- Jangan ubah `.env`, `docs/PRD.md`, `AGENTS.md`, maupun folder `design/`.
- Jangan jalankan `git commit` atau `git push`.

Verifikasi akhir:
- Jalankan `php artisan migrate:fresh --seed` (hanya ke database lokal yang aktif), `npm run build`, `php artisan route:list`, dan `php artisan test`.
- Tampilkan ringkasan file dibuat/diubah, daftar tabel & relasi, pemetaan hak akses admin vs editor, hasil lengkap `php artisan test`, serta pastikan tidak ada server background yang tertinggal.