<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_order',
        'nama_customer',
        'no_hp',
        'jenis_sepeda',
        'sparepart',
        'tanggal_pesan',
        'tanggal_estimasi',
        'tanggal_barang_datang',
        'tanggal_diambil',
        'harga_total',
        'total_dibayar',
        'sisa_pembayaran',
        'status_barang',
        'status_pembayaran',
        'catatan',
        'created_by',
    ];

    public function generateOrderCode(string $date): string
    {
        $prefix = 'ORD-' . date('Ymd', strtotime($date));
        $count = $this->like('kode_order', $prefix, 'after')->countAllResults();

        return $prefix . '-' . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
