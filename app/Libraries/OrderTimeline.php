<?php

namespace App\Libraries;

/**
 * Riwayat status pesanan: kapan tiap status terjadi dan perkiraan tiba.
 */
class OrderTimeline
{
    const DAILY = [
        ['label' => 'Dibayar',  'icon' => 'wallet'],
        ['label' => 'Diproses', 'icon' => 'store'],
        ['label' => 'Dikirim',  'icon' => 'truck'],
        ['label' => 'Selesai',  'icon' => 'package'],
    ];

    const CUSTOM = [
        ['label' => 'Dibayar',       'icon' => 'wallet'],
        ['label' => 'Sedang Dibuat', 'icon' => 'cake'],
        ['label' => 'Siap',          'icon' => 'package'],
        ['label' => 'Dikirim',       'icon' => 'truck'],
        ['label' => 'Selesai',       'icon' => 'check'],
    ];

    public function steps(array $order): array
    {
        return $order['has_custom'] ? self::CUSTOM : self::DAILY;
    }

    public function record(int $orderId, string $status): void
    {
        db_connect()->table('order_events')->insert([
            'order_id'   => $orderId,
            'status'     => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Waktu terakhir tiap status, contoh: ['Dibayar' => '2026-12-12 15:39:15'].
     */
    public function times(int $orderId): array
    {
        $rows = db_connect()->table('order_events')
            ->where('order_id', $orderId)
            ->orderBy('id')
            ->get()
            ->getResultArray();

        $times = [];

        foreach ($rows as $row) {
            $times[$row['status']] = $row['created_at'];
        }

        return $times;
    }

    /**
     * Perkiraan pesanan tiba, sudah berupa teks.
     */
    
public function estimate(array $order, array $times): string
{
    if (($order['status'] ?? '') === 'Dibatalkan') {
        return '';
    }

    // Custom cake: sesuai tanggal acara dan jam pengiriman
    if (! empty($order['has_custom']) && ! empty($order['delivery_date'])) {
        $date = date(
            'd F Y',
            strtotime($order['delivery_date'])
        );

        $slot = ! empty($order['delivery_slot'])
            ? ', ' . str_replace('-', '–', $order['delivery_slot'])
            : '';

        return $date . $slot;
    }

    $base = strtotime(
        $times['Dikirim']
        ?? $times['Dibayar']
        ?? $order['created_at']
    );

    // Kurir Instan: perkiraan maksimal 2 jam
    if (($order['shipping'] ?? '') === 'instan') {
        return date('d F Y, H:i', $base + 2 * 3600);
    }

    // Kurir Reguler: perkiraan 2–3 hari
    $tanggalAwal = date('d F Y', $base + 2 * 86400);
    $tanggalAkhir = date('d F Y', $base + 3 * 86400);

    return $tanggalAwal . ' – ' . $tanggalAkhir;
}

}