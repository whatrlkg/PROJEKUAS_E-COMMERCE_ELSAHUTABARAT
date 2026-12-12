<?php
$status    = $o['status'];
$cancelled = $status === 'Dibatalkan';
$finished  = $status === 'Selesai';
$labels    = array_column($steps, 'label');
$found     = array_search($status, $labels, true);
$current   = $found === false ? -1 : $found;
$lastIndex = count($steps) - 1;
$waBase    = 'https://wa.me/6281234567890';
$waLink    = $waBase . '?text=' . rawurlencode('Halo Elivta Bakery, saya ingin bertanya tentang pesanan ' . $o['order_no']);

$headlines = [
    'Menunggu Pembayaran' => 'Menunggu pembayaranmu',
    'Dibayar'             => 'Pembayaran sudah diterima',
    'Diproses'            => 'Pesananmu sedang diproses',
    'Sedang Dibuat'       => 'Kue kamu sedang dibuat',
    'Siap'                => 'Pesananmu sudah siap',
    'Dikirim'             => 'Pesananmu sedang dikirim',
    'Selesai'             => 'Pesanan telah selesai',
    'Dibatalkan'          => 'Pesanan dibatalkan',
];

$chip = $finished ? 'mint' : ($cancelled ? 'grey' : 'pink');

$courierLabel = $o['shipping'] === 'instan' ? 'Kurir Instan (Gojek/Grab)' : 'Kurir Reguler';
$courierName  = trim(($o['courier_name'] ?? '') . (! empty($o['courier_plate']) ? ' • ' . $o['courier_plate'] : ''), ' •');

$subtotal  = array_sum(array_map(fn ($item) => $item['price'] * $item['qty'], $items));
$pointDisc = (int) $o['points_used'] / 100 * 10000;

// Tombol "Beri Ulasan" membuka halaman produk pertama di pesanan
$reviewUrl = null;

foreach ($items as $item) {
    if (($item['type'] ?? '') === 'daily' && ! empty($item['product_id'])) {
        $reviewUrl = site_url('produk/' . $item['product_id']) . '#ulasan';
        break;
    }
}

/**
 * Keterangan waktu di bawah nama langkah.
 */
$timeOf = function (int $i, string $label) use ($times, $current, $finished, $estimate, $lastIndex, $o) {
    if (isset($times[$label])) {
        return date('d-m-Y H:i', strtotime($times[$label])) . ' WIB';
    }

    // Pesanan lama yang belum punya catatan waktu
    if ($i === $current) {
        return date('d-m-Y H:i', strtotime($o['created_at'])) . ' WIB';
    }
    if ($i === $lastIndex && ! $finished && $estimate !== '') {
        return 'Estimasi ' . (str_starts_with($estimate, 'Hari ini') ? lcfirst($estimate) : $estimate);
    }

    return '';
};
?>
<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
    <link rel="stylesheet" href="<?= base_url('css/pages/track.css') ?>">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

    <p class="crumb">
        <a href="<?= site_url('akun') ?>">Akun</a>
        <?= icon('chevron', 14) ?>
        <a href="<?= site_url('akun?tab=pesanan') ?>">Pesanan Saya</a>
        <?= icon('chevron', 14) ?>
        <?= esc($o['order_no']) ?>
    </p>


    <header class="t-head">
        <div>
            <small class="eyebrow">Pesanan #<?= esc($o['order_no']) ?></small>
            <h1><?= $headlines[$status] ?? 'Pelacakan Pesanan' ?></h1>
            <p class="hint">
    Dipesan pada
    <?= date('d F Y, H:i', strtotime($o['created_at'])) ?> WIB
</p>
        </div>

        <span class="t-chip <?= $chip ?>"><?= esc($status) ?></span>
    </header>


    <div class="t-layout">

        <div class="t-main">

            <!-- Status pesanan -->
            <section class="t-card">
                <h2>Status Pesanan</h2>

                <?php if ($cancelled): ?>

                    <div class="t-cancel">
                        <?= icon('close', 22) ?>
                        <p>
                            Pesanan ini dibatalkan<?= isset($times['Dibatalkan']) ? ' pada ' . waktu($times['Dibatalkan']) : '' ?>.
                            Stok dan poin yang terpakai sudah dikembalikan.
                        </p>
                    </div>

                <?php else: ?>

                    <ol class="tl">
                        <?php foreach ($steps as $i => $step): ?>
                            <?php
                            $isDone = $i < $current || ($i === $current && $finished);
                            $isNow  = $i === $current && ! $finished;
                            $state  = $isDone ? 'done' : ($isNow ? 'now' : 'next');
                            $time   = $timeOf($i, $step['label']);
                            ?>
                            <li class="<?= $state ?> <?= $i < $current ? 'link' : '' ?>">
                                <span class="tl-dot"><?= icon($step['icon'], 20) ?></span>

                                <div>
                                    <b><?= esc($step['label']) ?></b>
                                    <?php if ($time !== ''): ?>
                                        <small><?= esc($time) ?></small>
                                    <?php endif ?>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ol>

                <?php endif ?>
            </section>


            <!-- Detail pesanan -->
            <section class="t-card">
                <h2>Detail Pesanan</h2>

                <?php foreach ($items as $item): ?>
                    <?php
                    $isCustom = ($item['type'] ?? '') === 'custom';
                    $thumb    = null;

                    if ($isCustom && ! empty($item['photos'][0])) {
                        $thumb = base_url('uploads/custom/' . $item['photos'][0]);
                    } elseif (! $isCustom && ! empty($item['image'])) {
                        $thumb = base_url('uploads/' . $item['image']);
                    }
                    ?>
                    <div class="t-item">
                        <span class="t-thumb <?= $thumb ? '' : 'no-photo' ?>"
                              <?= $thumb ? 'style="background-image: url(' . $thumb . ')"' : '' ?>>
                            <?= $thumb ? '' : icon('cake', 22) ?>
                        </span>

                        <div class="t-item-info">
                            <b><?= esc($item['name']) ?></b>

                            <?php if ($isCustom): ?>
                                <small><?= esc($item['size'] ?? '') ?> • <?= esc($item['flavor'] ?? '') ?></small>
                                <small>Tanggal acara: <?= tgl_panjang($item['event_date']) ?></small>

                                <?php if (! empty($item['design'])): ?>
                                    <small>Desain: <?= esc($item['design']) ?></small>
                                <?php endif ?>

                                <?php if (! empty($item['cake_text'])): ?>
                                    <small>Tulisan: "<?= esc($item['cake_text']) ?>"</small>
                                <?php endif ?>

                                <?php if (! empty($item['photos'])): ?>
                                    <div class="t-refs">
                                        <?php foreach ($item['photos'] as $photo): ?>
                                            <img src="<?= base_url('uploads/custom/' . $photo) ?>" alt="Foto referensi">
                                        <?php endforeach ?>
                                    </div>
                                <?php endif ?>
                            <?php else: ?>
                                <small>
                                    <?= ! empty($item['variant']) ? esc($item['variant']) . ' • ' : '' ?>Qty <?= (int) $item['qty'] ?>
                                </small>
                            <?php endif ?>
                        </div>

                        <b class="t-price"><?= rupiah($item['price'] * $item['qty']) ?></b>
                    </div>
                <?php endforeach ?>
            </section>

        </div>


        <aside class="t-side">

            <!-- Pengiriman -->
            <section class="t-card">
                <h2>Informasi Pengiriman</h2>

                <ul class="t-meta">
                    <li>
                        <?= icon('truck', 18) ?>
                        <span>
                            <small><?= $courierLabel ?></small>
                            <?php if ($courierName !== ''): ?>
                                <b><?= esc($courierName) ?></b>
                            <?php endif ?>
                        </span>
                    </li>

                    <li>
                        <?= icon('pin', 18) ?>
                        <span>
                            <small>Dikirim ke</small>
                            <b><?= esc($o['recipient']) ?> • <?= esc($o['phone']) ?></b>
                            <b><?= esc($o['address']) ?></b>

                            <?php if (! empty($o['courier_note'])): ?>
                                <small>Catatan: <?= esc($o['courier_note']) ?></small>
                            <?php endif ?>
                        </span>
                    </li>
                </ul>

                <?php if (! $cancelled && ($finished || $estimate !== '')): ?>
                    <div class="eta">
                        <small><?= $finished ? 'Pesanan sudah tiba' : 'Estimasi tiba' ?></small>
                        <b><?= esc($finished && isset($times['Selesai']) ? waktu($times['Selesai']) : $estimate) ?></b>
                    </div>
                <?php endif ?>

                <a class="btn" href="<?= $waLink ?>" target="_blank" rel="noopener">Hubungi Toko</a>
            </section>


            <!-- Pembayaran -->
            <section class="t-card">
                <h2>Pembayaran</h2>

                <p class="pay-main">
                    <span><?= esc($o['payment']) ?></span>
                    <b><?= rupiah($o['total']) ?></b>
                </p>

                <ul class="pay-break">
                    <li><span>Subtotal</span> <span><?= rupiah($subtotal) ?></span></li>
                    <li><span>Ongkir</span> <span><?= rupiah($o['shipping_cost']) ?></span></li>

                    <?php if ((int) $o['voucher_discount'] > 0): ?>
                        <li><span>Voucher <?= esc($o['voucher_code']) ?></span> <span>-<?= rupiah($o['voucher_discount']) ?></span></li>
                    <?php endif ?>

                    <?php if ($pointDisc > 0): ?>
                        <li><span>Tukar <?= (int) $o['points_used'] ?> poin</span> <span>-<?= rupiah($pointDisc) ?></span></li>
                    <?php endif ?>
                </ul>

                <?php if ($o['points_earned'] > 0 && ! $cancelled): ?>
                    <p class="points-note">
                        <?= icon('award', 18) ?>
                        +<?= (int) $o['points_earned'] ?> poin <?= $finished ? 'sudah ditambahkan' : 'setelah selesai' ?>
                    </p>
                <?php endif ?>
            </section>


            <!-- Tindakan -->
            <div class="t-actions">
                <?php if ($status === 'Menunggu Pembayaran'): ?>
                    <a class="btn" href="<?= site_url('bayar/' . $o['order_no']) ?>">Bayar Sekarang</a>
                <?php else: ?>
                    <a class="btn ghost" href="<?= site_url('pesan-lagi/' . $o['order_no']) ?>">Pesan Lagi</a>

                    <?php if ($finished && $reviewUrl): ?>
                        <a class="btn" href="<?= $reviewUrl ?>">Beri Ulasan</a>
                    <?php endif ?>
                <?php endif ?>
            </div>

        </aside>

    </div>

<?= $this->endSection() ?>