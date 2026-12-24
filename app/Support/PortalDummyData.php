<?php

namespace App\Support;

class PortalDummyData
{
    public static function profile(): array
    {
        return [
            'unit_name' => 'Pusat Inovasi dan HKI',
            'institution' => 'Politeknik Negeri Banjarmasin (Poliban)',
            'address' => 'Jl. Brigjen H. Hasan Basri, Komp. Kampus Poliban, Kayutangi, Banjarmasin 70123, Kalimantan Selatan',
            'email' => 'hki@poliban.ac.id',
            'phone' => '(0511) 3305052',
            'hours' => 'Senin – Jumat, 08.00 – 16.00 WITA',
            'leader_name' => 'Dr. H. Muhammad Ridwan, M.T.',
            'leader_title' => 'Kepala Pusat Inovasi dan HKI Poliban',
            'welcome_short' => 'Politeknik Negeri Banjarmasin berkomitmen menjembatani hasil riset terapan dosen dan mahasiswa agar terlindungi secara hukum melalui skema Kekayaan Intelektual serta siap dihilirisasi bersama mitra industri dan UMKM Kalimantan Selatan.',
            'welcome_leader' => 'Sebagai pusat layanan inovasi kampus, kami mendampingi dosen dan mahasiswa sejak penelusuran kebaruan, penyusunan dokumen, hingga pendaftaran HKI ke DJKI. Kami mengundang pelaku UMKM dan mitra industri untuk bersama-sama menghilirisasi karya vokasi Banua agar memberi manfaat nyata bagi masyarakat.',
            'welcome_full' => [
                'Assalamu’alaikum warahmatullahi wabarakatuh, salam sejahtera bagi kita semua.',
                'Selamat datang di Portal Resmi Pusat Inovasi dan Hak Kekayaan Intelektual (HKI) Politeknik Negeri Banjarmasin. Sebagai perguruan tinggi vokasi unggulan di Kalimantan Selatan, Poliban tidak hanya menghasilkan lulusan terampil, tetapi juga melahirkan beragam inovasi terapan yang menjawab tantangan riil di bidang energi, lingkungan lahan basah, pertanian, konstruksi, dan transformasi digital.',
                'Portal ini hadir untuk memastikan seluruh luaran penelitian terdokumentasi secara transparan, mulai dari tahap draf, pengajuan, terdaftar, hingga memperoleh sertifikat granted dari Direktorat Jenderal Kekayaan Intelektual (DJKI). Kami mengundang sivitas akademika, pelaku UMKM, serta mitra industri untuk bersinergi mendorong hilirisasi karya vokasi Banua.',
            ],
            'vision' => 'Menjadi pusat unggulan pengembangan inovasi terapan dan pengelolaan Kekayaan Intelektual vokasi yang berdaya saing nasional serta berdampak nyata bagi industri dan masyarakat Kalimantan Selatan pada tahun 2030.',
            'missions' => [
                'Menyelenggarakan layanan pendampingan, penelusuran, dan pendaftaran HKI yang cepat, transparan, dan terstandar bagi dosen serta mahasiswa.',
                'Meningkatkan kualitas dan kuantitas luaran riset terapan berbasis potensi lokal lahan basah, energi terbarukan, dan UMKM Banua.',
                'Memperkuat ekosistem inkubasi dan kemitraan hilirisasi inovasi bersama dunia usaha, dunia industri, dan pemerintah daerah.',
                'Membangun basis data katalog inovasi digital yang terbuka, akurat, dan mudah diakses oleh publik maupun mitra strategis.',
            ],
            'duties' => [
                [
                    'title' => 'Penelusuran & Audit HKI',
                    'icon' => 'search',
                    'description' => 'Melakukan pemeriksaan kebaruan (prior art search) dan pemetaan potensi paten, hak cipta, merek, serta desain industri dari luaran riset.',
                ],
                [
                    'title' => 'Pendampingan Penyusunan Dokumen',
                    'icon' => 'document',
                    'description' => 'Membantu inventor menyusun deskripsi spesifikasi paten, klaim, gambar teknik, dan kelengkapan administratif pendaftaran ke DJKI.',
                ],
                [
                    'title' => 'Hilirisasi & Kemitraan Industri',
                    'icon' => 'handshake',
                    'description' => 'Menghubungkan purwarupa unggulan Poliban dengan mitra industri, UMKM, dan instansi daerah melalui lisensi serta pameran inovasi.',
                ],
            ],
            'service_flow' => [
                [
                    'step' => '01',
                    'title' => 'Konsultasi Awal',
                    'description' => 'Inventor mengajukan ide atau purwarupa melalui formulir dan sesi klinik HKI.',
                ],
                [
                    'step' => '02',
                    'title' => 'Penelusuran KI',
                    'description' => 'Tim Sentra HKI memeriksa kebaruan karya dan menentukan jenis perlindungan yang tepat.',
                ],
                [
                    'step' => '03',
                    'title' => 'Penyusunan Berkas',
                    'description' => 'Pendampingan penulisan dokumen deskripsi, klaim, abstrak, dan surat pernyataan.',
                ],
                [
                    'step' => '04',
                    'title' => 'Pendaftaran DJKI',
                    'description' => 'Pengajuan resmi ke sistem DJKI serta pemantauan nomor pendaftaran dan korespondensi.',
                ],
                [
                    'step' => '05',
                    'title' => 'Sertifikat Granted',
                    'description' => 'Penerbitan sertifikat perlindungan hukum dan publikasi di katalog inovasi Poliban.',
                ],
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Teknik Informatika',
                'slug' => 'd3-teknik-informatika',
                'degree' => 'D3',
                'department' => 'Teknik Elektro',
                'description' => 'Fokus pada rekayasa perangkat lunak, aplikasi web dan mobile, sistem informasi geografis, serta integrasi solusi digital untuk UMKM dan layanan publik.',
            ],
            [
                'id' => 2,
                'name' => 'Teknologi Rekayasa Otomasi',
                'slug' => 'd4-teknologi-rekayasa-otomasi',
                'degree' => 'D4',
                'department' => 'Teknik Elektro',
                'description' => 'Mengembangkan sistem kendali otomatis, IoT industri, instrumentasi presisi, dan efisiensi energi berbasis sensor pintar.',
            ],
            [
                'id' => 3,
                'name' => 'Teknik Listrik',
                'slug' => 'd3-teknik-listrik',
                'degree' => 'D3',
                'department' => 'Teknik Elektro',
                'description' => 'Menghasilkan inovasi pembangkit listrik tenaga surya skala kecil, proteksi jaringan, dan manajemen daya untuk kawasan terpencil.',
            ],
            [
                'id' => 4,
                'name' => 'Teknik Mesin',
                'slug' => 'd3-teknik-mesin',
                'degree' => 'D3',
                'department' => 'Teknik Mesin',
                'description' => 'Berperan aktif merancang mesin tepat guna bagi industri pengolahan hasil pertanian, perikanan, dan perbengkelan lokal.',
            ],
            [
                'id' => 5,
                'name' => 'Teknik Sipil',
                'slug' => 'd3-teknik-sipil',
                'degree' => 'D3',
                'department' => 'Teknik Sipil dan Kebumian',
                'description' => 'Berinovasi dalam material bangunan ramah lingkungan, konstruksi lahan rawa gambut, dan pemanfaatan ulang limbah industri.',
            ],
            [
                'id' => 6,
                'name' => 'Akuntansi Lembaga Keuangan Syariah',
                'slug' => 'd4-akuntansi-lembaga-keuangan-syariah',
                'degree' => 'D4',
                'department' => 'Akuntansi',
                'description' => 'Mengembangkan aplikasi pencatatan keuangan UMKM syariah, modul literasi finansial, dan karya tulis berbasis tata kelola modern.',
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Sentra HKI & Ruang Konsultasi',
                'slug' => 'sentra-hki-ruang-konsultasi',
                'category' => 'Layanan HKI',
                'location' => 'Gedung Pusat Inovasi Lt. 2',
                'description' => 'Ruang layanan konsultasi tatap muka untuk penelusuran kebaruan paten, pendampingan berkas hak cipta, dan verifikasi pengajuan DJKI.',
                'image_path' => null,
            ],
            [
                'id' => 2,
                'name' => 'Laboratorium IoT & Sistem Tertanam',
                'slug' => 'laboratorium-iot-sistem-tertanam',
                'category' => 'Laboratorium Riset',
                'location' => 'Gedung Teknik Elektro Lt. 3',
                'description' => 'Dilengkapi kit mikrokontroler, sensor lingkungan, osiloskop digital, dan perangkat komunikasi nirkabel untuk pengembangan purwarupa cerdas.',
                'image_path' => null,
            ],
            [
                'id' => 3,
                'name' => 'Ruang Inkubasi Bisnis & Hilirisasi',
                'slug' => 'ruang-inkubasi-bisnis-hilirisasi',
                'category' => 'Inkubator Inovasi',
                'location' => 'Gedung Kewirausahaan Poliban',
                'description' => 'Area kolaborasi bagi tim dosen, mahasiswa, dan startup binaan untuk uji pasar produk, business matching, dan pitching mitra industri.',
                'image_path' => null,
            ],
            [
                'id' => 4,
                'name' => 'Workshop Manufaktur & Fabrikasi',
                'slug' => 'workshop-manufaktur-fabrikasi',
                'category' => 'Bengkel Purwarupa',
                'location' => 'Gedung Workshop Mesin A',
                'description' => 'Fasilitas mesin bubut CNC, pengelasan, dan pencetakan 3D untuk memproduksi purwarupa mekanik presisi siap uji lapangan.',
                'image_path' => null,
            ],
            [
                'id' => 5,
                'name' => 'Laboratorium Uji Material & Beton',
                'slug' => 'laboratorium-uji-material-beton',
                'category' => 'Laboratorium Riset',
                'location' => 'Gedung Teknik Sipil Lt. 1',
                'description' => 'Sarana pengujian kuat tekan, serapan air, dan ketahanan komposit material konstruksi ramah lingkungan berbasis limbah lokal.',
                'image_path' => null,
            ],
            [
                'id' => 6,
                'name' => 'Studio Multimedia & Desain Produk',
                'slug' => 'studio-multimedia-desain-produk',
                'category' => 'Desain & Dokumentasi',
                'location' => 'Gedung TI & Multimedia Lt. 2',
                'description' => 'Ruang pembuatan video demo inovasi, poster pameran, dokumentasi teknis, serta pemodelan 3D untuk pengajuan desain industri.',
                'image_path' => null,
            ],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'id' => 1,
                'author_name' => 'Admin Pusat Inovasi',
                'title' => 'Poliban Gelar Klinik Penyusunan Spesifikasi Paten bagi Dosen Peneliti',
                'slug' => 'poliban-gelar-klinik-spesifikasi-paten-dosen',
                'excerpt' => 'Sebanyak 40 dosen peneliti dari enam jurusan mengikuti pendampingan teknis penulisan klaim dan gambar teknik paten bersama konsultan HKI bersertifikat.',
                'body' => [
                    'Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin menyelenggarakan Klinik Penyusunan Spesifikasi Paten sebagai upaya mempercepat jumlah invensi yang siap didaftarkan ke DJKI pada tahun 2027.',
                    'Dalam kegiatan yang berlangsung selama dua hari ini, peserta dibimbing langsung menyusun bagian latar belakang invensi, ringkasan, uraian singkat gambar, hingga perumusan klaim mandiri dan klaim turunan yang kuat secara hukum.',
                    'Kepala Pusat Inovasi dan HKI Poliban menyampaikan bahwa pendampingan intensif ini diharapkan mampu menekan angka revisi substantif sekaligus meningkatkan peluang persetujuan status granted.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-12-18',
            ],
            [
                'id' => 2,
                'author_name' => 'Tim Humas Poliban',
                'title' => '12 Purwarupa Mahasiswa Poliban Tembus Pameran Inovasi Vokasi Nasional',
                'slug' => '12-purwarupa-mahasiswa-poliban-pameran-nasional',
                'excerpt' => 'Karya unggulan mulai dari alat pemantau air tambak berbasis IoT surya hingga mesin pengolah hasil pertanian lokal dipamerkan di hadapan mitra industri.',
                'body' => [
                    'Sebanyak dua belas purwarupa hasil proyek akhir dan riset kolaboratif mahasiswa Poliban berhasil lolos seleksi kurasi untuk tampil pada ajang Pameran Inovasi Vokasi Nasional 2026.',
                    'Mayoritas karya yang ditampilkan telah mengantongi nomor pendaftaran hak cipta atau paten sederhana melalui fasilitasi Sentra HKI Poliban, sehingga siap didemonstrasikan secara aman kepada investor.',
                    'Partisipasi ini sekaligus memperkuat rekam jejak Poliban dalam melahirkan teknologi tepat guna yang aplikatif bagi masyarakat dan pelaku UMKM di Kalimantan Selatan.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-12-10',
            ],
            [
                'id' => 3,
                'author_name' => 'Admin Pusat Inovasi',
                'title' => 'Kolaborasi Poliban dan UMKM Banua Hasilkan 8 Sertifikat Merek Dagang',
                'slug' => 'kolaborasi-poliban-umkm-banua-sertifikat-merek',
                'excerpt' => 'Program pendampingan pengemasan dan identitas merek bagi UMKM binaan sukses memperoleh perlindungan merek terdaftar sepanjang semester ganjil.',
                'body' => [
                    'Melalui program pengabdian masyarakat terpadu, tim dosen dan mahasiswa Poliban mendampingi pelaku UMKM kuliner, kerajinan sasirangan, dan olahan kopi lokal untuk memperkuat identitas visual serta legalitas merek.',
                    'Delapan merek usaha telah dinyatakan terdaftar dan mendapatkan penguatan desain kemasan yang lebih modern guna memperluas jangkauan pemasaran digital.',
                    'Pusat Inovasi dan HKI membuka ruang kolaborasi serupa untuk periode berikutnya dengan prioritas pada usaha rintisan binaan mahasiswa.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-11-28',
            ],
            [
                'id' => 4,
                'author_name' => 'Tim Sentra HKI',
                'title' => 'Workshop Penelusuran Prior Art untuk Mencegah Duplikasi Invensi',
                'slug' => 'workshop-penelusuran-prior-art-cegah-duplikasi',
                'excerpt' => 'Peserta dilatih memanfaatkan pangkalan data paten nasional dan internasional sebelum memulai penyusunan proposal penelitian terapan.',
                'body' => [
                    'Tahap penelusuran kebaruan atau prior art search merupakan fondasi penting dalam pengajuan paten agar inovasi memiliki nilai kebaruan yang teruji dibandingkan teknologi sebelumnya.',
                    'Sentra HKI Poliban mengadakan workshop praktis menggunakan kata kunci teknis dan klasifikasi IPC agar tim peneliti mampu memetakan peluang invensi sejak dini.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-11-15',
            ],
            [
                'id' => 5,
                'author_name' => 'Admin Pusat Inovasi',
                'title' => 'Paten Alat Ukur Tanah Gambut Poliban Resmi Meraih Status Granted',
                'slug' => 'paten-alat-ukur-tanah-gambut-resmi-granted',
                'excerpt' => 'Inovasi instrumentasi portabel karya tim Teknik Elektro dan Teknik Sipil resmi memperoleh sertifikat perlindungan paten sederhana dari DJKI.',
                'body' => [
                    'Alat ukur kelembapan dan pH tanah lahan gambut portabel karya sivitas akademika Poliban resmi mengantongi sertifikat paten sederhana setelah melewati tahap pemeriksaan substantif.',
                    'Perangkat ini membantu kelompok tani memantau kondisi lahan secara cepat tanpa harus membawa sampel ke laboratorium pusat.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-11-02',
            ],
            [
                'id' => 6,
                'author_name' => 'Tim Humas Poliban',
                'title' => 'Sosialisasi Perlindungan Hak Cipta Perangkat Lunak Tugas Akhir',
                'slug' => 'sosialisasi-hak-cipta-perangkat-lunak-tugas-akhir',
                'excerpt' => 'Mahasiswa tingkat akhir Jurusan Teknik Elektro mendapatkan panduan pencatatan program komputer dan buku panduan aplikasi ke Sentra HKI.',
                'body' => [
                    'Banyak aplikasi hasil tugas akhir mahasiswa berpotensi dimanfaatkan langsung oleh instansi mitra dan masyarakat, namun belum tercatat secara resmi.',
                    'Melalui sosialisasi ini, mahasiswa diarahkan melengkapi dokumen cuplikan kode sumber, buku manual, dan surat pengalihan hak cipta sesuai ketentuan kampus.',
                ],
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => '2026-10-21',
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Pembukaan Hibah Insentif Pendaftaran Paten & Hak Cipta Gelombang I',
                'slug' => 'pembukaan-hibah-insentif-pendaftaran-hki-gelombang-1',
                'body' => [
                    'Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin membuka pendaftaran program Hibah Insentif Pendaftaran HKI Gelombang I Tahun 2027 bagi seluruh dosen dan tim peneliti mahasiswa.',
                    'Skema insentif mencakup pembiayaan penuh pendaftaran paten sederhana, paten biasa, desain industri, serta pencatatan hak cipta yang telah lolos verifikasi kebaruan Sentra HKI.',
                    'Batas akhir pengumpulan draf berkas adalah 31 Januari 2027 pukul 16.00 WITA di Gedung Pusat Inovasi Lt. 2 atau melalui koordinasi admin jurusan masing-masing.',
                ],
                'published_at' => '2026-12-20',
                'expires_at' => '2027-01-31',
                'is_important' => true,
            ],
            [
                'id' => 2,
                'title' => 'Jadwal Konsultasi HKI Tatap Muka Januari 2027 di Gedung Pusat Inovasi',
                'slug' => 'jadwal-konsultasi-hki-tatap-muka-januari-2027',
                'body' => [
                    'Layanan konsultasi tatap muka untuk penelusuran KI, review dokumen klaim paten, dan pendampingan revisi substantif dibuka setiap hari Selasa dan Kamis pukul 09.00 – 15.00 WITA.',
                    'Sivitas akademika dimohon membawa ringkasan inovasi serta gambar teknik awal agar sesi konsultasi berjalan lebih efektif.',
                ],
                'published_at' => '2026-12-16',
                'expires_at' => '2027-01-30',
                'is_important' => true,
            ],
            [
                'id' => 3,
                'title' => 'Pembaruan Panduan Pengisian Formulir Penelusuran Paten Sederhana',
                'slug' => 'pembaruan-panduan-formulir-penelusuran-paten-sederhana',
                'body' => [
                    'Versi terbaru panduan penulisan dokumen deskripsi dan formulir penelusuran paten sederhana tahun 2027 telah tersedia di Sentra HKI Poliban.',
                    'Pembaruan mencakup format daftar kata kunci penelusuran, standar penulisan klaim, serta templat surat pernyataan kepemilikan invensi bersama.',
                ],
                'published_at' => '2026-12-08',
                'expires_at' => null,
                'is_important' => false,
            ],
            [
                'id' => 4,
                'title' => 'Panggilan Kurasi Produk Inovasi untuk Katalog Tahunan Poliban 2027',
                'slug' => 'kurasi-produk-inovasi-katalog-tahunan-2027',
                'body' => [
                    'Seluruh jurusan diharapkan mengusulkan maksimal 5 karya unggulan berstatus terdaftar atau granted untuk dimuat pada Katalog Inovasi Tahunan Poliban edisi cetak dan digital.',
                    'Karya terpilih akan diprioritaskan untuk mengikuti pameran kemitraan industri tingkat regional Kalimantan.',
                ],
                'published_at' => '2026-11-29',
                'expires_at' => '2027-02-15',
                'is_important' => false,
            ],
            [
                'id' => 5,
                'title' => 'Pengambilan Sertifikat Hak Cipta Periode Oktober – November 2026',
                'slug' => 'pengambilan-sertifikat-hak-cipta-oktober-november-2026',
                'body' => [
                    'Pencipta yang berkas pencatatan hak ciptanya telah terbit pada periode Oktober hingga November 2026 dapat mengambil salinan resmi sertifikat di ruang administrasi Sentra HKI pada jam kerja.',
                ],
                'published_at' => '2026-11-20',
                'expires_at' => '2027-01-10',
                'is_important' => false,
            ],
        ];
    }

    public static function innovations(): array
    {
        return [
            [
                'id' => 1,
                'study_program_id' => 2,
                'study_program_name' => 'Teknologi Rekayasa Otomasi',
                'title' => 'Sistem Monitoring Kualitas Air Tambak Berbasis IoT Surya',
                'slug' => 'sistem-monitoring-kualitas-air-tambak-iot-surya',
                'inventors' => 'Dr. Ir. Ahmad Fauzi, M.T., Rizki Pratama',
                'category' => 'IoT & Akuakultur',
                'ip_type' => 'paten',
                'registration_number' => 'P00202501842',
                'ip_status' => 'granted',
                'year' => 2025,
                'summary' => 'Perangkat sensor pintar tenaga surya untuk memantau pH, salinitas, suhu, dan oksigen terlarut tambak secara waktu nyata.',
                'description' => [
                    'background' => 'Petambak di wilayah pesisir Kalimantan Selatan kerap mengalami kerugian panen akibat perubahan mendadak kadar oksigen terlarut dan pH air yang tidak terpantau secara berkala. Pengukuran manual memerlukan tenaga tambahan dan rentan terlambat mengantisipasi penurunan kualitas air.',
                    'advantages' => 'Sistem menggabungkan panel surya kompak, modul sensor industri tahan korosi, serta pengiriman peringatan dini otomatis ke aplikasi ponsel. Konsumsi daya rendah memungkinkan perangkat beroperasi mandiri selama musim hujan.',
                    'industry_potential' => 'Sangat potensial diterapkan oleh koperasi petambak udang dan ikan bandeng, dinas perikanan daerah, serta mitra manufaktur perangkat IoT pertanian-perikanan nasional.',
                ],
                'image_path' => null,
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'id' => 2,
                'study_program_id' => 5,
                'study_program_name' => 'Teknik Sipil',
                'title' => 'Paving Block Interlocking Komposit Limbah Plastik Sungai',
                'slug' => 'paving-block-interlocking-komposit-limbah-plastik',
                'inventors' => 'Ir. Siti Rahmah, M.T., Budi Santoso',
                'category' => 'Material Ramah Lingkungan',
                'ip_type' => 'paten_sederhana',
                'registration_number' => 'S00202504119',
                'ip_status' => 'terdaftar',
                'year' => 2025,
                'summary' => 'Bata beton interlocking yang memanfaatkan cacahan limbah plastik daerah aliran sungai sebagai substitusi agregat halus bernilai tambah.',
                'description' => [
                    'background' => 'Tingginya timbulan sampah plastik di kawasan tepian sungai Banjarmasin mendorong perlunya solusi daur ulang bernilai ekonomi sekaligus fungsional untuk infrastruktur lokal.',
                    'advantages' => 'Profil pengunci interlocking mempercepat pemasangan di lahan lunak, memiliki ketahanan serapan air lebih rendah, dan memenuhi standar mutu kuat tekan untuk jalan lingkungan maupun area parkir.',
                    'industry_potential' => 'Cocok diproduksi bersama bank sampah daerah, BUMDes, dan kontraktor proyek penataan kawasan pemukiman ramah lingkungan.',
                ],
                'image_path' => null,
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'id' => 3,
                'study_program_id' => 4,
                'study_program_name' => 'Teknik Mesin',
                'title' => 'Mesin Sangrai Kopi Otomatis Kontrol PID untuk UMKM',
                'slug' => 'mesin-sangrai-kopi-otomatis-kontrol-pid',
                'inventors' => 'Hendra Gunawan, S.T., M.T., Nurul Hidayah',
                'category' => 'Mesin Tepat Guna',
                'ip_type' => 'desain_industri',
                'registration_number' => 'A00202600321',
                'ip_status' => 'diajukan',
                'year' => 2026,
                'summary' => 'Mesin roaster kopi kapasitas 5 kg dilengkapi kendali suhu PID presisi untuk menjaga konsistensi profil sangrai pelaku UMKM.',
                'description' => [
                    'background' => 'Pelaku UMKM kopi lokal sering kesulitan menghasilkan tingkat kematangan biji kopi yang seragam karena proses sangrai masih bergantung pada pengaturan api manual.',
                    'advantages' => 'Dilengkapi antarmuka pengatur suhu PID, sensor termokopel ganda, drum baja tahan karat ergonomis, serta sistem pendingin cepat yang hemat bahan bakar.',
                    'industry_potential' => 'Ditujukan bagi kedai kopi specialty, rumah produksi kopi desa, dan produsen mesin pengolahan pangan skala kecil.',
                ],
                'image_path' => null,
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'id' => 4,
                'study_program_id' => 1,
                'study_program_name' => 'Teknik Informatika',
                'title' => 'Sistem Informasi Geografis Wisata Susur Sungai & UMKM',
                'slug' => 'sig-wisata-susur-sungai-dan-umkm',
                'inventors' => 'Dimas Pratama, S.Kom., M.Cs., Aulia Sari',
                'category' => 'Aplikasi Web & GIS',
                'ip_type' => 'hak_cipta',
                'registration_number' => 'EC00202451209',
                'ip_status' => 'granted',
                'year' => 2024,
                'summary' => 'Platform peta interaktif berbasis web yang menampilkan rute wisata susur sungai Banjarmasin terintegrasi direktori UMKM kuliner dan kerajinan.',
                'description' => [
                    'background' => 'Wisatawan sering kesulitan menemukan lokasi dermaga, jadwal transportasi sungai, serta sentra UMKM lokal secara terpadu dalam satu aplikasi.',
                    'advantages' => 'Menyajikan pemetaan spasial ringan ramah jaringan seluler, filter kategori lokasi, informasi jam operasional, serta tautan rute navigasi langsung.',
                    'industry_potential' => 'Dapat dimanfaatkan dinas pariwisata kota, pengelola wisata sungai, dan komunitas pelaku ekonomi kreatif setempat.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 5,
                'study_program_id' => 4,
                'study_program_name' => 'Teknik Mesin',
                'title' => 'Briket Biomassa Sekam Padi Rendah Emisi "BanuaHeat"',
                'slug' => 'briket-biomassa-sekam-padi-banuaheat',
                'inventors' => 'Dr. Ir. Wahyu Saputra, M.T., M. Fadillah',
                'category' => 'Energi Terbarukan',
                'ip_type' => 'merek',
                'registration_number' => 'DID202509812',
                'ip_status' => 'terdaftar',
                'year' => 2025,
                'summary' => 'Bahan bakar briket ramah lingkungan berbahan limbah sekam padi dan tempurung kelapa lokal dengan durasi nyala panjang dan asap minimal.',
                'description' => [
                    'background' => 'Limbah sekam padi dari penggilingan gabah di Kalimantan Selatan sangat melimpah namun belum dimanfaatkan optimal sebagai energi alternatif bernilai jual.',
                    'advantages' => 'Memiliki nilai kalor stabil, kadar abu lebih rendah, tidak mudah hancur saat distribusi, serta menggunakan perekat alami yang aman.',
                    'industry_potential' => 'Siap dipasarkan ke sektor kuliner panggangan, industri kecil pengeringan hasil pertanian, dan program desa mandiri energi.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 6,
                'study_program_id' => 2,
                'study_program_name' => 'Teknologi Rekayasa Otomasi',
                'title' => 'Alat Ukur Kelembapan & pH Tanah Lahan Gambut Portabel',
                'slug' => 'alat-ukur-kelembapan-ph-tanah-gambut-portabel',
                'inventors' => 'Dr. H. Muhammad Ridwan, M.T., Lina Marlina',
                'category' => 'Instrumentasi Pertanian',
                'ip_type' => 'paten_sederhana',
                'registration_number' => 'IDS000006742',
                'ip_status' => 'granted',
                'year' => 2026,
                'summary' => 'Alat ukur lapangan ringkas untuk memetakan tingkat keasaman dan kelembapan lahan gambut secara cepat dengan penyimpanan data otomatis.',
                'description' => [
                    'background' => 'Lahan gambut memiliki tingkat keasaman fluktuatif yang menentukan keberhasilan budidaya tanaman pangan dan pencegahan risiko kebakaran lahan.',
                    'advantages' => 'Sensor probe anti-karat, layar OLED jelas di bawah sinar matahari, baterai tahan seharian, serta kemampuan ekspor log pembacaan CSV.',
                    'industry_potential' => 'Relevan digunakan oleh penyuluh pertanian, kelompok tani hortikultura, dan lembaga riset konservasi lahan basah.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 7,
                'study_program_id' => 3,
                'study_program_name' => 'Teknik Listrik',
                'title' => 'Panel Lampu Penerangan Dermaga Tenaga Surya Modular',
                'slug' => 'panel-lampu-dermaga-tenaga-surya-modular',
                'inventors' => 'Rizal Effendi, S.T., M.T., Farhan Hakim',
                'category' => 'Energi Terbarukan',
                'ip_type' => 'desain_industri',
                'registration_number' => 'A00202600588',
                'ip_status' => 'diajukan',
                'year' => 2026,
                'summary' => 'Unit lampu penerangan dermaga sungai mandiri berbasis panel surya lipat dengan rumah pelindung tahan lembap dan mudah dipasang.',
                'description' => [
                    'background' => 'Banyak dermaga penyeberangan rakyat di perairan pedalaman belum terjangkau penerangan jalan umum yang memadai saat malam hari.',
                    'advantages' => 'Desain modular memungkinkan perawatan baterai cepat tanpa alat khusus, sensor cahaya otomatis, serta perlindungan cuaca IP65.',
                    'industry_potential' => 'Berpeluang diterapkan pada program infrastruktur desa tepian sungai dan dinas perhubungan daerah.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 8,
                'study_program_id' => 1,
                'study_program_name' => 'Teknik Informatika',
                'title' => 'Aplikasi Arsip Digital Surat & Disposisi Kampus "SiArsip"',
                'slug' => 'aplikasi-arsip-digital-siarsip',
                'inventors' => 'Nadia Putri, S.Kom., M.T., Fajar Kurniawan',
                'category' => 'Perangkat Lunak',
                'ip_type' => 'hak_cipta',
                'registration_number' => 'EC00202389104',
                'ip_status' => 'granted',
                'year' => 2023,
                'summary' => 'Aplikasi manajemen persuratan dan penelusuran arsip elektronik kampus untuk mempercepat alur disposisi dan dokumentasi unit kerja.',
                'description' => [
                    'background' => 'Proses pengelolaan surat menyurat berbasis kertas sering menyulitkan pelacakan riwayat disposisi dan pencarian arsip lintas semester.',
                    'advantages' => 'Pencarian nomor surat instan, riwayat status disposisi transparan, manajemen hak akses berjenjang, dan laporan bulanan otomatis.',
                    'industry_potential' => 'Dapat diadopsi oleh sekolah, perguruan tinggi vokasi, maupun instansi pelayanan publik skala menengah.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 9,
                'study_program_id' => 6,
                'study_program_name' => 'Akuntansi Lembaga Keuangan Syariah',
                'title' => 'Modul & Aplikasi Pembukuan Kas UMKM Syariah "CatatBanua"',
                'slug' => 'aplikasi-pembukuan-kas-umkm-syariah-catatbanua',
                'inventors' => 'Hj. Ratna Dewi, S.E., M.Ak., Intan Permata',
                'category' => 'Fintech & Edukasi',
                'ip_type' => 'hak_cipta',
                'registration_number' => 'EC00202577410',
                'ip_status' => 'terdaftar',
                'year' => 2025,
                'summary' => 'Aplikasi pencatatan arus kas sederhana dan buku panduan literasi keuangan berbasis prinsip syariah untuk pelaku usaha mikro.',
                'description' => [
                    'background' => 'Sebagian besar pelaku usaha mikro belum memisahkan keuangan usaha dan pribadi sehingga menyulitkan pengajuan pembiayaan syariah.',
                    'advantages' => 'Tampilan ringkas ramah pengguna pemula, rekap laba rugi otomatis, serta dukungan pencatatan akad sederhana sesuai standar mikro.',
                    'industry_potential' => 'Ideal digunakan oleh koperasi syariah, inkubator bisnis kampus, dan program pendampingan UMKM pemerintah daerah.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 10,
                'study_program_id' => 5,
                'study_program_name' => 'Teknik Sipil',
                'title' => 'Panel Dinding Ringan Campuran Abu Sekam & Serat Purun',
                'slug' => 'panel-dinding-ringan-abu-sekam-serat-purun',
                'inventors' => 'Agus Setiawan, S.T., M.T., Rini Anggraini',
                'category' => 'Material Ramah Lingkungan',
                'ip_type' => 'paten',
                'registration_number' => 'P00202601105',
                'ip_status' => 'diajukan',
                'year' => 2026,
                'summary' => 'Panel partisi bangunan ringan berpenguat serat tanaman purun dan abu sekam padi dengan daya redam panas optimal.',
                'description' => [
                    'background' => 'Konstruksi di iklim tropis lembap membutuhkan material dinding ringan yang tetap sejuk serta memanfaatkan serat alami lokal.',
                    'advantages' => 'Bobot lebih ringan dibandingkan bata konvensional, membantu insulasi panas ruangan, dan mengurangi ketergantungan pada pasir sungai.',
                    'industry_potential' => 'Berpotensi diadopsi produsen panel pracetak dan proyek bangunan hemat energi di Kalimantan.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 11,
                'study_program_id' => 3,
                'study_program_name' => 'Teknik Listrik',
                'title' => 'Sistem Peringatan Dini Gangguan Panel Distribusi Gedung',
                'slug' => 'sistem-peringatan-dini-panel-distribusi-gedung',
                'inventors' => 'Taufik Hidayat, S.T., M.T., Yoga Pratama',
                'category' => 'Kelistrikan & Keselamatan',
                'ip_type' => 'paten_sederhana',
                'registration_number' => null,
                'ip_status' => 'draft',
                'year' => 2026,
                'summary' => 'Rancangan perangkat sensor suhu terminal dan arus bocor untuk mendeteksi anomali panel listrik gedung sebelum memicu bahaya.',
                'description' => [
                    'background' => 'Gangguan panas berlebih pada sambungan kabel panel distribusi sering tidak terdeteksi hingga terjadi pemadaman atau kerusakan perangkat.',
                    'advantages' => 'Memadukan pemantauan arus tiga fasa dan peringatan visual-digital saat ambang suhu terlampaui.',
                    'industry_potential' => 'Masih dalam penyempurnaan dokumen klaim dan uji ketahanan sebelum diajukan ke DJKI.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'id' => 12,
                'study_program_id' => 4,
                'study_program_name' => 'Teknik Mesin',
                'title' => 'Alat Pengering Kerupuk Ikan Tradisional Model Rak Putar',
                'slug' => 'alat-pengering-kerupuk-ikan-model-rak-putar',
                'inventors' => 'Dedi Kurniawan, S.T., M.T., Bagas Saputra',
                'category' => 'Mesin Tepat Guna',
                'ip_type' => 'paten_sederhana',
                'registration_number' => 'S00202300984',
                'ip_status' => 'ditolak',
                'year' => 2023,
                'summary' => 'Purwarupa pengering kerupuk ikan higienis berpelindung kaca untuk mengurangi ketergantungan pengrajin pada cuaca terik.',
                'description' => [
                    'background' => 'Pengeringan terbuka di tepi jalan berisiko kontaminasi debu dan melambat saat musim hujan panjang.',
                    'advantages' => 'Menggunakan aliran udara panas merata dengan mekanisme rak putar sederhana.',
                    'industry_potential' => 'Dokumentasi disimpan sebagai bahan evaluasi penyempurnaan klaim kebaruan untuk pengajuan ulang di siklus riset mendatang.',
                ],
                'image_path' => null,
                'is_featured' => false,
                'is_published' => true,
            ],
        ];
    }

    public static function innovationStats(): array
    {
        $items = self::innovations();

        return [
            'total' => count($items),
            'diajukan' => count(array_filter($items, fn (array $item) => $item['ip_status'] === 'diajukan')),
            'terdaftar' => count(array_filter($items, fn (array $item) => $item['ip_status'] === 'terdaftar')),
            'granted' => count(array_filter($items, fn (array $item) => $item['ip_status'] === 'granted')),
            'draft' => count(array_filter($items, fn (array $item) => $item['ip_status'] === 'draft')),
            'ditolak' => count(array_filter($items, fn (array $item) => $item['ip_status'] === 'ditolak')),
        ];
    }

    public static function ipStatusOptions(): array
    {
        return [
            'granted' => 'Granted',
            'terdaftar' => 'Terdaftar',
            'diajukan' => 'Diajukan',
            'draft' => 'Draft',
            'ditolak' => 'Ditolak',
        ];
    }

    public static function ipTypeOptions(): array
    {
        return [
            'paten' => 'Paten',
            'paten_sederhana' => 'Paten Sederhana',
            'hak_cipta' => 'Hak Cipta',
            'merek' => 'Merek',
            'desain_industri' => 'Desain Industri',
        ];
    }

    public static function ipStatusMeta(string $status): array
    {
        return match ($status) {
            'granted' => [
                'label' => 'Granted',
                'classes' => 'bg-status-granted-bg text-status-granted-text',
                'dot' => 'bg-status-granted-text',
            ],
            'terdaftar' => [
                'label' => 'Terdaftar',
                'classes' => 'bg-status-terdaftar-bg text-status-terdaftar-text',
                'dot' => 'bg-status-terdaftar-text',
            ],
            'diajukan' => [
                'label' => 'Diajukan',
                'classes' => 'bg-status-diajukan-bg text-status-diajukan-text',
                'dot' => 'bg-status-diajukan-text',
            ],
            'ditolak' => [
                'label' => 'Ditolak',
                'classes' => 'bg-status-ditolak-bg text-status-ditolak-text',
                'dot' => 'bg-status-ditolak-text',
            ],
            default => [
                'label' => 'Draft',
                'classes' => 'bg-status-draft-bg text-status-draft-text',
                'dot' => 'bg-status-draft-text',
            ],
        };
    }

    public static function ipTypeLabel(string $type): string
    {
        return self::ipTypeOptions()[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }

    public static function formatDateIndo(?string $date): string
    {
        if (! $date) {
            return '-';
        }

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $timestamp = strtotime($date);
        if (! $timestamp) {
            return $date;
        }

        $day = (int) date('j', $timestamp);
        $month = $months[(int) date('n', $timestamp)] ?? '';
        $year = date('Y', $timestamp);

        return "{$day} {$month} {$year}";
    }
}
