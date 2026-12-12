/* Perilaku umum yang dipakai di banyak halaman */

// 1. Toast hilang sendiri setelah 5 detik, atau saat tombol × diklik
document.querySelectorAll('.toast').forEach((box) => {
    const close = () => {
        box.classList.add('hide');
        setTimeout(() => box.remove(), 300);
    };

    setTimeout(close, 5000);
    box.querySelector('.toast-x').addEventListener('click', close);
}); 

// 2. Stepper jumlah: <div data-stepper data-min="1" data-max="10">
document.querySelectorAll('[data-stepper]').forEach((box) => {
    const input = box.querySelector('input');
    const min   = Number(box.dataset.min || 1);
    const max   = Number(box.dataset.max || 99);
    const less  = box.querySelector('[data-step="-1"]');
    const more  = box.querySelector('[data-step="1"]');

    const sync = () => {
        less.disabled = Number(input.value) <= min;
        more.disabled = Number(input.value) >= max;
    };

    box.addEventListener('click', (event) => {
        const button = event.target.closest('[data-step]');

        if (!button) {
            return;
        }

        const next = Math.min(max, Math.max(min, Number(input.value) + Number(button.dataset.step)));

        input.value = next;
        sync();
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    sync();
});

// 3. Tab: <div data-tabs> berisi tombol [data-tab] dan panel [data-panel]
document.querySelectorAll('[data-tabs]').forEach((group) => {
    group.addEventListener('click', (event) => {
        const tab = event.target.closest('[data-tab]');

        if (!tab) {
            return;
        }

        group.querySelectorAll('[data-tab]').forEach((item) => {
            item.classList.toggle('on', item === tab);
        });

        group.querySelectorAll('[data-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.panel !== tab.dataset.tab;
        });
        // 4. Modal: [data-open="id"] membuka, [data-close] atau klik latar menutup
document.querySelectorAll('[data-open]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.open).hidden = false;
    });
});

document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal || event.target.closest('[data-close]')) {
            modal.hidden = true;
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal:not([hidden])').forEach((modal) => {
            modal.hidden = true;
        });
    }
}); 
    });
});