/* Detail Produk: galeri foto, pilih ukuran, tab ulasan */

(() => {
    const form = document.getElementById('add-form');

    if (!form) {
        return;
    }

    // 1. Klik thumbnail mengganti foto utama
    const main   = document.getElementById('main-photo');
    const thumbs = document.querySelectorAll('[data-thumb]');

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            main.style.backgroundImage = 'url(' + thumb.dataset.src + ')';
            thumbs.forEach((item) => item.classList.toggle('on', item === thumb));
        });
    });

    // 2. Ukuran wajib dipilih sebelum masuk keranjang
    const list  = document.getElementById('variant-list');
    const error = document.getElementById('variant-error');

    if (list) {
        form.addEventListener('submit', (event) => {
            if (form.querySelector('input[name="variant"]:checked')) {
                return;
            }

            event.preventDefault();
            error.hidden = false;

            list.classList.remove('shake');
            void list.offsetWidth;
            list.classList.add('shake');
            list.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        list.addEventListener('change', () => {
            error.hidden = true;
        });
    }

    // 3. Tautan "N ulasan" membuka tab Ulasan
    document.querySelectorAll('[data-open-tab]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            document.querySelector('[data-tab="' + link.dataset.openTab + '"]').click();
            document.getElementById('ulasan').scrollIntoView({ behavior: 'smooth' });
        });
    });
})();