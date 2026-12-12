
<?php
$edit = $edit ?? null;

$picked = [
    'event_type' => old('event_type', $edit['event_type'] ?? 'Ulang Tahun'),
    'event_date' => old('event_date', $edit['event_date'] ?? ''),
    'size'       => (string) old('size', $edit['size_key'] ?? '20'),
    'flavor'     => old('flavor', $edit['flavor'] ?? 'Cokelat'),
    'design'     => old('design', $edit['design'] ?? ''),
    'cake_text'  => old('cake_text', $edit['cake_text'] ?? ''),
    'note'       => old('note', $edit['note'] ?? ''),
];

$portfolio = [
    [
        'file' => 'chocolate-drip-cake.jpg',
        'name' => 'Chocolate Drip Cake',
        'desc' => 'Kue cokelat dengan dekorasi ganache yang meleleh elegan.',
    ],
    [
        'file' => 'floral-birthday-cake.jpg',
        'name' => 'Floral Birthday Cake',
        'desc' => 'Dekorasi bunga cantik untuk perayaan ulang tahun.',
    ],
    [
        'file' => 'vintage-heart-cake.jpg',
        'name' => 'Vintage Heart Cake',
        'desc' => 'Kue berbentuk hati dengan dekorasi vintage.',
    ],
    [
        'file' => 'red-velvet-custom.jpg',
        'name' => 'Red Velvet Custom Cake',
        'desc' => 'Kue red velvet dengan tampilan manis dan elegan.',
    ],
    [
        'file' => 'two-tier-celebration-cake.jpg',
        'name' => 'Two Tier Celebration Cake',
        'desc' => 'Kue dua tingkat untuk acara spesial.',
    ],
    [
        'file' => 'cartoon-birthday-cake.jpg',
        'name' => 'Cartoon Birthday Cake',
        'desc' => 'Kue dengan dekorasi karakter yang ceria.',
    ],
];
?>

<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= base_url('css/pages/shop.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/pages/custom.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-head">
    <small class="eyebrow">Dibuat khusus untukmu</small>
    <h1>Pesan Custom Cake</h1>
    <p class="hint">
        Ceritakan konsep impianmu, baker kami akan membuatnya menjadi nyata.
    </p>
</div>

<p class="note">
    <?= icon('clock', 18) ?>
    <span>
        <b>Pre-order minimal H-3 sebelum tanggal acara.</b>
        Harga langsung terlihat sebelum pembayaran.
    </span>
</p>

<!-- GALERI CUSTOM CAKE -->
<section class="custom-gallery">

    <div class="custom-gallery-heading">
        <small class="eyebrow">INSPIRASI DEKORASI</small>
        <h2 class="block-title">Contoh Hasil Karya</h2>
        <p>
            Temukan inspirasi desain kue favoritmu.
            Kamu juga bisa mengirimkan desain sendiri melalui formulir pemesanan.
        </p>
    </div>

    <div class="custom-gallery-grid">

        <?php foreach ($portfolio as $item): ?>
            <?php
                $imageUrl = base_url('img/custom/' . $item['file']);
                $imagePath = FCPATH . 'img/custom/' . $item['file'];
                $hasImage = is_file($imagePath);
            ?>

            <article class="custom-gallery-card">

                <div class="custom-gallery-image-wrap">
                    <?php if ($hasImage): ?>
                        <button
                            type="button"
                            class="custom-gallery-image"
                            data-lightbox
                            data-src="<?= esc($imageUrl) ?>"
                            aria-label="Lihat <?= esc($item['name']) ?>"
                        >
                            <img
                                src="<?= esc($imageUrl) ?>"
                                alt="<?= esc($item['name']) ?>"
                                loading="lazy"
                            >
                            <span class="custom-gallery-zoom">
                                <?= icon('search', 14) ?>
                                Lihat Foto
                            </span>
                        </button>
                    <?php else: ?>
                        <div class="custom-gallery-image custom-gallery-placeholder">
                            <span class="placeholder-symbol">♡</span>
                            <span>Foto desain belum tersedia</span>
                        </div>
                    <?php endif ?>
                </div>

                <div class="custom-gallery-info">
                    <h3><?= esc($item['name']) ?></h3>
                    <p><?= esc($item['desc']) ?></p>
                </div>

            </article>
        <?php endforeach ?>

    </div>

    <p class="custom-gallery-footnote">
        Desain di atas merupakan inspirasi untuk pesanan Custom Cake ELIVTA.
    </p>

</section>
<!-- AKHIR GALERI CUSTOM CAKE -->


<!-- FORM PEMESANAN DAN ESTIMASI HARGA -->
<form
    id="custom-form"
    class="two form-area"
    method="post"
    enctype="multipart/form-data"
    action="<?= site_url('custom-cake') ?>"
>

    <?= csrf_field() ?>

    <?php if ($edit): ?>
        <input
            type="hidden"
            name="edit_key"
            value="<?= esc($edit['key']) ?>"
        >
    <?php endif ?>

    <div class="form-card">
        <h2>Detail Pesanan</h2>

        <!-- 1. Jenis acara -->
        <p class="field-label">1. Jenis Acara</p>

        <div class="choices">
            <?php foreach ($events as $event): ?>
                <label class="choice">
                    <input
                        type="radio"
                        name="event_type"
                        value="<?= esc($event) ?>"
                        <?= $picked['event_type'] === $event ? 'checked' : '' ?>
                    >
                    <span><?= esc($event) ?></span>
                </label>
            <?php endforeach ?>
        </div>

        <!-- 2. Tanggal acara -->
        <label class="field-label" for="event-date">
            2. Tanggal Acara
        </label>

        <input
            id="event-date"
            type="date"
            name="event_date"
            min="<?= esc($min) ?>"
            value="<?= esc($picked['event_date']) ?>"
            required
        >

        <p id="date-error" class="field-error" hidden>
            Tanggal acara minimal 3 hari dari sekarang
        </p>

        <!-- 3. Ukuran -->
        <p class="field-label">3. Ukuran</p>

        <div class="size-cards">
            <?php foreach ($sizes as $key => $size): ?>
                <label class="size-card">
                    <input
                        type="radio"
                        name="size"
                        value="<?= esc($key) ?>"
                        data-label="<?= esc($size[0]) ?>"
                        data-price="<?= esc($size[2]) ?>"
                        <?= $picked['size'] === (string) $key ? 'checked' : '' ?>
                    >
                    <span class="size-name"><?= esc($size[0]) ?></span>
                    <span class="size-portion"><?= esc($size[1]) ?> porsi</span>
                    <span class="size-price"><?= rupiah($size[2]) ?></span>
                </label>
            <?php endforeach ?>
        </div>

        <!-- 4. Rasa -->
        <label class="field-label" for="flavor">4. Rasa</label>

        <select id="flavor" name="flavor">
            <?php foreach ($flavors as $name => $extra): ?>
                <option
                    value="<?= esc($name) ?>"
                    data-price="<?= esc($extra) ?>"
                    <?= $picked['flavor'] === $name ? 'selected' : '' ?>
                >
                    <?= esc($name) ?><?= $extra ? ' +' . rupiah($extra) : '' ?>
                </option>
            <?php endforeach ?>
        </select>

        <!-- 5. Deskripsi desain -->
        <label class="field-label" for="design">
            5. Deskripsi Desain / Tema
        </label>

        <textarea
            id="design"
            name="design"
            placeholder="Contoh: Tema bunga minimalis dengan warna pink dan putih..."
        ><?= esc($picked['design']) ?></textarea>

        <!-- 6. Tulisan di kue -->
        <div class="field-row">
            <label class="field-label" for="cake-text">
                6. Tulisan di Kue
            </label>
            <small class="hint">Maks. 30 karakter</small>
        </div>

        <input
            id="cake-text"
            name="cake_text"
            maxlength="30"
            value="<?= esc($picked['cake_text']) ?>"
            placeholder="Happy Birthday, Mama!"
        >

        <p class="counter">
            <span id="char-count">0</span>/30
        </p>

        <!-- Upload foto referensi -->
        <label class="dropzone" for="photos">
            <?= icon('upload', 22) ?>
            <b>Upload Foto Referensi</b>
            <small>Opsional, maksimal 3 foto (JPG/PNG), 2 MB per foto</small>
        </label>

        <input
            id="photos"
            type="file"
            name="photos[]"
            accept="image/*"
            multiple
            hidden
        >

        <div id="previews" class="previews"></div>

        <p id="photo-error" class="field-error" hidden></p>

        <!-- 8. Catatan -->
        <label class="field-label" for="note">
            8. Catatan Tambahan
        </label>

        <textarea
            id="note"
            name="note"
            placeholder="Tulis alergi, waktu pengantaran, atau detail lainnya..."
        ><?= esc($picked['note']) ?></textarea>
    </div>

    <!-- Panel estimasi harga -->
    <aside class="panel estimate">
        <h3>Estimasi Harga</h3>
<div class="est-photo">
    <img
        id="estimate-preview"
        src="<?= base_url('img/custom/chocolate-drip-cake.jpg') ?>"
        alt="Referensi Custom Cake"
    >
</div>

        <p class="summary-row">
            <span>Ukuran</span>
            <b id="est-size">-</b>
        </p>

        <p class="summary-row">
            <span>Rasa</span>
            <b id="est-flavor">-</b>
        </p>

        <p class="summary-row">
            <span>Tanggal acara</span>
            <b id="est-date">-</b>
        </p>

        <p class="summary-row total">
            <span>Total Estimasi</span>
            <b id="est-total">-</b>
        </p>

        <button class="btn" name="go" value="checkout">
            Lanjut ke Checkout
        </button>

        <button class="btn ghost" name="go" value="cart">
            <?= $edit ? 'Simpan Perubahan' : 'Tambah ke Keranjang' ?>
        </button>

        <a
            class="link"
            href="https://wa.me/6281234567890"
            target="_blank"
            rel="noopener"
        >
            <?= icon('phone', 16) ?>
            Ada pertanyaan? Chat Toko
        </a>
    </aside>

</form>


<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox" hidden>
    <button
        type="button"
        class="lb-btn lb-close"
        aria-label="Tutup"
    >
        <?= icon('close', 24) ?>
    </button>

    <button
        type="button"
        class="lb-btn lb-prev"
        aria-label="Sebelumnya"
    >
        <?= icon('chevron', 28) ?>
    </button>

    <img id="lb-img" alt="Contoh custom cake">

    <button
        type="button"
        class="lb-btn lb-next"
        aria-label="Berikutnya"
    >
        <?= icon('chevron', 28) ?>
    </button>

    <span id="lb-count" class="lb-count"></span>
</div>

<?= $this->endSection() ?>


<?= $this->section('js') ?>
<script src="<?= base_url('js/custom.js') ?>" defer></script>
<script src="<?= base_url('js/lightbox.js') ?>" defer></script>
<?= $this->endSection() ?>
