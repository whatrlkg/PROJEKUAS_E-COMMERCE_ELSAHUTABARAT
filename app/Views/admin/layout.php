<?php helper('elivta'); ?>

<?php
$currentUri = trim(uri_string(), '/');

$menus = [
    [
        'url' => 'admin',
        'label' => 'Dashboard',
        'description' => 'Ringkasan toko'
    ],
    [
        'url' => 'admin/produk',
        'label' => 'Produk',
        'description' => 'Kelola katalog'
    ],
    [
        'url' => 'admin/pesanan',
        'label' => 'Pesanan',
        'description' => 'Kelola transaksi'
    ],
];

$adminName = session('admin_name') ?: 'Administrator';
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin | ELIVTA Bakery</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('css/elivta.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">

    <style>
        :root {
            --admin-maroon: #62091D;
            --admin-dark: #4D0718;
            --admin-cream: #F7F3ED;
            --admin-beige: #E9DED0;
            --admin-text: #302923;
            --admin-muted: #81776E;
            --admin-white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--admin-cream);
            color: var(--admin-text);
            font-family: 'DM Sans', sans-serif;
        }

        .adm {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .side {
            width: 255px;
            min-width: 255px;
            min-height: 100vh;
            padding: 30px 20px;
            background: var(--admin-dark);
            color: white;
            display: flex;
            flex-direction: column;
        }

        .logo {
            display: block;
            padding: 7px 10px 28px;
            margin-bottom: 28px;
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .side-label {
            padding: 0 11px;
            margin-bottom: 13px;
            color: #c7aeb1;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nv {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 13px 14px;
            border-radius: 8px;
            color: #e5d9d8;
            text-decoration: none;
            transition: .2s ease;
        }

        .nv-title {
            font-size: 14px;
            font-weight: 600;
        }

        .nv-desc {
            font-size: 11px;
            color: #bca6a7;
        }

        .nv:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .nv.on {
            background: #fff;
            color: var(--admin-dark);
        }

        .nv.on .nv-desc {
            color: #81776e;
        }

        .side-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .side-divider {
            height: 1px;
            margin-bottom: 18px;
            background: rgba(255,255,255,.15);
        }

        .side-bottom .nv {
            margin-bottom: 6px;
        }

        .side-bottom .logout {
            color: #f1c4c4;
        }

        /* MAIN CONTENT */

        .cnt {
            flex: 1;
            min-width: 0;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 0 0 23px;
            margin-bottom: 28px;
            border-bottom: 1px solid var(--admin-beige);
        }

        .topbar-title {
            color: var(--admin-dark);
            font-size: 13px;
            font-weight: 600;
        }

        .admin-profile {
            text-align: right;
        }

        .admin-profile strong {
            display: block;
            color: var(--admin-dark);
            font-size: 13px;
        }

        .admin-profile span {
            color: var(--admin-muted);
            font-size: 11px;
        }

        /* FLASH MESSAGE */

        .flash {
            padding: 13px 16px;
            margin: 0 0 22px;
            border-radius: 8px;
            font-size: 13px;
        }

        .flash.ok {
            color: #386844;
            background: #eaf3eb;
            border: 1px solid #cfe3d1;
        }

        .flash.err {
            color: #9b3434;
            background: #f8e9e9;
            border: 1px solid #efd0d0;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .side {
                width: 215px;
                min-width: 215px;
                padding: 25px 14px;
            }

            .cnt {
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .adm {
                flex-direction: column;
            }

            .side {
                width: 100%;
                min-width: 0;
                min-height: auto;
                padding: 17px;
            }

            .logo {
                padding: 5px 5px 15px;
                margin-bottom: 17px;
                font-size: 22px;
            }

            .side-label {
                margin-bottom: 8px;
            }

            .nav-list {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 7px;
            }

            .nv {
                padding: 10px 8px;
            }

            .nv-title {
                font-size: 12px;
            }

            .nv-desc {
                font-size: 10px;
            }

            .side-bottom {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 7px;
                margin-top: 14px;
                padding-top: 12px;
            }

            .side-divider {
                display: none;
            }

            .side-bottom .nv {
                margin: 0;
            }

            .cnt {
                padding: 22px 15px;
            }

            .topbar {
                margin-bottom: 22px;
                padding-bottom: 16px;
            }
        }
    </style>
</head>

<body>

<div class="adm">

    <aside class="side">

        <a class="logo" href="<?= site_url('admin') ?>">
            ELIVTA Bakery
        </a>

        <div class="side-label">Menu Utama</div>

        <nav class="nav-list">
            <?php foreach ($menus as $menu): ?>
                <?php
                $isActive = $menu['url'] === 'admin'
                    ? $currentUri === 'admin'
                    : (
                        $currentUri === $menu['url']
                        || str_starts_with($currentUri, $menu['url'] . '/')
                    );
                ?>

                <a
                    class="nv <?= $isActive ? 'on' : '' ?>"
                    href="<?= site_url($menu['url']) ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>
                >
                    <span class="nv-title">
                        <?= esc($menu['label']) ?>
                    </span>

                    <span class="nv-desc">
                        <?= esc($menu['description']) ?>
                    </span>
                </a>
            <?php endforeach ?>
        </nav>

        <div class="side-bottom">

            <div class="side-divider"></div>

            <a class="nv" href="<?= site_url('/') ?>">
                <span class="nv-title">Lihat Toko</span>
                <span class="nv-desc">Kembali ke halaman utama</span>
            </a>

            <a class="nv logout" href="<?= site_url('admin/logout') ?>">
                <span class="nv-title">Keluar</span>
                <span class="nv-desc">Akhiri sesi administrator</span>
            </a>

        </div>

    </aside>

    <main class="cnt">

        <header class="topbar">
            <div class="topbar-title">
                PANEL ADMINISTRATOR
            </div>

            <div class="admin-profile">
                <strong><?= esc($adminName) ?></strong>
                <span>Administrator ELIVTA</span>
            </div>
        </header>

        <?php foreach (['ok' => 'ok', 'error' => 'err'] as $key => $class): ?>
            <?php if ($message = session()->getFlashdata($key)): ?>
                <div class="flash <?= $class ?>">
                    <?= esc($message) ?>
                </div>
            <?php endif ?>
        <?php endforeach ?>

        <?= $this->renderSection('content') ?>

    </main>

</div>

</body>
</html>
```