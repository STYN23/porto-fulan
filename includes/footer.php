<?php
/**
 * Footer template bersama.
 */
?>
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <span class="brand-text"><?= e($data['profile']['name']) ?></span>
                <p class="footer-sub"><?= e($data['site']['tagline']) ?></p>
            </div>
            <div class="footer-links">
                <a href="cv.php">Versi CV Cetak</a>
                <a href="mailto:<?= e($data['profile']['email']) ?>">Email</a>
                <a href="<?= e($data['profile']['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
            <div class="footer-copy">
                &copy; <?= e((string) $data['site']['year']) ?> <?= e($data['profile']['short_name']) ?>. Dibangun dengan PHP 8 &amp; HTML5.
            </div>
        </div>
    </footer>

    <!-- Modal Detail Proyek -->
    <div class="modal-backdrop" id="projectModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
        <div class="modal-dialog">
            <div class="modal-header">
                <div>
                    <span class="badge badge-accent" id="modalCategory">Kategori</span>
                    <h3 id="modalTitle" class="modal-title">Judul Proyek</h3>
                </div>
                <button type="button" class="icon-btn" id="modalClose" aria-label="Tutup modal">&times;</button>
            </div>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script src="assets/js/app.js"></script>
</body>
</html>
