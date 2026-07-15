<?php

namespace App\Controllers;

use App\Libraries\BackupStatus;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $orders = (new OrderModel())->orderBy('updated_at', 'DESC')->findAll();

        $stats = [
            'total'        => count($orders),
            'menunggu'     => 0,
            'tiba'         => 0,
            'terlambat'    => 0,
            'selesai'      => 0,
            'belum_lunas'  => 0,
        ];

        foreach ($orders as $order) {
            $statusBarang = status_barang_tampil($order);
            if (isset($stats[$statusBarang])) {
                $stats[$statusBarang]++;
            }

            if (($order['status_pembayaran'] ?? '') !== 'lunas') {
                $stats['belum_lunas']++;
            }
        }

        return view('dashboard/index', [
            'title'        => 'Dashboard',
            'stats'        => $stats,
            'orders'       => array_slice($orders, 0, 8),
            'backupStatus' => (new BackupStatus())->summary(),
        ]);
    }
}
