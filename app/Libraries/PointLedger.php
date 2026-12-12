<?php

namespace App\Libraries;

class PointLedger
{
    /**
     * Mengubah saldo poin dan mencatat riwayatnya.
     *
     * Pemberian poin dari nomor pesanan yang sama
     * tidak boleh dilakukan lebih dari satu kali.
     */
    public function record(
        int $userId,
        int $delta,
        string $description,
        ?string $orderNo = null
    ): void {
        if ($userId <= 0 || $delta === 0) {
            return;
        }

        $db = \Config\Database::connect();

        $db->transBegin();

        try {
            // Kunci data pelanggan agar perubahan saldo
            // tidak saling bertabrakan.
            $user = $db->query(
                'SELECT id, points FROM users WHERE id = ? FOR UPDATE',
                [$userId]
            )->getRowArray();

            if (!$user) {
                throw new \RuntimeException('Akun pelanggan tidak ditemukan.');
            }

            // Cegah pemberian poin pesanan yang sama berulang kali.
            if ($delta > 0 && $orderNo !== null) {
                $duplicate = $db->table('point_logs')
                    ->where('user_id', $userId)
                    ->where('order_no', $orderNo)
                    ->where('description', $description)
                    ->where('points', $delta)
                    ->countAllResults();

                if ($duplicate > 0) {
                    $db->transCommit();
                    return;
                }
            }

            $currentBalance = (int) ($user['points'] ?? 0);

            $newBalance = max(0, $currentBalance + $delta);

            // Perbarui saldo pelanggan.
            $updated = $db->table('users')
                ->where('id', $userId)
                ->update([
                    'points' => $newBalance,
                ]);

            if (!$updated) {
                throw new \RuntimeException('Saldo poin gagal diperbarui.');
            }

            // Simpan riwayat perubahan poin.
            $inserted = $db->table('point_logs')->insert([
                'user_id'     => $userId,
                'order_no'    => $orderNo,
                'description' => $description,
                'points'      => $delta,
                'balance'     => $newBalance,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            if (!$inserted) {
                throw new \RuntimeException('Riwayat poin gagal disimpan.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi poin gagal.');
            }

            $db->transCommit();

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'PointLedger gagal: ' . $e->getMessage()
            );

            throw $e;
        }
    }
}
