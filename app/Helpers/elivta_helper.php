<?php

/**
 * Fungsi bantu Elivta Bakery.
 * Dimuat otomatis lewat Config/Autoload.php → $helpers = ['elivta'].
 */

/**
 * Format angka menjadi rupiah, contoh: 170000 → Rp170.000
 */
function rupiah($amount)
{
    return 'Rp' . number_format((int) $amount, 0, ',', '.');
}


/**
 * Jumlah baris item berbeda di keranjang,
 * bukan total kuantitas barang.
 */
function cart_count()
{
    return count(session('cart') ?? []);
}

/**
 * Jumlah produk di wishlist member.
 */
function wishlist_count()
{
    if (! session()->has('user_id')) {
        return 0;
    }

    return (new \App\Models\WishlistModel())
        ->where('user_id', session('user_id'))
        ->countAllResults();
}

/**
 * Daftar id produk di wishlist member yang sedang login.
 * Tamu selalu mendapat daftar kosong.
 */
function wishlist_ids()
{
    static $ids = null;

    if ($ids === null) {
        $ids = [];

        if (session()->has('user_id')) {
            $rows = db_connect()->table('wishlists')
                ->select('product_id')
                ->where('user_id', session('user_id'))
                ->groupBy('product_id')
                ->get()
                ->getResultArray();

            $ids = array_map(
                'intval',
                array_column($rows, 'product_id')
            );
        }
    }

    return $ids;
}

/**
 * Ikon SVG satu keluarga (garis tipis 1.75 px).
 *
 * @param string $name Nama ikon, misalnya 'search', 'heart', 'bag'
 * @param int    $size Ukuran dalam px
 */

function icon($name, $size = 20)
{
    $paths = [
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'heart'   => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/>',
        'bag'     => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'arrow'   => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'chevron' => '<path d="m9 6 6 6-6 6"/>',
        'chat'    => '<path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-6.2A8 8 0 1 1 21 12Z"/>',
        'pin'     => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'star'    => '<path d="m12 2 3 7 7 .6-5.3 4.7 1.6 7.2L12 17.8 5.7 21.5l1.6-7.2L2 9.6 9 9Z"/>',
        'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8Z"/>',
        'cake'    => '<path d="M4 20h16v-6a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3Z"/><path d="M12 11V7"/><path d="M12 3c1 1 1 2 0 3-1-1-1-2 0-3Z"/>',
        'award'   => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/>',
        'cart'    => '<circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 7H6"/>',
        'wallet'  => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
        'truck'   => '<path d="M1 4h13v12H1z"/><path d="M14 8h4l3 3v5h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'menu'    => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
        'close'   => '<path d="M6 6l12 12"/><path d="M18 6 6 18"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'upload'  => '<path d="M12 16V4"/><path d="m7 9 5-5 5 5"/><path d="M4 20h16"/>',
        'trash'   => '<path d="M4 7h16"/><path d="M9 7V4h6v3"/><path d="M6 7l1 13h10l1-13"/>',
        'plus'    => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'minus'   => '<path d="M5 12h14"/>',
        'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'eye'     => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="M3 3l18 18"/><path d="M10.6 6.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1"/><path d="M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4.3-1"/>',
        'check'   => '<path d="m5 12 5 5L20 7"/>',
        'edit'    => '<path d="M4 20h4L19 9l-4-4L4 16Z"/><path d="m14 6 4 4"/>',
                'store'   => '<path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M9 20v-6h6v6"/>',
        'package' => '<path d="M21 8 12 3 3 8v8l9 5 9-5Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/>',
        'home'    => '<path d="M3 11 12 3l9 8"/><path d="M5 9.5V20h14V9.5"/><path d="M10 20v-6h4v6"/>',
    ];

    $svgPath = $paths[$name] ?? '';

    return sprintf(
        '<svg class="i" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
        $size,
        $svgPath
    );
}

/**
 * Samakan format nomor HP.
 */
function normalize_phone($phone): string
{
    $clean = preg_replace('/[^\d+]/', '', (string) $phone);

    if (str_starts_with($clean, '+62')) {
        $clean = '0' . substr($clean, 3);
    } elseif (str_starts_with($clean, '62')) {
        $clean = '0' . substr($clean, 2);
    } elseif (str_starts_with($clean, '8')) {
        $clean = '0' . $clean;
    }

    return preg_replace('/\D/', '', $clean);
}

/**
 * Tanggal singkat Indonesia.
 */
function tanggal($date): string
{
    $time = $date ? strtotime((string) $date) : false;

    if (! $time) {
        return '-';
    }

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    return date('d', $time) . ' ' . $months[(int) date('n', $time) - 1] . ' ' . date('Y', $time);
}

/**
 * Kelompok status pesanan.
 */
function status_group(string $status): string
{
    return match (trim($status)) {
        'Menunggu Pembayaran' => 'menunggu',
        'Dikirim'             => 'dikirim',
        'Selesai'             => 'selesai',
        'Dibatalkan'          => 'dibatalkan',
        default               => 'diproses',
    };
    
/**
 * Tanggal lengkap, contoh: 20 September 2026
 */
function tgl_panjang($date)
{
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $time   = strtotime((string) $date);

    return date('j', $time) . ' ' . $months[(int) date('n', $time) - 1] . ' ' . date('Y', $time);
}

/**
 * Tanggal singkat, contoh: 20 Sep
 */
function tgl_pendek($date)
{
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $time   = strtotime((string) $date);

    return date('j', $time) . ' ' . $months[(int) date('n', $time) - 1];
}

/**
 * Tanggal dan jam, contoh: "Hari ini, 15.40" atau "20 Sep, 13.24"
 */
function waktu($datetime)
{
    $time  = strtotime((string) $datetime);
    $clock = date('H.i', $time);

    return date('Y-m-d', $time) === date('Y-m-d')
        ? 'Hari ini, ' . $clock
        : tgl_pendek($datetime) . ', ' . $clock;
}
}
