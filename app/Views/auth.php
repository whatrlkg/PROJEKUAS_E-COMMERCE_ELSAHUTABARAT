<?php
$isRegister = $mode === 'daftar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isRegister ? 'Daftar' : 'Masuk' ?> | Elivta Bakery</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Playfair+Display:wght@400;600&display=swap">
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/components.css') ?>">
        <link rel="stylesheet" href="<?= base_url('css/toast.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pages/auth.css') ?>">
</head>
<body>

    <?php foreach (['ok' => 'ok', 'error' => 'err'] as $key => $class): ?>
        <?php if (session($key)): ?>
            <div class="toast <?= $class ?>" role="status">
                <span><?= esc(session($key)) ?></span>
                <button type="button" class="toast-x" aria-label="Tutup">×</button>
            </div>
        <?php endif ?>
    <?php endforeach ?>

    <main class="auth">

        <!-- Sisi kiri: foto -->
        <aside class="auth-hero" style="--hero: url(<?= base_url('img/login.jpg') ?>)">
            <a class="auth-back" href="<?= site_url('/') ?>">
                <?= icon('arrow', 16) ?>
                Kembali ke toko
            </a>

            <div class="auth-hero-text">
                <h1>Manisnya momen, dibuat sepenuh hati.</h1>
                <p>Kue fresh dan custom cake premium dari Medan.</p>
            </div>
        </aside>

        <!-- Sisi kanan: kartu -->
        <section class="auth-side">
            <div class="auth-card" data-tabs>

                <div class="auth-brand">
                    <span class="auth-logo" style="background-image: url(<?= base_url('img/logo.png') ?>)"></span>
                    <div>
                        <b>Elivta Bakery</b>
                        <small>MEMBER AREA</small>
                    </div>
                </div>

                <div class="tabs auth-tabs">
                    <button type="button" class="tab <?= $isRegister ? '' : 'on' ?>"
                            data-tab="masuk" data-url="<?= site_url('masuk') ?>">Masuk</button>
                    <button type="button" class="tab <?= $isRegister ? 'on' : '' ?>"
                            data-tab="daftar" data-url="<?= site_url('daftar') ?>">Daftar</button>
                </div>


                <!-- Masuk -->
                <div class="tab-panel" data-panel="masuk" <?= $isRegister ? 'hidden' : '' ?>>
                    <h2>Selamat datang kembali</h2>
                    <p class="lead">Masuk untuk melanjutkan pengalaman manismu.</p>

                    <form class="auth-form" method="post" action="<?= site_url('masuk') ?>">
                        <?= csrf_field() ?>

                        <label class="field">
                            <span>Email / Nomor HP</span>
                            <input name="identity"
                                   value="<?= esc(old('identity')) ?>"
                                   placeholder="contoh@email.com"
                                   autocomplete="username"
                                   required>
                        </label>

                        <label class="field">
                            <span>Password</span>
                            <div class="pw">
                                <input type="password" name="password" placeholder="Minimal 8 karakter"
                                       autocomplete="current-password" required>
                                <button type="button" class="pw-toggle" aria-label="Tampilkan password">
                                    <span class="eye-show"><?= icon('eye', 20) ?></span>
                                    <span class="eye-hide" hidden><?= icon('eye-off', 20) ?></span>
                                </button>
                            </div>
                        </label>

                        <p class="row-end"><a href="<?= site_url('lupa-password') ?>">Lupa password?</a></p>

                        <button class="btn block">
                            Masuk
                            <?= icon('arrow', 16) ?>
                        </button>
                    </form>

                    <p class="divider"><span>atau</span></p>

                    <a class="btn ghost block" href="<?= site_url('produk') ?>">Lanjut sebagai Tamu</a>

                    <p class="switch-line">
                        Belum punya akun?
                        <a href="#" data-switch="daftar">Daftar</a>
                    </p>
                </div>


                <!-- Daftar -->
                <div class="tab-panel" data-panel="daftar" <?= $isRegister ? '' : 'hidden' ?>>
                    <h2>Buat akun baru</h2>
                    <p class="lead">Daftar dan kumpulkan poin di setiap pembelian.</p>

                    <form class="auth-form" method="post" action="<?= site_url('daftar') ?>">
                        <?= csrf_field() ?>

                        <label class="field">
                            <span>Nama lengkap</span>
                            <input name="name" value="<?= esc(old('name')) ?>" autocomplete="name" required>
                        </label>

                        <label class="field">
                            <span>Email</span>
                            <input type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required>
                        </label>

                        <label class="field">
                            <span>Nomor HP</span>
                            <input name="phone" value="<?= esc(old('phone')) ?>" inputmode="tel" autocomplete="tel" required>
                        </label>

                        <label class="field">
                            <span>Password</span>
                            <div class="pw">
                                <input id="reg-password" type="password" name="password" minlength="8"
                                       placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                <button type="button" class="pw-toggle" aria-label="Tampilkan password">
                                    <span class="eye-show"><?= icon('eye', 20) ?></span>
                                    <span class="eye-hide" hidden><?= icon('eye-off', 20) ?></span>
                                </button>
                            </div>
                        </label>

                        <div id="meter" class="meter" data-level="0"><i></i><i></i><i></i><i></i></div>
                        <p id="meter-text" class="meter-text">Gunakan huruf besar, angka, dan simbol agar lebih kuat</p>

                        <label class="field">
                            <span>Konfirmasi password</span>
                            <input id="reg-confirm" type="password" name="confirm" autocomplete="new-password" required>
                        </label>
                        <p id="confirm-msg" class="meter-text" hidden>Password belum sama</p>

                        <label class="terms">
                            <input type="checkbox" name="terms" value="1" required>
                            Saya setuju dengan Syarat &amp; Ketentuan
                        </label>

                        <button class="btn block">
                            Daftar
                            <?= icon('arrow', 16) ?>
                        </button>
                    </form>

                    <p class="switch-line">
                        Sudah punya akun?
                        <a href="#" data-switch="masuk">Masuk</a>
                    </p>
                </div>

            </div>
        </section>

    </main>

    <script src="<?= base_url('js/app.js') ?>" defer></script>
    <script src="<?= base_url('js/auth.js') ?>" defer></script>
</body>
</html>