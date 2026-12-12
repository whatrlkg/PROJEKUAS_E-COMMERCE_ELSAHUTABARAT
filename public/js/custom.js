/* Halaman Custom Cake: estimasi harga, penghitung huruf, upload foto */

(() => {
    const form = document.getElementById('custom-form');

    if (!form) {
        return;
    }

    const money   = (n) => 'Rp' + n.toLocaleString('id-ID');
    const $       = (id) => document.getElementById(id);
    const dateBox = $('event-date');
    const flavor  = $('flavor');
    const text    = $('cake-text');
    const submits = form.querySelectorAll('button[name="go"]');

    // Tombol kirim dimatikan kalau tanggal tidak valid
    function checkDate() {
        const tooEarly = dateBox.value !== '' && dateBox.value < dateBox.min;

        $('date-error').hidden = !tooEarly;
        submits.forEach((button) => (button.disabled = tooEarly));
    }

    // Panel estimasi harga
    function updateEstimate() {
        const size  = form.querySelector('input[name="size"]:checked');
        const extra = Number(flavor.selectedOptions[0].dataset.price);
        const date  = dateBox.value
            ? new Date(dateBox.value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
            : '-';

        $('est-size').textContent   = size.dataset.label;
        $('est-flavor').textContent = flavor.value;
        $('est-date').textContent   = date;
        $('est-total').textContent  = money(Number(size.dataset.price) + extra);

        checkDate();
    }

    form.addEventListener('change', (event) => {
        if (event.target.name !== 'photos[]') {
            updateEstimate();
        }
    });

    text.addEventListener('input', () => {
        $('char-count').textContent = text.value.length;
    });

    // Upload foto: preview + hapus satuan
    const input    = $('photos');
    const previews = $('previews');
    const error    = $('photo-error');
    const zone     = form.querySelector('.dropzone');
    let files      = [];

    function syncPhotos() {
        const transfer = new DataTransfer();

        files.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;

        previews.innerHTML = '';

        files.forEach((file, index) => {
            const box    = document.createElement('div');
            const remove = document.createElement('button');

            box.className = 'preview';
            box.style.backgroundImage = 'url(' + URL.createObjectURL(file) + ')';

            remove.type = 'button';
            remove.setAttribute('aria-label', 'Hapus foto');
            remove.textContent = '×';
            remove.addEventListener('click', () => {
                files.splice(index, 1);
                syncPhotos();
            });

            box.appendChild(remove);
            previews.appendChild(box);
        });
    }

    function addPhotos(list) {
        let message = '';

        Array.from(list).forEach((file) => {
            if (!file.type.startsWith('image/')) {
                message = 'Hanya file gambar (JPG/PNG) yang boleh diupload';
            } else if (file.size > 2 * 1024 * 1024) {
                message = 'Ukuran foto maksimal 2 MB';
            } else if (files.length >= 3) {
                message = 'Maksimal 3 foto';
            } else {
                files.push(file);
            }
        });

        error.textContent = message;
        error.hidden = message === '';
        syncPhotos();
    }

    input.addEventListener('change', () => addPhotos(input.files));

    zone.addEventListener('dragover', (event) => {
        event.preventDefault();
        zone.classList.add('drag');
    });

    zone.addEventListener('dragleave', () => zone.classList.remove('drag'));

    zone.addEventListener('drop', (event) => {
        event.preventDefault();
        zone.classList.remove('drag');
        addPhotos(event.dataTransfer.files);
    });

    text.dispatchEvent(new Event('input'));
    updateEstimate();
    // Menampilkan foto referensi pembeli pada panel estimasi
const photoInput = document.getElementById('photos');
const estimatePreview = document.getElementById('estimate-preview');

if (photoInput && estimatePreview) {
    let estimateObjectUrl = null;

    photoInput.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) return;

        if (estimateObjectUrl) {
            URL.revokeObjectURL(estimateObjectUrl);
        }

        estimateObjectUrl = URL.createObjectURL(file);
        estimatePreview.src = estimateObjectUrl;
    });
}
}
)();