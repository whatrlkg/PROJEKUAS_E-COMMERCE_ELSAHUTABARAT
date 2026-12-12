<?php
$isGuest   = ! session()->has('user_id');
$isWishTab = $tab === 'wishlist';
$rowCount  = count($cart);
$cartCount = count($cart);
$wishCount = count($wishlist);
$subtotal  = array_sum(array_map(fn ($item) => $item['price'] * $item['qty'], $cart));

/**
 * Foto kecil per item: produk harian memakai foto produk,
 * custom cake memakai foto referensi pertama (kalau ada).
 */
$thumbOf = function (array $item) {
    if ($item['type'] === 'custom') {
        $photo = $item['photos'][0] ?? null;

        return $photo ? base_url('uploads/custom/' . $photo) : null;
    }

    return $item['image'] ? base_url('uploads/' . $item['image']) : null;
};
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/shop.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pages/cart.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <div class="page-head">
        <small class="eyebrow">Satu keranjang untuk semua</small>
        <h1>Keranjang Belanja</h1>
    </div>

    <div id="cart-page"
         data-tabs
         data-token-name="<?= csrf_token() ?>"
         data-token-hash="<?= csrf_hash() ?>">

        <div class="tabs">
                       <button type="button" class="tab <?= $isWishTab ? '' : 'on' ?>" data-tab="cart">
                Keranjang (<span id="cart-count"><?= $cartCount ?></span>)
            </button>
            <button type="button" class="tab <?= $isWishTab ? 'on' : '' ?>" data-tab="wishlist">
                Wishlist (<?= $wishCount ?>)
            </button>
        </div>


        <!-- Tab Keranjang -->
        <div class="tab-panel" data-panel="cart" <?= $isWishTab ? 'hidden' : '' ?>>

            <?php if (empty($cart)): ?>

                <div class="empty-box">
                    <?= icon('bag', 32) ?>
                    <p>Keranjang masih kosong.</p>
                    <a class="btn" href="<?= site_url('produk') ?>">Mulai Belanja</a>
                </div>

            <?php else: ?>

                <div class="cart-layout">

                    <section class="cart-list">
                        <label class="cart-head">
                            <input type="checkbox" id="select-all" checked>
                            <b>Pilih semua item</b>
                        </label>

                        <?php foreach ($cart as $key => $item): ?>
                            <?php
                            $isCustom = $item['type'] === 'custom';
                            $thumb    = $thumbOf($item);
                            ?>
                            <article class="cart-row"
                                     data-row
                                     data-price="<?= $item['price'] ?>"
                                     data-qty="<?= $item['qty'] ?>"
                                     data-url="<?= site_url('keranjang/ubah/' . $key) ?>">

                                <input type="checkbox"
                                       class="pick"
                                       name="selected[]"
                                       value="<?= esc($key) ?>"
                                       form="select-form"
                                       aria-label="Pilih <?= esc($item['name']) ?>"
                                       checked>

                                <div class="cart-thumb <?= $thumb ? '' : 'no-photo' ?>"
                                     <?= $thumb ? 'style="background-image: url(' . $thumb . ')"' : '' ?>>
                                    <?php if (! $thumb): ?>
                                        <?= icon('cake', 28) ?>
                                    <?php endif ?>
                                </div>

                                <div class="cart-info">
                                    <?php if ($isCustom): ?>
                                        <span class="chip on">Custom Cake</span>
                                    <?php endif ?>

                                    <h3><?= esc($item['name']) ?></h3>

                                    <?php if ($isCustom): ?>
                                        <small>Tanggal acara: <?= esc($item['event_date']) ?></small>
                                        <small><?= esc($item['size']) ?> · <?= esc($item['flavor']) ?></small>

                                        <?php if (! empty($item['cake_text'])): ?>
                                            <small>Tulisan: "<?= esc($item['cake_text']) ?>"</small>
                                        <?php endif ?>

                                        <?php if (! empty($item['design'])): ?>
                                            <small>Desain: <?= esc(mb_strimwidth($item['design'], 0, 80, '…')) ?></small>
                                        <?php endif ?>
                                    <?php else: ?>
                                        <?php if (! empty($item['variant'])): ?>
                                            <small>Ukuran: <?= esc($item['variant']) ?></small>
                                        <?php endif ?>
                                    <?php endif ?>

                                    <p class="cart-price" data-line><?= rupiah($item['price'] * $item['qty']) ?></p>
                                </div>

                                <div class="cart-actions">
                                    <?php if ($isCustom): ?>
                                        <a class="btn ghost small" href="<?= site_url('custom-cake?ubah=' . $key) ?>">Ubah</a>
                                    <?php else: ?>
                                        <div class="stepper"
                                             data-stepper
                                             data-min="1"
                                             data-max="<?= $limits[$key] ?>">
                                            <button type="button" data-step="-1" aria-label="Kurangi"><?= icon('minus', 16) ?></button>
                                            <input type="number" class="qty-input" value="<?= $item['qty'] ?>" readonly>
                                            <button type="button" data-step="1" aria-label="Tambah"><?= icon('plus', 16) ?></button>
                                        </div>
                                    <?php endif ?>

                                                                        <form class="delete-form"
                                          method="post"
                                          action="<?= site_url('keranjang/hapus/' . $key) ?>">
                                        <?= csrf_field() ?>

                                        <button class="icon-btn" aria-label="Hapus <?= esc($item['name']) ?>">
                                            <?= icon('trash', 20) ?>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach ?>
                    </section>


                    <aside class="panel cart-summary">
                        <form id="select-form" method="post" action="<?= site_url('keranjang/pilih') ?>">
                            <?= csrf_field() ?>

                            <h3>Ringkasan Belanja</h3>

                            <p class="summary-row">
                                <span>Subtotal</span>
                                <b id="sum-sub"><?= rupiah($subtotal) ?></b>
                            </p>
                            <p class="summary-row">
                                <span>Ongkir</span>
                                <span class="hint">Dihitung di checkout</span>
                            </p>
                            <p class="summary-row total">
                                <span>Total</span>
                                <b id="sum-total"><?= rupiah($subtotal) ?></b>
                            </p>

                            <p class="hint"><span id="sum-count"><?= $rowCount ?></span> item dipilih</p>

                                                        <?php if ($isGuest): ?>
                                <p class="hint">Kamu perlu masuk untuk checkout.</p>
                            <?php endif ?>

                            <button id="go-checkout" class="btn">
                                <?= $isGuest ? 'Masuk untuk Checkout' : 'Lanjut ke Checkout' ?>
                                <?= icon('arrow', 16) ?>
                            </button>

                            <a class="link" href="<?= site_url('produk') ?>">Lanjut Belanja</a>
                        </form>
                    </aside>

                </div>

            <?php endif ?>
        </div>


        <!-- Tab Wishlist -->
        <div class="tab-panel" data-panel="wishlist" <?= $isWishTab ? '' : 'hidden' ?>>

            <?php if ($isGuest): ?>

                <div class="empty-box">
                    <?= icon('heart', 32) ?>
                    <p>Masuk dulu untuk memakai wishlist.</p>
                    <div class="empty-actions">
                        <a class="btn" href="<?= site_url('masuk') ?>">Masuk</a>
                        <a class="btn ghost" href="<?= site_url('daftar') ?>">Daftar</a>
                    </div>
                </div>

            <?php elseif (empty($wishlist)): ?>

                <div class="empty-box">
                    <?= icon('heart', 32) ?>
                    <p>Wishlist kamu masih kosong.</p>
                    <a class="btn" href="<?= site_url('produk') ?>">Mulai Belanja</a>
                </div>

            <?php else: ?>

                <div class="grid3">
                    <?php foreach ($wishlist as $p): ?>
                        <?= view('partials/card', ['p' => $p, 'moveToCart' => true]) ?>
                    <?php endforeach ?>
                </div>

            <?php endif ?>
        </div>

    </div>


    <!-- Modal hapus item -->
    <div id="confirm" class="modal" hidden>
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
            <h3 id="confirm-title">Hapus item?</h3>
            <p>Apakah kamu yakin ingin menghapus item ini dari keranjang?</p>

            <form id="delete-form" method="post">
                <?= csrf_field() ?>

                <div class="modal-actions">
                    <button type="button" class="btn ghost" data-close>Batal</button>
                    <button class="btn">Hapus</button>
                </div>
            </form>
        </div>
    </div>

<?= $this->endSection() ?>


<?= $this->section('js') ?>
    <script src="<?= base_url('js/cart.js') ?>" defer></script>
<?= $this->endSection() ?>