<?php

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $amount): string
    {
        return 'Rp' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('tanggal_indo')) {
    function tanggal_indo(?string $date): string
    {
        if (! $date) {
            return '-';
        }

        return date('d-m-Y', strtotime($date));
    }
}

if (! function_exists('tanggal_waktu_indo')) {
    function tanggal_waktu_indo(?string $date): string
    {
        if (! $date) {
            return '-';
        }

        return date('d-m-Y H:i', strtotime($date));
    }
}

if (! function_exists('status_barang_tampil')) {
    function status_barang_tampil(array $order): string
    {
        if (($order['status_barang'] ?? '') === 'datang') {
            return 'tiba';
        }

        if (($order['status_barang'] ?? '') === 'diambil') {
            return 'selesai';
        }

        if (($order['status_barang'] ?? '') === 'menunggu'
            && ! empty($order['tanggal_estimasi'])
            && date('Y-m-d') > $order['tanggal_estimasi']
        ) {
            return 'terlambat';
        }

        return $order['status_barang'] ?? 'menunggu';
    }
}

if (! function_exists('label_status_barang')) {
    function label_status_barang(string $status): string
    {
        return [
            'menunggu'  => 'Menunggu Barang',
            'datang'    => 'Sudah Tiba',
            'tiba'      => 'Sudah Tiba',
            'terlambat' => 'Terlambat',
            'diambil'   => 'Selesai',
            'selesai'   => 'Selesai',
        ][$status] ?? ucfirst($status);
    }
}

if (! function_exists('label_status_pembayaran')) {
    function label_status_pembayaran(string $status): string
    {
        return [
            'belum_bayar' => 'Belum Bayar',
            'dp'          => 'DP',
            'lunas'       => 'Lunas',
        ][$status] ?? ucfirst($status);
    }
}

if (! function_exists('status_class')) {
    function status_class(string $status): string
    {
        return [
            'menunggu'    => 'badge badge-muted',
            'datang'      => 'badge badge-ready',
            'tiba'        => 'badge badge-ready',
            'terlambat'   => 'badge badge-danger',
            'diambil'     => 'badge badge-done',
            'selesai'     => 'badge badge-done',
            'belum_bayar' => 'badge badge-danger',
            'dp'          => 'badge badge-warning',
            'lunas'       => 'badge badge-done',
        ][$status] ?? 'badge badge-muted';
    }
}

if (! function_exists('normalize_phone')) {
    function normalize_phone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($phone, '0')) {
            return '62' . substr($phone, 1);
        }

        return $phone;
    }
}

if (! function_exists('estimasi_sisa_hari')) {
    function estimasi_sisa_hari(array $order): string
    {
        $status = status_barang_tampil($order);

        if (in_array($status, ['tiba', 'datang'], true)) {
            return 'Sudah tiba';
        }

        if (in_array($status, ['selesai', 'diambil'], true)) {
            return 'Selesai';
        }

        if (empty($order['tanggal_estimasi'])) {
            return '-';
        }

        $today = new DateTimeImmutable(date('Y-m-d'));
        $estimate = new DateTimeImmutable($order['tanggal_estimasi']);
        $diff = (int) $today->diff($estimate)->format('%r%a');

        if ($diff < 0) {
            return 'Terlambat ' . abs($diff) . ' hari';
        }

        if ($diff === 0) {
            return 'Hari ini';
        }

        return $diff . ' hari lagi';
    }
}
