<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?php
$p = $p ?? null;
$cats = $cats ?? [];

$oldValue = static function ($field, $default = '') use ($p) {
    return old($field, $p[$field] ?? $default);
};

$galleryItems = json_decode(
    (string) ($p['gallery'] ?? '[]'),
    true
);

$galleryItems = is_array($galleryItems) ? $galleryItems : [];
$galleryText = implode("\n", $galleryItems);

$isEdit = !empty($p);
?>

<style>
.product-form-page {
    width: 100%;
    max-width: 950px;
    color: #302923;
}

.form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.form-heading h1 {
    margin: 0;
    color: #4D0718;
    font-family: 'Playfair Display', serif;
    font-size: 28px;
}

.form-heading p {
    margin: 7px 0 0;
    color: #81776E;
    font-size: 13px;
}

.form-back {
    padding: 10px 17px;
    border: 1px solid #E9DED0;
    border-radius: 8px;
    color: #62091D;
    background: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.form-back:hover {
    background: #F7F3ED;
}

.product-form {
    width: 100%;
    padding: 27px;
    background: #fff;
    border: 1px solid #E9DED0;
    border-radius: 13px;
}

.form-section {
    padding-bottom: 25px;
    margin-bottom: 25px;
    border-bottom: 1px solid #F0E9E1;
}

.form-section:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
}

.form-section-title {
    margin: 0 0 6px;
    color: #4D0718;
    font-size: 17px;
    font-weight: 700;
}

.form-section-description {
    margin: 0 0 21px;
    color: #9A8E84;
    font-size: 12px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 19px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #51473F;
    font-size: 13px;
    font-weight: 600;
}

.form-group input,
.form-group select,
.form-group textarea {
    display: block;
    width: 100%;
    min-height: 43px;
    padding: 11px 13px;
    border: 1px solid #E9DED0;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #302923;
    font-family: inherit;
    font-size: 13px;
    transition: border-color .2s, box-shadow .2s;
}

.form-group textarea {
    min-height: 95px;
    resize: vertical;
    line-height: 1.6;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #8E394B;
    box-shadow: 0 0 0 3px rgba(98, 9, 29, .07);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #B2A79D;
}

.form-help {
    display: block;
    margin-top: 7px;
    color: #9A8E84;
    font-size: 11px;
    line-height: 1.6;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.photo-current {
    margin-bottom: 18px;
}

.photo-current p {
    margin: 0 0 10px;
    color: #81776E;
    font-size: 12px;
}

.photo-preview {
    width: 190px;
    height: 150px;
    border: 1px solid #E9DED0;
    border-radius: 10px;
    background: #F7F3ED;
    overflow: hidden;
}

.photo-preview img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-upload {
    padding: 16px;
    border: 1px dashed #CDBBB0;
    border-radius: 9px;
    background: #FCFAF7;
}

.photo-upload input {
    padding: 5px;
    border: none;
    background: transparent;
}

.photo-upload input:focus {
    box-shadow: none;
}

.form-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-top: 22px;
    flex-wrap: wrap;
}

.form-submit {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 43px;
    padding: 11px 23px;
    border: none;
    border-radius: 8px;
    background: #62091D;
    color: #fff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.form-submit:hover {
    background: #4D0718;
    transform: translateY(-1px);
}

.form-cancel {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 43px;
    padding: 10px 21px;
    border: 1px solid #E9DED0;
    border-radius: 8px;
    background: #fff;
    color: #81776E;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.form-cancel:hover {
    background: #F7F3ED;
    color: #4D0718;
}

@media(max-width: 650px) {
    .form-heading h1 {
        font-size: 24px;
    }

    .product-form {
        padding: 19px 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .form-submit,
    .form-cancel {
        width: 100%;
    }

    .photo-preview {
        width: 100%;
        max-width: 260px;
    }
}
</style>

<div class="product-form-page">

    <div class="form-heading">
        <div>
            <h1><?= $isEdit ? 'Ubah Produk' : 'Tambah Produk' ?></h1>
            <p>
                <?= $isEdit
                    ? 'Perbarui informasi produk yang tersedia di ELIVTA.'
                    : 'Lengkapi informasi produk baru untuk katalog ELIVTA.' ?>
            </p>
        </div>

        <a class="form-back" href="<?= site_url('admin/produk') ?>">
            Kembali ke Produk
        </a>
    </div>

    <form
        method="post"
        enctype="multipart/form-data"
        class="product-form"
        action="<?= site_url('admin/produk/simpan' . ($isEdit ? '/' . $p['id'] : '')) ?>"
    >

        <?= csrf_field() ?>

        <section class="form-section">
            <h2 class="form-section-title">Informasi Utama</h2>
            <p class="form-section-description">
                Masukkan nama, kategori, harga, dan stok produk.
            </p>

            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    value="<?= esc($oldValue('name')) ?>"
                    placeholder="Contoh: Chocolate Fudge Cake"
                    required
                >
            </div>

            <div class="form-group">
                <label for="category">Kategori Produk</label>
                <select id="category" name="category" required>
                    <option value="">Pilih kategori produk</option>

                    <?php foreach ($cats as $category): ?>
                        <option
                            value="<?= esc($category) ?>"
                            <?= $oldValue('category') === $category ? 'selected' : '' ?>
                        >
                            <?= esc($category) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="price">Harga Produk (Rp)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        step="1"
                        value="<?= esc($oldValue('price')) ?>"
                        placeholder="Contoh: 150000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="stock">Stok Produk</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        step="1"
                        value="<?= esc($oldValue('stock', 0)) ?>"
                        placeholder="Contoh: 20"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="label">Label Produk</label>
                <select id="label" name="label">
                    <option value="">Tanpa Label</option>

                    <?php foreach ([
                        'Best Seller',
                        'Favorit',
                        'Premium',
                        'Daily Fresh'
                    ] as $label): ?>
                        <option
                            value="<?= esc($label) ?>"
                            <?= $oldValue('label') === $label ? 'selected' : '' ?>
                        >
                            <?= esc($label) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-group">
                <label for="short_desc">Deskripsi Singkat</label>
                <textarea
                    id="short_desc"
                    name="short_desc"
                    maxlength="255"
                    rows="2"
                    placeholder="Tuliskan deskripsi singkat untuk katalog..."
                ><?= esc($oldValue('short_desc')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Jelaskan rasa, tekstur, keunggulan, dan informasi produk..."
                ><?= esc($oldValue('description')) ?></textarea>
            </div>
        </section>

        <section class="form-section">
            <h2 class="form-section-title">Detail Produk</h2>
            <p class="form-section-description">
                Lengkapi informasi bahan, daya tahan, dan penyimpanan produk.
            </p>

            <div class="form-group">
                <label for="ingredients">Bahan Utama</label>
                <input
                    type="text"
                    id="ingredients"
                    name="ingredients"
                    maxlength="255"
                    value="<?= esc($oldValue('ingredients')) ?>"
                    placeholder="Contoh: Tepung, telur, cokelat, butter"
                >
            </div>

            <div class="form-group">
                <label for="shelf_life">Daya Tahan Produk</label>
                <input
                    type="text"
                    id="shelf_life"
                    name="shelf_life"
                    maxlength="100"
                    value="<?= esc($oldValue('shelf_life')) ?>"
                    placeholder="Contoh: 2-3 hari"
                >
            </div>

            <div class="form-group">
                <label for="storage">Petunjuk Penyimpanan</label>
                <input
                    type="text"
                    id="storage"
                    name="storage"
                    maxlength="255"
                    value="<?= esc($oldValue('storage')) ?>"
                    placeholder="Contoh: Simpan dalam lemari pendingin"
                >
            </div>

            <div class="form-group">
                <label for="variants">Varian / Ukuran</label>
                <input
                    type="text"
                    id="variants"
                    name="variants"
                    maxlength="255"
                    value="<?= esc($oldValue('variants')) ?>"
                    placeholder="Contoh: 15 cm, 18 cm, 20 cm"
                >
                <small class="form-help">
                    Pisahkan setiap varian menggunakan tanda koma.
                </small>
            </div>
        </section>

        <section class="form-section">
            <h2 class="form-section-title">Foto Produk</h2>
            <p class="form-section-description">
                Gunakan foto produk yang jelas agar tampil menarik di katalog.
            </p>

            <?php if ($isEdit && !empty($p['image'])): ?>
                <div class="photo-current">
                    <p>Foto utama saat ini:</p>

                    <div class="photo-preview">
                        <img
                            src="<?= base_url('uploads/' . rawurlencode(basename($p['image']))) ?>"
                            alt="<?= esc($p['name']) ?>"
                        >
                    </div>
                </div>
            <?php endif ?>

            <div class="form-group">
                <label for="photo">Foto Utama Produk</label>

                <div class="photo-upload">
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="form-help">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        <?= $isEdit
                            ? 'Kosongkan jika ingin mempertahankan foto lama.'
                            : 'Pilih foto utama produk.' ?>
                    </small>
                </div>
            </div>

            <div id="new-photo-container" class="photo-current" hidden>
                <p>Preview foto yang dipilih:</p>
                <div class="photo-preview">
                    <img id="new-photo-preview" src="" alt="Preview foto produk">
                </div>
            </div>

            <div class="form-group">
                <label for="gallery">Foto Tambahan</label>

                <textarea
                    id="gallery"
                    name="gallery"
                    rows="4"
                    placeholder="Contoh:
chocolate-fudge-detail-1.jpg
chocolate-fudge-detail-2.jpg"
                ><?= esc(old('gallery', $galleryText)) ?></textarea>

                <small class="form-help">
                    Masukkan nama file foto tambahan, satu nama per baris.
                    Maksimal tiga foto tambahan.
                </small>
            </div>
        </section>

        <div class="form-actions">
            <button type="submit" class="form-submit">
                <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?>
            </button>

            <a href="<?= site_url('admin/produk') ?>" class="form-cancel">
                Batal
            </a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo');
    const container = document.getElementById('new-photo-container');
    const preview = document.getElementById('new-photo-preview');

    if (!input || !container || !preview) return;

    let currentUrl = null;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (currentUrl) {
            URL.revokeObjectURL(currentUrl);
            currentUrl = null;
        }

        if (!file) {
            container.hidden = true;
            preview.removeAttribute('src');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            container.hidden = true;
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            container.hidden = true;
            return;
        }

        currentUrl = URL.createObjectURL(file);
        preview.src = currentUrl;
        container.hidden = false;
    });
});
</script>

<?= $this->endSection() ?>
