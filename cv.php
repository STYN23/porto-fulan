<?php
require_once __DIR__ . '/includes/helpers.php';
$data = require __DIR__ . '/config/data.php';

$pageTitle = 'CV — ' . $data['profile']['name'];
$activePage = 'cv';
$profile = $data['profile'];
$hasAvatar = is_file(__DIR__ . '/' . $profile['avatar_path']);
$initials = get_initials($profile['name']);

require __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="container cv-container">
        <div class="cv-toolbar no-print">
            <div>
                <h1 class="cv-page-title">Curriculum Vitae</h1>
                <p class="cv-page-sub">Format ringkas siap cetak (A4) atau simpan ke PDF melalui dialog print browser.</p>
            </div>
            <div class="cv-toolbar-actions">
                <a href="index.php" class="btn btn-secondary btn-sm">&larr; Kembali ke Portofolio</a>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                    <?= icon_svg('printer', 'btn-icon') ?>
                    <span>Cetak / Save PDF</span>
                </button>
            </div>
        </div>

        <article class="cv-sheet">
            <header class="cv-header">
                <div class="cv-avatar">
                    <?php if ($hasAvatar): ?>
                        <img src="<?= e($profile['avatar_path']) ?>" alt="Foto <?= e($profile['name']) ?>">
                    <?php else: ?>
                        <span><?= e($initials) ?></span>
                    <?php endif; ?>
                </div>
                <div class="cv-identity">
                    <h2><?= e($profile['name']) ?></h2>
                    <p class="cv-role"><?= e($profile['role']) ?></p>
                    <p class="cv-contacts">
                        <span><?= e($profile['phone']) ?></span>
                        <span aria-hidden="true">&bull;</span>
                        <span><?= e($profile['email']) ?></span>
                        <span aria-hidden="true">&bull;</span>
                        <span><?= e($profile['location']) ?></span>
                    </p>
                </div>
            </header>

            <section class="cv-section">
                <h3>Tentang Saya</h3>
                <?php foreach ($profile['about_paragraphs'] as $p): ?>
                    <p><?= e($p) ?></p>
                <?php endforeach; ?>
            </section>

            <section class="cv-section">
                <h3>Pendidikan</h3>
                <?php foreach ($data['education'] as $edu): ?>
                    <div class="cv-entry">
                        <div class="cv-entry-head">
                            <strong><?= e($edu['institution']) ?> — <?= e($edu['degree']) ?></strong>
                            <span><?= e($edu['period']) ?></span>
                        </div>
                        <p class="cv-entry-meta">IPK: <?= e($edu['gpa']) ?></p>
                        <p><?= e($edu['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="cv-section">
                <h3>Pengalaman Kerja</h3>
                <?php foreach ($data['experience'] as $exp): ?>
                    <div class="cv-entry">
                        <div class="cv-entry-head">
                            <strong><?= e($exp['role']) ?> — <?= e($exp['company']) ?></strong>
                            <span><?= e($exp['period']) ?></span>
                        </div>
                        <p><?= e($exp['description']) ?></p>
                        <ul>
                            <?php foreach ($exp['achievements'] as $ach): ?>
                                <li><?= e($ach) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </section>

            <div class="cv-two-col">
                <section class="cv-section">
                    <h3>Keahlian Inti</h3>
                    <ul class="cv-skill-list">
                        <?php foreach ($data['core_competencies'] as $comp): ?>
                            <li>
                                <strong><?= e($comp['title']) ?>:</strong>
                                <?= e($comp['description']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="cv-section">
                    <h3>Keahlian Teknis</h3>
                    <ul class="cv-skill-list">
                        <?php foreach ($data['technical_tools'] as $tool): ?>
                            <li>
                                <strong><?= e($tool['name']) ?>:</strong>
                                <?= e($tool['description']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            </div>
        </article>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
