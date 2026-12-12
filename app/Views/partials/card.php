<?php
$moveToCart   = $moveToCart ?? false;
$isOut        = $p['stock'] < 1;
$inWish       = in_array((int) $p['id'], wishlist_ids(), true);
$hasRating    = $p['rating'] > 0;
$needsVariant = trim((string) ($p['variants'] ?? '')) !== '';
$detailUrl    = site_url('produk/' . $p['id']);
$photoCss     = $p['image']
    ? 'background-image: url(' . base_url('uploads/' . $p['image']) . ')'
    : '';
?>
<article class="card">

    <a class="img <?= $isOut ? 'gray' : '' ?> <?= $p['image'] ? '' : 'no-photo' ?>"
       href="<?= $detailUrl ?>"
       style="<?= $photoCss ?>">

        <?php if (! $p['image']): ?>
            <?= icon('cake', 40) ?>
        <?php endif ?>

        <?php if ($hasRating): ?>
            <span class="badge">
                <?= icon('star', 12) ?>
                <?= $p['rating'] ?>
            </span>
        <?php endif ?>

        <?php if ($isOut): ?>
            <span class="badge habis">Habis</span>
        <?php endif ?>
    </a>

    <form class="heart-form" method="post" action="<?= site_url('wishlist/toggle') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">

        <button class="heart <?= $inWish ? 'on' : '' ?>" aria-label="Wishlist">
            <?= icon('heart', 16) ?>
        </button>
    </form>

    <div class="body">
        <h3 class="clamp"><?= esc($p['name']) ?></h3>

        <div class="meta">
            <span class="price"><?= rupiah($p['price']) ?></span>
            <small>Terjual <?= (int) $p['sold'] ?></small>
        </div>

        <div class="row">
            <a class="btn ghost" href="<?= $detailUrl ?>">Detail</a>

            <?php if ($needsVariant && ! $isOut): ?>
                <a class="btn" href="<?= $detailUrl ?>#add-form">
                    <?= icon('cart', 16) ?>
                    Keranjang
                </a>
            <?php else: ?>
                <form method="post"
                      action="<?= site_url($moveToCart ? 'wishlist/pindah/' . $p['id'] : 'keranjang/tambah') ?>">
                    <?= csrf_field() ?>

                    <?php if (! $moveToCart): ?>
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                    <?php endif ?>

                    <button class="btn"
                            title="<?= $moveToCart ? 'Pindah ke keranjang' : 'Tambah ke keranjang' ?>"
                            <?= $isOut ? 'disabled' : '' ?>>
                        <?= icon('cart', 16) ?>
                        Keranjang
                    </button>
                </form>
            <?php endif ?>
        </div>
    </div>

</article>