<?php
$points    = (int) $user['points'];
$canRedeem = $points >= 100;
$inMedan   = fn (?array $a) => $a && stripos($a['city'], 'medan') !== false;
$fullLine  = fn (array $a) => $a['address'] . ', ' . $a['district'] . ', ' . $a['city'] . ' ' . $a['postal_code'];
$instanOk  = ! $hasCustom && (! $selected || $inMedan($selected));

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
    <link rel="stylesheet" href="<?= base_url('css/pages/checkout.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <ol class="progress">
        <li class="done">
            <a href="<?= site_url('keranjang') ?>"><?= icon('check', 14) ?> Keranjang</a>
        </li>
        <li class="line"></li>
        <li class="now"><span>2</span> Checkout</li>
        <li class="line"></li>
        <li><span>3</span> Pembayaran</li>
    </ol>

    <div class="page-head">
        <h1>Checkout</h1>
        <p class="hint">Periksa detail pesananmu sebelum melanjutkan pembayaran.</p>
    </div>

    <form id="checkout-form"
          class="checkout"
          method="post"
          data-subtotal="<?= $sub ?>"
          data-points="<?= $points ?>"
          data-custom="<?= $hasCustom ? 1 : 0 ?>"
          data-city="<?= esc($selected['city'] ?? '') ?>"
          data-voucher-url="<?= site_url('checkout/voucher') ?>"
          data-token-name="<?= csrf_token() ?>"
          data-token-hash="<?= csrf_hash() ?>">

        <?= csrf_field() ?>
        <input type="hidden" id="address-id" name="address_id" value="<?= $selected['id'] ?? '' ?>">
        <input type="hidden" id="voucher-code" name="voucher" value="">

        <div class="checkout-main">

            <!-- Alamat -->
            <section class="box">
                <header class="box-head">
                    <span class="box-icon"><?= icon('pin', 20) ?></span>
                    <div>
                        <h2>Alamat Pengiriman</h2>
                        <p>Pastikan alamat penerima sudah benar.</p>
                    </div>

                    <?php if ($addresses): ?>
                        <button type="button" class="link-btn" data-open="address-picker">Ubah</button>
                    <?php endif ?>
                </header>

                <div id="address-card" class="address-card" <?= $selected ? '' : 'hidden' ?>>
                    <b id="ac-title"><?= esc(($selected['label'] ?? '') . ' • ' . ($selected['recipient'] ?? '')) ?></b>
                    <span id="ac-phone"><?= esc($selected['phone'] ?? '') ?></span>
                    <span id="ac-line"><?= $selected ? esc($fullLine($selected)) : '' ?></span>
                    <small id="ac-default" class="tag" <?= ! empty($selected['is_default']) ? '' : 'hidden' ?>>Alamat Utama</small>
                </div>

                <p id="address-empty" class="address-empty" <?= $selected ? 'hidden' : '' ?>>
                    Kamu belum punya alamat pengiriman.
                </p>

                <button type="button" class="btn ghost" data-add-address>+ Tambah Alamat Baru</button>

                <label class="field note-field">
                    <span>Catatan untuk kurir (opsional)</span>
                    <input name="courier_note" maxlength="255" placeholder="Contoh: titip di satpam">
                </label>
            </section>


            <!-- Pengiriman -->
            <section class="box">
                <header class="box-head">
                    <span class="box-icon"><?= icon('truck', 20) ?></span>
                    <div>
                        <h2>Metode Pengiriman</h2>
                        <p>Pilih kurir sesuai kebutuhan pesanan.</p>
                    </div>
                </header>

                <label class="opt-card <?= $instanOk ? '' : 'off' ?>">
                    <input type="radio" name="shipping" value="instan"
                           data-cost="<?= $ship['instan'] ?>"
                           <?= $instanOk ? 'checked' : 'disabled' ?>>
                    <span class="opt-icon"><?= icon('truck', 20) ?></span>
                    <span class="opt-body">
                        <b>Kurir Instan (Gojek/Grab)</b>
                        <small>Area Medan • Estimasi 1–2 jam</small>
                    </span>
                    <span class="opt-price"><?= rupiah($ship['instan']) ?></span>
                </label>

                <label class="opt-card">
                    <input type="radio" name="shipping" value="reguler"
                           data-cost="<?= $ship['reguler'] ?>"
                           <?= $instanOk ? '' : 'checked' ?>>
                    <span class="opt-icon"><?= icon('truck', 20) ?></span>
                    <span class="opt-body">
                        <b>Kurir Reguler</b>
                        <small>Custom cake / luar kota • 2–3 hari</small>
                    </span>
                    <span class="opt-price"><?= rupiah($ship['reguler']) ?></span>
                </label>

                <p id="instan-note" class="hint" <?= $instanOk ? 'hidden' : '' ?>>
                    Kurir Instan hanya untuk produk harian dengan alamat di Medan.
                </p>

                <?php if ($hasCustom): ?>
                    <div class="delivery-box">
                        <b>Dikirim sesuai tanggal acara</b>

                        <?php foreach ($customItems as $item): ?>
                            <p><?= esc($item['name']) ?> — acara <?= date('d/m/Y', strtotime($item['event_date'])) ?></p>
                        <?php endforeach ?>

                        <label class="field">
                            <span>Jam pengiriman</span>
                            <select name="delivery_slot" required>
                                <option value="">Pilih jam pengiriman</option>
                                <?php foreach ($slots as $slot): ?>
                                    <option><?= $slot ?></option>
                                <?php endforeach ?>
                            </select>
                        </label>
                    </div>
                <?php endif ?>
            </section>


            <!-- Poin -->
            <section class="box">
                <header class="box-head">
                    <span class="box-icon"><?= icon('award', 20) ?></span>
                    <div>
                        <h2>Tukar Poin</h2>
                        <p>
                            Poin kamu: <b><?= $points ?></b>
                            <span id="points-note"></span>
                        </p>
                        <?php if (! $canRedeem): ?>
                            <p class="hint">Minimal 100 poin untuk ditukar.</p>
                        <?php endif ?>
                    </div>

                    <label class="switch" aria-label="Tukar poin">
                        <input type="checkbox" id="use-points" name="use_points" value="1" <?= $canRedeem ? '' : 'disabled' ?>>
                        <span></span>
                    </label>
                </header>
            </section>


            <!-- Pembayaran -->
            <section class="box">
                <header class="box-head">
                    <span class="box-icon"><?= icon('wallet', 20) ?></span>
                    <div>
                        <h2>Metode Pembayaran</h2>
                        <p>Semua transaksi aman dan terenkripsi.</p>
                    </div>
                </header>

                <div class="pay-grid">
                    <?php foreach ($pay as $i => $method): ?>
                        <label class="pay-opt">
                            <input type="radio" name="payment" value="<?= $method ?>" <?= $i === 0 ? 'checked' : '' ?>>
                            <span><?= $method ?></span>
                        </label>
                    <?php endforeach ?>
                </div>
            </section>

        </div>


        <!-- Ringkasan -->
        <aside class="panel summary">
            <h3>Ringkasan Pesanan</h3>

            <?php foreach ($cart as $item): ?>
                <?php $thumb = $thumbOf($item); ?>
                <div class="sum-item">
                    <span class="sum-thumb" <?= $thumb ? 'style="background-image: url(' . $thumb . ')"' : '' ?>></span>
                    <span>
                        <b><?= esc($item['name']) ?></b>
                        <small>
                            <?= $item['type'] === 'custom' ? 'Acara ' . date('d/m/Y', strtotime($item['event_date'])) : '' ?>
                            <?= ! empty($item['variant']) ? esc($item['variant']) . ' • ' : '' ?>
                            <?= $item['type'] === 'custom' ? '' : $item['qty'] . ' × ' . rupiah($item['price']) ?>
                        </small>
                    </span>
                </div>
            <?php endforeach ?>

            <div class="voucher">
                <input id="voucher-input" placeholder="Kode voucher" autocomplete="off">
                <button type="button" id="voucher-btn">Pakai</button>
            </div>
            <p id="voucher-msg" class="voucher-msg" hidden></p>

            <p class="summary-row"><span>Subtotal</span> <b><?= rupiah($sub) ?></b></p>
            <p class="summary-row"><span>Ongkir</span> <b id="sum-ship">-</b></p>
            <p id="row-voucher" class="summary-row" hidden><span>Diskon voucher</span> <b id="sum-voucher"></b></p>
            <p id="row-points" class="summary-row" hidden><span>Diskon poin</span> <b id="sum-points"></b></p>
            <p class="summary-row total"><span>Total</span> <b id="sum-total"></b></p>

            <p class="earn"><?= icon('award', 18) ?> Kamu akan mendapat <b id="sum-earn">0</b> poin</p>

            <label class="terms">
                <input type="checkbox" name="terms" value="1">
                Saya setuju dengan syarat &amp; ketentuan
            </label>

            <button id="pay-btn" class="btn block" disabled>
                Bayar Sekarang
                <?= icon('arrow', 16) ?>
            </button>
        </aside>

    </form>


    <!-- Modal pilih alamat -->
    <div id="address-picker" class="modal" hidden>
        <div class="modal-card wide" role="dialog" aria-modal="true" aria-labelledby="picker-title">
            <h3 id="picker-title">Pilih Alamat</h3>

            <div class="addr-list">
                <?php foreach ($addresses as $a): ?>
                    <div class="addr-item">
                        <label class="addr-opt"
                               data-id="<?= $a['id'] ?>"
                               data-title="<?= esc($a['label'] . ' • ' . $a['recipient']) ?>"
                               data-phone="<?= esc($a['phone']) ?>"
                               data-line="<?= esc($fullLine($a)) ?>"
                               data-city="<?= esc($a['city']) ?>"
                               data-default="<?= $a['is_default'] ?>">

                            <input type="radio" name="pick" value="<?= $a['id'] ?>"
                                   <?= $selected && (int) $selected['id'] === (int) $a['id'] ? 'checked' : '' ?>>
                            <span>
                                <b><?= esc($a['label'] . ' • ' . $a['recipient']) ?></b>
                                <small><?= esc($a['phone']) ?></small>
                                <small><?= esc($fullLine($a)) ?></small>
                                <?php if ($a['is_default']): ?><small class="tag">Alamat Utama</small><?php endif ?>
                            </span>
                        </label>

                        <div class="addr-actions">
                            <button type="button" class="link-btn" data-edit="<?= esc(json_encode($a), 'attr') ?>">Edit</button>

                            <?php if (! $a['is_default']): ?>
                                <form method="post" action="<?= site_url('alamat/utama/' . $a['id']) ?>">
                                    <?= csrf_field() ?>
                                    <button class="link-btn">Jadikan utama</button>
                                </form>
                            <?php endif ?>

                            <form method="post" action="<?= site_url('alamat/hapus/' . $a['id']) ?>">
                                <?= csrf_field() ?>
                                <button class="link-btn">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" data-close>Batal</button>
                <button type="button" class="btn" id="pick-confirm">Pilih Alamat</button>
            </div>
        </div>
    </div>

    <?= view('partials/address_modal', ['user' => $user, 'back' => 'checkout']) ?>
            </form>
        </div>
    </div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
    <script src="<?= base_url('js/checkout.js') ?>" defer></script>
    <script src="<?= base_url('js/address.js') ?>" defer></script>
<?= $this->endSection() ?>