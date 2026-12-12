<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'order_no',
        'user_id',
        'recipient',
        'phone',
        'address',
        'shipping',
        'shipping_cost',
        'points_used',
        'points_earned',
        'total',
        'payment',

        // Pembayaran manual
        'payment_proof',
        'payment_uploaded_at',
        'payment_verified_at',
        'payment_rejection_reason',

        // Status pesanan
        'status',
        'has_custom',
        'items',
        'created_at',

        // Pengiriman
        'courier_note',
        'courier_name',
        'courier_plate',

        // Voucher dan jadwal
        'voucher_code',
        'voucher_discount',
        'delivery_date',
        'delivery_slot',
    ];
}
