<?php
/**
 * Konfigurasi & Data Portofolio Sistem Informasi
 * Edit file ini untuk memperbarui seluruh konten website dan halaman CV.
 */

return [
    'site' => [
        'title'       => 'Bintang Kusuma Setya Nugraha — Sistem Informasi Portfolio',
        'brand'       => 'BINTANG.IS',
        'tagline'     => 'Information Systems Graduate • UI/UX • Database • Ethical Hacking',
        'lang'        => 'id',
        'year'        => date('Y'),
    ],

    'profile' => [
        'name'         => 'Bintang Kusuma Setya Nugraha',
        'short_name'   => 'Bintang Kusuma',
        'role'         => 'S1 Sistem Informasi — UI/UX, Database & Cybersecurity Enthusiast',
        'headline'     => 'Merancang Sistem Informasi yang Intuitif, Terstruktur, dan Aman.',
        'subheadline'  => 'Lulusan S1 Sistem Informasi Universitas Bung Karno (IPK 3.68/4.00) dengan fokus pada analisis sistem (UML/ERD), perancangan UI/UX, manajemen basis data MySQL, serta pengujian keamanan siber.',
        'email'        => 'bintangkusumasetianugraha@gmail.com',
        'phone'        => '087794274438',
        'whatsapp_url' => 'https://wa.me/6287794274438',
        'location'     => 'Jakarta, Indonesia',
        'availability' => 'Terbuka untuk Peluang Kerja & Kolaborasi Proyek',
        'gpa'          => '3.68 / 4.00',
        'avatar_path'  => 'assets/img/profile.jpg', // Letakkan foto di sini jika ingin mengganti avatar inisial
        'about_paragraphs' => [
            'Saya, Bintang Kusuma Setya Nugraha, lulusan S1 Sistem Informasi dari Universitas Bung Karno dengan IPK 3.68/4.00. Saya memiliki ketertarikan kuat pada bagaimana teknologi informasi, desain antarmuka, dan tata kelola data saling terhubung untuk memecahkan masalah bisnis nyata.',
            'Berbekal pemahaman analisis sistem berbasis pemodelan UML & ERD, perancangan antarmuka aplikasi (UI/UX Design), pengelolaan basis data MySQL melalui phpMyAdmin, hingga praktik pengujian keamanan siber (Ethical Hacking) dengan Kali Linux, saya siap berkontribusi membangun sistem yang andal, efisien, dan aman.'
        ],
        'highlights' => [
            ['label' => 'IPK Kumulatif', 'value' => '3.68 / 4.00', 'note' => 'S1 Sistem Informasi'],
            ['label' => 'Pengalaman Lapangan', 'value' => 'BPS 2025', 'note' => 'Data Entry Survei/Sensus'],
            ['label' => 'Fokus Utama', 'value' => '4 Pilar IS', 'note' => 'Data • UI/UX • DB • Security'],
            ['label' => 'Status', 'value' => 'Available', 'note' => 'Full-time / Project-based'],
        ],
    ],

    'education' => [
        [
            'institution' => 'Universitas Bung Karno',
            'degree'      => 'S1 Sistem Informasi',
            'period'      => '2022 - 2026',
            'gpa'         => '3.68 / 4.00',
            'description' => 'Mempelajari rekayasa kebutuhan sistem informasi, pemodelan proses bisnis & UML, perancangan basis data relasional, manajemen proyek TI, interaksi manusia-komputer (UI/UX), serta keamanan sistem informasi.',
            'coursework'  => [
                'Analisis & Perancangan Sistem (UML)',
                'Sistem Basis Data & SQL',
                'Interaksi Manusia & Komputer (UI/UX)',
                'Keamanan Sistem Informasi',
                'Sistem Informasi Manajemen',
                'Statistika & Pengolahan Data',
            ],
        ],
    ],

    'experience' => [
        [
            'role'        => 'Data Entry',
            'company'     => 'Badan Pusat Statistik (BPS)',
            'period'      => '2025',
            'type'        => 'Pengalaman Kerja',
            'description' => 'Menginput data mentah dari kuesioner fisik (hardcopy) hasil survei dan sensus ke dalam sistem aplikasi database dengan tingkat akurasi, konsistensi, dan ketelitian tinggi.',
            'achievements' => [
                'Melakukan verifikasi dan validasi awal terhadap kelengkapan isian kuesioner fisik sebelum proses input.',
                'Memastikan integritas dan akurasi entri data ke dalam sistem aplikasi database sesuai standar operasional BPS.',
                'Menjaga target volume pemrosesan data harian sambil meminimalkan human error melalui cross-check terstruktur.',
            ],
            'tools' => ['Sistem Aplikasi Database', 'Microsoft Excel', 'Validasi Data'],
        ],
    ],

    'core_competencies' => [
        [
            'id'          => 'analisis-data',
            'category'    => 'data',
            'title'       => 'Analisis Data & Sistem (UML)',
            'subtitle'    => 'Business Process & System Modeling',
            'icon'        => 'diagram',
            'description' => 'Keterampilan mengumpulkan, mengolah, dan memvalidasi data untuk menganalisis serta mendokumentasikan alur kerja sistem melalui pemodelan UML (Use Case, Activity, Sequence) dan ERD agar pengembangan aplikasi berjalan sesuai spesifikasi.',
            'deliverables' => ['Requirement Gathering', 'UML Modeling', 'ERD Design', 'Data Cleaning & Reporting'],
        ],
        [
            'id'          => 'ui-ux',
            'category'    => 'uiux',
            'title'       => 'UI/UX Design',
            'subtitle'    => 'User-Centered Interface & Prototyping',
            'icon'        => 'layers',
            'description' => 'Kemampuan desain visual antarmuka aplikasi, riset pengguna, pembuatan wireframe, prototyping interaktif, penggunaan tools desain, serta pemahaman pemrograman web dasar (HTML, CSS, PHP) untuk menjembatani desain dan implementasi.',
            'deliverables' => ['User Research', 'Wireframing', 'Interactive Prototype', 'HTML/CSS Implementation'],
        ],
        [
            'id'          => 'database',
            'category'    => 'database',
            'title'       => 'Pengelolaan Basis Data',
            'subtitle'    => 'Relational Database & SQL Administration',
            'icon'        => 'database',
            'description' => 'Perancangan struktur tabel ternormalisasi, relasi antar entitas, konfigurasi skema, serta pengoperasian query dan administrasi database MySQL melalui phpMyAdmin untuk mendukung kinerja aplikasi yang cepat dan konsisten.',
            'deliverables' => ['Normalisasi 1NF–3NF', 'MySQL Schema', 'phpMyAdmin Admin', 'Query Optimization'],
        ],
        [
            'id'          => 'ethical-hacking',
            'category'    => 'security',
            'title'       => 'Ethical Hacking & Cyber Security',
            'subtitle'    => 'Vulnerability Assessment & Hardening',
            'icon'        => 'shield',
            'description' => 'Pemahaman dan praktik pengujian keamanan sistem komputer serta jaringan secara etis menggunakan Kali Linux untuk mengidentifikasi celah kerentanan (vulnerability), melakukan audit keamanan, dan merekomendasikan langkah mitigasi.',
            'deliverables' => ['Penetration Testing', 'Security Audit', 'Digital Forensics Dasar', 'Web Hardening'],
        ],
    ],

    'technical_tools' => [
        [
            'name'        => 'phpMyAdmin & MySQL',
            'logo'        => 'phpmyadmin',
            'category'    => 'database',
            'badge'       => 'Database',
            'description' => 'Mengelola, mengonfigurasi, merancang relasi, dan mengoperasikan basis data MySQL melalui antarmuka web maupun query SQL.',
        ],
        [
            'name'        => 'Draw.io (diagrams.net)',
            'logo'        => 'drawio',
            'category'    => 'data',
            'badge'       => 'System Modeling',
            'description' => 'Membuat visualisasi alur kerja sistem (UML), diagram jaringan, flowchart proses bisnis, dan rancangan Entity Relationship Diagram (ERD).',
        ],
        [
            'name'        => 'Microsoft Excel',
            'logo'        => 'excel',
            'category'    => 'data',
            'badge'       => 'Data Analytics',
            'description' => 'Mengolah dataset survei, melakukan analisis statistik deskriptif, pivot & lookup, serta menyusun pelaporan keuangan berbasis formula.',
        ],
        [
            'name'        => 'Kali Linux',
            'logo'        => 'kalilinux',
            'category'    => 'security',
            'badge'       => 'Security OS',
            'description' => 'Lingkungan utama untuk pengujian penetrasi (penetration testing), audit keamanan sistem/jaringan, dan analisis forensik digital.',
        ],
        [
            'name'        => 'Burp Suite',
            'logo'        => 'burpsuite',
            'category'    => 'security',
            'badge'       => 'Web Pentest',
            'description' => 'Mengintersep dan menganalisis lalu lintas HTTP/HTTPS, menguji parameter request, serta mengidentifikasi celah keamanan aplikasi web.',
        ],
        [
            'name'        => 'Nmap',
            'logo'        => 'nmap',
            'category'    => 'security',
            'badge'       => 'Network Scanner',
            'description' => 'Melakukan pemetaan jaringan, deteksi port terbuka, identifikasi layanan & versi sistem, serta audit permukaan serangan jaringan.',
        ],
        [
            'name'        => 'SQLMap',
            'logo'        => 'sqlmap',
            'category'    => 'security',
            'badge'       => 'SQL Audit',
            'description' => 'Menguji potensi celah SQL Injection secara terkontrol pada environment lab untuk memvalidasi keamanan query dan sanitasi input.',
        ],
        [
            'name'        => 'HTML5, CSS3 & PHP',
            'logo'        => 'webdev',
            'category'    => 'uiux',
            'badge'       => 'Web Development',
            'description' => 'Menerjemahkan rancangan wireframe/UI menjadi halaman web dinamis yang responsif, terstruktur, dan aman dari celah input dasar.',
        ],
        [
            'name'        => 'Figma & UI/UX Tools',
            'logo'        => 'figma',
            'category'    => 'uiux',
            'badge'       => 'UI/UX Design',
            'description' => 'Merancang user flow, wireframe low-fidelity hingga high-fidelity prototype dengan fokus pada kemudahan navigasi dan aksesibilitas.',
        ],
    ],

    'projects' => [
        [
            'id'          => 'proj-sensus-qa',
            'category'    => 'data',
            'category_label' => 'Data & Database',
            'title'       => 'Sistem Validasi & Rekapitulasi Entri Data Survei',
            'year'        => '2025',
            'context'     => 'Terinspirasi dari Pengalaman Data Entry BPS',
            'summary'     => 'Rancangan alur kerja validasi kuesioner fisik ke database terstruktur untuk menekan kesalahan input dan mempercepat pelaporan statistik.',
            'problem'     => 'Pengolahan data dari kuesioner hardcopy rentan mengalami duplikasi entri, format tidak seragam, dan kekeliruan nilai numerik saat rekapitulasi.',
            'solution'    => 'Merancang skema database ternormalisasi di phpMyAdmin/MySQL lengkap dengan lookup validasi di Microsoft Excel serta dokumentasi alur verifikasi di Draw.io.',
            'tools'       => ['Microsoft Excel', 'phpMyAdmin', 'MySQL', 'Draw.io'],
            'metrics'     => ['3 Tahap Validasi Input', 'Skema Normalisasi 3NF', 'Template Audit Rumus Excel'],
            'blueprint'   => [
                'type' => 'erd',
                'nodes' => [
                    ['table' => 'responden', 'fields' => ['id_responden (PK)', 'nik_hash', 'wilayah_kode', 'tanggal_survei']],
                    ['table' => 'kuesioner_entri', 'fields' => ['id_entri (PK)', 'id_responden (FK)', 'kode_petugas', 'status_validasi']],
                    ['table' => 'log_audit', 'fields' => ['id_log (PK)', 'id_entri (FK)', 'catatan_koreksi', 'timestamp']],
                ],
            ],
        ],
        [
            'id'          => 'proj-si-akademik-uiux',
            'category'    => 'uiux',
            'category_label' => 'UI/UX & Sistem Informasi',
            'title'       => 'Redesign Antarmuka & Alur UML Portal Sistem Informasi Akademik',
            'year'        => '2025',
            'context'     => 'Studi Kasus S1 Sistem Informasi',
            'summary'     => 'Perancangan ulang UI/UX portal layanan mahasiswa lengkap dengan dokumentasi Use Case, Activity Diagram, dan prototipe responsif HTML/PHP.',
            'problem'     => 'Antarmuka portal lama memiliki navigasi bertingkat yang membingungkan mahasiswa baru saat pengisian KRS dan pengecekan transkrip nilai.',
            'solution'    => 'Melakukan riset alur pengguna, menyederhanakan arsitektur informasi menjadi 3 klik utama, membuat wireframe, serta memodelkan prosesnya menggunakan UML di Draw.io.',
            'tools'       => ['UI/UX Wireframing', 'Draw.io (UML)', 'HTML5 / CSS3', 'PHP'],
            'metrics'     => ['Alur KRS Dipangkas 40%', '4 Diagram UML Lengkap', 'Desain Mobile-First'],
            'blueprint'   => [
                'type' => 'uml',
                'steps' => ['Actor: Mahasiswa Login', 'Validasi Session & Role', 'Pilih Mata Kuliah KRS', 'Cek Bentrok Jadwal Otomatis', 'Simpan & Cetak Bukti KRS'],
            ],
        ],
        [
            'id'          => 'proj-keuangan-umkm',
            'category'    => 'database',
            'category_label' => 'pembuatan dan perancangan web',
            'title'       => 'Sistem Pencatatan Kas & Laporan Keuangan Terintegrasi',
            'year'        => '2024',
            'context'     => 'Proyek Analisis & Basis Data',
            'summary'     => 'Perancangan ERD dan basis data MySQL untuk pencatatan transaksi operasional yang dipadukan dengan dashboard pelaporan otomatis di Microsoft Excel.',
            'problem'     => 'Pencatatan transaksi manual menyulitkan pelacakan arus kas bulanan serta penyusunan laporan laba rugi yang akurat.',
            'solution'    => 'Membangun relasi tabel akun, transaksi masuk/keluar, dan kategori pada phpMyAdmin serta menghubungkan ekspor datanya ke template formula Excel.',
            'tools'       => ['phpMyAdmin', 'MySQL', 'Draw.io (ERD)', 'Microsoft Excel'],
            'metrics'     => ['5 Tabel Relasional', 'Rekap Arus Kas Otomatis', 'Zero Orphan Records'],
            'image'          => 'assets/img/apk1.png',   // atau 'https://situs.com/foto.jpg'
        
           'links'          => [
            ['label' => 'Lihat Dashboard', 'url' => 'https://aplikasi-supply-chain-management-be.vercel.app/login.php'],
            ],
        ],
        [
            'id'          => 'proj-pentest-audit',
            'category'    => 'security',
            'category_label' => 'Ethical Hacking',
            'title'       => 'Audit Kerentanan Aplikasi Web & Simulasi Penetration Testing',
            'year'        => '2025',
            'context'     => 'Lab Keamanan Siber (Kali Linux)',
            'summary'     => 'Pengujian keamanan pada lingkungan lab lokal untuk mengidentifikasi celah OWASP Top 10 (SQL Injection, XSS, Misconfiguration) dan menyusun laporan mitigasi.',
            'problem'     => 'Banyak aplikasi web sederhana mengabaikan sanitasi input, perlindungan CSRF, dan konfigurasi header keamanan sehingga rentan dieksploitasi.',
            'solution'    => 'Melakukan pemindaian dan uji penetrasi terkontrol menggunakan toolkit Kali Linux, lalu menerapkan prepared statements, escaping output, dan security headers.',
            'tools'       => ['Kali Linux', 'Network Audit', 'PHP Security Hardening', 'Draw.io'],
            'metrics'     => ['Checklist OWASP Top 10', 'Mitigasi SQLi & XSS', 'Laporan Audit Terstruktur'],
            'blueprint'   => [
                'type' => 'security',
                'checks' => [
                    ['vector' => 'SQL Injection', 'status' => 'Mitigated', 'fix' => 'Prepared Statements & Input Typing'],
                    ['vector' => 'Cross-Site Scripting (XSS)', 'status' => 'Mitigated', 'fix' => 'htmlspecialchars() Output Escaping'],
                    ['vector' => 'CSRF Form Forgery', 'status' => 'Mitigated', 'fix' => 'Session CSRF Token Verification'],
                ],
            ],
        ],
    ],

    'certificates' => [
        [
            'id'          => 'cert-bps-pkl',
            'category'    => 'Pengalaman Lapangan',
            'title'       => 'Praktik Kerja Lapangan (PKL) — BPS Kota Jakarta Barat',
            'issuer'      => 'Badan Pusat Statistik (BPS) Kota Jakarta Barat',
            'number'      => 'No. B-530/31740/HM.340/2025',
            'date'        => '19 Mei – 11 Juli 2025 (32 Hari Kerja)',
            'issued_at'   => 'Jakarta, 11 Juli 2025',
            'signatory'   => 'Muhammad Noval, SST., M.E. (Kepala BPS Kota Jakarta Barat)',
            'description' => 'Sertifikat penyelesaian Praktik Kerja Lapangan (PKL) sebagai mahasiswa Universitas Bung Karno (NIM: 7201220006) di Kantor BPS Kota Jakarta Barat.',
            'image'       => 'assets/img/cert-bps-pkl.jpg',
        ],
        [
            'id'          => 'cert-cyber-academy',
            'category'    => 'Cybersecurity',
            'title'       => 'Classical Cryptography for Beginner Course',
            'issuer'      => 'Cyber Academy (Cyber Army Indonesia)',
            'number'      => 'Certificate ID: CCFB01108261668',
            'date'        => '17 Agustus 2026',
            'issued_at'   => '17 Agustus 2026',
            'signatory'   => 'Girindro Pringgo Digdo (CEO Cyber Army Indonesia)',
            'description' => 'Certificate of Completion atas penyelesaian modul dan evaluasi kursus dasar kriptografi klasik sebagai fondasi keamanan informasi.',
            'image'       => '',
        ],
        [
            'id'          => 'cert-webinar-eh',
            'category'    => 'Ethical Hacking',
            'title'       => 'Webinar Ethical Hacker: "Learn About Web Exploitation"',
            'issuer'      => 'BEM STMIK Bandung Bali & Linuxhackingid',
            'number'      => '084/SRTFK/BEM-STMIKBB/VI/2024',
            'date'        => '29 Juni 2024',
            'issued_at'   => '29 Juni 2024',
            'signatory'   => 'Ni Nyoman Emang Smrti, S.Kom, M.T & Muhammad Abdul Malik',
            'description' => 'Partisipasi sebagai peserta webinar keamanan siber yang membahas teknik eksploitasi aplikasi web dan pemahaman kerentanan sistem.',
            'image'       => '',
        ],
    ],
];
