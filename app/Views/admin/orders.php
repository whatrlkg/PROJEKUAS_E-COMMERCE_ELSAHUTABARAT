
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<style>
.orders-page {
    width: 100%;
}

.orders-heading {
    margin-bottom: 24px;
}

.orders-heading h1 {
    margin-bottom: 6px;
}

.orders-heading p {
    color: #81776e;
}

.orders-alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    background: #f7f3ed;
    color: #302923;
}

.orders-alert.error {
    background: #fff0f0;
    color: #a12626;
}

.orders-table-wrap {
    width: 100%;
    overflow-x: auto;
    background: #fff;
    border: 1px solid #e9ded0;
    border-radius: 12px;
}

.orders-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.orders-table th,
.orders-table td {
    padding: 15px;
    border-bottom: 1px solid #eee6dd;
    text-align: left;
    vertical-align: top;
}

.orders-table th {
    background: #f7f3ed;
    color: #4d0718;
    font-size: 13px;
}

.orders-table td {
    font-size: 13px;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.order-number {
    color: #62091d;
    font-weight: 700;
}

.order-muted {
    display: block;
    margin-top: 5px;
    color: #81776e;
}

.order-status {
    display: inline-block;
    padding: 6px 10px;
    margin-bottom: 9px;
    border-radius: 20px;
    background: #f7f3ed;
    color: #62091d;
    font-size: 12px;
    font-weight: 600;
}

.order-proof {
    display: block;
    margin: 8px 0;
    color: #62091d;
    font-weight: 600;
    text-decoration: underline;
}

.order-form {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 190px;
}

.order-form input,
.order-form select,
.reject-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #e9ded0;
    border-radius: 7px;
    background: #fff;
}

.order-form button,
.reject-form button,
.verify-form button {
    width: 100%;
}

.verify-area {
    min-width: 200px;
}

.verify-form,
.reject-form {
    margin-top: 10px;
}

.reject-form textarea {
    min-height: 65px;
    resize: vertical;
    margin-bottom: 8px;
}

.btn-danger {
    background: #a12626;
    color: #fff;
    border: none;
    padding: 10px 13px;
    border-radius: 7px;
    cursor: pointer;
}

.btn-verify {
    background: #62091d;
    color: #fff;
    border: none;
    padding: 10px 13px;
    border-radius: 7px;
    cursor: pointer;
}

.order-empty {
    padding: 35px;
    text-align: center;
    color: #81776e;
}
</style>

<div class="orders-page">

    <div class="orders-heading">
        <h1>Pengelolaan Pesanan</h1>
        <p>Periksa pembayaran dan kelola proses pesanan pelanggan.</p>
    </div>

    <?php if (session()->getFlashdata('ok')): ?>
        <div class="orders-alert">
            <?= esc(session()->getFlashdata('ok')) ?>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="orders-alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif ?>

    <div class="orders-table-wrap">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Informasi Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Verifikasi</th>
                    <th>Pengelolaan Pesanan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="order-empty">
                            Belum ada pesanan.
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($orders as $o): ?>
                        <?php
                        $status = $o['status'] ?? '';
                        $isWaitingProof = $status === 'Menunggu Verifikasi';
                        $isRejected = $status === 'Pembayaran Ditolak';

                        $flow = !empty($o['has_custom']) ? $custom : $daily;

                        $paidIndex = array_search('Dibayar', $flow, true);

                        $currentIndex = array_search($status, $flow, true);

                        $availableStatuses = [];

                        if ($paidIndex !== false && $currentIndex !== false) {
                            foreach ($flow as $index => $step) {
                                if (
                                    $index >= $paidIndex &&
                                    $index >= $currentIndex &&
                                    $step !== 'Menunggu Pembayaran' &&
                                    $step !== 'Dibayar'
                                ) {
                                    $availableStatuses[] = $step;
                                }
                            }
                        }

                        if ($status === 'Dibayar') {
                            $availableStatuses = array_values(array_filter(
                                $flow,
                                fn ($step) => !in_array(
                                    $step,
                                    ['Menunggu Pembayaran', 'Dibayar'],
                                    true
                                )
                            ));
                        }

                        $canManage = !empty($o['payment_verified_at']) &&
                            !in_array($status, ['Selesai', 'Dibatalkan'], true);
                        ?>

                        <tr>
                            <td>
                                <span class="order-number">
                                    <?= esc($o['order_no']) ?>
                                </span>

                                <span class="order-muted">
                                    <?= !empty($o['has_custom']) ? 'Custom Cake' : 'Pesanan Harian' ?>
                                </span>

                                <span class="order-muted">
                                    <?= esc($o['created_at'] ?? '-') ?>
                                </span>
                            </td>

                            <td>
                                <strong><?= esc($o['recipient']) ?></strong>
                                <span class="order-muted">
                                    <?= esc($o['phone']) ?>
                                </span>
                                <span class="order-muted">
                                    <?= esc($o['address']) ?>
                                </span>
                            </td>

                            <td>
                                <strong><?= rupiah($o['total']) ?></strong>
                                <span class="order-muted">
                                    <?= esc($o['payment']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="order-status">
                                    <?= esc($status) ?>
                                </span>

                                <?php if (!empty($o['payment_proof'])): ?>
                                    <a
                                        class="order-proof"
                                        href="<?= base_url('uploads/payments/' . rawurlencode(basename($o['payment_proof']))) ?>"
                                        target="_blank"
                                        rel="noopener"
                                    >
                                        Lihat Bukti Transfer
                                    </a>
                                <?php else: ?>
                                    <span class="order-muted">
                                        Belum ada bukti transfer.
                                    </span>
                                <?php endif ?>

                                <?php if (!empty($o['payment_uploaded_at'])): ?>
                                    <span class="order-muted">
                                        Diunggah: <?= esc($o['payment_uploaded_at']) ?>
                                    </span>
                                <?php endif ?>
                            </td>

                            <td class="verify-area">

                                <?php if ($isWaitingProof && !empty($o['payment_proof'])): ?>

                                    <strong>Perlu diperiksa</strong>

                                    <form
                                        method="post"
                                        action="<?= site_url('admin/pesanan/' . $o['id'] . '/verifikasi') ?>"
                                        class="verify-form"
                                        onsubmit="return confirm('Terima pembayaran pesanan ini?')"
                                    >
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-verify">
                                            Terima Pembayaran
                                        </button>
                                    </form>

                                    <form
                                        method="post"
                                        action="<?= site_url('admin/pesanan/' . $o['id'] . '/tolak') ?>"
                                        class="reject-form"
                                        onsubmit="return confirm('Tolak bukti pembayaran ini?')"
                                    >
                                        <?= csrf_field() ?>

                                        <textarea
                                            name="reason"
                                            maxlength="255"
                                            required
                                            placeholder="Alasan penolakan pembayaran"
                                        ></textarea>

                                        <button type="submit" class="btn-danger">
                                            Tolak Pembayaran
                                        </button>
                                    </form>

                                <?php elseif ($isRejected): ?>

                                    <strong>Pembayaran ditolak</strong>
                                    <span class="order-muted">
                                        Menunggu pembeli mengunggah ulang bukti.
                                    </span>
                                    <span class="order-muted">
                                        <?= esc($o['payment_rejection_reason'] ?? '') ?>
                                    </span>

                                <?php elseif (!empty($o['payment_verified_at'])): ?>

                                    <strong>Pembayaran diterima</strong>
                                    <span class="order-muted">
                                        <?= esc($o['payment_verified_at']) ?>
                                    </span>

                                <?php else: ?>

                                    <span class="order-muted">
                                        Menunggu pembayaran dari pelanggan.
                                    </span>

                                <?php endif ?>

                            </td>

                            <td>
                                <?php if ($canManage): ?>

                                    <form
                                        method="post"
                                        action="<?= site_url('admin/pesanan/' . $o['id']) ?>"
                                        class="order-form"
                                    >
                                        <?= csrf_field() ?>

                                        <label>Status pesanan</label>

                                        <select name="status" required>
                                            <option value="" disabled selected>
                                                Pilih status berikutnya
                                            </option>

                                            <?php foreach ($availableStatuses as $s): ?>
                                                <option value="<?= esc($s) ?>">
                                                    <?= esc($s) ?>
                                                </option>
                                            <?php endforeach ?>

                                            <option value="Dibatalkan">
                                                Dibatalkan
                                            </option>
                                        </select>

                                        <input
                                            name="courier_name"
                                            placeholder="Nama kurir"
                                            maxlength="100"
                                            value="<?= esc($o['courier_name'] ?? '') ?>"
                                        >

                                        <input
                                            name="courier_plate"
                                            placeholder="Nomor kendaraan"
                                            maxlength="30"
                                            value="<?= esc($o['courier_plate'] ?? '') ?>"
                                        >

                                        <button type="submit" class="btn">
                                            Simpan Perubahan
                                        </button>
                                    </form>

                                <?php elseif (in_array($status, ['Selesai', 'Dibatalkan'], true)): ?>

                                    <span class="order-muted">
                                        Pesanan sudah berakhir.
                                    </span>

                                <?php else: ?>

                                    <span class="order-muted">
                                        Menunggu pembayaran diverifikasi.
                                    </span>

                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>

                <?php endif ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>
