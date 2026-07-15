<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama_perusahaan',
        'alamat',
        'no_hp_perusahaan',
        'template_struk',
    ];

    public function profile(): array
    {
        return $this->first() ?? [
            'nama_perusahaan'  => 'Honda Sparepart Motor',
            'alamat'           => 'Alamat bengkel belum diatur',
            'no_hp_perusahaan' => '-',
        ];
    }
}
