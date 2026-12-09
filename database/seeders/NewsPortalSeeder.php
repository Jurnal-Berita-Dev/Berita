<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NewsPortalSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Warta Nusantara',
                'tagline' => 'Portal Berita Daerah Terpercaya, Akurat & Berimbang',
                'contact_email' => 'redaksi@wartanusantara.id',
                'phone' => '(0271) 891-234',
                'address' => 'Jl. Raya Sukowati No. 114, Sragen Tengah, Kabupaten Sragen, Jawa Tengah 57211',
                'social_links' => [
                    'facebook' => 'https://facebook.com',
                    'instagram' => 'https://instagram.com',
                    'youtube' => 'https://youtube.com',
                    'x' => 'https://x.com',
                    'whatsapp' => 'https://wa.me/6281200000000',
                ],
                'default_meta_description' => 'Portal berita siber independen yang menyajikan kabar daerah, pemerintahan, ekonomi UMKM, hukum, dan organisasi pers secara akurat.',
                'footer_about' => 'Warta Nusantara adalah portal berita siber independen yang menyajikan liputan daerah, pemerintahan, ekonomi kerakyatan, serta edukasi publik berpedoman pada UU Pers No. 40 Tahun 1999 dan Kode Etik Jurnalistik.',
            ]
        );

        $pemred = User::query()->updateOrCreate(
            ['email' => 'pemred@wartanusantara.id'],
            [
                'name' => 'Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'bio' => 'Pemimpin Redaksi & Penanggung Jawab liputan kebijakan publik serta penguatan ekosistem media siber daerah.',
                'is_active' => true,
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'redaktur@wartanusantara.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'bio' => 'Redaktur Pelaksana yang mengawal verifikasi naskah daerah, ekonomi UMKM, dan isu sosial kemasyarakatan.',
                'is_active' => true,
            ]
        );

        $reporter = User::query()->updateOrCreate(
            ['email' => 'reporter@wartanusantara.id'],
            [
                'name' => 'Bagas Pratama',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'bio' => 'Jurnalis lapangan liputan pemerintahan, infrastruktur wilayah, dan pelayanan masyarakat.',
                'is_active' => true,
            ]
        );

        $categoriesData = [
            ['name' => 'Daerah', 'slug' => 'daerah', 'color' => '#b91c1c', 'sort_order' => 1, 'description' => 'Kabar terkini peristiwa, infrastruktur, dan dinamika masyarakat di wilayah kabupaten dan Solo Raya.'],
            ['name' => 'Pemerintahan', 'slug' => 'pemerintahan', 'color' => '#1d4ed8', 'sort_order' => 2, 'description' => 'Informasi kebijakan daerah, pelayanan publik, DPRD, dan program pembangunan.'],
            ['name' => 'Hukum & Kriminal', 'slug' => 'hukum-kriminal', 'color' => '#92400e', 'sort_order' => 3, 'description' => 'Berita penegakan hukum, ketertiban umum, dan edukasi kesadaran hukum.'],
            ['name' => 'Ekonomi & UMKM', 'slug' => 'ekonomi-umkm', 'color' => '#047857', 'sort_order' => 4, 'description' => 'Perkembangan sektor usaha kecil menengah, perdagangan, pertanian, dan inovasi ekonomi lokal.'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'color' => '#6d28d9', 'sort_order' => 5, 'description' => 'Liputan sekolah, literasi digital, prestasi pelajar, dan program vokasi.'],
            ['name' => 'Pers & Organisasi', 'slug' => 'pers-organisasi', 'color' => '#0369a1', 'sort_order' => 6, 'description' => 'Agenda konsolidasi media siber, uji kompetensi wartawan, dan rilis resmi organisasi pers.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        $tagNames = [
            'Sragen',
            'Solo Raya',
            'Pelayanan Publik',
            'UMKM',
            'Infrastruktur',
            'Media Siber',
            'Digitalisasi',
            'Pendidikan',
            'Hukum',
            'Pertanian',
        ];

        $tags = [];
        foreach ($tagNames as $tagName) {
            $slug = str($tagName)->slug()->toString();
            $tags[$slug] = Tag::query()->updateOrCreate(['slug' => $slug], ['name' => $tagName]);
        }

        $postsData = [
            [
                'category' => 'daerah',
                'author' => $reporter,
                'editor' => $editor,
                'title' => 'Perbaikan Jalan Penghubung Antarkecamatan Dikebut Jelang Musim Panen Raya',
                'slug' => 'perbaikan-jalan-penghubung-antarkecamatan-dikebut-jelang-musim-panen-raya',
                'excerpt' => 'Dinas Pekerjaan Umum mempercepat pengecoran ruas jalan strategis guna memperlancar distribusi hasil pertanian warga di empat kecamatan.',
                'thumbnail' => 'images/news/headline-daerah.svg',
                'thumbnail_caption' => 'Ilustrasi percepatan pembangunan infrastruktur jalan penghubung sentra pertanian daerah.',
                'is_headline' => true,
                'is_breaking' => true,
                'views_count' => 1840,
                'hours_ago' => 2,
                'tags' => ['sragen', 'infrastruktur', 'pertanian'],
                'paragraphs' => [
                    'SRAGEN — Pemerintah daerah mempercepat pengerjaan peningkatan kualitas jalan penghubung antarkecamatan yang selama ini menjadi jalur utama pengangkutan hasil panen padi dan palawija. Ruas sepanjang 8,4 kilometer tersebut ditargetkan rampung sebelum puncak musim panen bulan depan.',
                    'Kepala Bidang Bina Marga menyampaikan bahwa metode betonisasi bertulang dipilih agar konstruksi lebih tahan terhadap beban angkutan logistik pertanian serta genangan air saat hujan lebat mengguyur kawasan selatan.',
                    'Sejumlah petani menyambut baik percepatan proyek ini. Sebelumnya, kondisi jalan yang bergelombang kerap memperlambat waktu tempuh menuju pasar induk dan meningkatkan ongkos angkut gabah kering panen.',
                    'Selain pengaspalan dan pengecoran badan jalan, petugas juga membersihkan saluran drainase di kanan dan kiri jalan guna mencegah luapan air merusak struktur bahu jalan baru.',
                    'Masyarakat diimbau mematuhi rambu pengalihan arus sementara yang dipasang di beberapa titik persimpangan agar proses pengerjaan berjalan aman dan selesai sesuai jadwal kontrak.',
                ],
            ],
            [
                'category' => 'pers-organisasi',
                'author' => $pemred,
                'editor' => $editor,
                'title' => 'Konsolidasi Pengelola Media Siber Daerah Dorong Verifikasi Perusahaan Pers dan Jurnalisme Berkualitas',
                'slug' => 'konsolidasi-pengelola-media-siber-daerah-dorong-verifikasi-perusahaan-pers',
                'excerpt' => 'Puluhan pimpinan media siber berkumpul membahas tata kelola redaksi profesional, kepatuhan pedoman media siber, serta penguatan literasi informasi publik.',
                'thumbnail' => 'images/news/organisasi.svg',
                'thumbnail_caption' => 'Ilustrasi forum konsolidasi pengelola media siber daerah dalam penguatan standar redaksi.',
                'is_headline' => true,
                'is_breaking' => true,
                'views_count' => 1520,
                'hours_ago' => 5,
                'tags' => ['media-siber', 'solo-raya', 'sragen'],
                'paragraphs' => [
                    'SOLO RAYA — Pengurus dan pengelola perusahaan media siber di tingkat daerah menggelar rapat koordinasi untuk memperkuat standar verifikasi perusahaan pers serta meningkatkan kualitas produk jurnalistik di era serba cepat.',
                    'Dalam forum tersebut, peserta menekankan pentingnya penerapan prinsip cover both sides dan disiplin verifikasi sebelum berita ditayangkan, terutama untuk isu sensitif yang menyangkut kepentingan publik.',
                    'Selain aspek redaksional, pembahasan juga menyoroti kemandirian bisnis media lokal melalui kolaborasi iklan yang transparan serta peningkatan kapasitas wartawan lewat pelatihan rutin.',
                    'Para pimpinan redaksi sepakat menyediakan kanal hak jawab dan koreksi yang mudah diakses pembaca sebagai bentuk tanggung jawab etik sesuai Undang-Undang Nomor 40 Tahun 1999 tentang Pers.',
                ],
            ],
            [
                'category' => 'pemerintahan',
                'author' => $reporter,
                'editor' => $pemred,
                'title' => 'Mal Pelayanan Publik Luncurkan Layanan Perizinan Digital Terpadu Satu Hari Selesai',
                'slug' => 'mal-pelayanan-publik-luncurkan-layanan-perizinan-digital-terpadu-satu-hari-selesai',
                'excerpt' => 'Warga dan pelaku usaha kini dapat mengurus perizinan dasar secara daring maupun tatap muka dengan estimasi waktu layanan maksimal satu hari kerja.',
                'thumbnail' => 'images/news/pemerintahan.svg',
                'thumbnail_caption' => 'Ilustrasi integrasi sistem layanan perizinan digital di Mal Pelayanan Publik.',
                'is_headline' => true,
                'is_breaking' => false,
                'views_count' => 1290,
                'hours_ago' => 8,
                'tags' => ['pelayanan-publik', 'digitalisasi', 'sragen'],
                'paragraphs' => [
                    'SRAGEN — Inovasi birokrasi terus diperkuat melalui peluncuran sistem perizinan digital terpadu di Mal Pelayanan Publik. Layanan ini mengintegrasikan 14 jenis izin dasar mulai dari administrasi kependudukan hingga nomor induk berusaha.',
                    'Dengan pemangkasan alur verifikasi manual, pemohon cukup mengunggah dokumen persyaratan melalui portal resmi atau memindai berkas di anjungan layanan mandiri yang tersedia di lobi utama.',
                    'Petugas loket tetap disiagakan bagi warga lanjut usia maupun pemohon yang membutuhkan pendampingan teknis saat mengisi formulir elektronik.',
                    'Evaluasi kepuasan masyarakat akan dipantau setiap pekan melalui QR Code survei indeks pelayanan guna memastikan tidak ada penumpukan berkas di meja verifikator.',
                ],
            ],
            [
                'category' => 'ekonomi-umkm',
                'author' => $editor,
                'editor' => $pemred,
                'title' => 'Sentra Batik dan Kuliner Lokal Tembus Transaksi Ekspor Mini Lewat Katalog Digital',
                'slug' => 'sentra-batik-dan-kuliner-lokal-tembus-transaksi-ekspor-mini-lewat-katalog-digital',
                'excerpt' => 'Pendampingan foto produk dan pemasaran daring membantu perajin batik tulis dan olahan pangan lokal memperluas pasar hingga luar provinsi.',
                'thumbnail' => 'images/news/ekonomi.svg',
                'thumbnail_caption' => 'Ilustrasi penguatan pemasaran digital bagi pelaku UMKM batik dan kuliner lokal.',
                'is_headline' => true,
                'is_breaking' => true,
                'views_count' => 1410,
                'hours_ago' => 11,
                'tags' => ['umkm', 'digitalisasi', 'solo-raya'],
                'paragraphs' => [
                    'SRAGEN — Sebanyak 45 pelaku UMKM binaan dari sentra batik dan olahan kuliner tradisional berhasil mencatatkan peningkatan pesanan hingga 38 persen selama kuartal ini setelah mengoptimalkan katalog digital.',
                    'Program pendampingan mencakup standardisasi kemasan tahan lama, pembuatan deskripsi produk berbahasa Indonesia dan Inggris, serta pemanfaatan sistem pembayaran nontunai QRIS.',
                    'Beberapa perajin batik motif klasik mengaku pesanan tidak lagi hanya datang dari pembeli lokal, tetapi juga reseller dari Jakarta, Surabaya, hingga mitra pameran di Malaysia.',
                    'Ke depan, koperasi pengelola sentra berencana membangun gudang pengemasan bersama agar ongkos kirim ke luar pulau Jawa menjadi lebih kompetitif.',
                ],
            ],
            [
                'category' => 'hukum-kriminal',
                'author' => $reporter,
                'editor' => $editor,
                'title' => 'Polres Intensifkan Patroli Malam dan Sosialisasi Pencegahan Penipuan Online Bermodus Undangan APK',
                'slug' => 'polres-intensifkan-patroli-malam-dan-sosialisasi-pencegahan-penipuan-online-apk',
                'excerpt' => 'Aparat kepolisian bersama tokoh masyarakat menggencarkan patroli kamtibmas sekaligus edukasi keamanan digital bagi warga desa.',
                'thumbnail' => 'images/news/hukum.svg',
                'thumbnail_caption' => 'Ilustrasi edukasi keamanan siber dan patroli ketertiban wilayah.',
                'is_headline' => false,
                'is_breaking' => true,
                'views_count' => 1675,
                'hours_ago' => 14,
                'tags' => ['hukum', 'digitalisasi', 'sragen'],
                'paragraphs' => [
                    'SRAGEN — Jajaran kepolisian setempat meningkatkan patroli malam di titik-titik rawan sekaligus menyosialisasikan bahaya kejahatan siber bermodus tautan file APK palsu yang dikirim lewat pesan singkat.',
                    'Kasat Reskrim menjelaskan bahwa pelaku kerap menyamar sebagai kurir paket atau panitia acara dengan mengirimkan berkas berekstensi berbahaya untuk mencuri akses perbankan korban.',
                    'Warga diminta tidak sembarangan mengunduh file dari nomor tak dikenal dan segera mengaktifkan verifikasi dua langkah pada aplikasi pesan instan maupun perbankan seluler.',
                    'Jika menemukan indikasi penipuan atau kehilangan saldo secara mencurigakan, masyarakat diimbau segera melapor ke sentra pelayanan kepolisian terdekat serta menghubungi pihak bank untuk pemblokiran rekening.',
                ],
            ],
            [
                'category' => 'pendidikan',
                'author' => $editor,
                'editor' => $pemred,
                'title' => 'SMK Negeri Luncurkan Bengkel Praktik Energi Surya dan Kendaraan Listrik untuk Siswa Vokasi',
                'slug' => 'smk-negeri-luncurkan-bengkel-praktik-energi-surya-dan-kendaraan-listrik',
                'excerpt' => 'Fasilitas laboratorium baru hasil kerja sama industri ini membekali siswa dengan kompetensi teknis perawatan sistem kelistrikan ramah lingkungan.',
                'thumbnail' => 'images/news/pendidikan.svg',
                'thumbnail_caption' => 'Ilustrasi pengembangan bengkel praktik vokasi energi terbarukan di sekolah menengah kejuruan.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 980,
                'hours_ago' => 18,
                'tags' => ['pendidikan', 'digitalisasi', 'solo-raya'],
                'paragraphs' => [
                    'SOLO RAYA — Sebuah SMK negeri meresmikan bengkel praktik teknologi energi surya dan konversi kendaraan listrik sebagai bagian dari penguatan kurikulum merdeka berbasis kebutuhan industri.',
                    'Kepala sekolah menuturkan bahwa fasilitas ini dilengkapi panel surya pelatihan, simulator baterai lithium, serta unit motor listrik rakitan yang dapat dibongkar pasang siswa kelas XI dan XII.',
                    'Mitra industri turut mengirimkan instruktur tamu sebulan sekali untuk melakukan asesmen kompetensi sehingga lulusan siap terserap di sektor manufaktur maupun membuka bengkel mandiri.',
                    'Para siswa juga mulai merancang prototipe lampu penerangan jalan tenaga surya berbiaya hemat untuk diuji coba di lingkungan sekolah.',
                ],
            ],
            [
                'category' => 'daerah',
                'author' => $reporter,
                'editor' => $editor,
                'title' => 'Revitalisasi Pasar Tradisional Mulai Tahap Penataan Lapak dan Pengelolaan Sampah Organik',
                'slug' => 'revitalisasi-pasar-tradisional-mulai-tahap-penataan-lapak-dan-pengelolaan-sampah',
                'excerpt' => 'Pengelola pasar menata ulang zonasi pedagang basah dan kering serta menyediakan unit komposter untuk mengurangi timbulan sampah harian.',
                'thumbnail' => 'images/news/headline-daerah.svg',
                'thumbnail_caption' => 'Ilustrasi penataan kawasan pasar tradisional yang bersih dan tertib.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 845,
                'hours_ago' => 23,
                'tags' => ['sragen', 'pelayanan-publik', 'umkm'],
                'paragraphs' => [
                    'SRAGEN — Tahap lanjutan revitalisasi pasar tradisional difokuskan pada penataan ulang zonasi lapak agar sirkulasi pengunjung lebih nyaman dan tidak terjadi penumpukan di lorong utama.',
                    'Selain memperbaiki atap dan penerangan alami, pengelola pasar menghadirkan mesin pencacah sampah organik hasil sisa sayuran pedagang untuk diolah menjadi pupuk kompos.',
                    'Perwakilan paguyuban pedagang mengapresiasi langkah bertahap tersebut karena tetap menjaga aktivitas jual beli berlangsung normal selama proses penataan.',
                ],
            ],
            [
                'category' => 'ekonomi-umkm',
                'author' => $editor,
                'editor' => $pemred,
                'title' => 'Panen Raya Padi Organik Catat Produktivitas Stabil Berkat Irigasi Pompa Hemat Energi',
                'slug' => 'panen-raya-padi-organik-catat-produktivitas-stabil-berkat-irigasi-pompa',
                'excerpt' => 'Kelompok tani di kawasan utara memanfaatkan pompa tenaga surya untuk menjaga pasokan air sawah saat peralihan musim.',
                'thumbnail' => 'images/news/ekonomi.svg',
                'thumbnail_caption' => 'Ilustrasi produktivitas pertanian organik dengan dukungan irigasi hemat energi.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 760,
                'hours_ago' => 29,
                'tags' => ['pertanian', 'sragen', 'umkm'],
                'paragraphs' => [
                    'SRAGEN — Kelompok tani padi organik di wilayah utara mencatat hasil panen rata-rata 6,8 ton per hektare pada musim tanam kedua tahun ini.',
                    'Keberhasilan tersebut ditopang penggunaan sistem irigasi pompa bertenaga surya yang menekan biaya bahan bakar hingga separuh dibandingkan pompa diesel konvensional.',
                    'Hasil beras organik kemasan lokal kini telah dipasok ke sejumlah jaringan koperasi pegawai serta toko ritel modern di wilayah Solo Raya.',
                ],
            ],
            [
                'category' => 'pemerintahan',
                'author' => $reporter,
                'editor' => $pemred,
                'title' => 'DPRD Gelar Rapat Dengar Pendapat Bahas Prioritas Pengendalian Banjir dan Ruang Terbuka Hijau',
                'slug' => 'dprd-gelar-rapat-dengar-pendapat-bahas-prioritas-pengendalian-banjir-dan-rth',
                'excerpt' => 'Komisi teknis meminta dinas terkait memetakan titik penyempitan sungai dan memperluas taman kota ramah keluarga.',
                'thumbnail' => 'images/news/pemerintahan.svg',
                'thumbnail_caption' => 'Ilustrasi pembahasan kebijakan penataan ruang terbuka hijau dan drainase wilayah.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 690,
                'hours_ago' => 36,
                'tags' => ['infrastruktur', 'pelayanan-publik'],
                'paragraphs' => [
                    'SRAGEN — Komisi pembangunan di DPRD menggelar rapat dengar pendapat bersama dinas teknis guna mengevaluasi kesiapan infrastruktur pengendali banjir menjelang puncak musim hujan.',
                    'Dalam forum itu, anggota dewan menekankan perlunya normalisasi berkala pada saluran sekunder serta penambahan sumur resapan di kawasan padat permukiman.',
                    'Selain drainase, pengadaan ruang terbuka hijau yang dilengkapi jalur pedestrian ramah disabilitas juga masuk dalam daftar rekomendasi program tahun anggaran mendatang.',
                ],
            ],
            [
                'category' => 'hukum-kriminal',
                'author' => $reporter,
                'editor' => $editor,
                'title' => 'Satlantas Terapkan Edukasi Humanis dan Penindakan Pelanggaran Knalpot Brong di Kawasan Sekolah',
                'slug' => 'satlantas-terapkan-edukasi-humanis-dan-penindakan-knalpot-brong-di-sekolah',
                'excerpt' => 'Penertiban dilakukan untuk menjaga kenyamanan lingkungan belajar sekaligus menekan angka kecelakaan lalu lintas usia pelajar.',
                'thumbnail' => 'images/news/hukum.svg',
                'thumbnail_caption' => 'Ilustrasi sosialisasi tertib lalu lintas di lingkungan pelajar.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 915,
                'hours_ago' => 42,
                'tags' => ['hukum', 'pendidikan'],
                'paragraphs' => [
                    'SRAGEN — Satuan Lalu Lintas menggelar sosialisasi keselamatan berkendara di sejumlah sekolah menengah atas bersamaan dengan penertiban kendaraan berknalpot tidak sesuai spesifikasi.',
                    'Petugas mengedepankan pendekatan dialogis kepada pelajar dan orang tua agar memahami risiko keselamatan serta gangguan kebisingan di kawasan pendidikan.',
                    'Kendaraan yang terjaring diwajibkan mengganti komponen standar di tempat sebelum diizinkan kembali beroperasi di jalan raya.',
                ],
            ],
            [
                'category' => 'pendidikan',
                'author' => $editor,
                'editor' => $pemred,
                'title' => 'Perpustakaan Daerah Hadirkan Pojok Literasi Digital dan Kelas Menulis Jurnalistik Pelajar',
                'slug' => 'perpustakaan-daerah-hadirkan-pojok-literasi-digital-dan-kelas-menulis-jurnalistik',
                'excerpt' => 'Pelajar SMP dan SMA diajak belajar memilah informasi hoaks serta menulis liputan kegiatan sekolah secara terstruktur.',
                'thumbnail' => 'images/news/pendidikan.svg',
                'thumbnail_caption' => 'Ilustrasi kelas literasi digital dan pelatihan menulis jurnalistik untuk pelajar.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 620,
                'hours_ago' => 50,
                'tags' => ['pendidikan', 'media-siber', 'digitalisasi'],
                'paragraphs' => [
                    'SRAGEN — Dinas Arsip dan Perpustakaan Daerah membuka program akhir pekan berupa kelas menulis jurnalistik dasar dan literasi media bagi pelajar.',
                    'Kegiatan yang menghadirkan praktisi media lokal ini mengajarkan cara memeriksa sumber informasi, membedakan opini dengan fakta, serta menyusun berita singkat.',
                    'Antusiasme peserta terlihat dari penuhnya kuota 60 kursi pada gelombang pertama pembukaan kelas literasi tersebut.',
                ],
            ],
            [
                'category' => 'pers-organisasi',
                'author' => $pemred,
                'editor' => $editor,
                'title' => 'Sinergi Media Lokal dan Pemerintah Desa Perkuat Transparansi Informasi Publik di Tingkat Tapak',
                'slug' => 'sinergi-media-lokal-dan-pemerintah-desa-perkuat-transparansi-informasi-publik',
                'excerpt' => 'Pelatihan pengelolaan situs desa dan rilis berita terverifikasi mendorong keterbukaan program pembangunan desa.',
                'thumbnail' => 'images/news/organisasi.svg',
                'thumbnail_caption' => 'Ilustrasi kolaborasi media siber dengan pemerintah desa untuk keterbukaan informasi.',
                'is_headline' => false,
                'is_breaking' => false,
                'views_count' => 1105,
                'hours_ago' => 58,
                'tags' => ['media-siber', 'pelayanan-publik', 'sragen'],
                'paragraphs' => [
                    'SRAGEN — Sejumlah wartawan media siber bersama perangkat desa menggelar lokakarya keterbukaan informasi publik guna membantu pemerintah desa menyampaikan capaian program secara akurat.',
                    'Materi mencakup penyusunan siaran pers berbasis data anggaran desa, dokumentasi foto kegiatan yang informatif, serta etika komunikasi publik di media sosial.',
                    'Melalui kolaborasi ini, warga diharapkan lebih mudah memantau pelaksanaan pembangunan desa sekaligus menangkal kabar simpang siur.',
                ],
            ],
        ];

        foreach ($postsData as $item) {
            $post = Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'author_id' => $item['author']->id,
                    'editor_id' => $item['editor']->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => collect($item['paragraphs'])->map(fn (string $p) => "<p>{$p}</p>")->implode("\n"),
                    'thumbnail' => $item['thumbnail'],
                    'thumbnail_caption' => $item['thumbnail_caption'],
                    'status' => Post::STATUS_PUBLISHED,
                    'is_headline' => $item['is_headline'],
                    'is_breaking' => $item['is_breaking'],
                    'views_count' => $item['views_count'],
                    'published_at' => now()->subHours($item['hours_ago']),
                    'meta_title' => $item['title'],
                    'meta_description' => $item['excerpt'],
                ]
            );

            $tagIds = collect($item['tags'])
                ->map(fn (string $slug) => $tags[$slug]->id)
                ->all();
            $post->tags()->sync($tagIds);
        }

        $pagesData = [
            [
                'title' => 'Redaksi',
                'slug' => 'redaksi',
                'show_in_header' => true,
                'show_in_footer' => true,
                'sort_order' => 1,
                'meta_description' => 'Susunan jajaran redaksi dan kontak resmi redaksi portal berita Warta Nusantara.',
                'content' => <<<'HTML'
<h2>Susunan Redaksi Warta Nusantara</h2>
<p><strong>Penanggung Jawab / Pemimpin Redaksi:</strong> Hendra Wijaya</p>
<p><strong>Redaktur Pelaksana:</strong> Siti Rahmawati</p>
<p><strong>Staf Redaksi &amp; Liputan Daerah:</strong> Bagas Pratama, Tim Koresponden Solo Raya</p>
<p><strong>Pengelola Bisnis, Sirkulasi &amp; Iklan:</strong> Bagian Kerjasama Media Warta Nusantara</p>
<h3>Alamat Redaksi</h3>
<p>Jl. Raya Sukowati No. 114, Sragen Tengah, Kabupaten Sragen, Jawa Tengah 57211.<br>Email: redaksi@wartanusantara.id | Telepon: (0271) 891-234</p>
<p><em>Seluruh wartawan kami dibekali kartu pers resmi dan dilarang keras meminta atau menerima imbalan dalam bentuk apa pun yang memengaruhi independensi pemberitaan.</em></p>
HTML,
            ],
            [
                'title' => 'Pedoman Media Siber',
                'slug' => 'pedoman-media-siber',
                'show_in_header' => true,
                'show_in_footer' => true,
                'sort_order' => 2,
                'meta_description' => 'Pedoman pemberitaan media siber mengacu pada ketentuan Dewan Pers dan UU Pers No. 40 Tahun 1999.',
                'content' => <<<'HTML'
<h2>Pedoman Pemberitaan Media Siber</h2>
<p>Kemerdekaan berpendapat, kemerdekaan berekspresi, dan kemerdekaan pers adalah hak asasi manusia yang dilindungi Pancasila, Undang-Undang Dasar 1945, dan Deklarasi Universal Hak Asasi Manusia PBB. Keberadaan media siber di Indonesia juga merupakan bagian dari kemerdekaan berpendapat, kemerdekaan berekspresi, dan kemerdekaan pers.</p>
<h3>1. Ruang Lingkup</h3>
<p>Media Siber adalah segala bentuk media yang menggunakan wahana internet dan melaksanakan kegiatan jurnalistik, serta memenuhi persyaratan Undang-Undang Pers dan Standar Perusahaan Pers yang ditetapkan Dewan Pers.</p>
<h3>2. Verifikasi dan Keberimbangan Berita</h3>
<p>Pada prinsipnya setiap berita harus melalui verifikasi. Berita yang dapat merugikan pihak lain memerlukan verifikasi pada berita yang sama untuk memenuhi prinsip akurasi dan keberimbangan.</p>
<h3>3. Isi Buatan Pengguna (User Generated Content)</h3>
<p>Media Siber wajib mencantumkan syarat dan ketentuan mengenai Isi Buatan Pengguna yang tidak bertentangan dengan Undang-Undang Nomor 40 Tahun 1999 tentang Pers dan Kode Etik Jurnalistik.</p>
<h3>4. Ralat, Koreksi, dan Hak Jawab</h3>
<p>Ralat, koreksi, dan hak jawab mengacu pada Undang-Undang Pers, Kode Etik Jurnalistik, dan Pedoman Hak Jawab yang ditetapkan Dewan Pers. Ralat atau koreksi wajib ditautkan pada berita yang diralat atau dikoreksi dengan mencantumkan waktu pemuatan ralat tersebut.</p>
<h3>5. Pencabutan Berita</h3>
<p>Berita yang sudah dipublikasikan tidak dapat dicabut karena alasan penyensoran dari pihak luar redaksi, kecuali terkait masalah SARA, kesusilaan, masa depan anak, pengalaman traumatik korban, atau berdasarkan pertimbangan khusus lain yang ditetapkan Dewan Pers.</p>
HTML,
            ],
            [
                'title' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'show_in_header' => true,
                'show_in_footer' => true,
                'sort_order' => 3,
                'meta_description' => 'Profil media siber Warta Nusantara sebagai portal berita lokal dan regional yang independen.',
                'content' => <<<'HTML'
<h2>Tentang Warta Nusantara</h2>
<p><strong>Warta Nusantara</strong> hadir sebagai portal berita digital yang berfokus menyajikan informasi aktual seputar dinamika daerah, pemerintahan, hukum, ekonomi kerakyatan, pendidikan, serta aktivitas organisasi pers.</p>
<p>Kami berkomitmen menghadirkan jurnalisme yang mengutamakan akurasi fakta, keberimbangan narasumber, dan bahasa yang jernih agar dapat menjadi rujukan informasi tepercaya bagi masyarakat.</p>
<h3>Visi &amp; Misi</h3>
<ul>
  <li>Menyajikan informasi daerah secara cepat, akurat, dan berimbang sesuai Kode Etik Jurnalistik.</li>
  <li>Mendorong literasi informasi publik dan menangkal penyebaran kabar bohong (hoaks).</li>
  <li>Menjadi mitra strategis pemberitaan pembangunan daerah dan pemberdayaan pelaku UMKM lokal.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Kontak & Pasang Iklan',
                'slug' => 'kontak',
                'show_in_header' => false,
                'show_in_footer' => true,
                'sort_order' => 4,
                'meta_description' => 'Informasi kontak redaksi, pengajuan hak jawab, rilis berita, dan kerjasama pemasangan iklan.',
                'content' => <<<'HTML'
<h2>Hubungi Redaksi &amp; Layanan Iklan</h2>
<p>Kami menerima pengiriman siaran pers, informasi kegiatan masyarakat, permintaan hak jawab/koreksi, serta penawaran kerja sama pemasangan iklan banner maupun advertorial.</p>
<ul>
  <li><strong>Email Redaksi:</strong> redaksi@wartanusantara.id</li>
  <li><strong>Telepon / WhatsApp:</strong> (0271) 891-234</li>
  <li><strong>Alamat Kantor:</strong> Jl. Raya Sukowati No. 114, Sragen Tengah, Kabupaten Sragen, Jawa Tengah 57211</li>
</ul>
<h3>Pilihan Slot Iklan</h3>
<p>Tersedia slot <em>Header Leaderboard</em>, <em>Below Headline</em>, <em>Sidebar Atas &amp; Bawah</em>, serta <em>In-Article Banner</em> dengan penayangan terjadwal.</p>
HTML,
            ],
            [
                'title' => 'Disclaimer',
                'slug' => 'disclaimer',
                'show_in_header' => false,
                'show_in_footer' => true,
                'sort_order' => 5,
                'meta_description' => 'Ketentuan penggunaan dan sanggahan konten portal berita Warta Nusantara.',
                'content' => <<<'HTML'
<h2>Disclaimer</h2>
<p>Seluruh informasi, artikel, foto, dan data yang disajikan di portal berita ini ditujukan untuk kepentingan informasi publik dan jurnalistik. Redaksi berupaya memastikan ketepatan data saat naskah diterbitkan.</p>
<p>Materi kiriman opini atau rilis mitra yang dipublikasikan merupakan tanggung jawab penulis atau pihak pengirim terkait dan tidak selalu mencerminkan pandangan resmi redaksi.</p>
HTML,
            ],
        ];

        foreach ($pagesData as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page + ['is_active' => true]);
        }

        $adsData = [
            [
                'name' => 'Banner Header Utama',
                'position' => Ad::POSITION_HEADER,
                'type' => Ad::TYPE_IMAGE,
                'image_path' => 'images/ads/leaderboard-728x90.svg',
                'target_url' => '/halaman/kontak',
                'alt_text' => 'Pasang Iklan Header 728x90',
                'open_new_tab' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Banner Bawah Headline',
                'position' => Ad::POSITION_BELOW_HEADLINE,
                'type' => Ad::TYPE_IMAGE,
                'image_path' => 'images/ads/banner-wide.svg',
                'target_url' => '/halaman/kontak',
                'alt_text' => 'Slot Banner Bawah Headline 970x120',
                'open_new_tab' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Banner Sidebar Atas',
                'position' => Ad::POSITION_SIDEBAR_TOP,
                'type' => Ad::TYPE_IMAGE,
                'image_path' => 'images/ads/sidebar-300x250.svg',
                'target_url' => '/halaman/kontak',
                'alt_text' => 'Pasang Iklan Sidebar 300x250',
                'open_new_tab' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Banner Tengah Artikel',
                'position' => Ad::POSITION_IN_ARTICLE,
                'type' => Ad::TYPE_IMAGE,
                'image_path' => 'images/ads/in-article-banner.svg',
                'target_url' => '/halaman/kontak',
                'alt_text' => 'Slot Iklan Tengah Artikel',
                'open_new_tab' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($adsData as $ad) {
            Ad::query()->updateOrCreate(
                ['name' => $ad['name'], 'position' => $ad['position']],
                $ad
            );
        }
    }
}
