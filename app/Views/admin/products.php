
<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?php
$items = $items ?? [];
$totalProduk = count($items);
?>

<style>
.product-page {
    width: 100%;
    color: #302923;
}

.product-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.product-heading h1 {
    margin: 0;
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    color: #4D0718;
}

.product-heading p {
    margin: 7px 0 0;
    color: #81776E;
    font-size: 13px;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    border-radius: 8px;
    background: #62091D;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .2s ease;
}

.btn-add:hover {
    background: #4D0718;
    color: #fff;
    transform: translateY(-2px);
}

.product-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 23px;
}

.summary-card {
    padding: 19px 21px;
    background: #fff;
    border: 1px solid #E9DED0;
    border-radius: 11px;
}

.summary-label {
    color: #81776E;
    font-size: 12px;
}

.summary-value {
    margin-top: 8px;
    color: #4D0718;
    font-size: 25px;
    font-weight: 700;
}

.summary-note {
    margin-top: 5px;
    color: #A0968D;
    font-size: 11px;
}

.product-table-card {
    background: #fff;
    border: 1px solid #E9DED0;
    border-radius: 12px;
    overflow: hidden;
}

.product-table-top {
    padding: 19px 21px;
    border-bottom: 1px solid #F0E9E1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.product-table-top h3 {
    margin: 0;
    color: #4D0718;
    font-size: 16px;
}

.product-total {
    color: #81776E;
    font-size: 12px;
}

.product-scroll {
    width: 100%;
    overflow-x: auto;
}

.product-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 740px;
}

.product-table th {
    padding: 15px 17px;
    text-align: left;
    background: #FAF7F2;
    color: #81776E;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.product-table td {
    padding: 15px 17px;
    border-bottom: 1px solid #F2ECE5;
    font-size: 13px;
    vertical-align: middle;
}

.product-table tbody tr {
    transition: background .2s ease;
}

.product-table tbody tr:hover {
    background: #FFFCF8;
}

.product-table tbody tr:last-child td {
    border-bottom: none;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 190px;
}

.product-photo {
    width: 55px;
    height: 55px;
    flex: 0 0 55px;
    border-radius: 9px;
    background: #F7F3ED;
    border: 1px solid #E9DED0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-photo {
    color: #A69A8E;
    font-size: 10px;
}

.product-name {
    color: #302923;
    font-weight: 600;
    line-height: 1.4;
}

.product-id {
    display: block;
    margin-top: 5px;
    color: #A0968D;
    font-size: 11px;
}

.category-tag {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #F7F0E9;
    color: #704B42;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.product-price {
    color: #62091D;
    font-weight: 700;
    white-space: nowrap;
}

.stock-tag {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #EDF5EE;
    color: #3E7048;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.stock-tag.low {
    background: #FFF4E5;
    color: #A36B19;
}

.stock-tag.empty {
    background: #FCEBEC;
    color: #B33C45;
}

.product-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.product-actions form {
    margin: 0;
}

.product-actions a,
.product-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border: 1px solid #E9DED0;
    border-radius: 7px;
    background: #fff;
    color: #62091D;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.product-actions a:hover {
    background: #62091D;
    color: #fff;
    border-color: #62091D;
}

.product-actions button {
    color: #A33E42;
}

.product-actions button:hover {
    background: #FCEBEC;
    border-color: #E8BFC1;
}

.empty-products {
    padding: 55px 20px;
    text-align: center;
    color: #81776E;
    font-size: 13px;
}

.empty-products strong {
    display: block;
    margin-bottom: 8px;
    color: #4D0718;
    font-size: 17px;
}

@media (max-width: 650px) {
    .product-heading {
        align-items: stretch;
    }

    .product-heading h1 {
        font-size: 24px;
    }

    .btn-add {
        width: 100%;
    }

    .product-summary {
        grid-template-columns: 1fr;
    }

    .product-table-top {
        padding: 16px;
    }
}
</style>

<div class="product-page">

    <div class="product-heading">
        <div>
            <h1>Kelola Produk</h1>
            <p>Atur katalog, harga, dan ketersediaan produk ELIVTA.</p>
        </div>

        <a class="btn-add" href="<?= site_url('admin/produk/baru') ?>">
            Tambah Produk
        </a>
    </div>

    <div class="product-summary">
        <div class="summary-card">
            <div class="summary-label">Total Produk</div>
            <div class="summary-value"><?= $totalProduk ?></div>
            <div class="summary-note">Produk yang terdaftar di katalog</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Produk Stok Menipis</div>
            <?php
            $lowStockCount = 0;
            foreach ($items as $product) {
                if ((int) ($product['stock'] ?? 0) < 5) {
                    $lowStockCount++;
                }
            }
            ?>
            <div class="summary-value"><?= $lowStockCount ?></div>
            <div class="summary-note">Produk dengan stok kurang dari 5</div>
        </div>
    </div>

    <div class="product-table-card">

        <div class="product-table-top">
            <h3>Daftar Produk</h3>
            <span class="product-total">
                <?= $totalProduk ?> produk terdaftar
            </span>
        </div>

        <div class="product-scroll">
            <table class="product-table">

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($items)): ?>

                        <?php foreach ($items as $p): ?>
                            <?php
                            $stock = (int) ($p['stock'] ?? 0);

                            if ($stock <= 0) {
                                $stockClass = 'empty';
                                $stockLabel = 'Habis';
                            } elseif ($stock < 5) {
                                $stockClass = 'low';
                                $stockLabel = $stock . ' tersisa';
                            } else {
                                $stockClass = '';
                                $stockLabel = $stock . ' tersedia';
                            }
                            ?>

                            <tr>
                                <td>
                                    <div class="product-info">
                                        <div class="product-photo">
                                            <?php if (!empty($p['image'])): ?>
                                                <img
                                                    src="<?= base_url('uploads/' . rawurlencode(basename($p['image']))) ?>"
                                                    alt="<?= esc($p['name']) ?>"
                                                    loading="lazy"
                                                >
                                            <?php else: ?>
                                                <span class="no-photo">No Image</span>
                                            <?php endif; ?>
                                        </div>

                                        <div>
                                            <div class="product-name">
                                                <?= esc($p['name']) ?>
                                            </div>
                                            <span class="product-id">
                                                Produk #<?= esc($p['id']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="category-tag">
                                        <?= esc($p['category'] ?? '-') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="product-price">
                                        <?= rupiah($p['price'] ?? 0) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="stock-tag <?= $stockClass ?>">
                                        <?= esc($stockLabel) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="product-actions">

                                        <a href="<?= site_url('admin/produk/' . $p['id']) ?>">
                                            Ubah
                                        </a>

                                        <form
                                            method="post"
                                            action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                        >
                                            <?= csrf_field() ?>

                                            <button type="submit">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                <div class="empty-products">
                                    <strong>Belum Ada Produk</strong>
                                    Produk yang ditambahkan akan ditampilkan di halaman ini.
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?= $this->endSection() ?>