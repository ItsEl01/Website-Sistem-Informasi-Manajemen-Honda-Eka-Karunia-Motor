<?php

namespace App\Controllers;

use App\Libraries\BackupStatus;
use App\Libraries\ExcelBackupExporter;
use App\Libraries\OrderPeriodBuckets;
use DateTimeImmutable;

class BackupController extends BaseController
{
    public function excel()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $range = (string) $this->request->getGet('range');
        $scope = (string) ($this->request->getGet('scope') ?: 'all');
        $filters = [
            'q'                 => trim((string) $this->request->getGet('q')),
            'status_barang'     => (string) $this->request->getGet('status_barang'),
            'status_pembayaran' => (string) $this->request->getGet('status_pembayaran'),
            'period'            => (string) $this->request->getGet('period'),
            'scope'             => $scope,
            'range'             => $range,
        ];

        $orders = $this->orders($filters);
        $orderIds = array_map(static fn (array $order): int => (int) $order['id'], $orders);
        $items = $this->items($orderIds);
        $payments = $this->payments($orderIds);

        $meta = [
            'generated_at' => date('Y-m-d H:i:s'),
            'label'        => $this->backupLabel($filters),
            'filter_label' => $this->filterLabel($filters),
        ];

        $content = (new ExcelBackupExporter())->build($orders, $items, $payments, $meta);
        $filename = $this->filename($filters);

        if (in_array($range, ['weekly', 'monthly', 'all'], true) && $scope === 'all') {
            (new BackupStatus())->mark($range, count($orders));
        }

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->setBody($content);
    }

    /**
     * @param array<string, string> $filters
     *
     * @return list<array<string, mixed>>
     */
    private function orders(array $filters): array
    {
        $builder = db_connect()->table('orders o')
            ->select('o.*, u.name AS created_by_name')
            ->join('users u', 'u.id = o.created_by', 'left')
            ->orderBy('o.tanggal_pesan', 'DESC')
            ->orderBy('o.id', 'DESC');

        if ($filters['scope'] === 'active') {
            $builder->whereNotIn('o.status_barang', ['selesai', 'diambil']);
        } elseif ($filters['scope'] === 'history') {
            $builder->whereIn('o.status_barang', ['selesai', 'diambil']);
        }

        if ($filters['q'] !== '') {
            $builder->groupStart()
                ->like('o.kode_order', $filters['q'])
                ->orLike('o.nama_customer', $filters['q'])
                ->orLike('o.no_hp', $filters['q'])
                ->groupEnd();
        }

        if ($filters['status_barang'] === 'terlambat') {
            $builder->where('o.status_barang', 'menunggu')
                ->where('o.tanggal_estimasi <', date('Y-m-d'));
        } elseif ($filters['status_barang'] !== '') {
            $builder->where('o.status_barang', $filters['status_barang']);
        }

        if ($filters['status_pembayaran'] !== '') {
            $builder->where('o.status_pembayaran', $filters['status_pembayaran']);
        }

        if ($dateBound = OrderPeriodBuckets::queryDateBound($filters['period'])) {
            $builder->where('o.tanggal_pesan ' . $dateBound['operator'], $dateBound['date']);
        }

        if ($rangeBound = $this->rangeDateBound($filters['range'])) {
            $builder->where('o.tanggal_pesan >=', $rangeBound);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * @param list<int> $orderIds
     *
     * @return list<array<string, mixed>>
     */
    private function items(array $orderIds): array
    {
        if ($orderIds === []) {
            return [];
        }

        return db_connect()->table('order_items oi')
            ->select('oi.*, o.kode_order, o.nama_customer, o.no_hp, o.jenis_sepeda, o.tanggal_pesan, o.tanggal_estimasi, o.status_barang, o.status_pembayaran')
            ->join('orders o', 'o.id = oi.order_id')
            ->whereIn('oi.order_id', $orderIds)
            ->orderBy('o.tanggal_pesan', 'DESC')
            ->orderBy('oi.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * @param list<int> $orderIds
     *
     * @return list<array<string, mixed>>
     */
    private function payments(array $orderIds): array
    {
        if ($orderIds === []) {
            return [];
        }

        return db_connect()->table('payments p')
            ->select('p.*, o.kode_order, o.nama_customer, o.no_hp, u.name AS created_by_name')
            ->join('orders o', 'o.id = p.order_id')
            ->join('users u', 'u.id = p.created_by', 'left')
            ->whereIn('p.order_id', $orderIds)
            ->orderBy('p.tanggal_bayar', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    private function rangeDateBound(string $range): ?string
    {
        $today = new DateTimeImmutable(date('Y-m-d'));

        return match ($range) {
            'weekly'  => $today->modify('-6 days')->format('Y-m-d'),
            'monthly' => $today->modify('-29 days')->format('Y-m-d'),
            default   => null,
        };
    }

    /**
     * @param array<string, string> $filters
     */
    private function backupLabel(array $filters): string
    {
        if ($filters['range'] === 'weekly') {
            return 'Backup Mingguan';
        }

        if ($filters['range'] === 'monthly') {
            return 'Backup Bulanan';
        }

        if ($filters['range'] === 'all') {
            return 'Backup Semua Data';
        }

        return $filters['scope'] === 'history' ? 'Export Riwayat Pesanan' : 'Export Pesanan';
    }

    /**
     * @param array<string, string> $filters
     */
    private function filterLabel(array $filters): string
    {
        $labels = [];

        if ($filters['scope'] === 'active') {
            $labels[] = 'Pesanan aktif';
        } elseif ($filters['scope'] === 'history') {
            $labels[] = 'Riwayat selesai';
        } else {
            $labels[] = 'Semua pesanan';
        }

        if ($filters['range'] === 'weekly') {
            $labels[] = '7 hari terakhir';
        } elseif ($filters['range'] === 'monthly') {
            $labels[] = '30 hari terakhir';
        } elseif ($filters['range'] === 'all') {
            $labels[] = 'semua tanggal';
        }

        foreach (['q', 'status_barang', 'status_pembayaran', 'period'] as $field) {
            if ($filters[$field] !== '') {
                $labels[] = $field . ': ' . $filters[$field];
            }
        }

        return implode('; ', $labels);
    }

    /**
     * @param array<string, string> $filters
     */
    private function filename(array $filters): string
    {
        $prefix = match ($filters['range']) {
            'weekly'  => 'backup_mingguan',
            'monthly' => 'backup_bulanan',
            'all'     => 'backup_semua_data',
            default   => $filters['scope'] === 'history' ? 'export_riwayat_pesanan' : 'export_pesanan',
        };

        return $prefix . '_' . date('Ymd_His') . '.xls';
    }
}
