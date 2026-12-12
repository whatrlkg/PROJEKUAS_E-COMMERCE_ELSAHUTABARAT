<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table            = 'addresses';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'user_id',
        'label',
        'recipient',
        'phone',
        'province',
        'city',
        'district',
        'village',
        'postal_code',
        'address',
        'note',
        'latitude',
        'longitude',
        'is_default',
    ];
}
