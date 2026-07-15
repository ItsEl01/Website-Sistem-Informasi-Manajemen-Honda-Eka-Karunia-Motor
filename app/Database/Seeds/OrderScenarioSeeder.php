<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTimeImmutable;

class OrderScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();
        $adminId = $admin['id'] ?? null;
        $today = new DateTimeImmutable(date('Y-m-d'));
        $now = date('Y-m-d H:i:s');

        $scenarios = [
            [
                'order' => [
                    'kode_order'        => 'SCN-SELESAI-001',
                    'nama_customer'     => 'Raka Pratama',
                    'no_hp'             => '628121110001',
                    'jenis_sepeda'      => 'Vario 160',
                    'tanggal_pesan'     => $today->modify('-28 days')->format('Y-m-d'),
                    'tanggal_estimasi'  => $today->modify('-7 days')->format('Y-m-d'),
                    'tanggal_barang_datang' => $today->modify('-10 days')->format('Y-m-d'),
                    'tanggal_diambil'   => $today->modify('-8 days')->format('Y-m-d'),
                    'harga_total'       => 285000,
                    'total_dibayar'     => 285000,
                    'sisa_pembayaran'   => 0,
                    'status_barang'     => 'selesai',
                    'status_pembayaran' => 'lunas',
                    'catatan'           => 'Skenario: pesanan selesai dan sudah lunas.',
                ],
                'items' => [
                    ['nama_sparepart' => 'Kampas Rem Belakang', 'no_part' => 'SCN-KRB-001', 'jumlah' => 1, 'harga_satuan' => 185000],
                    ['nama_sparepart' => 'Oli Gardan', 'no_part' => 'SCN-OGD-001', 'jumlah' => 1, 'harga_satuan' => 100000],
                ],
                'payments' => [
                    ['kode_payment' => 'SCN-PAY-SELESAI-001', 'jenis_pembayaran' => 'pelunasan', 'nominal' => 285000, 'metode_pembayaran' => 'tunai', 'keterangan' => 'Pembayaran lunas pesanan selesai.'],
                ],
            ],
            [
                'order' => [
                    'kode_order'        => 'SCN-TERLAMBAT-001',
                    'nama_customer'     => 'Dewi Anggraini',
                    'no_hp'             => '628121110002',
                    'jenis_sepeda'      => 'Beat Deluxe',
                    'tanggal_pesan'     => $today->modify('-36 days')->format('Y-m-d'),
                    'tanggal_estimasi'  => $today->modify('-15 days')->format('Y-m-d'),
                    'tanggal_barang_datang' => null,
                    'tanggal_diambil'   => null,
                    'harga_total'       => 735000,
                    'total_dibayar'     => 0,
                    'sisa_pembayaran'   => 735000,
                    'status_barang'     => 'menunggu',
                    'status_pembayaran' => 'belum_bayar',
                    'catatan'           => 'Skenario: barang belum tiba melewati tanggal estimasi.',
                ],
                'items' => [
                    ['nama_sparepart' => 'Cover Body Kanan', 'no_part' => 'SCN-CVR-R-001', 'jumlah' => 1, 'harga_satuan' => 735000],
                ],
                'payments' => [],
            ],
            [
                'order' => [
                    'kode_order'        => 'SCN-CEPAT-001',
                    'nama_customer'     => 'Mika Santoso',
                    'no_hp'             => '628121110003',
                    'jenis_sepeda'      => 'PCX 160',
                    'tanggal_pesan'     => $today->modify('-5 days')->format('Y-m-d'),
                    'tanggal_estimasi'  => $today->modify('+16 days')->format('Y-m-d'),
                    'tanggal_barang_datang' => $today->modify('-1 day')->format('Y-m-d'),
                    'tanggal_diambil'   => null,
                    'harga_total'       => 420000,
                    'total_dibayar'     => 420000,
                    'sisa_pembayaran'   => 0,
                    'status_barang'     => 'tiba',
                    'status_pembayaran' => 'lunas',
                    'catatan'           => 'Skenario: barang tiba lebih cepat dari estimasi.',
                ],
                'items' => [
                    ['nama_sparepart' => 'Filter Udara PCX', 'no_part' => 'SCN-FUD-PCX', 'jumlah' => 1, 'harga_satuan' => 220000],
                    ['nama_sparepart' => 'Busi Iridium', 'no_part' => 'SCN-BSI-001', 'jumlah' => 1, 'harga_satuan' => 200000],
                ],
                'payments' => [
                    ['kode_payment' => 'SCN-PAY-CEPAT-001', 'jenis_pembayaran' => 'pelunasan', 'nominal' => 420000, 'metode_pembayaran' => 'qris', 'keterangan' => 'Lunas saat barang tiba lebih cepat.'],
                ],
            ],
            [
                'order' => [
                    'kode_order'        => 'SCN-TIBA-DP-001',
                    'nama_customer'     => 'Nadia Fitri',
                    'no_hp'             => '628121110004',
                    'jenis_sepeda'      => 'ADV 160',
                    'tanggal_pesan'     => $today->modify('-14 days')->format('Y-m-d'),
                    'tanggal_estimasi'  => $today->modify('+7 days')->format('Y-m-d'),
                    'tanggal_barang_datang' => $today->format('Y-m-d'),
                    'tanggal_diambil'   => null,
                    'harga_total'       => 980000,
                    'total_dibayar'     => 300000,
                    'sisa_pembayaran'   => 680000,
                    'status_barang'     => 'tiba',
                    'status_pembayaran' => 'dp',
                    'catatan'           => 'Skenario: barang sudah tiba, pembayaran masih DP.',
                ],
                'items' => [
                    ['nama_sparepart' => 'Windshield ADV', 'no_part' => 'SCN-WND-ADV', 'jumlah' => 1, 'harga_satuan' => 980000],
                ],
                'payments' => [
                    ['kode_payment' => 'SCN-PAY-TIBADP-001', 'jenis_pembayaran' => 'dp', 'nominal' => 300000, 'metode_pembayaran' => 'transfer', 'keterangan' => 'DP awal, sisa dibayar saat pengambilan.'],
                ],
            ],
            [
                'order' => [
                    'kode_order'        => 'SCN-AKTIF-001',
                    'nama_customer'     => 'Bayu Laksono',
                    'no_hp'             => '628121110005',
                    'jenis_sepeda'      => 'Scoopy',
                    'tanggal_pesan'     => $today->modify('-2 days')->format('Y-m-d'),
                    'tanggal_estimasi'  => $today->modify('+19 days')->format('Y-m-d'),
                    'tanggal_barang_datang' => null,
                    'tanggal_diambil'   => null,
                    'harga_total'       => 165000,
                    'total_dibayar'     => 50000,
                    'sisa_pembayaran'   => 115000,
                    'status_barang'     => 'menunggu',
                    'status_pembayaran' => 'dp',
                    'catatan'           => 'Skenario: pesanan aktif normal, belum tiba.',
                ],
                'items' => [
                    ['nama_sparepart' => 'Cover Spion Kiri', 'no_part' => 'SCN-SPN-L-001', 'jumlah' => 1, 'harga_satuan' => 165000],
                ],
                'payments' => [
                    ['kode_payment' => 'SCN-PAY-AKTIF-001', 'jenis_pembayaran' => 'dp', 'nominal' => 50000, 'metode_pembayaran' => 'tunai', 'keterangan' => 'DP pesanan aktif.'],
                ],
            ],
        ];

        foreach ($scenarios as $scenario) {
            if ($this->db->table('orders')->where('kode_order', $scenario['order']['kode_order'])->countAllResults() > 0) {
                continue;
            }

            $order = $scenario['order'];
            $order['sparepart'] = $scenario['items'][0]['nama_sparepart'];
            $order['created_by'] = $adminId;
            $order['created_at'] = $now;
            $order['updated_at'] = $now;

            $this->db->table('orders')->insert($order);
            $orderId = (int) $this->db->insertID();

            foreach ($scenario['items'] as $item) {
                $item['order_id'] = $orderId;
                $item['subtotal'] = $item['jumlah'] * $item['harga_satuan'];
                $item['created_at'] = $now;

                $this->db->table('order_items')->insert($item);
            }

            foreach ($scenario['payments'] as $payment) {
                if ($this->db->table('payments')->where('kode_payment', $payment['kode_payment'])->countAllResults() > 0) {
                    continue;
                }

                $payment['order_id'] = $orderId;
                $payment['tanggal_bayar'] = $now;
                $payment['created_by'] = $adminId;
                $payment['created_at'] = $now;

                $this->db->table('payments')->insert($payment);
            }
        }
    }
}
