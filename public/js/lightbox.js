/* Lightbox portofolio: klik foto, panah kiri/kanan, Esc untuk menutup */

(() => {
    const box    = document.getElementById('lightbox');
    const shots  = Array.from(document.querySelectorAll('[data-lightbox]'));

    if (!box || shots.length === 0) {
        return;
    }

    const image = document.getElementById('lb-img');
    const count = document.getElementById('lb-count');
    let current = 0;

    function show(index) {
        current = (index + shots.length) % shots.length;
        image.src = shots[current].dataset.src;
        count.textContent = current + 1 + ' / ' + shots.length;
    }

    function open(index) {
        show(index);
        box.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function close() {
        box.hidden = true;
        document.body.style.overflow = '';
    }

    shots.forEach((shot, index) => shot.addEventListener('click', () => open(index)));

    box.querySelector('.lb-next').addEventListener('click', () => show(current + 1));
    box.querySelector('.lb-prev').addEventListener('click', () => show(current - 1));
    box.querySelector('.lb-close').addEventListener('click', close);

    // Klik area gelap menutup
    box.addEventListener('click', (event) => {
        if (event.target === box) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (box.hidden) {
            return;
        }

        if (event.key === 'Escape') close();
        if (event.key === 'ArrowRight') show(current + 1);
        if (event.key === 'ArrowLeft') show(current - 1);
    });
})();