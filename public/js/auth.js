/* Login & Daftar: tab, lihat password, kekuatan password, tombol memproses */

(() => {
    const card = document.querySelector('.auth-card');

    if (!card) {
        return;
    }

    // 1. Alamat di browser ikut berganti saat tab berpindah
    card.querySelectorAll('[data-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            history.replaceState(null, '', tab.dataset.url);
        });
    });

    // 2. Tautan "Daftar" / "Masuk" di bawah formulir
    card.querySelectorAll('[data-switch]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            card.querySelector('[data-tab="' + link.dataset.switch + '"]').click();
        });
    });

    // 3. Lihat / sembunyikan password
    card.querySelectorAll('.pw-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input   = button.parentElement.querySelector('input');
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';
            button.querySelector('.eye-show').hidden = visible;
            button.querySelector('.eye-hide').hidden = !visible;
        });
    });

    // 4. Kekuatan password dan kecocokan konfirmasi
    const password = document.getElementById('reg-password');
    const confirm  = document.getElementById('reg-confirm');
    const meter    = document.getElementById('meter');
    const text     = document.getElementById('meter-text');
    const mismatch = document.getElementById('confirm-msg');

    const labels = [
        'Gunakan huruf besar, angka, dan simbol agar lebih kuat',
        'Password lemah',
        'Password cukup',
        'Password kuat',
        'Password sangat kuat',
    ];

    function strength(value) {
        let score = 0;

        if (value.length >= 8) score += 1;
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score += 1;
        if (/\d/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;

        return value.length === 0 ? 0 : Math.max(1, score);
    }

    function checkConfirm() {
        const wrong = confirm.value !== '' && confirm.value !== password.value;

        mismatch.hidden = !wrong;
        confirm.setCustomValidity(wrong ? 'Password belum sama' : '');
    }

    if (password) {
        password.addEventListener('input', () => {
            const level = strength(password.value);

            meter.dataset.level = level;
            text.textContent    = labels[level];

            checkConfirm();
        });

        confirm.addEventListener('input', checkConfirm);
    }

    // 5. Tombol berubah jadi "Memproses…" saat formulir dikirim
    card.querySelectorAll('.auth-form').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('.btn');

            setTimeout(() => {
                button.disabled = true;
                button.textContent = 'Memproses…';
            }, 0);
        });
    });
})();