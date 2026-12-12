<?php
$features = [
    ['icon' => 'sparkle', 'title' => 'Segar Setiap Hari',           'text' => 'Produk dibuat dengan bahan pilihan dan disiapkan setiap hari.'],
    ['icon' => 'cake',    'title' => 'Custom Cake Sesuai Acara',    'text' => 'Sesuaikan kue dengan tema dan momen spesialmu.'],
    ['icon' => 'award',   'title' => 'Poin Member Setiap Belanja',  'text' => 'Dapatkan poin dari setiap pembelian sebagai member.'],
];

$steps = [
    ['icon' => 'bag',    'title' => 'Pilih Produk'],
    ['icon' => 'cart',   'title' => 'Checkout'],
    ['icon' => 'wallet', 'title' => 'Bayar'],
    ['icon' => 'truck',  'title' => 'Pesanan Diantar'],
];
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/home.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('hero') ?>
    <section class="hero">
        <div class="hero-bg"
             style="background-image: url(<?= base_url('img/hero.jpg') ?>)"></div>

        <div class="wrap">
            <div class="hero-txt">
                <span class="chip mint">Promo Spesial Hari Ini</span>
                <h1>Kue Premium, Diskon Hingga 30%</h1>
                <p>Dapatkan pengalaman terbaik untuk kue favorit kamu. Hanya hari ini!</p>

                <div class="hero-btn">
                    <a class="btn" href="<?= site_url('produk') ?>">
                        Belanja Sekarang
                        <?= icon('arrow', 16) ?>
                    </a>
                    <a class="btn white" href="<?= site_url('custom-cake') ?>">
                        Pesan Custom Cake
                    </a>
                </div>
            </div>
        </div>
    </section>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <div class="sec-title">
        <h2>Kenapa Elivta Bakery?</h2>
        <p>Kebahagiaan kecil yang selalu dibuat istimewa.</p>
    </div>

    <div class="grid3">
        <?php foreach ($features as $f): ?>
            <div class="feat">
                <div class="ic"><?= icon($f['icon'], 22) ?></div>
                <h3><?= $f['title'] ?></h3>
                <p><?= $f['text'] ?></p>
            </div>
        <?php endforeach ?>
    </div>


    <div class="head">
        <div>
            <small class="eyebrow">FAVORIT PELANGGAN</small>
            <h2>Produk Terlaris</h2>
        </div>
        <a class="more" href="<?= site_url('produk') ?>">
            Lihat Semua
            <?= icon('arrow', 16) ?>
        </a>
    </div>

    <?php if (empty($best)): ?>
        <div class="empty-box">
            <?= icon('cake', 32) ?>
            <p>Produk akan segera hadir.</p>
        </div>
    <?php else: ?>
        <div class="grid3">
            <?php foreach ($best as $p): ?>
                <?= view('partials/card', ['p' => $p]) ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>


    <div class="sec-title left">
        <h2>Custom Cake untuk Momen Spesialmu</h2>
        <p>Kami buat kue sesuai impianmu dari desain, ukuran, rasa, hingga tulisan.</p>
    </div>

   <?php
$customCakes = [
    'cartoon-birthday-cake.jpg',
    'floral-birthday-cake.jpg',
    'vintage-heart-cake.jpg',
    'two-tier-celebration-cake.jpg',
];
?>

<div class="grid4">
    <?php foreach ($customCakes as $cake): ?>
        <a class="photo"
           href="<?= site_url('custom-cake') ?>"
           style="background-image: url('<?= base_url('img/custom/' . $cake) ?>')">
        </a>
    <?php endforeach ?>
</div>  

    <p class="cta-row">
        <a class="btn" href="<?= site_url('custom-cake') ?>">
            Pesan Custom Cake
            <?= icon('arrow', 16) ?>
        </a>
    </p>

<?= $this->endSection() ?>


<?= $this->section('after') ?>

    <section class="steps-sec">
        <div class="wrap">
            <div class="sec-title">
                <h2>Cara Pesan</h2>
                <p>Empat langkah mudah, lalu nikmati manisnya.</p>
            </div>

            <div class="steps4">
                <?php foreach ($steps as $i => $s): ?>
                    <div class="st">
                        <?= icon($s['icon'], 24) ?>
                        <small>LANGKAH <?= $i + 1 ?></small>
                        <b><?= $s['title'] ?></b>
                    </div>

                    <?php if ($i < count($steps) - 1): ?>
                        <span class="sep"><?= icon('chevron', 16) ?></span>
                    <?php endif ?>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <div class="wrap">
        <section class="member">
            <div>
                <small class="eyebrow light">HADIAH UNTUKMU</small>
                <h2>Jadi Member Elivta</h2>
                <p>Daftar dan kumpulkan poin di setiap pembelian. <b>100 poin = Rp10.000 diskon.</b></p>
            </div>
            <a class="btn white" href="<?= site_url('daftar') ?>">
                Daftar Sekarang
                <?= icon('arrow', 16) ?>
            </a>
        </section>
    </div>

<?= $this->endSection() ?>