<?php
helper('elivta');

$isLoggedIn = session()->has('user_id');
$userName   = session('user_name');
$waLink     = 'https://wa.me/6281234567890';
$logoCss    = 'background-image: url(' . base_url('img/logo.png') . ')';
$wishUrl    = $isLoggedIn ? site_url('keranjang?tab=wishlist') : site_url('masuk');

$navLinks = [
    'Beranda'     => '/',
    'Produk'      => 'produk',
    'Custom Cake' => 'custom-cake',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Elivta Bakery') ?> | Elivta Bakery</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@400;600&display=swap">
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/layout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/toast.css') ?>">
    <?= $this->renderSection('css') ?>
</head>
<body>

    <div class="strip">
        Selamat datang! Nikmati promo spesial hingga 30%
    </div>

    <nav class="nav">
        <div class="wrap nav-in">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="mark" style="<?= $logoCss ?>"></span>
                Elivta Bakery
            </a>

            <input id="menu-toggle" class="menu-toggle" type="checkbox" aria-label="Buka menu">

            <div class="links">
                <?php foreach ($navLinks as $label => $path): ?>
                    <a href="<?= site_url($path) ?>"><?= $label ?></a>
                <?php endforeach ?>

                <a class="mobile-only" href="<?= $wishUrl ?>">Wishlist</a>

                <?php if ($isLoggedIn): ?>
                    <a class="mobile-only" href="<?= site_url('akun') ?>">Akun Saya</a>
                    <a class="mobile-only" href="<?= site_url('keluar') ?>">Keluar</a>
                <?php else: ?>
                    <a class="mobile-only" href="<?= site_url('masuk') ?>">Masuk / Daftar</a>
                <?php endif ?>
            </div>

            <label class="backdrop" for="menu-toggle"></label>

            <div class="icons">
                <a class="desk" href="<?= site_url('produk') ?>" aria-label="Cari">
                    <?= icon('search') ?>
                </a>
<a class="desk cartlink"
   href="<?= $wishUrl ?>"
   aria-label="Wishlist">

    <?= icon('heart') ?>

    <?php if (wishlist_count() > 0): ?>
        <b><?= wishlist_count() ?></b>
    <?php endif ?>
</a>

                <a class="cartlink" href="<?= site_url('keranjang') ?>" aria-label="Keranjang">
                    <?= icon('bag') ?>
                    <?php if (cart_count() > 0): ?>
                        <b><?= cart_count() ?></b>
                    <?php endif ?>
                </a>

                <a class="desk"
                   href="<?= site_url($isLoggedIn ? 'akun' : 'masuk') ?>"
                   <?= $isLoggedIn ? 'title="' . esc($userName) . '" aria-label="Akun saya"' : '' ?>>
                    <?= icon('user') ?>
                    <?php if (! $isLoggedIn): ?>akun<?php endif ?>
                </a>

                <label class="burger" for="menu-toggle">
                    <span class="burger-open"><?= icon('menu', 24) ?></span>
                    <span class="burger-close"><?= icon('close', 24) ?></span>
                </label>
            </div>
        </div>
    </nav>

    <?php foreach (['ok' => 'ok', 'error' => 'err'] as $key => $class): ?>
        <?php if (session($key)): ?>
            <div class="toast <?= $class ?>" role="status">
                <span><?= esc(session($key)) ?></span>

                <?php if ($key === 'ok' && session('link')): ?>
                    <a href="<?= esc(session('link')[1]) ?>"><?= esc(session('link')[0]) ?></a>
                <?php endif ?>

                <button type="button" class="toast-x" aria-label="Tutup">×</button>
            </div>
        <?php endif ?>
    <?php endforeach ?>

    <?= $this->renderSection('hero') ?>

    <main class="wrap">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->renderSection('after') ?>

    <footer class="foot">
        <div class="wrap cols">
            <div>
                <a class="brand" href="<?= site_url('/') ?>">
                    <span class="mark" style="<?= $logoCss ?>"></span>
                    Elivta Bakery
                </a>
                <p>Setiap kue dibuat dengan cinta dan bahan terbaik.</p>
                <p class="flinks">
                    <a href="<?= site_url('produk') ?>">Produk</a>
                    <a href="<?= site_url('custom-cake') ?>">Custom Cake</a>
                    <a href="<?= site_url($isLoggedIn ? 'akun' : 'masuk') ?>">Akun Member</a>
                </p>
            </div>

            <div>
                <h4>Hubungi Kami</h4>
                <p class="ct">
                    <?= icon('chat', 18) ?>
                    <span>
                        <b>WhatsApp</b><br>
                        <a href="<?= $waLink ?>">0812 3456 7890</a>
                    </span>
                </p>
                <p class="ct">
                    <?= icon('mail', 18) ?>
                    <span>
                        <b>Email</b><br>
                        hello@elivtabakery.id
                    </span>
                </p>
            </div>

            <div>
                <h4>Lokasi Kami</h4>
                <p class="ct">
                    <?= icon('pin', 18) ?>
                    <span>
                        Jl. Setia Budi No. 88, Medan<br>
                        <b>Buka setiap hari, 08.00–20.00</b>
                    </span>
                </p>
            </div>
        </div>

        <p class="copy">© 2026 Elivta Bakery. Dibuat manis di Medan.</p>
    </footer>

    <a class="chat" href="<?= $waLink ?>" target="_blank" rel="noopener" aria-label="Chat Toko">
        <?= icon('chat', 20) ?>
        <span class="chat-label">Chat Toko</span>
    </a>

    <script src="<?= base_url('js/app.js') ?>" defer></script>
    <?= $this->renderSection('js') ?>

</body>
</html>