<?php
require_once __DIR__ . '/includes/helpers.php';
$data = require __DIR__ . '/config/data.php';

$pageTitle = $data['site']['title'];
$activePage = 'home';

$profile = $data['profile'];

// Payload JSON aman untuk Project Blueprint Modal
$clientPayload = [
    'projects' => $data['projects'],
];

require __DIR__ . '/includes/header.php';
?>

<main>
    <!-- HERO SECTION -->
    <section class="hero section">
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="status-pill">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span><?= e($profile['availability']) ?></span>
                </div>

                <h1 class="hero-title">
                    <?= e($profile['name']) ?>
                </h1>
                <p class="hero-role"><?= e($profile['role']) ?></p>
                <p class="hero-lead"><?= e($profile['headline']) ?></p>
                <p class="hero-desc"><?= e($profile['subheadline']) ?></p>

                <div class="hero-cta">
                    <a href="#proyek" class="btn btn-primary">
                        <span>Eksplorasi Proyek</span>
                        <?= icon_svg('arrow-up-right', 'btn-icon') ?>
                    </a>
                    <a href="cv.php" class="btn btn-secondary">
                        <?= icon_svg('printer', 'btn-icon') ?>
                        <span>Lihat &amp; Cetak CV</span>
                    </a>
                    <a href="#kontak" class="btn btn-ghost">Hubungi Saya</a>
                </div>

                <div class="quick-contacts">
                    <a href="mailto:<?= e($profile['email']) ?>" class="contact-chip">
                        <?= icon_svg('mail', 'chip-icon') ?>
                        <span><?= e($profile['email']) ?></span>
                    </a>
                    <a href="<?= e($profile['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer" class="contact-chip">
                        <?= icon_svg('phone', 'chip-icon') ?>
                        <span><?= e($profile['phone']) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- TENTANG, PENDIDIKAN & PENGALAMAN -->
    <section id="tentang" class="section section-alt">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Tentang Saya, Pendidikan &amp; Pengalaman</h2>
                <p class="section-subtitle">Fondasi akademik Sistem Informasi yang dipadukan dengan pengalaman pengolahan data lapangan berakurasi tinggi.</p>
            </div>

            <div class="about-layout">
                <article class="card about-card">
                    <h3 class="card-heading">Ringkasan Profil</h3>
                    <?php foreach ($profile['about_paragraphs'] as $paragraph): ?>
                        <p class="body-text"><?= e($paragraph) ?></p>
                    <?php endforeach; ?>

                    <div class="pillars-summary">
                        <div class="pillar-item">
                            <strong>Presisi Data</strong>
                            <span>Terbiasa memvalidasi data mentah survei/sensus agar konsisten masuk ke sistem database.</span>
                        </div>
                        <div class="pillar-item">
                            <strong>Berpikir Terstruktur</strong>
                            <span>Mendokumentasikan kebutuhan sistem menggunakan UML &amp; ERD sebelum tahap pengembangan.</span>
                        </div>
                        <div class="pillar-item">
                            <strong>Sadar Keamanan</strong>
                            <span>Memahami pola serangan umum &amp; sanitasi sistem melalui praktik Ethical Hacking.</span>
                        </div>
                    </div>
                </article>

                <div class="timeline-stack">
                    <!-- Pendidikan -->
                    <?php foreach ($data['education'] as $edu): ?>
                        <article class="card timeline-card">
                            <div class="timeline-header">
                                <div class="timeline-icon"><?= icon_svg('graduation') ?></div>
                                <div>
                                    <span class="badge badge-accent">Pendidikan • <?= e($edu['period']) ?></span>
                                    <h3 class="timeline-title"><?= e($edu['institution']) ?></h3>
                                    <p class="timeline-sub"><?= e($edu['degree']) ?> — <strong>IPK: <?= e($edu['gpa']) ?></strong></p>
                                </div>
                            </div>
                            <p class="body-text"><?= e($edu['description']) ?></p>
                            <div class="tag-list">
                                <?php foreach ($edu['coursework'] as $course): ?>
                                    <span class="tag"><?= e($course) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <!-- Pengalaman Kerja -->
                    <?php foreach ($data['experience'] as $exp): ?>
                        <article class="card timeline-card">
                            <div class="timeline-header">
                                <div class="timeline-icon"><?= icon_svg('briefcase') ?></div>
                                <div>
                                    <span class="badge badge-emerald"><?= e($exp['type']) ?> • <?= e($exp['period']) ?></span>
                                    <h3 class="timeline-title"><?= e($exp['role']) ?></h3>
                                    <p class="timeline-sub"><?= e($exp['company']) ?></p>
                                </div>
                            </div>
                            <p class="body-text"><?= e($exp['description']) ?></p>
                            <ul class="check-list">
                                <?php foreach ($exp['achievements'] as $ach): ?>
                                    <li><?= icon_svg('check', 'list-icon') ?> <span><?= e($ach) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="tag-list">
                                <?php foreach ($exp['tools'] as $tool): ?>
                                    <span class="tag"><?= e($tool) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- KEAHLIAN INTI & KEAHLIAN TEKNIS -->
    <section id="keahlian" class="section">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Keahlian Inti &amp; Perangkat Teknis</h2>
               
            </div>

            

            <!-- Core Competencies -->
            <div class="competency-grid" id="competencyGrid">
                <?php foreach ($data['core_competencies'] as $skill): ?>
                    <article class="card competency-card" data-category="<?= e($skill['category']) ?>">
                        <div class="comp-top">
                            <div class="comp-icon"><?= icon_svg($skill['icon']) ?></div>
                        </div>
                        <h3 class="comp-title"><?= e($skill['title']) ?></h3>
                        <p class="comp-sub"><?= e($skill['subtitle']) ?></p>
                        <p class="body-text"><?= e($skill['description']) ?></p>
                        <div class="tag-list">
                            <?php foreach ($skill['deliverables'] as $deliv): ?>
                                <span class="tag"><?= e($deliv) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Technical Tools -->
            <h3 class="subsection-title">Keahlian Teknis &amp; Tools Operasional</h3>
            <div class="tools-grid" id="toolsGrid">
                <?php foreach ($data['technical_tools'] as $tool): ?>
                    <article class="card tool-card" data-category="<?= e($tool['category']) ?>">
                        <div class="tool-head">
                            <div class="tool-logo-box" aria-hidden="true">
                                <?= tool_logo_svg($tool['logo'] ?? '') ?>
                            </div>
                            <div class="tool-meta">
                                <span class="badge"><?= e($tool['badge']) ?></span>
                                <h4 class="tool-name"><?= e($tool['name']) ?></h4>
                            </div>
                        </div>
                        <p class="tool-desc"><?= e($tool['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
/* ============================================================
   PROYEK - tempel seluruh blok ini di index.php
   ============================================================ */

// --- Helper (dilewati otomatis kalau sudah ada, aman dipakai bersama blok sertifikat) ---
if (!function_exists('e')) {
    function e($v) {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('safe_url')) {
    // Hanya izinkan http/https atau path lokal. javascript:, data:, dll ditolak.
    function safe_url($url) {
        $url = trim((string)$url);
        if ($url === '' || strpos($url, '//') === 0) return null;
        if (preg_match('#^https?://#i', $url)) {
            return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
        }
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) return null;
        return $url;
    }
}

// --- Data proyek ---
// Isi di bawah hanya CONTOH. Ganti dengan proyek, foto, dan link asli Anda.
// Kalau $data['projects'] sudah Anda definisikan di tempat lain, hapus bagian ini.
$data['projects'] = [
    [
        'id'             => 'Aplikasi supply chain management',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2025',
        'title'          => 'Aplikasi Supply Chain Management Berbasis Web pada PT.Bromelia indah',

        'summary'        => 'Merancang dan mengembangkan aplikasi web untuk mendigitalisasi alur rantai pasok di PT Bromelia Indah, mulai dari pengelolaan data supplier, barang masuk dan keluar, hingga pemantauan stok secara real-time. Sistem ini mengintegrasikan metode Reorder Point (ROP) dan Safety Stock (SS)',
        
        'tools'          => ['draw.io', 'UML', 'Excel', 'html','css','php','mysql'],
        'image'          => 'assets/img/apk1.png',   // atau 'https://situs.com/foto.jpg'
        
        'links'          => [
            ['label' => 'Lihat Dashboard', 'url' => 'https://aplikasi-supply-chain-management-be.vercel.app/login.php'],
            
        ],
       
    ],
    [
        'id'             => 'Aplikasi Pembayaran ',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2025',
        'title'          => 'Aplikasi Pembayaran Digital (Nodejs,Supabase)',
        
        'summary'        => 'Mengembangkan aplikasi transaksi keuangan digital menggunakan Node.js sebagai backend dan Supabase sebagai database PostgreSQL serta layanan autentikasi. Sistem ini menangani proses transaksi pembayaran',
        
        'tools'          => ['Nodejs','Supabase', 'draw.io', 'UML'],
        'image'          => 'assets/img/apk2.png',
        'image_alt'      => 'Use case diagram sistem perpustakaan',
        'links'          => [['label' => 'Lihat Dashboard', 'url' => 'http://localhost:5173/login']],
        
    ],
    [
        'id'             => 'Aplikasi Pengaduan Masyarakat',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2024',
        'title'          => 'Aplikasi Pengaduan Masyarakat',
        
        'summary'        => 'Merancang dan mengembangkan platform layanan publik digital untuk memfasilitasi masyarakat dalam menyampaikan laporan, keluhan, dan aspirasi secara online. Dilengkapi dengan fitur pelacakan status laporan secara real-time',
        
        'tools'          => ['MySQL','html','css','php', 'laravel', 'ERD'],
        'image'          => 'assets/img/apk3.png',
        'image_alt'      => 'ERD database penjualan toko',
        'links'          => [['label' => 'Lihat Dashboard', 'url' => 'http://localhost/pengaduan-masyarakat/']],
        
    ],
    [
        'id'             => 'Lab Ethical Hacking Aplikasi SCM (Supply Chain Management) ',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2025',
        'title'          => 'Lab Ethical Hacking Aplikasi SCM (Supply Chain Management) ',
        
        'summary'        => ' ',
        
        'tools'          => ['sqlmap','brup suit', 'Nmap', 'Metasploit Framework'],
        'image'          => 'assets/img/lap1.png',
        'image_alt'      => '',
        'links'          => [['label' => 'Lihat Dashboard', 'url' => 'http://localhost/lap_fulan23/public/login.php']],
        
    ],
   [
        'id'             => 'Lab Ethical Hacking Aplikasi SIMRS (Sistem Informasi Manajemen Rumah Sakit) ',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2025',
        'title'          => 'Lab Ethical Hacking Aplikasi SIMRS (Sistem Informasi Manajemen Rumah Sakit)',
        
        'summary'        => '',
        
        'tools'          => ['sqlmap','brup suit', 'Nmap', 'Metasploit Framework','ExploitDB'],
        'image'          => 'assets/img/lap2.png',
        'image_alt'      => '',
        'links'          => [['label' => 'Lihat Dashboard', 'url' => 'http://localhost/LAP_Fulan/index.php']],
        
    ],
     [
        'id'             => 'Lab Ethical Hacking ',
        'category'       => 'Aplikasi',
        'category_label' => 'Aplikasi',
        'year'           => '2025',
        'title'          => 'Lab Ethical Hacking ',
        
        'summary'        => 'Lab Ethical Hacking Berisi tools (penetration tester) lab hanya bisa dijalankan di kali linux',
        
        'tools'          => ['sqlmap','brup suit', 'Nmap', 'Metasploit Framework','ExploitDB'],
        'image'          => 'assets/img/lap3.png',
        'image_alt'      => '',
        'links'          => [['label' => 'Lihat Dashboard', 'url' => '']],
        
    ],
   
];

$projects = $data['projects'] ?? [];
?>

<style>
/* ---------- Proyek ---------- */
.prj-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.prj-card { display: flex; flex-direction: column; overflow: hidden; padding: 0; }
.prj-body { display: flex; flex-direction: column; gap: 10px; padding: 18px; flex: 1; }

.prj-thumb { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: cover; }
.prj-thumb.placeholder {
    display: grid; place-items: center; color: #fff; font-size: 2.4rem; font-weight: 800;
    letter-spacing: .04em; background: linear-gradient(135deg, #4f46e5, #7c3aed);
}

.prj-meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.prj-cat {
    display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: .75rem;
    font-weight: 600; background: #eef2ff; color: #4f46e5;
}
.prj-year { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: .78rem; color: #64748b; }
.prj-title { font-size: 1.1rem; line-height: 1.3; margin: 0; }
.prj-context { font-size: .82rem; color: #64748b; margin: 0; }
.prj-text { font-size: .92rem; margin: 0; }

.prj-metrics { display: flex; flex-wrap: wrap; gap: 6px; }
.prj-pill {
    background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;
    border-radius: 999px; padding: 3px 10px; font-size: .78rem; font-weight: 600;
}

.prj-footer { margin-top: auto; display: flex; flex-direction: column; gap: 12px; padding-top: 6px; }
.prj-tags { display: flex; flex-wrap: wrap; gap: 6px; }
.prj-tag {
    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;
    padding: 2px 8px; font-size: .75rem; color: #64748b;
}
.prj-links { display: flex; flex-wrap: wrap; gap: 12px; font-size: .88rem; }
.prj-links a { font-weight: 600; }
.prj-footer .btn { align-self: flex-start; }

/* Jendela detail */
.prj-modal-overlay {
    position: fixed; inset: 0; z-index: 50; padding: 16px; display: grid;
    place-items: center; background: rgba(15, 23, 42, .55);
}
.prj-modal-overlay[hidden] { display: none; }
.prj-modal {
    position: relative; width: 100%; max-width: 640px; max-height: 90vh; overflow-y: auto;
    background: #fff; border-radius: 18px; box-shadow: 0 20px 60px rgba(15, 23, 42, .3);
}
.prj-modal-close {
    position: absolute; top: 12px; right: 12px; z-index: 1; width: 34px; height: 34px;
    border: 0; border-radius: 50%; background: rgba(255, 255, 255, .92); cursor: pointer;
}
.prj-modal-body { display: flex; flex-direction: column; gap: 12px; padding: 22px; }
.prj-modal-body h2 { font-size: 1.3rem; margin: 0; }
.prj-modal-body h4 {
    margin: 4px 0 0; font-size: .75rem; text-transform: uppercase;
    letter-spacing: .06em; color: #64748b;
}
.prj-steps { margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 6px; font-size: .92rem; }
</style>

<!-- PROYEK & STUDI KASUS -->
<section id="proyek" class="section section-alt">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Proyek Sistem Informasi</h2>
            
        </div>

       

        <div class="prj-grid" id="projectsGrid">
            <?php foreach ($projects as $project):
                $img   = safe_url($project['image'] ?? '');
                $title = (string)($project['title'] ?? '');
                $links = [];
                foreach (($project['links'] ?? []) as $l) {
                    $href = safe_url($l['url'] ?? '');
                    if ($href) $links[] = ['label' => $l['label'] ?? 'Buka', 'href' => $href];
                }
                $alt = ($project['image_alt'] ?? '') !== '' ? $project['image_alt'] : $title;
                $initials = function_exists('mb_substr') ? mb_substr($title, 0, 2) : substr($title, 0, 2);
            ?>
                <article class="card prj-card" data-category="<?= e($project['category'] ?? '') ?>">

                    <?php if ($img): ?>
                        <img class="prj-thumb" src="<?= e($img) ?>" alt="<?= e($alt) ?>"
                             loading="lazy" onerror="this.style.display='none'">
                    <?php else: ?>
                        <div class="prj-thumb placeholder" aria-hidden="true"><?= e(strtoupper($initials)) ?></div>
                    <?php endif; ?>

                    <div class="prj-body">
                        <div class="prj-meta">
                            <span class="prj-cat"><?= e($project['category_label'] ?? '') ?></span>
                            <span class="prj-year"><?= e($project['year'] ?? '') ?></span>
                        </div>

                        <h3 class="prj-title"><?= e($title) ?></h3>
                        <p class="prj-context"><?= e($project['context'] ?? '') ?></p>
                        <p class="prj-text"><?= e($project['summary'] ?? '') ?></p>

                        <?php if (!empty($project['metrics'])): ?>
                            <div class="prj-metrics">
                                <?php foreach ($project['metrics'] as $metric): ?>
                                    <span class="prj-pill"><?= e($metric) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="prj-footer">
                            <?php if (!empty($project['tools'])): ?>
                                <div class="prj-tags">
                                    <?php foreach ($project['tools'] as $t): ?>
                                        <span class="prj-tag"><?= e($t) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($links): ?>
                                <div class="prj-links">
                                    <?php foreach ($links as $l): ?>
                                        <a href="<?= e($l['href']) ?>" target="_blank" rel="noopener noreferrer"><?= e($l['label']) ?> ↗</a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <button type="button" class="btn btn-sm btn-primary open-project-btn"
                                    data-project-id="<?= e($project['id'] ?? '') ?>">
                                Blueprint &amp; Detail
                            </button>
                        </div>
                    </div>

                    <!-- Isi jendela detail (tidak tampil, dipakai oleh JavaScript) -->
                    <template class="prj-detail">
                        <?php if ($img): ?>
                            <img class="prj-thumb" src="<?= e($img) ?>" alt="<?= e($alt) ?>">
                        <?php endif; ?>
                        <div class="prj-modal-body">
                            <div class="prj-meta">
                                <span class="prj-cat"><?= e($project['category_label'] ?? '') ?></span>
                                <span class="prj-year"><?= e($project['year'] ?? '') ?></span>
                            </div>
                            <div>
                                <h2><?= e($title) ?></h2>
                                <p class="prj-context"><?= e($project['context'] ?? '') ?></p>
                            </div>

                            <p class="prj-text"><?= e($project['summary'] ?? '') ?></p>
                            <?php foreach (($project['detail'] ?? []) as $p): ?>
                                <p class="prj-text"><?= e($p) ?></p>
                            <?php endforeach; ?>

                            <?php if (!empty($project['blueprint'])): ?>
                                <h4>Blueprint</h4>
                                <ol class="prj-steps">
                                    <?php foreach ($project['blueprint'] as $step): ?>
                                        <li><?= e($step) ?></li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>

                            <?php if (!empty($project['metrics'])): ?>
                                <h4>Hasil</h4>
                                <div class="prj-metrics">
                                    <?php foreach ($project['metrics'] as $metric): ?>
                                        <span class="prj-pill"><?= e($metric) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($project['tools'])): ?>
                                <h4>Teknologi</h4>
                                <div class="prj-tags">
                                    <?php foreach ($project['tools'] as $t): ?>
                                        <span class="prj-tag"><?= e($t) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($links): ?>
                                <h4>Tautan</h4>
                                <div class="prj-links">
                                    <?php foreach ($links as $l): ?>
                                        <a href="<?= e($l['href']) ?>" target="_blank" rel="noopener noreferrer"><?= e($l['label']) ?> ↗</a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </template>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (!$projects): ?>
            <p>Belum ada proyek.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Jendela detail proyek -->
<div class="prj-modal-overlay" id="projectModal" hidden>
    <div class="prj-modal" role="dialog" aria-modal="true">
        <button type="button" class="prj-modal-close" id="projectModalClose" aria-label="Tutup">✕</button>
        <div id="projectModalContent"></div>
    </div>
</div>

<script>
(function () {
    // Filter kategori proyek
    var buttons = document.querySelectorAll('[data-project-filter]');
    var cards = document.querySelectorAll('#projectsGrid .prj-card');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var f = btn.dataset.projectFilter;
            buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
            cards.forEach(function (c) {
                c.style.display = (f === 'all' || c.dataset.category === f) ? '' : 'none';
            });
        });
    });

    // Jendela detail
    var modal = document.getElementById('projectModal');
    var content = document.getElementById('projectModalContent');

    function closeModal() {
        modal.hidden = true;
        content.innerHTML = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.open-project-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tpl = btn.closest('.prj-card').querySelector('template.prj-detail');
            content.innerHTML = '';
            content.appendChild(tpl.content.cloneNode(true));
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
        });
    });

    document.getElementById('projectModalClose').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
})();
</script>
    <?php
/* ============================================================
   SERTIFIKAT - tempel seluruh blok ini di index.php
   ============================================================ */

// --- Helper (dilewati otomatis kalau sudah ada di file Anda) ---
if (!function_exists('e')) {
    function e($v) {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('safe_url')) {
    // Hanya izinkan http/https atau path lokal. javascript:, data:, dll ditolak.
    function safe_url($url) {
        $url = trim((string)$url);
        if ($url === '' || strpos($url, '//') === 0) return null;
        if (preg_match('#^https?://#i', $url)) {
            return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
        }
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) return null;
        return $url;
    }
}

// --- Data sertifikat ---
// Kalau $data['certificates'] sudah Anda definisikan di tempat lain, hapus bagian ini.
$data['certificates'] = [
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
        'image'       => 'assets/img/ser2.png',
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
        'image'       => 'assets/img/ser3.png',
    ],
];

$certs = $data['certificates'] ?? [];
$certCategories = array_values(array_unique(array_column($certs, 'category')));
?>

<style>
/* ---------- Sertifikat ---------- */
.certs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.cert-card { display: flex; flex-direction: column; overflow: hidden; padding: 0; }
.cert-body { display: flex; flex-direction: column; gap: 10px; padding: 18px; flex: 1; }
.cert-body .btn { margin-top: auto; align-self: flex-start; }

.cert-thumb-btn { display: block; width: 100%; padding: 0; border: 0; background: none; cursor: zoom-in; }
.cert-thumb { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
.cert-thumb.placeholder {
    display: grid; place-items: center; font-size: 3rem; color: #fff;
    background: linear-gradient(135deg, #0891b2, #2563eb);
}

.cert-meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
.cert-cat {
    display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: .75rem;
    font-weight: 600; background: #eef2ff; color: #4f46e5;
}
.cert-date { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: .75rem; color: #64748b; }
.cert-title { font-size: 1.05rem; line-height: 1.3; margin: 0; }
.cert-issuer { font-size: .85rem; color: #64748b; margin: 0; }
.cert-desc { font-size: .92rem; margin: 0; }

.cert-info { display: flex; flex-direction: column; gap: 6px; margin: 4px 0; font-size: .85rem; }
.cert-info dt { font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
.cert-info dd { margin: 0; word-break: break-word; }

.cert-lightbox {
    position: fixed; inset: 0; z-index: 60; padding: 20px; display: grid;
    place-items: center; background: rgba(15, 23, 42, .85);
}
.cert-lightbox[hidden] { display: none; }
.cert-lightbox img { max-width: 100%; max-height: 90vh; border-radius: 8px; background: #fff; }
.cert-lightbox-close {
    position: absolute; top: 16px; right: 16px; width: 38px; height: 38px;
    border: 0; border-radius: 50%; background: #fff; cursor: pointer; font-size: 1rem;
}
</style>

<!-- SERTIFIKAT -->
<section id="sertifikat" class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Sertifikat &amp; Pengalaman</h2>
            
        </div>

       

        <div class="certs-grid" id="certsGrid">
            <?php foreach ($certs as $cert):
                $img = safe_url($cert['image'] ?? '');
            ?>
                <article class="card cert-card" data-category="<?= e($cert['category']) ?>">

                    <?php if ($img): ?>
                        <button type="button" class="cert-thumb-btn open-cert-btn"
                                data-cert-src="<?= e($img) ?>"
                                data-cert-title="<?= e($cert['title']) ?>"
                                aria-label="Lihat sertifikat: <?= e($cert['title']) ?>">
                            <img class="cert-thumb" src="<?= e($img) ?>"
                                 alt="Sertifikat <?= e($cert['title']) ?>" loading="lazy"
                                 onerror="this.closest('.cert-thumb-btn').style.display='none'">
                        </button>
                    <?php else: ?>
                        <div class="cert-thumb placeholder" aria-hidden="true">🎓</div>
                    <?php endif; ?>

                    <div class="cert-body">
                        <div class="cert-meta">
                            <span class="cert-cat"><?= e($cert['category']) ?></span>
                            <span class="cert-date"><?= e($cert['date']) ?></span>
                        </div>

                        <h3 class="cert-title"><?= e($cert['title']) ?></h3>
                        <p class="cert-issuer"><?= e($cert['issuer']) ?></p>
                        <p class="cert-desc"><?= e($cert['description']) ?></p>

                        <dl class="cert-info">
                            <div><dt>Nomor</dt><dd><?= e($cert['number']) ?></dd></div>
                            <div><dt>Diterbitkan</dt><dd><?= e($cert['issued_at']) ?></dd></div>
                            <div><dt>Penandatangan</dt><dd><?= e($cert['signatory']) ?></dd></div>
                        </dl>

                        <?php if ($img): ?>
                            <button type="button" class="btn btn-sm btn-primary open-cert-btn"
                                    data-cert-src="<?= e($img) ?>"
                                    data-cert-title="<?= e($cert['title']) ?>">
                                Lihat Sertifikat
                            </button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (!$certs): ?>
            <p>Belum ada sertifikat.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Pembesar gambar sertifikat -->
<div class="cert-lightbox" id="certLightbox" hidden>
    <button type="button" class="cert-lightbox-close" id="certLightboxClose" aria-label="Tutup">✕</button>
    <img id="certLightboxImg" src="" alt="">
</div>

<script>
(function () {
    // Filter kategori sertifikat
    var buttons = document.querySelectorAll('[data-cert-filter]');
    var cards = document.querySelectorAll('#certsGrid .cert-card');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var f = btn.dataset.certFilter;
            buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
            cards.forEach(function (c) {
                c.style.display = (f === 'all' || c.dataset.category === f) ? '' : 'none';
            });
        });
    });

    // Pembesar gambar
    var box = document.getElementById('certLightbox');
    var img = document.getElementById('certLightboxImg');

    function closeBox() {
        box.hidden = true;
        img.src = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.open-cert-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            img.src = btn.dataset.certSrc;
            img.alt = 'Sertifikat ' + btn.dataset.certTitle;
            box.hidden = false;
            document.body.style.overflow = 'hidden';
        });
    });

    document.getElementById('certLightboxClose').addEventListener('click', closeBox);
    box.addEventListener('click', function (e) { if (e.target === box) closeBox(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeBox(); });
})();
</script>

    

    <!-- KONTAK -->
    <section id="kontak" class="section">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">Hubungi Saya</h2>
                <p class="section-subtitle">Terbuka untuk posisi Junior System Analyst, UI/UX Designer, Database Administrator, Data Analyst, maupun IT/Cybersecurity Support.</p>
            </div>

            <div class="contact-grid">
                <div class="card contact-info-card">
                    <h3>Informasi Kontak Langsung</h3>
                    <p class="body-text">Jangan ragu menghubungi saya secara langsung melalui email atau telepon/WhatsApp berikut.</p>

                    <div class="contact-list">
                        <div class="contact-row">
                            <div class="contact-icon"><?= icon_svg('mail') ?></div>
                            <div class="contact-detail">
                                <span class="contact-label">Email</span>
                                <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
                            </div>
                            <button type="button" class="btn btn-sm btn-ghost copy-btn" data-copy="<?= e($profile['email']) ?>">Salin</button>
                        </div>

                        <div class="contact-row">
                            <div class="contact-icon"><?= icon_svg('phone') ?></div>
                            <div class="contact-detail">
                                <span class="contact-label">Telepon / WhatsApp</span>
                                <a href="<?= e($profile['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($profile['phone']) ?></a>
                            </div>
                            <button type="button" class="btn btn-sm btn-ghost copy-btn" data-copy="<?= e($profile['phone']) ?>">Salin</button>
                        </div>
                    </div>

                    <div class="cv-callout">
                        <div>
                            <strong>Butuh salinan CV formal?</strong>
                            <p>Buka halaman khusus format cetak A4 atau simpan sebagai PDF.</p>
                        </div>
                        <a href="cv.php" class="btn btn-secondary btn-sm">Buka CV</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script id="portfolioData" type="application/json"><?= json_encode($clientPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
