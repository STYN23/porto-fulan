/**
 * Interaktivitas Portofolio Sistem Informasi
 * - Theme Switcher & Mobile Menu
 * - Filter Keahlian & Proyek + Blueprint Modal
 * - Copy to Clipboard
 */

(function () {
    'use strict';

    const payloadEl = document.getElementById('portfolioData');
    const DATA = payloadEl ? JSON.parse(payloadEl.textContent) : null;

    function showToast(text) {
        const toast = document.getElementById('toast');
        if (!toast) return;
        toast.textContent = text;
        toast.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2500);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // 1. Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try {
                localStorage.setItem('porto_theme', next);
            } catch (e) {}
            showToast(next === 'light' ? 'Mode Terang diaktifkan' : 'Mode Gelap diaktifkan');
        });
    }

    // 2. Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        mainNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // 3. Filter Keahlian (Core + Tools)
    document.querySelectorAll('[data-skill-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-skill-filter');
            document.querySelectorAll('[data-skill-filter]').forEach((b) => b.classList.toggle('active', b === btn));
            document.querySelectorAll('#competencyGrid .competency-card, #toolsGrid .tool-card').forEach((card) => {
                const cat = card.getAttribute('data-category');
                const show = filter === 'all' || cat === filter;
                card.classList.toggle('is-hidden', !show);
            });
        });
    });

    // 6. Filter Proyek
    document.querySelectorAll('[data-project-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-project-filter');
            document.querySelectorAll('[data-project-filter]').forEach((b) => b.classList.toggle('active', b === btn));
            document.querySelectorAll('#projectsGrid .project-card').forEach((card) => {
                const cat = card.getAttribute('data-category');
                const show = filter === 'all' || cat === filter;
                card.classList.toggle('is-hidden', !show);
            });
        });
    });

    // 7. Project Detail & Blueprint Modal
    const modal = document.getElementById('projectModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalCategory = document.getElementById('modalCategory');
    const modalBody = document.getElementById('modalBody');
    const modalClose = document.getElementById('modalClose');

    function renderBlueprint(bp) {
        if (!bp) return '';
        if (bp.type === 'erd' && Array.isArray(bp.nodes)) {
            const tables = bp.nodes.map((node) => {
                const fields = node.fields.map((f) => `<li>${escapeHtml(f)}</li>`).join('');
                return `
                    <div class="erd-table">
                        <div class="erd-table-head">${escapeHtml(node.table)}</div>
                        <ul>${fields}</ul>
                    </div>
                `;
            }).join('');
            return `<div class="blueprint-box"><span class="mono-label">BLUEPRINT SKEMA BASIS DATA (ERD)</span><div class="erd-grid">${tables}</div></div>`;
        }
        if (bp.type === 'uml' && Array.isArray(bp.steps)) {
            const steps = bp.steps.map((s, i) => `<span class="uml-step">${i + 1}. ${escapeHtml(s)}</span>`).join('<span aria-hidden="true">&rarr;</span>');
            return `<div class="blueprint-box"><span class="mono-label">ALUR UML ACTIVITY / SEQUENCE</span><div class="uml-flow">${steps}</div></div>`;
        }
        if (bp.type === 'security' && Array.isArray(bp.checks)) {
            const rows = bp.checks.map((c) => `
                <div class="schema-row">
                    <span><strong>${escapeHtml(c.vector)}</strong></span>
                    <span>${escapeHtml(c.fix)} (${escapeHtml(c.status)})</span>
                </div>
            `).join('');
            return `<div class="blueprint-box"><span class="mono-label">MATRIKS AUDIT &amp; MITIGASI KEAMANAN</span>${rows}</div>`;
        }
        return '';
    }

    function openProjectModal(projectId) {
        if (!DATA || !modal || !modalBody) return;
        const proj = DATA.projects.find((p) => p.id === projectId);
        if (!proj) return;

        modalCategory.textContent = `${proj.category_label} • ${proj.year}`;
        modalTitle.textContent = proj.title;

        const toolsHtml = proj.tools.map((t) => `<span class="tag">${escapeHtml(t)}</span>`).join('');
        const metricsHtml = proj.metrics.map((m) => `<span class="metric-pill">${escapeHtml(m)}</span>`).join('');

        modalBody.innerHTML = `
            <p class="project-context">${escapeHtml(proj.context)}</p>
            <p class="body-text"><strong>Masalah yang Diselesaikan:</strong><br>${escapeHtml(proj.problem)}</p>
            <p class="body-text"><strong>Solusi &amp; Pendekatan Sistem Informasi:</strong><br>${escapeHtml(proj.solution)}</p>
            <div class="project-metrics">${metricsHtml}</div>
            ${renderBlueprint(proj.blueprint)}
            <div class="tag-list">${toolsHtml}</div>
        `;

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.open-project-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            openProjectModal(btn.getAttribute('data-project-id'));
        });
    });

    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });
    }

    // 8. Copy Buttons
    document.querySelectorAll('.copy-btn[data-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = btn.getAttribute('data-copy') || '';
            navigator.clipboard.writeText(val).then(() => {
                showToast('Disalin: ' + val);
            });
        });
    });
})();
