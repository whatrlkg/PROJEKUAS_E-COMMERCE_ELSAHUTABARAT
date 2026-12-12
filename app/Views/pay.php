
<?php
$status = $o['status'] ?? 'Menunggu Pembayaran';

$canUpload = in_array($status, [
    'Menunggu Pembayaran',
    'Pembayaran Ditolak'
], true);

$isVerifying = $status === 'Menunggu Verifikasi';
$isRejected  = $status === 'Pembayaran Ditolak';
$isPaid      = in_array($status, [
    'Dibayar',
    'Diproses',
    'Sedang Dibuat',
    'Siap',
    'Dikirim',
    'Selesai'
], true);
?>

<?= $this->extend('layout') ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= base_url('css/pages/shop.css') ?>">

<style>
.payment-panel {
    max-width: 650px;
    margin: 40px auto;
    padding: 32px;
    text-align: left;
}

.payment-panel h1 {
    text-align: center;
    margin-bottom: 12px;
}

.payment-summary {
    padding: 20px;
    margin: 24px 0;
    background: #f7f3ed;
    border-radius: 12px;
}

.payment-summary p {
    margin: 8px 0;
}

.payment-total {
    font-size: 25px;
    font-weight: 700;
    color: #62091d;
}

.payment-upload {
    margin-top: 24px;
}

.payment-upload label {
    display: block;
    margin-bottom: 9px;
    font-weight: 600;
}

.payment-upload input[type="file"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #e9ded0;
    border-radius: 8px;
    background: #fff;
}

.payment-note {
    padding: 14px;
    margin: 18px 0;
    border-radius: 9px;
    background: #f7f3ed;
    line-height: 1.6;
}

.payment-status {
    padding: 18px;
    margin: 22px 0;
    border-radius: 10px;
    background: #f7f3ed;
    line-height: 1.7;
}

.payment-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 24px;
}

.payment-proof-preview {
    max-width: 100%;
    max-height: 300px;
    display: block;
    margin: 16px auto;
    border-radius: 10px;
    object-fit: contain;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="panel payment-panel">

    <h1>
        <?php if ($isPaid): ?>
            Pembayaran Diterima
        <?php elseif ($isVerifying): ?>
            Menunggu Verifikasi
        <?php elseif ($isRejected): ?>
            Pembayaran Ditolak
        <?php else: ?>
            Menunggu Pembayaran
        <?php endif ?>
    </h1>

    <p style="text-align:center">
        Nomor pesanan:
        <strong><?= esc($o['order_no']) ?></strong>
    </p>

    <div class="payment-summary">
        <p>Metode pembayaran</p>
        <strong><?= esc($o['payment']) ?></strong>

        <p>Total pembayaran</p>
        <div class="payment-total">
            <?= rupiah($o['total']) ?>
        </div>
    </div>

    <?php if ($isPaid): ?>

        <div class="payment-status">
            Pembayaran pesanan ini sudah diterima dan diverifikasi oleh admin.
            Pesanan selanjutnya akan diproses sesuai tahapannya.
        </div>

        <?php if ((int) ($o['points_earned'] ?? 0) > 0): ?>
            <p>
                Poin yang akan diperoleh setelah pesanan selesai:
                <strong><?= (int) $o['points_earned'] ?> poin</strong>.
            </p>
        <?php endif ?>

    <?php elseif ($isVerifying): ?>

        <div class="payment-status">
            Bukti transfer sudah berhasil dikirim dan sedang diperiksa oleh admin.
            Silakan tunggu hasil verifikasi.
        </div>

        <?php if (!empty($o['payment_proof'])): ?>
            <p><strong>Bukti transfer yang dikirim:</strong></p>
            <p>
                <a target="_blank"
                   rel="noopener"
                   href="<?= base_url('uploads/payments/' . rawurlencode(basename($o['payment_proof']))) ?>">
                    Lihat bukti transfer
                </a>
            </p>
        <?php endif ?>

    <?php elseif ($isRejected): ?>

        <div class="payment-status">
            <strong>Pembayaran belum dapat diterima.</strong>
            <p>
                <?= esc($o['payment_rejection_reason'] ?: 'Silakan unggah ulang bukti transfer yang benar.') ?>
            </p>
        </div>

        <p>Silakan periksa kembali bukti transfer sebelum mengunggah ulang.</p>

    <?php endif ?>

    <?php if ($canUpload): ?>

        <div class="payment-note">
            <strong>Petunjuk pembayaran</strong>
            <p>
                Silakan transfer sesuai nominal pesanan menggunakan metode
                pembayaran yang dipilih. Setelah transfer berhasil, unggah
                bukti pembayaran melalui formulir berikut.
            </p>
            <p>
                Pastikan nominal dan tujuan transfer sudah sesuai dengan
                informasi rekening resmi ELIVTA Bakery.
            </p>
        </div>

        <form
            action="<?= site_url('bayar/' . $o['order_no']) ?>"
            method="post"
            enctype="multipart/form-data"
            class="payment-upload"
        >
            <?= csrf_field() ?>

            <label for="payment_proof">Unggah bukti transfer</label>

            <input
                type="file"
                id="payment_proof"
                name="payment_proof"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

            <div class="payment-actions">
                <button type="submit" class="btn">
                    Kirim Bukti Pembayaran
                </button>
            </div>
        </form>

    <?php endif ?>

    <div class="payment-actions">
        <a class="btn ghost"
           href="<?= site_url('lacak/' . $o['order_no']) ?>">
            Lacak Pesanan
        </a>

        <a class="btn ghost" href="<?= site_url('/') ?>">
            Kembali ke Beranda
        </a>
    </div>

</div>

<?= $this->endSection() ?>
