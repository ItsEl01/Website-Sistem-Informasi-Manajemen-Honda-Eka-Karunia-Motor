<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'order_id',
        'nama_sparepart',
        'no_part',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'created_at',
    ];
}
