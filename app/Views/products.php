<?php
$categories = ['Semua', 'Roti', 'Kue', 'Pastry', 'Kue Kering'];

$sorts = [
    'terlaris' => 'Terlaris',
    'terbaru'  => 'Terbaru',
    'termurah' => 'Harga Terendah',
    'termahal' => 'Harga Tertinggi',
];
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/shop.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <div class="page-head">
        <p class="crumb">Beranda &gt; Produk</p>
        <h1>Semua Produk</h1>
    </div>

    <form class="bar" method="get" action="<?= site_url('produk') ?>">
        <input type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari produk">
        <input type="hidden" name="kategori" value="<?= esc($cat) ?>">

        <select name="urut" onchange="this.form.submit()">
            <?php foreach ($sorts as $value => $label): ?>
                <option value="<?= $value ?>" <?= $sort === $value ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endforeach ?>
        </select>

        <button class="btn">Cari</button>
    </form>

    <div class="chips">
        <?php foreach ($categories as $name): ?>
            <?php $url = site_url('produk') . '?' . http_build_query(['kategori' => $name, 'urut' => $sort, 'q' => $q]); ?>
            <a class="chip <?= $cat === $name ? 'on' : '' ?>" href="<?= $url ?>">
                <?= $name ?>
            </a>
        <?php endforeach ?>
    </div>

    <p class="result-info">Menampilkan <?= count($items) ?> produk</p>

    <?php if (empty($items)): ?>
        <div class="empty-box">
            <?= icon('cake', 32) ?>
            <p>Produk tidak ditemukan.</p>
            <a class="btn" href="<?= site_url('produk') ?>">Lihat Semua Produk</a>
        </div>
    <?php else: ?>
        <div class="grid3">
            <?php foreach ($items as $p): ?>
                <?= view('partials/card', ['p' => $p]) ?>
            <?php endforeach ?>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <?= $pager->links() ?>
        <?php endif ?>
    <?php endif ?>

<?= $this->endSection() ?>