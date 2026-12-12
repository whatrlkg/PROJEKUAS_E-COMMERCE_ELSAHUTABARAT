<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table         = 'vouchers';
    protected $allowedFields = ['code', 'type', 'value', 'min_subtotal', 'max_discount', 'expires_at', 'is_active'];

    /**
     * Periksa kode voucher terhadap subtotal belanja.
     */
    public function evaluate(string $code, int $subtotal): array
    {
        $fail = fn (string $message) => ['ok' => false, 'discount' => 0, 'code' => '', 'message' => $message];

        $voucher = $this->where('code', strtoupper(trim($code)))->where('is_active', 1)->first();

        if (! $voucher) {
            return $fail('Kode voucher tidak ditemukan');
        }

        if ($voucher['expires_at'] && $voucher['expires_at'] < date('Y-m-d')) {
            return $fail('Kode voucher sudah kedaluwarsa');
        }

        if ($subtotal < (int) $voucher['min_subtotal']) {
            return $fail('Minimal belanja ' . rupiah($voucher['min_subtotal']));
        }

        $discount = $voucher['type'] === 'percent'
            ? intdiv($subtotal * (int) $voucher['value'], 100)
            : (int) $voucher['value'];

        if ($voucher['max_discount']) {
            $discount = min($discount, (int) $voucher['max_discount']);
        }

        return [
            'ok'       => true,
            'discount' => min($discount, $subtotal),
            'code'     => $voucher['code'],
            'message'  => 'Voucher dipakai: ' . $voucher['code'],
        ];
    }
}