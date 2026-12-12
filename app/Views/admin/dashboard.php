<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?php
$money = static function ($value) {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};

$totalProducts = (int) ($products ?? 0);
$totalOrders = (int) ($orders ?? 0);
$totalWaiting = (int) ($waiting ?? 0);
$totalProcessing = (int) ($processing ?? 0);
$totalCompleted = (int) ($completed ?? 0);
$totalRevenue = (float) ($revenue ?? 0);

$low = $low ?? [];
$latest = $latest ?? [];

$maxStatus = max(
    $totalWaiting,
    $totalProcessing,
    $totalCompleted,
    1
);

$statusData = [
    ['Menunggu Pembayaran', $totalWaiting, '#D69B35'],
    ['Diproses', $totalProcessing, '#647FA8'],
    ['Selesai', $totalCompleted, '#4D9872'],
];
?>

<style>
.dashboard {
    color: #302923;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.dashboard-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    margin: 0 0 7px;
    color: #4D0718;
}

.dashboard-header p {
    margin: 0;
    color: #897D73;
    font-size: 13px;
}

.dashboard-date {
    padding: 11px 16px;
    background: #F7F3ED;
    border: 1px solid #E9DED0;
    border-radius: 12px;
    color: #62091D;
    font-size: 12px;
    font-weight: 600;
}

.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: #fff;
    border: 1px solid #EFE7DF;
    border-radius: 16px;
    padding: 21px;
    box-shadow: 0 4px 16px rgba(48,41,35,.035);
    transition: .25s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(48,41,35,.08);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 19px;
}

.stat-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 19px;
}

.stat-icon.maroon {
    background: #F7E8EC;
    color: #62091D;
}

.stat-icon.gold {
    background: #FBF1DF;
    color: #B27A22;
}

.stat-icon.blue {
    background: #EAF0F8;
    color: #54769F;
}

.stat-icon.green {
    background: #E8F3EC;
    color: #43805D;
}

.stat-label {
    color: #897D73;
    font-size: 12px;
    font-weight: 500;
}

.stat-value {
    font-size: 26px;
    font-weight: 700;
    color: #302923;
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.stat-note {
    margin-top: 8px;
    color: #A3988E;
    font-size: 11px;
}

.dashboard-columns {
    display: grid;
    grid-template-columns: 1.3fr .9fr;
    gap: 20px;
    margin-bottom: 22px;
}

.panel {
    background: white;
    border: 1px solid #EFE7DF;
    border-radius: 16px;
    padding: 23px;
    box-shadow: 0 4px 16px rgba(48,41,35,.035);
    min-width: 0;
}

.panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 22px;
}

.panel-heading h3 {
    margin: 0;
    font-size: 16px;
    color: #4D0718;
}

.panel-heading p {
    margin: 6px 0 0;
    color: #9B9086;
    font-size: 11px;
}

.stock-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.stock-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 13px;
    background: #FCFAF7;
    border: 1px solid #F0EAE3;
    border-radius: 11px;
}

.stock-name {
    font-size: 13px;
    font-weight: 600;
    color: #42372F;
}

.stock-caption {
    font-size: 11px;
    color: #A3988E;
    margin-top: 4px;
}

.stock-number {
    white-space: nowrap;
    padding: 7px 11px;
    border-radius: 8px;
    background: #FFF0E9;
    color: #A34B28;
    font-size: 12px;
    font-weight: 700;
}

.stock-number.empty {
    background: #FCE8E8;
    color: #B42336;
}

.empty-state {
    text-align: center;
    padding: 25px 10px;
    color: #897D73;
    font-size: 13px;
}

.empty-state strong {
    display: block;
    color: #43805D;
    margin-bottom: 5px;
}

.status-list {
    display: flex;
    flex-direction: column;
    gap: 19px;
}

.status-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    font-size: 12px;
    margin-bottom: 9px;
}

.status-name {
    color: #766B62;
}

.status-count {
    font-weight: 700;
    color: #302923;
}

.status-track {
    height: 9px;
    border-radius: 20px;
    overflow: hidden;
    background: #F1ECE6;
}

.status-fill {
    height: 100%;
    border-radius: 20px;
    transition: width .4s ease;
}

.order-panel {
    margin-bottom: 20px;
}

.order-table-wrap {
    overflow-x: auto;
}

.order-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 620px;
}

.order-table th {
    text-align: left;
    padding: 13px 12px;
    background: #FAF7F2;
    color: #897D73;
    font-size: 11px;
    font-weight: 700;
}

.order-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #F0EAE3;
    font-size: 12px;
    color: #51463D;
}

.order-table tr:last-child td {
    border-bottom: none;
}

.order-number {
    font-weight: 700;
    color: #62091D;
}

.order-customer {
    font-weight: 600;
    color: #302923;
}

.status-chip {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    background: #F1ECE6;
    color: #766B62;
    white-space: nowrap;
}

.status-chip.waiting {
    background: #FFF3DC;
    color: #A36D19;
}

.status-chip.process {
    background: #EAF0F8;
    color: #54769F;
}

.status-chip.done {
    background: #E8F3EC;
    color: #43805D;
}

.status-chip.cancel {
    background: #FCE8E8;
    color: #B42336;
}

.view-all {
    color: #62091D;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.view-all:hover {
    text-decoration: underline;
}

.dashboard-footer {
    color: #A3988E;
    font-size: 11px;
    text-align: right;
    padding: 8px 0;
}

@media(max-width: 1100px) {
    .stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 760px) {
    .dashboard-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-columns {
        grid-template-columns: 1fr;
    }

    .stat-value {
        font-size: 22px;
    }

    .panel {
        padding: 17px;
    }
}

@media(max-width: 420px) {
    .stat-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dashboard">

    <div class="dashboard-header">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan aktivitas dan performa toko ELIVTA Bakery.</p>
        </div>

        <div class="dashboard-date">
            <?= esc(date('d F Y')) ?>
        </div>
    </div>

    <!-- STATISTIK -->

    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Produk</span>
                <div class="stat-icon maroon">🍰</div>
            </div>
            <div class="stat-value">
                <?= number_format($totalProducts) ?>
            </div>
            <div class="stat-note">Produk dalam katalog toko</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pesanan</span>
                <div class="stat-icon blue">🛒</div>
            </div>
            <div class="stat-value">
                <?= number_format($totalOrders) ?>
            </div>
            <div class="stat-note">Seluruh pesanan yang tercatat</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Menunggu Pembayaran</span>
                <div class="stat-icon gold">⏳</div>
            </div>
            <div class="stat-value">
                <?= number_format($totalWaiting) ?>
            </div>
            <div class="stat-note">Pesanan yang perlu diperiksa</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pendapatan</span>
                <div class="stat-icon green">Rp</div>
            </div>
            <div class="stat-value">
                <?= esc($money($totalRevenue)) ?>
            </div>
            <div class="stat-note">Berdasarkan status pesanan yang dihitung</div>
        </div>

    </div>

    <!-- STOK DAN STATUS PESANAN -->

    <div class="dashboard-columns">

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h3>Perhatian Stok</h3>
                    <p>Produk dengan persediaan kurang dari 5.</p>
                </div>
                <a href="<?= site_url('admin/produk') ?>" class="view-all">
                    Kelola Produk →
                </a>
            </div>

            <?php if (empty($low)): ?>
                <div class="empty-state">
                    <strong>✓ Stok aman</strong>
                    Tidak ada produk dengan stok menipis.
                </div>
            <?php else: ?>
                <div class="stock-list">
                    <?php foreach ($low as $p): ?>
                        <div class="stock-item">
                            <div>
                                <div class="stock-name">
                                    <?= esc($p['name']) ?>
                                </div>
                                <div class="stock-caption">
                                    <?= esc($p['category'] ?? 'Produk') ?>
                                </div>
                            </div>

                            <span class="stock-number <?= (int) $p['stock'] === 0 ? 'empty' : '' ?>">
                                <?= (int) $p['stock'] === 0
                                    ? 'Habis'
                                    : 'Sisa ' . (int) $p['stock'] ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h3>Status Pesanan</h3>
                    <p>Distribusi berdasarkan status saat ini.</p>
                </div>
            </div>

            <div class="status-list">
                <?php foreach ($statusData as $status): ?>
                    <?php
                    $percentage = $totalOrders > 0
                        ? ($status[1] / $totalOrders) * 100
                        : 0;
                    ?>
                    <div>
                        <div class="status-row">
                            <span class="status-name">
                                <?= esc($status[0]) ?>
                            </span>
                            <span class="status-count">
                                <?= number_format($status[1]) ?>
                            </span>
                        </div>

                        <div class="status-track">
                            <div
                                class="status-fill"
                                style="width: <?= esc((string) min(100, $percentage)) ?>%; background: <?= esc($status[2]) ?>;"
                            ></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>

    <!-- PESANAN TERBARU -->

    <section class="panel order-panel">

        <div class="panel-heading">
            <div>
                <h3>Pesanan Terbaru</h3>
                <p>Daftar lima pesanan terakhir yang masuk.</p>
            </div>

            <a href="<?= site_url('admin/pesanan') ?>" class="view-all">
                Lihat Semua →
            </a>
        </div>

        <div class="order-table-wrap">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($latest)): ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    Belum ada pesanan yang tercatat.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($latest as $o): ?>
                            <?php
                            $status = $o['status'] ?? '';
                            $statusClass = 'status-chip';

                            if ($status === 'Menunggu Pembayaran') {
                                $statusClass .= ' waiting';
                            } elseif (in_array($status, [
                                'Dibayar',
                                'Diproses',
                                'Sedang Dibuat',
                                'Siap',
                                'Dikirim'
                            ], true)) {
                                $statusClass .= ' process';
                            } elseif ($status === 'Selesai') {
                                $statusClass .= ' done';
                            } elseif ($status === 'Dibatalkan') {
                                $statusClass .= ' cancel';
                            }
                            ?>

                            <tr>
                                <td class="order-number">
                                    <?= esc($o['order_no'] ?? '-') ?>
                                </td>

                                <td class="order-customer">
                                    <?= esc($o['recipient'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= esc($money($o['total'] ?? 0)) ?>
                                </td>

                                <td>
                                    <span class="<?= esc($statusClass) ?>">
                                        <?= esc($status ?: '-') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <div class="dashboard-footer">
        ELIVTA Bakery · Administrator Dashboard
    </div>

</div>

<?= $this->endSection() ?>
