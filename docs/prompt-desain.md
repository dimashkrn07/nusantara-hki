# Prompt Desain Google Stitch — Portal Pusat Inovasi dan HKI Poliban

Dokumen ini menyimpan prompt utama yang dipakai pada **Google Stitch** (Tugas 4) beserta catatan revisi desain (minimal 2 kali revisi).

## Identitas Visual
- **Institusi:** Pusat Inovasi dan HKI — Politeknik Negeri Banjarmasin (Poliban)
- **Nuansa:** Akademik modern, profesional, tepercaya, berorientasi riset & teknologi vokasi
- **Palet Warna:**
  - Primary (Biru Tua Akademik): `#0B2545`
  - Secondary (Biru Poliban): `#134074`
  - Accent (Emas/Amber untuk sorotan & tombol utama): `#D97706`
  - Background halaman: `#F8FAFC` (putih kebiruan sangat lembut)
  - Card / Surface: `#FFFFFF` dengan border halus `#E2E8F0`
  - Status Badge HKI:
    - `Granted`: Hijau (`#15803D` / bg `#DCFCE7`)
    - `Terdaftar`: Biru (`#1D4ED8` / bg `#DBEAFE`)
    - `Diajukan`: Amber (`#B45309` / bg `#FEF3C7`)
    - `Draft`: Abu-abu (`#475569` / bg `#F1F5F9`)
    - `Ditolak`: Merah (`#B91C1C` / bg `#FEE2E2`)
- **Tipografi:** `Plus Jakarta Sans` atau `Inter`, hierarchy jelas, nyaman dibaca di layar 360 px dan 1366 px.

## Prompt Utama untuk Google Stitch (Salin ke Stitch)

Design a clean, modern, and institutional web portal UI for "Pusat Inovasi dan HKI — Politeknik Negeri Banjarmasin (Poliban)".
ALL visible UI text, navigation items, headings, buttons, status badges, and sample data MUST be in Bahasa Indonesia.

Visual style:
- Trustworthy vocational higher-education portal aesthetic.
- Colors: Primary Deep Navy (#0B2545), Secondary Royal Blue (#134074), Accent Amber (#D97706), Background (#F8FAFC), White cards (#FFFFFF) with subtle borders (#E2E8F0).
- Typography: Plus Jakarta Sans or Inter. Clean spacing, rounded-xl cards, subtle shadows, crisp icons.
- Responsive layouts covering Desktop (1366px width) and Mobile (360px width) cleanly without horizontal overflow.

Create the following screens:

1. **Beranda Publik (Home — Desktop & Mobile):**
   - Sticky top navbar with logo mark "Pusat Inovasi & HKI Poliban" and links: Beranda, Profil, Inovasi & HKI, Berita, Pengumuman, Program Studi, Fasilitas, plus a compact button "Login Admin".
   - Hero section on deep navy gradient with headline "Mendorong Inovasi Terapan dan Perlindungan HKI Poliban", concise subheadline, primary button "Jelajahi Katalog Inovasi", and secondary button "Profil & Layanan HKI".
   - 4 KPI statistic cards overlapping/below hero: Total Inovasi, Diajukan, Terdaftar, Granted.
   - Sambutan Pimpinan section (portrait placeholder + short welcome message from Kepala Pusat Inovasi & HKI).
   - "Inovasi Unggulan" 3-column card grid showing image, title, inventor name, IP type tag (Paten / Hak Cipta / Desain Industri / Merek), year, and color-coded status HKI badge.
   - Split section: "Berita Terbaru" (card list with thumbnails) and "Pengumuman Terbaru" (clean list with dates and "Penting" badge).
   - Brief preview strip for Program Studi & Fasilitas.
   - Full dark navy footer with Poliban address (Banjarmasin), contact info, quick links, and copyright.

2. **Katalog Inovasi & Status HKI (Desktop & Mobile):**
   - Clean page header with breadcrumb and title "Katalog Inovasi dan Status HKI".
   - Search & filter bar: search input ("Cari judul inovasi atau inventor..."), dropdown "Status HKI", dropdown "Jenis HKI", dropdown "Tahun", and button "Reset".
   - Responsive card grid (3 columns desktop, 1 column mobile) with thumbnail, innovation title, inventor, program studi, jenis HKI, tahun, registration number preview, and clear status badge (Granted=green, Terdaftar=blue, Diajukan=amber, Draft=slate, Ditolak=red).
   - Pagination bar at the bottom.

3. **Detail Inovasi:**
   - Two-column desktop layout (single column mobile): left side displays large innovation poster/image and description; right side displays sticky metadata card containing Status HKI badge, Jenis HKI, Nomor Pendaftaran, Tahun, Nama Inventor, Program Studi, Kategori, and a button "Kembali ke Katalog".

4. **Halaman Login Admin:**
   - Clean centered card on soft slate background with Poliban logo area, Email input, Password input, "Ingat saya" checkbox, primary button "Masuk ke Dashboard", and back-to-portal link.

5. **Dashboard Admin & Tabel CRUD Inovasi:**
   - Left sidebar navigation (collapsible drawer on mobile) with: Dashboard, Inovasi & HKI, Berita, Pengumuman, Program Studi, Fasilitas, Pengguna (marked Khusus Admin), and Logout.
   - Topbar showing active user name & role badge ("Admin" or "Editor").
   - KPI summary cards for innovation IP status counts.
   - Clean data table for "Data Inovasi & HKI" with search, status filter, "+ Tambah Inovasi" button, thumbnail, title, inventor, IP type, status badge, year, and Edit/Hapus action buttons, plus pagination.

---

## Daftar Revisi Desain (Wajib Diisi Minimal 2 Kali — Tugas 4)

| Versi | Tanggal | Perubahan / Prompt Revisi yang Dijalankan di Stitch | Alasan Perbaikan | Nama Screenshot Bukti |
| :--- | :--- | :--- | :--- | :--- |
| Draft Awal | 22 Desember 2026 | Menjalankan prompt utama Portal Pusat Inovasi dan HKI Poliban (menghasilkan 1 design system + 7 layar awal) | Membangun kerangka desain dasar seluruh halaman utama desktop dan mobile | `04-stitch-awal.png` |
| Revisi 1 | 22 Desember 2026 | Menambahkan form/modal Tambah & Edit Inovasi, membuat versi mobile 360px untuk Detail Inovasi dan Dashboard Admin, menyeragamkan urutan kartu KPI (Total Inovasi, Diajukan, Terdaftar, Granted), serta menegaskan Bahasa Indonesia 100% dan kontras badge status HKI | Menyeragamkan informasi KPI antarhalaman, melengkapi tampilan mobile, dan menyiapkan alur input CRUD inovasi | `04-stitch-revisi-1.png` |
| Revisi 2 | 22 Desember 2026 | Memisahkan Dashboard Admin/tabel CRUD dari layar Form Tambah & Edit Inovasi, membedakan warna tombol Edit & Hapus serta penanda "Khusus Admin" pada menu Pengguna, melonggarkan jarak bilah pencarian dan filter Katalog Inovasi, serta menambah halaman Profil & Layanan HKI dan Manajemen Berita & Pengumuman (total 1 design system + 12 layar) | Membuat tabel CRUD mudah ditinjau tanpa tertutup modal, memperjelas pembeda aksi/role, dan melengkapi cakupan halaman sesuai PRD | `04-stitch-revisi-2.png` |
