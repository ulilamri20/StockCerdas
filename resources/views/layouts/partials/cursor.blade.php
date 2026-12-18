{{-- Interaksi kursor global: spotlight emerald 60px + scale 1.01 (150ms) untuk semua elemen klik, di halaman app maupun auth --}}
<style>
    .cursor-interactive {
        transition: transform .15s ease-out, background-color .15s ease-out, border-color .15s ease-out, color .15s ease-out, box-shadow .15s ease-out !important;
    }
    .cursor-interactive:hover {
        transform: scale(1.01);
        background-image: radial-gradient(60px circle at var(--x, 50%) var(--y, 50%), rgba(52, 211, 153, .18), transparent 80%);
        background-repeat: no-repeat;
    }
    /* Sel KPI bergradasi: lapisi spotlight di atas gradasinya, jangan ditimpa */
    .stat-cell.cursor-interactive[class~="bg-gradient-to-br"]:hover {
        background-image: radial-gradient(60px circle at var(--x, 50%) var(--y, 50%), rgba(52, 211, 153, .18), transparent 80%), linear-gradient(to bottom right, var(--tw-gradient-stops));
    }
    .stat-cell:hover { z-index: 2; }
    @media (prefers-reduced-motion: reduce) {
        .cursor-interactive:hover,
        .stat-cell.cursor-interactive[class~="bg-gradient-to-br"]:hover { transform: none; background-image: none; }
    }
</style>
<script>
(function () {
    const rootEl = document.documentElement;
    const selector = 'a, button, [role="tab"], tbody tr, .stat-cell, .p-row, .nav-link, .sb-item';
    const mark = el => { if (el && el.classList) el.classList.add('cursor-interactive'); };
    // Semua elemen klik yang sudah ada di DOM (sidebar, header, tab, tombol, drawer, modal, baris tabel, sel KPI)
    document.querySelectorAll(selector).forEach(mark);
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.addEventListener('mousemove', function (e) {
        // Pelacak kursor global di root layout: selalu aktif di halaman mana pun
        rootEl.style.setProperty('--cursor-x', e.clientX + 'px');
        rootEl.style.setProperty('--cursor-y', e.clientY + 'px');
        if (reduceMotion || !e.target.closest) return;
        // Elemen yang dibuat belakangan (mis. hasil pencarian ⌘K) ikut mendapat class saat disentuh kursor
        let el = e.target.closest('.cursor-interactive');
        if (!el) { el = e.target.closest(selector); mark(el); }
        if (!el) return;
        const r = el.getBoundingClientRect();
        el.style.setProperty('--x', (e.clientX - r.left) + 'px');
        el.style.setProperty('--y', (e.clientY - r.top) + 'px');
    }, { passive: true });
})();
</script>
