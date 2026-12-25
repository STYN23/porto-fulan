<?php
/**
 * Header template bersama untuk halaman portofolio.
 */
$siteTitle = $pageTitle ?? $data['site']['title'];
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($data['profile']['subheadline']) ?>">
    <title><?= e($siteTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        // Terapkan tema tersimpan sebelum render untuk menghindari kedipan layar
        (function () {
            try {
                var saved = localStorage.getItem('porto_theme');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <div class="bg-grid" aria-hidden="true"></div>

    <header class="site-header" id="top">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="Beranda">
                <span class="brand-mark">&lt;/&gt;</span>
                <span class="brand-text"><?= e($data['site']['brand']) ?></span>
            </a>

            <nav class="main-nav" id="mainNav" aria-label="Navigasi Utama">
                <?php if ($activePage === 'home'): ?>
                    <a href="#tentang" class="nav-link">Tentang</a>
                    <a href="#keahlian" class="nav-link">Keahlian</a>
                    <a href="#proyek" class="nav-link">Proyek</a>
                    <a href="#sertifikat" class="nav-link">Sertifikat</a>
                    <a href="#kontak" class="nav-link">Kontak</a>
                <?php else: ?>
                    <a href="index.php" class="nav-link">Portofolio</a>
                    <a href="index.php#proyek" class="nav-link">Proyek</a>
                    <a href="index.php#kontak" class="nav-link">Kontak</a>
                <?php endif; ?>
                <a href="cv.php" class="nav-link <?= $activePage === 'cv' ? 'active' : '' ?>">CV / Print</a>
            </nav>

            <div class="header-actions">
                <button type="button" class="icon-btn" id="themeToggle" aria-label="Ganti tema gelap/terang" title="Ganti Tema">
                    <span class="theme-icon-sun"><?= icon_svg('sun') ?></span>
                    <span class="theme-icon-moon"><?= icon_svg('moon') ?></span>
                </button>
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
