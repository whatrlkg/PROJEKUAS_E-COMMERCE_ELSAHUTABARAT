<?php
$parts    = preg_split('/\s+/', trim($user['name'] ?? 'Member')) ?: ['M'];
$initials = mb_strtoupper(mb_substr($parts[0] ?? 'M', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
$points   = (int) ($user['points'] ?? 0);
$joined   = ! empty($user['created_at']) ? date('Y', strtotime($user['created_at'])) : null;

$errors    = session()->getFlashdata('field_errors') ?? [];
$openModal = session()->getFlashdata('open');

$activeCount = count($activeOrders);
$totalOrders = count($orders);

$menus = [
    'ringkasan' => ['Ringkasan', 'home'],
    'poin'      => ['Poin Saya', 'award'],
    'pesanan'   => ['Pesanan Saya', 'bag'],
    'profil'    => ['Profil & Alamat', 'user'],
    'wishlist'  => ['Wishlist', 'heart'],
];

$filters = [
    'all' => 'Semua', 'menunggu' => 'Menunggu Pembayaran', 'diproses' => 'Diproses',
    'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan',
];
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/checkout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pages/account.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="account-page" id="account-page">

    <nav class="acc-crumb" aria-label="Breadcrumb">
        <a href="<?= site_url('/') ?>">Beranda</a>
        <?= icon('chevron', 14) ?>
        <span>Akun Member</span>
    </nav>

    <!-- HEADER MEMBER -->
    <section class="acc-hero">
        <div class="acc-who">
            <span class="acc-avatar"><?= esc($initials) ?></span>
            <div>
                <div class="acc-tags">
                    <span class="acc-pill">Member</span>
                    <?php if ($joined): ?><small>Bergabung sejak <?= $joined ?></small><?php endif ?>
                </div>
                <h1><?= esc($user['name']) ?></h1>
                <p><?= esc($user['email']) ?></p>
            </div>
        </div>

        <div class="acc-hero-right">
            <a class="acc-points" href="<?= site_url('akun?tab=poin') ?>" aria-label="Lihat poin saya">
                <?= icon('award', 20) ?>
                <span><strong><?= number_format($points, 0, ',', '.') ?></strong><em>Poin</em></span>
            </a>
            <a class="acc-logout" href="<?= site_url('keluar') ?>">Keluar</a>
        </div>
    </section>

    <div class="acc-layout">

        <!-- MENU -->
        <aside class="acc-menu">
            <h4>Menu Akun</h4>
            <nav aria-label="Menu akun">
                <?php foreach ($menus as $key => [$label, $ico]): ?>
                    <a href="<?= site_url('akun?tab=' . $key) ?>"
                       class="<?= $tab === $key ? 'active' : '' ?>"
                       <?= $tab === $key ? 'aria-current="page"' : '' ?>>
                        <?= icon($ico, 20) ?>
                        <span><?= esc($label) ?></span>
                        <?= icon('chevron', 14) ?>
                    </a>
                <?php endforeach ?>
            </nav>
        </aside>

        <!-- ISI -->
        <section class="acc-main">
            <span class="acc-eyebrow">Akun Member</span>
            <h2><?= esc($menus[$tab][0]) ?></h2>
            <p class="acc-sub">Kelola informasi dan aktivitas akun Elivta Bakery kamu.</p>

            <?php if (in_array($tab, ['ringkasan', 'poin'], true)): ?>
                <div class="acc-stats">
                    <a class="stat mint" href="<?= site_url('akun?tab=poin') ?>">
                        <span>Saldo poin</span>
                        <strong><?= number_format($points, 0, ',', '.') ?> Poin</strong>
                        <small>100 poin = Rp10.000 diskon</small>
                    </a>

                    <div class="stat">
                        <span>Pesanan aktif</span>
                        <strong><?= $activeCount ?> Pesanan</strong>
                        <?php if ($activeCount === 1): ?>
                            <a href="<?= site_url('lacak/' . $activeOrders[0]['order_no']) ?>">Lacak sekarang →</a>
                        <?php elseif ($activeCount > 1): ?>
                            <a href="<?= site_url('akun?tab=pesanan') ?>">Lihat pesanan →</a>
                        <?php else: ?>
                            <a href="<?= site_url('produk') ?>">Belanja sekarang →</a>
                        <?php endif ?>
                    </div>

                    <div class="stat">
                        <span>Total pesanan</span>
                        <strong><?= $totalOrders ?> Pesanan</strong>
                        <small><?= $totalOrders > 0 ? 'Terima kasih sudah setia!' : 'Yuk mulai pesanan pertamamu' ?></small>
                    </div>
                </div>
            <?php endif ?>

            <!-- RINGKASAN: pesanan terbaru -->
            <?php if ($tab === 'ringkasan'): ?>
                <section class="acc-card">
                    <header class="acc-card-head">
                        <h3>Pesanan Terbaru</h3>
                        <a class="acc-more" href="<?= site_url('akun?tab=pesanan') ?>">Lihat semua</a>
                    </header>

                    <?php if (empty($recentOrders)): ?>
                        <div class="acc-empty">
                            <p>Belum ada pesanan.</p>
                            <a class="acc-btn solid" href="<?= site_url('produk') ?>">Jelajahi Produk</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <?= view('partials/account_order', ['order' => $order]) ?>
                        <?php endforeach ?>
                    <?php endif ?>
                </section>
            <?php endif ?>

            <!-- RINGKASAN + POIN: riwayat poin -->
            <?php if (in_array($tab, ['ringkasan', 'poin'], true)): ?>
                <section class="acc-card">
                    <header class="acc-card-head"><h3>Riwayat Poin</h3></header>

                    <?php if (empty($history)): ?>
                        <div class="acc-empty"><p>Belum ada aktivitas poin.</p></div>
                    <?php else: ?>
                        <div class="pt-list">
                            <?php foreach ($history as $log): ?>
                                <div class="pt-row">
                                    <span><?= tanggal($log['created_at']) ?></span>
                                    <b><?= esc($log['description']) ?></b>
                                    <em class="<?= (int) $log['points'] < 0 ? 'neg' : 'pos' ?>">
                                        <?= (int) $log['points'] > 0 ? '+' : '' ?><?= (int) $log['points'] ?>
                                    </em>
                                </div>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </section>
            <?php endif ?>

            <!-- PESANAN -->
            <?php if ($tab === 'pesanan'): ?>
                <section class="acc-card">
                    <header class="acc-card-head"><h3>Semua Pesanan</h3></header>

                    <?php if (empty($orders)): ?>
                        <div class="acc-empty">
                            <p>Belum ada pesanan.</p>
                            <a class="acc-btn solid" href="<?= site_url('produk') ?>">Jelajahi Produk</a>
                        </div>
                    <?php else: ?>
                        <?php if ($totalOrders > 1): ?>
                            <div class="acc-chips">
                                <?php foreach ($filters as $key => $label): ?>
                                    <button type="button" class="chip <?= $key === 'all' ? 'on' : '' ?>" data-filter="<?= $key ?>">
                                        <?= esc($label) ?>
                                    </button>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>

                        <?php foreach ($orders as $order): ?>
                            <?= view('partials/account_order', ['order' => $order]) ?>
                        <?php endforeach ?>

                        <div class="acc-empty" id="orders-empty" hidden><p>Tidak ada pesanan pada status ini.</p></div>
                    <?php endif ?>
                </section>
            <?php endif ?>

            <!-- PROFIL & ALAMAT -->
            <?php if ($tab === 'profil'): ?>
                <section class="acc-card">
                    <header class="acc-card-head"><h3>Profil Saya</h3></header>

                    <form class="acc-form" action="<?= site_url('akun/profil') ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="f">
                            <label for="p-name">Nama lengkap</label>
                            <input id="p-name" name="name" maxlength="100" autocomplete="name"
                                   value="<?= esc(old('name', $user['name'])) ?>" required>
                            <?php if (! empty($errors['name'])): ?><small class="f-err"><?= esc($errors['name']) ?></small><?php endif ?>
                        </div>

                        <div class="f">
                            <label for="p-phone">Nomor HP</label>
                            <input id="p-phone" name="phone" type="tel" inputmode="numeric" maxlength="20"
                                   autocomplete="tel" placeholder="081234567890"
                                   value="<?= esc(old('phone', $user['phone'])) ?>" required>
                            <?php if (! empty($errors['phone'])): ?><small class="f-err"><?= esc($errors['phone']) ?></small><?php endif ?>
                        </div>

                        <div class="f">
                            <label for="p-email">Email</label>
                            <input id="p-email" name="email" type="email" maxlength="100" autocomplete="email"
                                   value="<?= esc(old('email', $user['email'])) ?>" required>
                            <?php if (! empty($errors['email'])): ?><small class="f-err"><?= esc($errors['email']) ?></small><?php endif ?>
                        </div>

                        <div class="acc-actions">
                            <button class="acc-btn solid" type="submit">Simpan Perubahan</button>
                            <button class="acc-link" type="button" data-open="password-modal">Ganti Password</button>
                        </div>
                    </form>
                </section>

                <section class="acc-card">
                    <header class="acc-card-head">
                        <h3>Alamat Tersimpan</h3>
                        <button class="acc-btn line" type="button" data-add-address>Tambah Alamat</button>
                    </header>

                    <?php if (empty($addresses)): ?>
                        <div class="acc-empty"><p>Belum ada alamat. Tambahkan agar checkout lebih cepat.</p></div>
                    <?php else: ?>
                        <?php foreach ($addresses as $a): ?>
                            <article class="addr <?= $a['is_default'] ? 'is-default' : '' ?>">
                                <strong><?= esc($a['label']) ?><?= $a['is_default'] ? ' • Alamat Utama' : '' ?></strong>
                                <p><?= esc($a['address']) ?>, <?= esc($a['district']) ?>, <?= esc($a['city']) ?> <?= esc($a['postal_code']) ?></p>
                                <small><?= esc($a['recipient']) ?> · <?= esc($a['phone']) ?><?= ! empty($a['note']) ? ' · ' . esc($a['note']) : '' ?></small>

                                <div class="addr-actions">
                                    <button type="button" class="acc-link sm" data-edit="<?= esc(json_encode($a), 'attr') ?>">Edit</button>

                                    <form action="<?= site_url('alamat/hapus/' . $a['id']) ?>" method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="back" value="akun">
                                        <button class="acc-link sm" type="submit">Hapus</button>
                                    </form>

                                    <?php if (! $a['is_default']): ?>
                                        <form action="<?= site_url('alamat/utama/' . $a['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="back" value="akun">
                                            <button class="acc-link sm" type="submit">Set sebagai default</button>
                                        </form>
                                    <?php endif ?>
                                </div>
                            </article>
                        <?php endforeach ?>
                    <?php endif ?>
                </section>

                <!-- Modal ganti password -->
                <div class="modal" id="password-modal" <?= $openModal === 'password-modal' ? '' : 'hidden' ?>>
                    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="pw-title">
                        <h3 id="pw-title">Ganti Password</h3>
                        <p>Gunakan password baru minimal 8 karakter.</p>

                        <form class="acc-form" action="<?= site_url('akun/password') ?>" method="post">
                            <?= csrf_field() ?>

                            <?php foreach ([
                                ['current',  'pw-current', 'Password saat ini',       'current-password'],
                                ['password', 'pw-new',     'Password baru',           'new-password'],
                                ['confirm',  'pw-confirm', 'Konfirmasi password baru', 'new-password'],
                            ] as [$name, $id, $label, $auto]): ?>
                                <div class="f">
                                    <label for="<?= $id ?>"><?= $label ?></label>
                                    <div class="pass">
                                        <input id="<?= $id ?>" type="password" name="<?= $name ?>"
                                               autocomplete="<?= $auto ?>" <?= $name !== 'current' ? 'minlength="8"' : '' ?> required>
                                        <button type="button" class="pass-eye" data-eye aria-label="Tampilkan password">
                                            <span class="eye-on"><?= icon('eye', 18) ?></span>
                                            <span class="eye-off" hidden><?= icon('eye-off', 18) ?></span>
                                        </button>
                                    </div>
                                    <?php if (! empty($errors[$name])): ?><small class="f-err"><?= esc($errors[$name]) ?></small><?php endif ?>
                                </div>
                            <?php endforeach ?>

                            <div class="modal-actions">
                                <button type="button" class="btn ghost" data-close>Batal</button>
                                <button class="btn">Ganti Password</button>
                            </div>
                        </form>
                    </div>
                </div>

                <?= view('partials/address_modal', ['user' => $user, 'back' => 'akun']) ?>
            <?php endif ?>

            <!-- WISHLIST -->
            <?php if ($tab === 'wishlist'): ?>
                <?php if (empty($wishlist)): ?>
                    <section class="acc-card">
                        <div class="acc-empty">
                            <p>Wishlist masih kosong. Simpan produk favoritmu di sini.</p>
                            <a class="acc-btn solid" href="<?= site_url('produk') ?>">Jelajahi Produk</a>
                        </div>
                    </section>
                <?php else: ?>
                    <div class="wl-grid">
                        <?php foreach ($wishlist as $item): ?>
                            <article class="wl-card">
                                <a class="wl-photo" href="<?= site_url('produk/' . $item['product_id']) ?>">
                                    <?php if (! empty($item['image'])): ?>
                                        <img src="<?= base_url('uploads/' . $item['image']) ?>" alt="<?= esc($item['name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <span>ELIVTA</span>
                                    <?php endif ?>
                                </a>
                                <div class="wl-body">
                                    <small><?= esc($item['category'] ?? '') ?></small>
                                    <h3><a href="<?= site_url('produk/' . $item['product_id']) ?>"><?= esc($item['name']) ?></a></h3>
                                    <strong><?= rupiah($item['price']) ?></strong>

                                    <div class="wl-actions">
                                        <?php if ((int) $item['stock'] > 0): ?>
                                            <form action="<?= site_url('wishlist/pindah/' . $item['product_id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="back" value="akun">
                                                <button class="acc-btn solid sm" type="submit">Ke Keranjang</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="acc-sold">Stok habis</span>
                                        <?php endif ?>

                                        <form action="<?= site_url('wishlist/hapus/' . $item['product_id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="back" value="akun">
                                            <button class="acc-link sm" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            <?php endif ?>

        </section>
    </div>

    <!-- Modal batalkan pesanan -->
    <?php if (in_array($tab, ['ringkasan', 'pesanan'], true)): ?>
        <div class="modal" id="cancel-modal" hidden>
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="cancel-title">
                <h3 id="cancel-title">Batalkan Pesanan?</h3>
                <p>Pesanan <b id="cancel-no"></b> akan dibatalkan. Stok dan poin yang terpakai dikembalikan.</p>
                <form id="cancel-form" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-actions">
                        <button type="button" class="btn ghost" data-close>Tidak</button>
                        <button class="btn">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
    <script src="<?= base_url('js/account.js') ?>" defer></script>
    <?php if ($tab === 'profil'): ?>
        <script src="<?= base_url('js/address.js') ?>" defer></script>
    <?php endif ?>
<?= $this->endSection() ?>