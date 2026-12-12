<?php

namespace App\Libraries;

use App\Models\ProductModel;

/**
 * Menyimpan, menggabungkan, dan menyegarkan keranjang belanja member.
 */
class CartStore
{
        /**
     * Kunci baris keranjang: produk + ukuran yang sama selalu menghasilkan kunci yang sama.
     */
    public static function key(int $productId, string $variant = ''): string
    {
        return 'p' . $productId . ($variant !== '' ? '-' . md5($variant) : '');
    }
    /**
     * Ambil keranjang tersimpan milik member.
     */
    public function load(int $userId): array
    {
        $row = db_connect()->table('carts')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        return $row ? (json_decode($row['items'], true) ?: []) : [];
    }

    /**
     * Simpan keranjang member (menimpa yang lama).
     */
    public function save(int $userId, array $cart): void
    {
        db_connect()->table('carts')->replace([
            'user_id'    => $userId,
            'items'      => json_encode($cart),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Gabungkan keranjang tersimpan dengan keranjang tamu.
     * Produk yang sama dijumlahkan, dibatasi stok.
     */
    public function merge(array $saved, array $guest): array
    {
        $merged = $saved;

        foreach ($guest as $key => $item) {
            if (! isset($merged[$key])) {
                $merged[$key] = $item;
                continue;
            }

            $max = $item['type'] === 'daily' ? max(1, (int) ($item['stock'] ?? 99)) : 1;

            $merged[$key]['qty'] = min($merged[$key]['qty'] + $item['qty'], $max);
        }

        return $merged;
    }

    /**
     * Samakan isi keranjang dengan data produk terbaru.
     */
      /**
     * Samakan isi keranjang dengan data produk terbaru,
     * dan gabungkan baris produk + ukuran yang sama.
     */
    public function refresh(array $cart): array
    {
        $products = new ProductModel();
        $minDate  = date('Y-m-d', strtotime('+3 days'));
        $clean    = [];
        $dropped  = 0;

        foreach ($cart as $key => $item) {
            if ($item['type'] === 'custom') {
                if ($item['event_date'] < $minDate) {
                    $dropped++;
                    continue;
                }

                $clean[$key] = $item;
                continue;
            }

            $product = $products->find($item['product_id'] ?? 0);
            $options = $product ? $products->variantList($product) : [];
            $variant = $options ? (string) ($item['variant'] ?? '') : '';

            // Produk hilang, stok habis, atau ukurannya sudah tidak tersedia
            $gone = ! $product
                || $product['stock'] < 1
                || ($options && ! in_array($variant, $options, true));

            if ($gone) {
                $dropped++;
                continue;
            }

            // Produk + ukuran yang sama dijadikan satu baris
            $newKey = self::key((int) $product['id'], $variant);
            $qty    = ($clean[$newKey]['qty'] ?? 0) + (int) $item['qty'];

            $clean[$newKey] = $products->cartItem($product, min($qty, (int) $product['stock']), $variant);
        }

        if ($dropped > 0) {
            session()->setFlashdata(
                'error',
                $dropped . ' item dihapus dari keranjang karena stok habis atau tidak tersedia lagi'
            );
        }

        return $clean;
    }
}