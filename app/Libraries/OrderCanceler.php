<?php

namespace App\Libraries;

use App\Models\OrderModel;

class OrderCanceler
{
    /**
     * Membatalkan pesanan, mengembalikan stok,
     * dan mengembalikan poin yang sebelumnya digunakan.
     */
    public function cancel(array $order): void
    {
        $db = \Config\Database::connect();

        $orderId = (int) ($order['id'] ?? 0);

        if ($orderId <= 0) {
            throw new \RuntimeException('ID pesanan tidak valid.');
        }

        $db->transBegin();

        try {
            // Kunci pesanan agar tidak dibatalkan dua kali.
            $lockedOrder = $db->query(
                'SELECT * FROM orders WHERE id = ? FOR UPDATE',
                [$orderId]
            )->getRowArray();

            if (!$lockedOrder) {
                throw new \RuntimeException('Pesanan tidak ditemukan.');
            }

            $currentStatus = $lockedOrder['status'] ?? '';

            if ($currentStatus === 'Dibatalkan') {
                throw new \RuntimeException('Pesanan sudah dibatalkan.');
            }

            // Pesanan selesai tidak boleh dibatalkan melalui admin.
            if ($currentStatus === 'Selesai') {
                throw new \RuntimeException(
                    'Pesanan yang sudah selesai tidak dapat dibatalkan.'
                );
            }

            // Validasi data item pesanan.
            $items = json_decode(
                (string) ($lockedOrder['items'] ?? '[]'),
                true
            );

            if (!is_array($items)) {
                throw new \RuntimeException(
                    'Data item pesanan tidak valid.'
                );
            }

            // Kembalikan stok produk untuk item pesanan biasa.
            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }

                if (($item['type'] ?? '') !== 'daily') {
                    continue;
                }

                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = (int) ($item['qty'] ?? 0);

                if ($productId <= 0 || $quantity <= 0) {
                    continue;
                }

                $product = $db->query(
                    'SELECT * FROM products WHERE id = ? FOR UPDATE',
                    [$productId]
                )->getRowArray();

                if (!$product) {
                    continue;
                }

                $updated = $db->table('products')
                    ->where('id', $productId)
                    ->update([
                        'stock' => (int) $product['stock'] + $quantity,
                        'sold' => max(
                            0,
                            (int) $product['sold'] - $quantity
                        ),
                    ]);

                if (!$updated) {
                    throw new \RuntimeException(
                        'Stok produk gagal dikembalikan.'
                    );
                }
            }

            // Kembalikan poin yang digunakan pelanggan.
            $userId = (int) ($lockedOrder['user_id'] ?? 0);
            $pointsUsed = (int) ($lockedOrder['points_used'] ?? 0);

            if ($userId > 0 && $pointsUsed > 0) {
                (new PointLedger())->record(
                    $userId,
                    $pointsUsed,
                    'Poin dikembalikan, pesanan ' .
                        $lockedOrder['order_no'] . ' dibatalkan',
                    $lockedOrder['order_no']
                );
            }

            // Catat riwayat pembatalan.
            (new OrderTimeline())->record(
                $orderId,
                'Dibatalkan'
            );

            // Ubah status setelah proses pengembalian berhasil.
            $updated = $db->table('orders')
                ->where('id', $orderId)
                ->where('status', $currentStatus)
                ->update([
                    'status' => 'Dibatalkan',
                ]);

            if (!$updated || $db->affectedRows() < 1) {
                throw new \RuntimeException(
                    'Status pesanan gagal diperbarui.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi pembatalan pesanan gagal.'
                );
            }

            $db->transCommit();

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Pembatalan pesanan gagal: ' . $e->getMessage()
            );

            throw $e;
        }
    }
}
