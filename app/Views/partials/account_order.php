<?php
/** Data: $order (items sudah di-decode) */
$status = strtolower(trim((string) ($order['status'] ?? '')));

$group = match ($status) {
    'pending', 'menunggu pembayaran', 'menunggu konfirmasi' => 'pending',
    'paid', 'dibayar', 'diproses', 'processing' => 'process',
    'shipped', 'dikirim' => 'shipping',
    'completed', 'selesai' => 'completed',
    'cancelled', 'dibatalkan', 'ditolak' => 'cancelled',
    default => 'other',
};
$items  = $order['items'] ?? [];
$first  = $items[0] ?? [];
$custom = ($first['type'] ?? '') === 'custom';
$thumb  = $custom
    ? (! empty($first['photos'][0]) ? base_url('uploads/custom/' . $first['photos'][0]) : null)
    : (! empty($first['image']) ? base_url('uploads/' . $first['image']) : null);
$name   = $first['name'] ?? ($custom ? 'Custom Cake' : 'Pesanan');
$more   = count($items) - 1;
$no     = $order['order_no'];
?>
<article class="ord" data-group="<?= $group ?>">
    <span class="ord-thumb">
        <?php if ($thumb): ?>
            <img src="<?= esc($thumb) ?>" alt="" loading="lazy">
        <?php else: ?>
            <i>ELIVTA</i>
        <?php endif ?>
    </span>

    <div class="ord-info">
        <small>
    <?= esc($no) ?> •
    <?= esc(date('d M Y', strtotime($order['created_at'] ?? 'now'))) ?>
</small>
        <strong><?= esc($name) ?><?= $more > 0 ? ' +' . $more : '' ?></strong>
        <b><?= rupiah($order['total']) ?></b>
    </div>

    <span class="st st-<?= $group ?>"><?= esc($order['status']) ?></span>

    <div class="ord-actions">
        <?php if ($group === 'menunggu'): ?>
            <a class="acc-btn solid" href="<?= site_url('bayar/' . $no) ?>">Bayar Sekarang</a>
            <button type="button" class="acc-btn line"
                    data-cancel-url="<?= site_url('akun/pesanan/' . $no . '/batal') ?>"
                    data-cancel-no="<?= esc($no) ?>">Batalkan</button>
        <?php elseif ($group === 'dibatalkan'): ?>
            <a class="acc-btn line" href="<?= site_url('pesan-lagi/' . $no) ?>">Pesan Lagi</a>
        <?php else: ?>
            <a class="acc-btn line" href="<?= site_url('lacak/' . $no) ?>">Lacak Pesanan</a>
            <?php if ($group === 'selesai'): ?>
                <a class="acc-link sm" href="<?= site_url('pesan-lagi/' . $no) ?>">Pesan Lagi</a>
            <?php endif ?>
        <?php endif ?>
    </div>
</article>