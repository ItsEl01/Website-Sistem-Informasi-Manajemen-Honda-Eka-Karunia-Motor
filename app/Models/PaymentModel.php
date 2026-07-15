<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'order_id',
        'kode_payment',
        'tanggal_bayar',
        'jenis_pembayaran',
        'nominal',
        'metode_pembayaran',
        'keterangan',
        'created_by',
        'created_at',
    ];

    public function generatePaymentCode(): string
    {
        $prefix = 'PAY-' . date('Ymd');
        $count = $this->like('kode_payment', $prefix, 'after')->countAllResults();

        return $prefix . '-' . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
