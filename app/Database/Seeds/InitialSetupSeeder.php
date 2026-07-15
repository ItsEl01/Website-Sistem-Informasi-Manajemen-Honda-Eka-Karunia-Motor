<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSetupSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        if ($this->db->table('users')->where('username', 'admin')->countAllResults() === 0) {
            $this->db->table('users')->insert([
                'name'          => 'Administrator',
                'username'      => 'admin',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        if ($this->db->table('settings')->countAllResults() === 0) {
            $this->db->table('settings')->insert([
                'nama_perusahaan'  => 'Honda Sparepart Center',
                'alamat'           => 'Jl. Contoh Bengkel No. 10',
                'no_hp_perusahaan' => '6281234567890',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }
    }
}
