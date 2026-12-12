<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $allowedFields = [
        'name', 'category', 'price', 'stock', 'sold', 'rating', 'description', 'image',
        'label', 'short_desc', 'ingredients', 'shelf_life', 'storage',
        'variants', 'gallery', 'review_count',
    ];

    /**
     * Pilihan ukuran, dari kolom "variants" (dipisah koma): "15 cm,20 cm"
     */
    public function variantList(array $product): array
    {
        $items = array_map('trim', explode(',', (string) ($product['variants'] ?? '')));

        return array_values(array_filter($items));
    }

    /**
     * Foto utama + foto tambahan, maksimal 4.
     */
    public function photoList(array $product): array
    {
        $extra  = json_decode((string) ($product['gallery'] ?? ''), true) ?: [];
        $photos = array_filter(array_merge([$product['image'] ?? null], $extra));

        return array_slice(array_values($photos), 0, 4);
    }

    /**
     * Bentuk satu item keranjang untuk produk harian.
     */
    public function cartItem(array $product, int $qty = 1, string $variant = ''): array
    {
        return [
            'type'       => 'daily',
            'product_id' => (int) $product['id'],
            'image'      => $product['image'],
            'name'       => $product['name'],
            'variant'    => $variant,
            'price'      => (int) $product['price'],
            'stock'      => (int) $product['stock'],
            'qty'        => $qty,
        ];
    }
}   