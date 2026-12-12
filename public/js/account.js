(() => {
    'use strict';

    const page = document.getElementById('account-page');
    if (!page) return;

    // Filter status pesanan
    const chips = page.querySelectorAll('[data-filter]');
    const rows = page.querySelectorAll('.ord[data-group]');
    const empty = document.getElementById('orders-empty');

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            const filter = chip.dataset.filter;
            let shown = 0;

            chips.forEach((c) => c.classList.toggle('on', c === chip));

            rows.forEach((row) => {
                const visible = filter === 'all' || row.dataset.group === filter;
                row.hidden = !visible;
                if (visible) shown++;
            });

            if (empty) empty.hidden = shown !== 0;
        });
    });

    // Modal pembatalan pesanan (buka/tutup modal diurus app.js)
    const cancelModal = document.getElementById('cancel-modal');
    const cancelForm = document.getElementById('cancel-form');
    const cancelNo = document.getElementById('cancel-no');

    page.querySelectorAll('[data-cancel-url]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!cancelModal || !cancelForm) return;

            cancelForm.action = button.dataset.cancelUrl;
            if (cancelNo) cancelNo.textContent = button.dataset.cancelNo || '';
            cancelModal.hidden = false;
        });
    });

    // Tampilkan / sembunyikan password
    page.querySelectorAll('[data-eye]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.parentElement.querySelector('input');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.querySelector('.eye-on').hidden = show;
            button.querySelector('.eye-off').hidden = !show;
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // Modal yang terbuka otomatis (mis. setelah salah password) langsung fokus
    const opened = page.querySelector('.modal:not([hidden]) input');
    if (opened) opened.focus();
})();