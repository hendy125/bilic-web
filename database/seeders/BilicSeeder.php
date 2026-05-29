<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BilicSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ───────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@bilic-indonesia.org'],
            [
                'name'      => 'Admin BILiC',
                'email'     => 'admin@bilic-indonesia.org',
                'password'  => Hash::make('bilic@2024'),
                'is_admin'  => true,
            ]
        );

        // ── Programs ────────────────────────────────────────────────────────
        $programs = [
            [
                'slug'        => 'peer-support',
                'icon'        => 'heart-handshake',
                'color'       => '#0d9488',
                'title'       => 'Peer Support',
                'tagline'     => 'Bersama, Kita Lebih Kuat',
                'description' => 'Layanan konseling dan pendampingan berbasis penguatan antar penyandang disabilitas yang bertujuan untuk membantu individu disabilitas mengenali, memahami, dan mengungkapkan kebutuhan, permasalahan, serta potensi diri mereka secara aman dan bermartabat.',
                'benefits'    => ['Meningkatkan kepercayaan diri dan harga diri', 'Memberikan motivasi dan semangat hidup', 'Mengurangi rasa terisolasi dan ketergantungan', 'Menguatkan solidaritas antar penyandang disabilitas', 'Menjadi fondasi awal menuju kemandirian'],
                'order'       => 1,
                'is_active'   => true,
            ],
            [
                'slug'        => 'asisten-kemandirian',
                'icon'        => 'users',
                'color'       => '#d97706',
                'title'       => 'Asisten Kemandirian (AK)',
                'tagline'     => 'Mendampingi, Bukan Menggantikan',
                'description' => 'Layanan pendampingan bagi penyandang disabilitas yang bertujuan mendukung kemandirian dalam menjalani aktivitas sehari-hari, baik di ranah personal, sosial, pendidikan, maupun kegiatan publik. Layanan ini menjunjung tinggi prinsip Independent Living.',
                'benefits'    => ['Pendampingan Penuh Waktu (Full-Time)', 'Pendampingan Paruh Waktu (Part-Time)', 'Pendampingan Kegiatan/Event Tertentu', 'Profiling dan klasifikasi kebutuhan individu', 'Pelatihan relawan & mahasiswa pendamping'],
                'order'       => 2,
                'is_active'   => true,
            ],
            [
                'slug'        => 'advokasi-paralegal',
                'icon'        => 'scale',
                'color'       => '#16a34a',
                'title'       => 'Advokasi & Paralegal',
                'tagline'     => 'Suara untuk Keadilan',
                'description' => 'Layanan strategis BILiC yang bertujuan mendorong penghormatan, pelindungan, dan pemenuhan hak-hak penyandang disabilitas di Indonesia. Berangkat dari perspektif hak asasi manusia dan prinsip independent living.',
                'benefits'    => ['Mendorong pelibatan disabilitas dalam kebijakan publik', 'Mengawal implementasi regulasi disabilitas', 'Edukasi hukum dasar hak penyandang disabilitas', 'Pendampingan proses administrasi dan pelaporan', 'Kampanye publik dan dialog lintas sektor'],
                'order'       => 3,
                'is_active'   => true,
            ],
            [
                'slug'        => 'pemberdayaan-ekonomi',
                'icon'        => 'briefcase',
                'color'       => '#2563eb',
                'title'       => 'Pemberdayaan Ekonomi',
                'tagline'     => 'Berdaya, Berkarya, Berkontribusi',
                'description' => 'Berfokus pada penguatan kemandirian ekonomi penyandang disabilitas sebagai bagian dari proses independent living. Program dirancang berbasis minat, bakat, dan pilihan individu disabilitas, dengan pendekatan inklusif dan adaptif.',
                'benefits'    => ['Pelatihan menjahit dan keterampilan tekstil', 'Seni lukis dan kerajinan tangan', 'Pelatihan pijat terapeutik', 'Pengembangan keterampilan vokasi relevan', 'Ruang belajar dan bertumbuh bersama'],
                'order'       => 4,
                'is_active'   => true,
            ],
            [
                'slug'        => 'informasi-referral',
                'icon'        => 'info',
                'color'       => '#7c3aed',
                'title'       => 'Informasi & Referral',
                'tagline'     => 'Jembatan Menuju Layanan Terbaik',
                'description' => 'Berperan sebagai perantara strategis antara individu penyandang disabilitas dengan sumber daya, layanan, dan jaringan dukungan yang mereka butuhkan. Menyediakan informasi akurat, komprehensif, dan mudah diakses.',
                'benefits'    => ['Informasi hak dan layanan sosial, pendidikan, kesehatan', 'Koneksi ke lembaga pemerintah dan organisasi sipil', 'Akses ke peluang kerja dan pelatihan', 'Jaringan dukungan untuk layanan inklusif', 'Dukungan pengambilan keputusan informatif'],
                'order'       => 5,
                'is_active'   => true,
            ],
        ];

        foreach ($programs as $prog) {
            Program::updateOrCreate(['slug' => $prog['slug']], $prog);
        }

        // ── Activities ───────────────────────────────────────────────────────
        $activities = [
            ['title' => 'Pendirian BILiC & Izin Operasional', 'year' => '2003', 'location' => 'Bandung', 'description' => 'BILiC berdiri pada 23 Agustus 2003 dari keresahan kelompok disabilitas terhadap minimnya aksesibilitas di kota Bandung.'],
            ['title' => 'Pelatihan Sensitivitas Disabilitas', 'year' => '2023', 'location' => 'Pengadilan Negeri Bandung Kelas 1A', 'description' => 'Pelatihan sensitivitas disabilitas di Pengadilan Negeri Bandung Kelas 1A untuk meningkatkan pemahaman aparat hukum.'],
            ['title' => 'Hari Disabilitas Internasional & Pembagian Sembako', 'year' => '2023', 'location' => 'Bandung', 'description' => 'Peringatan Hari Disabilitas Internasional disertai pembagian sembako kepada anggota dan masyarakat penyandang disabilitas.'],
            ['title' => 'MoU Pengadilan Tinggi Jakarta', 'year' => '2023', 'location' => 'Jakarta', 'description' => 'Penandatanganan Perjanjian Kerja Sama (MoU) dengan Pengadilan Tinggi Jakarta pada Desember 2023.'],
            ['title' => 'MoU Pengadilan Negeri Bandung Kelas 1A', 'year' => '2024', 'location' => 'Bandung', 'description' => 'Penandatanganan MoU dengan Pengadilan Negeri Bandung Kelas 1A pada Februari 2024.'],
            ['title' => 'MoU Pengadilan Tinggi Bandung', 'year' => '2024', 'location' => 'Bandung, Jawa Barat', 'description' => 'Penandatanganan MoU dengan Pengadilan Tinggi Bandung (Jawa Barat) pada Maret 2024.'],
            ['title' => 'Audiensi UNPAD & Asesor Fasilitas Inklusif', 'year' => '2024', 'location' => 'Universitas Padjadjaran', 'description' => 'Audiensi dengan akademisi UNPAD untuk pembentukan Unit Layanan Disabilitas dan asesmen fasilitas inklusif di kampus.'],
            ['title' => 'MoU BPPK Ciloto – Kemenkes RI', 'year' => '2024', 'location' => 'Ciloto, Kemenkes RI', 'description' => 'Perjanjian Kerja Sama dengan Balai Besar Pelatihan Kesehatan (BPPK) Ciloto pada 5 Agustus 2024, dilanjutkan pelatihan pelayanan inklusif.'],
            ['title' => 'MoU Universitas UNISBA', 'year' => '2024', 'location' => 'Bandung', 'description' => 'Penandatanganan kerja sama dengan Universitas Islam Bandung (UNISBA) untuk pengembangan inklusivitas kampus.'],
            ['title' => 'MoU Universitas INABA', 'year' => '2024', 'location' => 'Bandung', 'description' => 'Penandatanganan kerja sama dengan Universitas INABA untuk mendukung program disabilitas di lingkungan kampus.'],
            ['title' => 'Project BEDETAIL – Self Help Group 4 Kecamatan', 'year' => '2025', 'location' => '4 Kecamatan Kab. Bandung', 'description' => 'Project BEDETAIL pembentukan Self Help Group di 4 kecamatan Kabupaten Bandung selesai pada Juni 2025.'],
            ['title' => 'UNPAD Charity Day 2025', 'year' => '2025', 'location' => 'Universitas Padjadjaran', 'description' => 'Partisipasi BILiC dalam UNPAD Charity Day 2025 untuk membangun jejaring dan meningkatkan kesadaran publik.'],
            ['title' => 'Wisata Edukasi Religi & Peer Konseling – Masjid Al-Jabbar', 'year' => '2025', 'location' => 'Masjid Al-Jabbar, Bandung', 'description' => 'Kegiatan wisata edukasi religi dan peer konseling group di Masjid Al-Jabbar sebagai program penguatan karakter anggota.'],
        ];

        foreach ($activities as $i => $act) {
            Activity::updateOrCreate(
                ['title' => $act['title']],
                array_merge($act, ['is_active' => true, 'order' => $i])
            );
        }

        // ── Site Settings ────────────────────────────────────────────────────
        $settings = [
            // About
            ['key' => 'about_founded',      'value' => '23 Agustus 2003',                    'group' => 'about',   'type' => 'text',     'label' => 'Tanggal Berdiri'],
            ['key' => 'about_history',      'value' => 'Berawal dari keresahan kelompok disabilitas dan para mahasiswa melihat minimnya aksesibilitas di kota Bandung, perkumpulan BILiC (Bandung Independent Living Center) resmi berdiri pada 23 Agustus 2003. BILiC menganut filosofi Independent Living — sebuah keyakinan bahwa penyandang disabilitas adalah profesional atas kondisinya sendiri.', 'group' => 'about', 'type' => 'textarea', 'label' => 'Sejarah Singkat'],
            ['key' => 'about_vision',       'value' => 'Masyarakat Indonesia yang Inklusif, Sejahtera dalam kesetaraan dan berkeadilan', 'group' => 'about', 'type' => 'textarea', 'label' => 'Visi'],
            ['key' => 'about_goals',        'value' => 'Pada tahun 2030 penyandang disabilitas, keluarga, pemerintah dan masyarakat se-Bandung Raya memahami, mendukung dan mempraktikkan filosofi IL dalam kehidupan sehari-hari.', 'group' => 'about', 'type' => 'textarea', 'label' => 'Tujuan Umum'],
            ['key' => 'about_mission',      'value' => "Menjadikan filosofi Independent Living sebagai dasar penguatan penyandang disabilitas\nMengajak masyarakat luas memahami semua hak penyandang disabilitas\nMembantu pemenuhan kebutuhan sesuai instrumen hukum nasional dan internasional\nMengembangkan model layanan asisten kemandirian", 'group' => 'about', 'type' => 'textarea', 'label' => 'Misi (satu per baris)'],
            ['key' => 'about_legal_name',   'value' => 'Yayasan Muara Hati',                 'group' => 'about',   'type' => 'text',     'label' => 'Nama Yayasan'],
            ['key' => 'about_notaris',      'value' => 'Ir. Sari Wahjuni, M.Sc., M.H., M.Kn.', 'group' => 'about', 'type' => 'text',   'label' => 'Notaris'],
            ['key' => 'about_kemenkumham',  'value' => 'AHU–0004488.AH.01.12 Tahun 2024',   'group' => 'about',   'type' => 'text',     'label' => 'Pengesahan Kemenkumham'],
            ['key' => 'about_npwp',         'value' => '31.821.931.8.424.000',               'group' => 'about',   'type' => 'text',     'label' => 'NPWP'],
            ['key' => 'about_rekening',     'value' => '131-0017-2953-48',                   'group' => 'about',   'type' => 'text',     'label' => 'Nomor Rekening'],
            ['key' => 'about_bank',         'value' => 'Bank Mandiri KCP. Bandung Gatsu 13109', 'group' => 'about', 'type' => 'text',   'label' => 'Bank'],
            ['key' => 'about_pembina',      'value' => "Cucu Saidah|Ketua Pembina\nYudhi Dzulfadli|Anggota Pembina I\nSuryadi|Anggota Pembina II", 'group' => 'about', 'type' => 'textarea', 'label' => 'Daftar Pembina (nama|jabatan per baris)'],
            ['key' => 'about_pengawas',     'value' => "Adu Suryadini|Ketua Pengawas\nFaisal Rusdi|Anggota Pengawas I\nAdi Chandra|Anggota Pengawas II", 'group' => 'about', 'type' => 'textarea', 'label' => 'Daftar Pengawas'],
            ['key' => 'about_pengurus',     'value' => "Zulhamka Julianto Kadir|Direktur BILiC", 'group' => 'about', 'type' => 'textarea', 'label' => 'Pengurus Harian'],
            // Contact
            ['key' => 'contact_phone',      'value' => '+62 811-2111-226',                   'group' => 'contact', 'type' => 'text',     'label' => 'Telepon'],
            ['key' => 'contact_whatsapp',   'value' => '628112111226',                        'group' => 'contact', 'type' => 'text',     'label' => 'Nomor WhatsApp (tanpa +)'],
            ['key' => 'contact_email',      'value' => 'info@bilic-indonesia.org',            'group' => 'contact', 'type' => 'text',     'label' => 'Email Utama'],
            ['key' => 'contact_email2',     'value' => 'bilicopdis@gmail.com',                'group' => 'contact', 'type' => 'text',     'label' => 'Email Alternatif'],
            ['key' => 'contact_website',    'value' => 'www.bilic-indonesia.org',             'group' => 'contact', 'type' => 'text',     'label' => 'Website'],
            ['key' => 'contact_address',    'value' => "Jalan Bumi Asih 2C\nKel. Cipamokolan, Kec. Rancasari\nKota Bandung, Jawa Barat\n(Sebelah kanan Polsek Rancasari)", 'group' => 'contact', 'type' => 'textarea', 'label' => 'Alamat'],
            ['key' => 'contact_maps_url',   'value' => 'https://maps.google.com/?q=Jalan+Bumi+Asih+2C+Cipamokolan+Rancasari+Bandung', 'group' => 'contact', 'type' => 'text', 'label' => 'URL Google Maps'],
            ['key' => 'contact_instagram',  'value' => 'bilic_indonesia',                    'group' => 'contact', 'type' => 'text',     'label' => 'Instagram (tanpa @)'],
            ['key' => 'contact_facebook',   'value' => 'BILiCIndonesia',                     'group' => 'contact', 'type' => 'text',     'label' => 'Facebook'],
            ['key' => 'contact_rekening',   'value' => '131-0017-2953-48',                   'group' => 'contact', 'type' => 'text',     'label' => 'Nomor Rekening Donasi'],
            ['key' => 'contact_bank',       'value' => 'Bank Mandiri KCP. Bandung Gatsu 13109', 'group' => 'contact', 'type' => 'text', 'label' => 'Nama Bank'],
            ['key' => 'contact_atas_nama',  'value' => 'Yayasan Muara Hati',                 'group' => 'contact', 'type' => 'text',     'label' => 'Atas Nama Rekening'],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
