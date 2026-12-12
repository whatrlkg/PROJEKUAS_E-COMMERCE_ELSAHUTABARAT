-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 18.34
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elivta`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `label` varchar(30) NOT NULL DEFAULT 'Rumah',
  `recipient` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `address` text NOT NULL,
  `district` varchar(80) NOT NULL,
  `village` varchar(100) DEFAULT NULL,
  `city` varchar(80) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `label`, `recipient`, `phone`, `province`, `address`, `district`, `village`, `city`, `postal_code`, `note`, `latitude`, `longitude`, `is_default`) VALUES
(2, 1, 'Rumah', 'Elsa Olivia Hutabarat', '081238840586', 'Sumatera Utara', 'Jl. Parangras I gang 23 Merpati', 'Pahae Jae', 'Tordolok Nauli', 'Kabupaten Tapanuli Utara', '20142', 'Gereja', 3.5314476, 98.6457002, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `carts`
--

CREATE TABLE `carts` (
  `user_id` int(11) NOT NULL,
  `items` longtext NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `carts`
--

INSERT INTO `carts` (`user_id`, `items`, `updated_at`) VALUES
(1, '{\"p12\":{\"type\":\"daily\",\"product_id\":12,\"image\":\"brownies-fudgy.jpg\",\"name\":\"Brownies Fudgy\",\"variant\":\"\",\"price\":65000,\"stock\":15,\"qty\":1},\"p15-e85ce62f5756a5908cc72b6ed1e72f6c\":{\"type\":\"daily\",\"product_id\":15,\"image\":\"sagu-keju-premium.jpg\",\"name\":\"Sagu Keju Premium\",\"variant\":\"Toples besar\",\"price\":75000,\"stock\":20,\"qty\":1},\"p5\":{\"type\":\"daily\",\"product_id\":5,\"image\":\"croissant-butter.jpg\",\"name\":\"Croissant Butter\",\"variant\":\"\",\"price\":25000,\"stock\":29,\"qty\":1},\"p10\":{\"type\":\"daily\",\"product_id\":10,\"image\":\"roti-tawar-gandum.jpg\",\"name\":\"Roti Tawar Gandum\",\"variant\":\"\",\"price\":22000,\"stock\":40,\"qty\":1}}', '2026-12-12 17:15:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-06-000001', 'App\\Database\\Migrations\\CreateElivta', 'default', 'App', 1796559485, 1),
(2, '2026-12-06-000002', 'App\\Database\\Migrations\\AddRole', 'default', 'App', 1796560114, 2),
(3, '2026-12-07-000004', 'App\\Database\\Migrations\\CreateWishlists', 'default', 'App', 1796609646, 3),
(4, '2026-12-08-000005', 'App\\Database\\Migrations\\AddProductDetails', 'default', 'App', 1796957490, 4),
(5, '2026-12-09-000006', 'App\\Database\\Migrations\\CreateCarts', 'default', 'App', 1796960230, 5),
(6, '2026-12-10-000007', 'App\\Database\\Migrations\\CheckoutTables', 'default', 'App', 1796998831, 6),
(7, '2026-12-12-000008', 'App\\Database\\Migrations\\CreatePointLogs', 'default', 'App', 1797047737, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_no` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `recipient` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `shipping` varchar(20) NOT NULL,
  `shipping_cost` int(11) NOT NULL,
  `points_used` int(11) NOT NULL DEFAULT 0,
  `points_earned` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL,
  `payment` varchar(20) NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `payment_uploaded_at` datetime DEFAULT NULL,
  `payment_verified_at` datetime DEFAULT NULL,
  `payment_rejection_reason` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Menunggu Pembayaran',
  `has_custom` tinyint(4) NOT NULL DEFAULT 0,
  `items` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `courier_note` varchar(255) DEFAULT NULL,
  `voucher_code` varchar(30) DEFAULT NULL,
  `voucher_discount` int(11) DEFAULT 0,
  `delivery_date` date DEFAULT NULL,
  `delivery_slot` varchar(20) DEFAULT NULL,
  `courier_name` varchar(100) DEFAULT NULL,
  `courier_plate` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_no`, `user_id`, `recipient`, `phone`, `address`, `shipping`, `shipping_cost`, `points_used`, `points_earned`, `total`, `payment`, `payment_proof`, `payment_uploaded_at`, `payment_verified_at`, `payment_rejection_reason`, `status`, `has_custom`, `items`, `created_at`, `courier_note`, `voucher_code`, `voucher_discount`, `delivery_date`, `delivery_slot`, `courier_name`, `courier_plate`) VALUES
(1, 'EB-261212-928', 1, 'Elsa Olivia Hutabarat', '081238840586', 'Jl. Parangras I gang 23 Merpati, Pahae Jae, Kabupaten Tapanuli Utara 20142', 'reguler', 20000, 0, 4, 45000, 'GoPay', NULL, NULL, NULL, NULL, 'Dibayar', 0, '{\"p5\":{\"type\":\"daily\",\"product_id\":5,\"image\":\"croissant-butter.jpg\",\"name\":\"Croissant Butter\",\"variant\":\"\",\"price\":25000,\"stock\":30,\"qty\":1}}', '2026-12-12 15:39:15', 'Gereja', NULL, 0, NULL, NULL, NULL, NULL),
(2, 'EB-261212-792', 1, 'Elsa Olivia Hutabarat', '081238840586', 'Jl. Parangras I gang 23 Merpati, Pahae Jae, Kabupaten Tapanuli Utara 20142', 'reguler', 20000, 0, 4, 48000, 'BCA', NULL, NULL, NULL, NULL, 'Dibayar', 0, '{\"p6\":{\"type\":\"daily\",\"product_id\":6,\"image\":\"roti-sobek-cokelat.jpg\",\"name\":\"Roti Sobek Cokelat\",\"variant\":\"\",\"price\":28000,\"stock\":20,\"qty\":1}}', '2026-12-12 16:18:39', 'Gereja', NULL, 0, NULL, NULL, NULL, NULL),
(3, 'EB-261212-702', 1, 'Elsa Olivia Hutabarat', '081238840586', 'Jl. Parangras I gang 23 Merpati, Pahae Jae, Kabupaten Tapanuli Utara 20142', 'reguler', 20000, 0, 6, 65000, 'QRIS', NULL, NULL, NULL, NULL, 'Diproses', 0, '{\"p13\":{\"type\":\"daily\",\"product_id\":13,\"image\":\"tiramisu-cake.jpg\",\"name\":\"Tiramisu Cake\",\"variant\":\"\",\"price\":45000,\"stock\":12,\"qty\":1}}', '2026-12-12 16:19:09', 'Gereja', NULL, 0, NULL, NULL, NULL, NULL),
(4, 'EB-261212-686', 1, 'Elsa Olivia Hutabarat', '081238840586', 'Jl. Parangras I gang 23 Merpati, Pahae Jae, Kabupaten Tapanuli Utara 20142', 'reguler', 20000, 0, 17, 170000, 'BCA', '1797095331_2c71236676d00aa51343.jpg', '2026-12-12 17:08:51', NULL, NULL, 'Menunggu Verifikasi', 0, '{\"p16\":{\"type\":\"daily\",\"product_id\":16,\"image\":\"1797094295_8006126647280f2b123b.jpg\",\"name\":\"Black Forest\",\"variant\":\"\",\"price\":150000,\"stock\":9,\"qty\":1}}', '2026-12-12 17:07:25', 'Gereja', NULL, 0, NULL, NULL, NULL, NULL),
(5, 'EB-261212-226', 1, 'Elsa Olivia Hutabarat', '081238840586', 'Jl. Parangras I gang 23 Merpati, Pahae Jae, Kabupaten Tapanuli Utara 20142', 'reguler', 20000, 0, 4, 42000, 'BRI', '1797095761_a10280adbe7c409e6e2b.jpg', '2026-12-12 17:16:01', '2026-12-12 17:16:50', NULL, 'Dikirim', 0, '{\"p10\":{\"type\":\"daily\",\"product_id\":10,\"image\":\"roti-tawar-gandum.jpg\",\"name\":\"Roti Tawar Gandum\",\"variant\":\"\",\"price\":22000,\"stock\":40,\"qty\":1}}', '2026-12-12 17:15:42', 'Gereja', NULL, 0, NULL, NULL, 'gempi', 'BK2081AK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_events`
--

CREATE TABLE `order_events` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_events`
--

INSERT INTO `order_events` (`id`, `order_id`, `status`, `created_at`) VALUES
(1, 2, 'Menunggu Pembayaran', '2026-12-12 16:18:39'),
(2, 2, 'Dibayar', '2026-12-12 16:18:42'),
(3, 3, 'Menunggu Pembayaran', '2026-12-12 16:19:09'),
(4, 3, 'Dibayar', '2026-12-12 16:19:12'),
(5, 4, 'Menunggu Pembayaran', '2026-12-12 17:07:25'),
(6, 4, 'Menunggu Verifikasi', '2026-12-12 17:08:51'),
(7, 3, 'Diproses', '2026-12-12 17:10:28'),
(8, 5, 'Menunggu Pembayaran', '2026-12-12 17:15:42'),
(9, 5, 'Menunggu Verifikasi', '2026-12-12 17:16:01'),
(10, 5, 'Dibayar', '2026-12-12 17:16:50'),
(11, 5, 'Dikirim', '2026-12-12 17:17:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `point_logs`
--

CREATE TABLE `point_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_no` varchar(30) DEFAULT NULL,
  `description` varchar(150) NOT NULL,
  `points` int(11) NOT NULL,
  `balance` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(30) NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sold` int(11) NOT NULL DEFAULT 0,
  `rating` decimal(2,1) NOT NULL DEFAULT 4.5,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `label` varchar(40) DEFAULT NULL,
  `short_desc` varchar(255) DEFAULT NULL,
  `ingredients` varchar(255) DEFAULT NULL,
  `shelf_life` varchar(100) DEFAULT NULL,
  `storage` varchar(255) DEFAULT NULL,
  `variants` varchar(255) DEFAULT NULL,
  `gallery` text DEFAULT NULL,
  `review_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `sold`, `rating`, `description`, `image`, `label`, `short_desc`, `ingredients`, `shelf_life`, `storage`, `variants`, `gallery`, `review_count`) VALUES
(5, 'Croissant Butter', 'Pastry', 25000, 29, 66, 4.8, 'Croissant dengan lapisan pastry yang renyah di luar dan lembut di dalam. Memiliki aroma butter yang khas.', 'croissant-butter.jpg', 'Favorit', 'Croissant renyah dengan aroma butter.', 'Tepung terigu, butter, susu, gula, ragi, garam.', '1-2 hari', 'Simpan dalam wadah tertutup.', '', '[]', 24),
(6, 'Roti Sobek Cokelat', 'Roti', 28000, 19, 43, 4.7, 'Roti sobek dengan tekstur lembut dan isian cokelat yang nikmat untuk camilan keluarga.', 'roti-sobek-cokelat.jpg', 'Favorit', 'Roti lembut dengan isian cokelat.', 'Tepung terigu, telur, susu, gula, butter, ragi, cokelat.', '2 hari', 'Simpan dalam wadah tertutup.', '', '[]', 15),
(7, 'Red Velvet Slice', 'Kue', 35000, 15, 55, 4.9, 'Potongan red velvet dengan tekstur lembut dan lapisan cream cheese frosting yang creamy.', 'red-velvet-slice.jpg', 'Best Seller', 'Red velvet lembut dengan cream cheese.', 'Tepung terigu, telur, cokelat, butter, susu, cream cheese.', '2 hari', 'Simpan dalam lemari pendingin.', '', '[]', 27),
(8, 'Nastar Premium (Toples)', 'Kue Kering', 85000, 25, 72, 4.9, 'Nastar dengan tekstur lembut dan isian selai nanas. Dikemas dalam toples praktis.', 'nastar-premium.jpg', 'Premium', 'Nastar lembut dengan selai nanas.', 'Tepung terigu, butter, telur, gula, selai nanas.', '3-5 minggu', 'Simpan dalam toples tertutup di tempat kering.', 'Toples kecil, Toples besar', '[]', 32),
(9, 'Pain au Chocolat', 'Pastry', 27000, 0, 31, 4.7, 'Pastry berlapis dengan tekstur renyah dan isian cokelat yang nikmat.', 'pain-au-chocolat.jpg', 'Premium', 'Pastry berlapis dengan isian cokelat.', 'Tepung terigu, butter, cokelat, susu, gula, ragi.', '1-2 hari', 'Simpan dalam wadah tertutup.', '', '[]', 11),
(10, 'Roti Tawar Gandum', 'Roti', 22000, 39, 39, 4.6, 'Roti tawar gandum dengan tekstur lembut untuk sarapan dan bekal sehari-hari.', 'roti-tawar-gandum.jpg', 'Daily Fresh', 'Roti gandum lembut untuk sarapan.', 'Tepung gandum, tepung terigu, susu, gula, ragi, garam.', '3 hari', 'Simpan dalam kemasan tertutup.', '', '[]', 13),
(11, 'Kastengel Keju', 'Kue Kering', 90000, 18, 51, 4.8, 'Kastengel dengan cita rasa gurih dan tekstur renyah serta aroma keju yang khas.', 'kastengel-keju.jpg', 'Premium', 'Kue kering gurih dengan taburan keju.', 'Tepung terigu, butter, keju, telur, susu.', '3-4 minggu', 'Simpan dalam toples tertutup.', 'Toples kecil, Toples besar', '[]', 21),
(12, 'Brownies Fudgy', 'Kue', 65000, 15, 36, 4.8, 'Brownies dengan tekstur padat, lembap, dan rasa cokelat yang intens.', 'brownies-fudgy.jpg', 'Favorit', 'Brownies cokelat dengan tekstur fudgy.', 'Cokelat, tepung terigu, telur, gula, butter.', '3 hari', 'Simpan dalam wadah tertutup.', '', '[]', 14),
(13, 'Tiramisu Cake', 'Kue', 45000, 11, 30, 4.8, 'Tiramisu cake dengan perpaduan cake lembut, krim mascarpone, kopi, dan taburan kakao.', 'tiramisu-cake.jpg', 'Premium', 'Cake lembut dengan krim dan kakao.', 'Tepung terigu, telur, kopi, mascarpone, gula, kakao.', '2 hari', 'Simpan dalam lemari pendingin.', '', '[]', 9),
(14, 'Cinnamon Roll', 'Pastry', 22000, 20, 33, 4.7, 'Cinnamon roll dengan adonan lembut, isian kayu manis, gula, dan lapisan glaze.', 'cinnamon-roll.jpg', 'Favorit', 'Pastry gulung kayu manis dengan glaze.', 'Tepung terigu, butter, susu, gula, kayu manis, ragi.', '2 hari', 'Simpan dalam wadah tertutup.', '', '[]', 10),
(15, 'Sagu Keju Premium', 'Kue Kering', 75000, 20, 26, 4.7, 'Sagu keju dengan tekstur ringan dan renyah serta perpaduan rasa gurih keju.', 'sagu-keju-premium.jpg', 'Premium', 'Sagu keju renyah dengan aroma keju.', 'Tepung sagu, keju, butter, telur, gula, santan.', '3-4 minggu', 'Simpan dalam toples tertutup di tempat kering.', 'Toples kecil, Toples besar', '[]', 8),
(16, 'Black Forest', 'Kue', 150000, 8, 1, 0.0, 'Nikmati kelezatan Black Forest Cake dari ELIVTA Bakery, kue klasik yang menghadirkan perpaduan rasa cokelat dan krim yang menggugah selera. Dibuat dari lapisan sponge cake cokelat yang lembut dan moist, dipadukan dengan whipped cream yang ringan serta isian ceri yang memberikan sentuhan rasa manis dan sedikit asam.\r\n\r\nBagian luar kue dihiasi dengan taburan cokelat serut yang menggoda dan dekorasi ceri yang cantik, menjadikannya tidak hanya lezat tetapi juga menarik untuk disajikan.\r\n\r\nBlack Forest Cake menjadi pilihan sempurna untuk berbagai perayaan, seperti ulang tahun, anniversary, acara keluarga, maupun sekadar memberikan kejutan manis kepada orang tersayang.\r\n\r\n**Keistimewaan Produk:**\r\n- Sponge cake cokelat yang lembut dan moist.\r\n- Lapisan whipped cream yang creamy.\r\n- Perpaduan rasa cokelat dan ceri.\r\n- Topping cokelat serut dan dekorasi ceri.\r\n- Cocok untuk berbagai acara dan perayaan spesial.', '1797094295_8006126647280f2b123b.jpg', 'Best Seller', 'Black Forest Cake dengan perpaduan lembutnya sponge cake cokelat, lapisan krim yang creamy, dan sensasi manis khas cokelat serta ceri. Cocok untuk menemani momen spesial bersama orang tersayang.', 'Tepung terigu, butter, telur, gula, Chocolate', '1-2 Hari', 'Simpan Dalam Lemari Pendingin', '', '[]', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `role` varchar(10) DEFAULT 'member',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `points`, `role`, `created_at`) VALUES
(1, 'Elsa Olivia Hutabarat', 'elsaolivia83@gmail.com', '081238840586', '$2y$10$FW5wjVRbVcaXPauRw010ZeMJSp2.2C/XSiweMm7wmd846MrNzyiSO', 0, 'member', '2026-12-12 17:03:31'),
(2, 'Admin ELIVTA', 'admin@gmail.com', '081234567890', '$2y$10$cSRrsePKd5u0s.9DKyQ2Eu5/oEO2PZoWsOktnOzx5XxhE6B5qhUmy', 0, 'admin', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `code` varchar(30) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'percent',
  `value` int(11) NOT NULL,
  `min_subtotal` int(11) NOT NULL DEFAULT 0,
  `max_discount` int(11) DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `type`, `value`, `min_subtotal`, `max_discount`, `expires_at`, `is_active`) VALUES
(1, 'ELIVTA10', 'percent', 10, 100000, 50000, NULL, 1),
(2, 'HEMAT15K', 'fixed', 15000, 150000, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`) VALUES
(4, 1, 5),
(6, 1, 6),
(5, 1, 8);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_no` (`order_no`);

--
-- Indeks untuk tabel `order_events`
--
ALTER TABLE `order_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_events_order_id` (`order_id`);

--
-- Indeks untuk tabel `point_logs`
--
ALTER TABLE `point_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indeks untuk tabel `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id_product_id` (`user_id`,`product_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `order_events`
--
ALTER TABLE `order_events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `point_logs`
--
ALTER TABLE `point_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
