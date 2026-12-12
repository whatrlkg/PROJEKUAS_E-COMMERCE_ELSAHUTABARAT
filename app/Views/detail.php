<?php
$isOut   = $p['stock'] < 1;
$inWish  = in_array((int) $p['id'], wishlist_ids(), true);
$reviews = (int) ($p['review_count'] ?? 0);
$intro   = $p['short_desc'] ?: $p['description'];
$label   = $p['label'] ?: $p['category'];

$facts = array_filter([
    'Bahan utama' => $p['ingredients'],
    'Daya tahan'  => $p['shelf_life'],
    'Penyimpanan' => $p['storage'],
]);

$photoUrl = fn ($name) => base_url('uploads/' . $name);
$mainCss  = $photos ? 'background-image: url(' . $photoUrl($photos[0]) . ')' : '';
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/detail.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <div class="page-head">
        <p class="crumb">
            <a href="<?= site_url('produk') ?>">Produk</a>
            &gt; <?= esc($p['name']) ?>
        </p>
    </div>

    <div class="detail">

        <!-- Galeri foto -->
        <div class="gallery">
            <div id="main-photo"
                 class="photo-main <?= $isOut ? 'gray' : '' ?> <?= $photos ? '' : 'no-photo' ?>"
                 style="<?= $mainCss ?>">

                <?php if (! $photos): ?>
                    <?= icon('cake', 64) ?>
                <?php endif ?>

                <?php if ($isOut): ?>
                    <span class="badge habis">Stok Habis</span>
                <?php endif ?>
            </div>

            <?php if (count($photos) > 1): ?>
                <div class="thumbs">
                    <?php foreach ($photos as $i => $name): ?>
                        <button type="button"
                                class="thumb <?= $i === 0 ? 'on' : '' ?>"
                                data-thumb
                                data-src="<?= $photoUrl($name) ?>"
                                style="background-image: url(<?= $photoUrl($name) ?>)"
                                aria-label="Foto <?= $i + 1 ?>"></button>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>

        <!-- Info produk -->
        <div class="detail-info">
            <small class="eyebrow"><?= esc($label) ?></small>
            <h1><?= esc($p['name']) ?></h1>

            <p class="detail-meta">
                <?php if ($p['rating'] > 0): ?>
                    <span class="rate"><?= icon('star', 16) ?> <?= $p['rating'] ?></span>
                <?php endif ?>

                <?php if ($reviews > 0): ?>
                    <a class="reviews-link" href="#ulasan" data-open-tab="review"><?= $reviews ?> ulasan</a>
                <?php else: ?>
                    <span>Belum ada ulasan</span>
                <?php endif ?>

                <span>Terjual <?= (int) $p['sold'] ?></span>
            </p>

            <p class="detail-price"><?= rupiah($p['price']) ?></p>

            <?php if ($intro): ?>
                <p class="intro"><?= esc($intro) ?></p>
            <?php endif ?>

            <?php if ($facts): ?>
                <dl class="facts">
                    <?php foreach ($facts as $name => $value): ?>
                        <div>
                            <dt><?= $name ?></dt>
                            <dd><?= esc($value) ?></dd>
                        </div>
                    <?php endforeach ?>
                </dl>
            <?php endif ?>

            <form id="add-form" method="post" action="<?= site_url('keranjang/tambah') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">

                <?php if ($variants): ?>
                    <fieldset class="variant">
                        <legend>Ukuran</legend>

                        <div id="variant-list" class="variant-list">
                            <?php foreach ($variants as $variant): ?>
                                <label class="vchip">
                                    <input type="radio" name="variant" value="<?= esc($variant) ?>">
                                    <span><?= esc($variant) ?></span>
                                </label>
                            <?php endforeach ?>
                        </div>

                        <p id="variant-error" class="variant-error" hidden>
                            Pilih ukuran terlebih dahulu
                        </p>
                    </fieldset>
                <?php endif ?>

                <p class="stock <?= $isOut ? 'out' : '' ?>">
                    <?= $isOut ? 'Stok Habis' : 'Stok: ' . $p['stock'] ?>
                </p>

                <div class="buy-bar">
                    <div class="stepper" data-stepper data-min="1" data-max="<?= max(1, $p['stock']) ?>">
                        <button type="button" data-step="-1" aria-label="Kurangi"><?= icon('minus', 16) ?></button>
                        <input type="number" name="qty" value="1" readonly>
                        <button type="button" data-step="1" aria-label="Tambah"><?= icon('plus', 16) ?></button>
                    </div>

                    <button class="btn grow" <?= $isOut ? 'disabled' : '' ?>>
                        <?= icon('cart', 16) ?>
                        Tambah ke Keranjang
                    </button>

                    <button type="submit"
                            form="wish-form"
                            class="wish-btn <?= $inWish ? 'on' : '' ?>"
                            aria-label="Wishlist">
                        <?= icon('heart', 20) ?>
                    </button>
                </div>

                <button class="btn ghost full" name="buy_now" value="1" <?= $isOut ? 'disabled' : '' ?>>
                    Beli Sekarang
                </button>
            </form>

            <form id="wish-form" method="post" action="<?= site_url('wishlist/toggle') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            </form>

            <p class="ship-note">
                <?= icon('truck', 18) ?>
                Pesan hari ini, dikirim hari ini untuk area Medan
            </p>
        </div>

    </div>


    <!-- Deskripsi & ulasan -->
    <div id="ulasan" class="detail-tabs" data-tabs>
        <div class="tabs">
            <button type="button" class="tab on" data-tab="desc">Deskripsi</button>
            <button type="button" class="tab" data-tab="review">Ulasan (<?= $reviews ?>)</button>
        </div>

        <div class="tab-panel" data-panel="desc">
            <p><?= nl2br(esc($p['description'] ?: 'Belum ada deskripsi.')) ?></p>
        </div>

        <div class="tab-panel" data-panel="review" hidden>
            <p class="hint">
                <?= $reviews > 0 ? 'Ulasan pembeli akan tampil di sini.' : 'Belum ada ulasan. Ulasan dapat ditulis setelah pesanan selesai.' ?>
            </p>
        </div>
    </div>


    <!-- Produk terkait -->
    <?php if (! empty($related)): ?>
        <div class="related-head">
            <h2>Produk Terkait</h2>
            <a href="<?= site_url('produk') ?>">
                Lihat Semua
                <?= icon('arrow', 16) ?>
            </a>
        </div>

        <div class="grid4">
            <?php foreach ($related as $r): ?>
                <?= view('partials/card', ['p' => $r]) ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>

<?= $this->endSection() ?>


<?= $this->section('js') ?>
    <script src="<?= base_url('js/detail.js') ?>" defer></script>
<?= $this->endSection() ?>