<?php

namespace App\Libraries;

use XMLWriter;

class ExcelBackupExporter
{
    /**
     * @param list<array<string, mixed>> $orders
     * @param list<array<string, mixed>> $items
     * @param list<array<string, mixed>> $payments
     * @param array<string, mixed>       $meta
     */
    public function build(array $orders, array $items, array $payments, array $meta = []): string
    {
        $writer = new XMLWriter();
        $writer->openMemory();
        $writer->startDocument('1.0', 'UTF-8');
        $writer->startElement('Workbook');
        $writer->writeAttribute('xmlns', 'urn:schemas-microsoft-com:office:spreadsheet');
        $writer->writeAttribute('xmlns:o', 'urn:schemas-microsoft-com:office:office');
        $writer->writeAttribute('xmlns:x', 'urn:schemas-microsoft-com:office:excel');
        $writer->writeAttribute('xmlns:ss', 'urn:schemas-microsoft-com:office:spreadsheet');

        $this->writeStyles($writer);
        $this->writeSummarySheet($writer, $orders, $items, $payments, $meta);
        $this->writeCustomersSheet($writer, $orders);
        $this->writeOrdersSheet($writer, $orders);
        $this->writeItemsSheet($writer, $items);
        $this->writePaymentsSheet($writer, $payments);

        $writer->endElement();
        $writer->endDocument();

        return $writer->outputMemory();
    }

    private function writeStyles(XMLWriter $writer): void
    {
        $writer->startElement('Styles');

        $this->writeStyle($writer, 'Cell');
        $this->writeStyle($writer, 'Header', '#EEF2F6', true);
        $this->writeStyle($writer, 'Money', null, false, '"Rp" #,##0');
        $this->writeStyle($writer, 'Number', null, false, '#,##0');

        $writer->endElement();
    }

    private function writeStyle(XMLWriter $writer, string $id, ?string $background = null, bool $bold = false, ?string $numberFormat = null): void
    {
        $writer->startElement('Style');
        $writer->writeAttribute('ss:ID', $id);

        $writer->startElement('Alignment');
        $writer->writeAttribute('ss:Vertical', 'Top');
        $writer->writeAttribute('ss:WrapText', '1');
        $writer->endElement();

        if ($bold) {
            $writer->startElement('Font');
            $writer->writeAttribute('ss:Bold', '1');
            $writer->endElement();
        }

        if ($background !== null) {
            $writer->startElement('Interior');
            $writer->writeAttribute('ss:Color', $background);
            $writer->writeAttribute('ss:Pattern', 'Solid');
            $writer->endElement();
        }

        if ($numberFormat !== null) {
            $writer->startElement('NumberFormat');
            $writer->writeAttribute('ss:Format', $numberFormat);
            $writer->endElement();
        }

        $writer->startElement('Borders');
        foreach (['Bottom', 'Left', 'Right', 'Top'] as $position) {
            $writer->startElement('Border');
            $writer->writeAttribute('ss:Position', $position);
            $writer->writeAttribute('ss:LineStyle', 'Continuous');
            $writer->writeAttribute('ss:Weight', '1');
            $writer->writeAttribute('ss:Color', '#D9E1EA');
            $writer->endElement();
        }
        $writer->endElement();

        $writer->endElement();
    }

    /**
     * @param list<array<string, mixed>> $orders
     * @param list<array<string, mixed>> $items
     * @param list<array<string, mixed>> $payments
     * @param array<string, mixed>       $meta
     */
    private function writeSummarySheet(XMLWriter $writer, array $orders, array $items, array $payments, array $meta): void
    {
        $stats = [
            'Total Pesanan'       => count($orders),
            'Total Item'          => count($items),
            'Total Pembayaran'    => count($payments),
            'Menunggu'            => 0,
            'Sudah Tiba'          => 0,
            'Terlambat'           => 0,
            'Selesai'             => 0,
            'Belum Lunas'         => 0,
            'Nilai Total Order'   => 0,
            'Total Sudah Dibayar' => 0,
            'Total Sisa Bayar'    => 0,
        ];

        foreach ($orders as $order) {
            $status = function_exists('status_barang_tampil') ? status_barang_tampil($order) : ($order['status_barang'] ?? 'menunggu');
            if ($status === 'menunggu') {
                $stats['Menunggu']++;
            } elseif ($status === 'tiba') {
                $stats['Sudah Tiba']++;
            } elseif ($status === 'terlambat') {
                $stats['Terlambat']++;
            } elseif (in_array($status, ['selesai', 'diambil'], true)) {
                $stats['Selesai']++;
            }

            if (($order['status_pembayaran'] ?? '') !== 'lunas') {
                $stats['Belum Lunas']++;
            }

            $stats['Nilai Total Order'] += (float) ($order['harga_total'] ?? 0);
            $stats['Total Sudah Dibayar'] += (float) ($order['total_dibayar'] ?? 0);
            $stats['Total Sisa Bayar'] += (float) ($order['sisa_pembayaran'] ?? 0);
        }

        $rows = [
            ['Backup Dibuat', $meta['generated_at'] ?? date('Y-m-d H:i:s')],
            ['Jenis Backup', $meta['label'] ?? 'Backup Excel'],
            ['Filter', $meta['filter_label'] ?? '-'],
            [],
        ];

        foreach ($stats as $label => $value) {
            $rows[] = [
                $label,
                [
                    'value' => $value,
                    'style' => in_array($label, ['Nilai Total Order', 'Total Sudah Dibayar', 'Total Sisa Bayar'], true) ? 'Money' : 'Number',
                ],
            ];
        }

        $this->writeSheet($writer, 'Summary', ['Keterangan', 'Nilai'], $rows, [
            'Cell',
            'Cell',
        ], [170, 220]);
    }

    /**
     * @param list<array<string, mixed>> $orders
     */
    private function writeCustomersSheet(XMLWriter $writer, array $orders): void
    {
        $customers = [];

        foreach ($orders as $order) {
            $name = trim((string) ($order['nama_customer'] ?? ''));
            $phone = trim((string) ($order['no_hp'] ?? ''));
            $key = strtolower($name . '|' . $phone);

            if (! isset($customers[$key])) {
                $customers[$key] = [
                    'nama_customer'      => $name,
                    'no_hp'              => $phone,
                    'jumlah_pesanan'     => 0,
                    'kode_order'         => [],
                    'jenis_sepeda'       => [],
                    'tanggal_terakhir'   => '',
                    'status_barang'      => '',
                    'status_pembayaran'  => '',
                    'catatan_terakhir'   => '',
                    'harga_total'        => 0,
                    'total_dibayar'      => 0,
                    'sisa_pembayaran'    => 0,
                ];
            }

            $customers[$key]['jumlah_pesanan']++;
            $customers[$key]['kode_order'][] = (string) ($order['kode_order'] ?? '');
            $customers[$key]['jenis_sepeda'][] = (string) ($order['jenis_sepeda'] ?? '');
            $customers[$key]['harga_total'] += (float) ($order['harga_total'] ?? 0);
            $customers[$key]['total_dibayar'] += (float) ($order['total_dibayar'] ?? 0);
            $customers[$key]['sisa_pembayaran'] += (float) ($order['sisa_pembayaran'] ?? 0);

            if (($order['tanggal_pesan'] ?? '') >= $customers[$key]['tanggal_terakhir']) {
                $statusBarang = function_exists('status_barang_tampil') ? status_barang_tampil($order) : ($order['status_barang'] ?? '');
                $customers[$key]['tanggal_terakhir'] = (string) ($order['tanggal_pesan'] ?? '');
                $customers[$key]['status_barang'] = function_exists('label_status_barang') ? label_status_barang($statusBarang) : $statusBarang;
                $customers[$key]['status_pembayaran'] = function_exists('label_status_pembayaran') ? label_status_pembayaran((string) ($order['status_pembayaran'] ?? '')) : (string) ($order['status_pembayaran'] ?? '');
                $customers[$key]['catatan_terakhir'] = (string) ($order['catatan'] ?? '');
            }
        }

        $rows = [];
        foreach ($customers as $customer) {
            $rows[] = [
                $customer['nama_customer'],
                $customer['no_hp'],
                $customer['jumlah_pesanan'],
                $customer['tanggal_terakhir'],
                $customer['status_barang'],
                $customer['status_pembayaran'],
                $customer['harga_total'],
                $customer['total_dibayar'],
                $customer['sisa_pembayaran'],
                implode(', ', array_values(array_unique(array_filter($customer['jenis_sepeda'])))),
                implode(', ', array_values(array_unique(array_filter($customer['kode_order'])))),
                $customer['catatan_terakhir'],
            ];
        }

        $this->writeSheet($writer, 'Pemesan', [
            'Nama Pemesan',
            'No HP',
            'Jumlah Pesanan',
            'Tanggal Pesanan Terakhir',
            'Status Barang Terakhir',
            'Status Pembayaran Terakhir',
            'Total Nilai Order',
            'Total Dibayar',
            'Total Sisa Bayar',
            'Jenis Sepeda',
            'Kode Order Terkait',
            'Catatan Terakhir',
        ], $rows, [
            'Cell',
            'Cell',
            'Number',
            'Cell',
            'Cell',
            'Cell',
            'Money',
            'Money',
            'Money',
            'Cell',
            'Cell',
            'Cell',
        ], [170, 120, 95, 130, 140, 150, 130, 130, 130, 180, 220, 240]);
    }

    /**
     * @param list<array<string, mixed>> $orders
     */
    private function writeOrdersSheet(XMLWriter $writer, array $orders): void
    {
        $rows = [];
        foreach ($orders as $order) {
            $statusBarang = function_exists('status_barang_tampil') ? status_barang_tampil($order) : ($order['status_barang'] ?? '');
            $rows[] = [
                (int) ($order['id'] ?? 0),
                $order['kode_order'] ?? '',
                $order['nama_customer'] ?? '',
                $order['no_hp'] ?? '',
                $order['jenis_sepeda'] ?? '',
                $order['sparepart'] ?? '',
                $order['tanggal_pesan'] ?? '',
                $order['tanggal_estimasi'] ?? '',
                $order['tanggal_barang_datang'] ?? '',
                $order['tanggal_diambil'] ?? '',
                function_exists('label_status_barang') ? label_status_barang($statusBarang) : $statusBarang,
                function_exists('label_status_pembayaran') ? label_status_pembayaran((string) ($order['status_pembayaran'] ?? '')) : ($order['status_pembayaran'] ?? ''),
                (float) ($order['harga_total'] ?? 0),
                (float) ($order['total_dibayar'] ?? 0),
                (float) ($order['sisa_pembayaran'] ?? 0),
                $order['catatan'] ?? '',
                $order['created_by_name'] ?? '',
                $order['created_at'] ?? '',
                $order['updated_at'] ?? '',
            ];
        }

        $this->writeSheet($writer, 'Orders', [
            'ID',
            'Kode Order',
            'Customer',
            'No HP',
            'Jenis Sepeda',
            'Sparepart Utama',
            'Tanggal Pesan',
            'Tanggal Estimasi',
            'Tanggal Barang Datang',
            'Tanggal Diambil',
            'Status Barang',
            'Status Pembayaran',
            'Harga Total',
            'Total Dibayar',
            'Sisa Pembayaran',
            'Catatan',
            'Dibuat Oleh',
            'Dibuat',
            'Diubah',
        ], $rows, [
            'Number',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Money',
            'Money',
            'Money',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
        ], [55, 120, 170, 120, 130, 160, 110, 115, 140, 110, 145, 145, 120, 120, 120, 240, 130, 150, 150]);
    }

    /**
     * @param list<array<string, mixed>> $items
     */
    private function writeItemsSheet(XMLWriter $writer, array $items): void
    {
        $rows = [];
        foreach ($items as $item) {
            $statusBarang = function_exists('status_barang_tampil') ? status_barang_tampil($item) : ($item['status_barang'] ?? '');
            $rows[] = [
                $item['kode_order'] ?? '',
                $item['nama_customer'] ?? '',
                $item['no_hp'] ?? '',
                $item['jenis_sepeda'] ?? '',
                $item['tanggal_pesan'] ?? '',
                function_exists('label_status_barang') ? label_status_barang($statusBarang) : $statusBarang,
                function_exists('label_status_pembayaran') ? label_status_pembayaran((string) ($item['status_pembayaran'] ?? '')) : ($item['status_pembayaran'] ?? ''),
                $item['nama_sparepart'] ?? '',
                $item['no_part'] ?? '',
                (int) ($item['jumlah'] ?? 0),
                (float) ($item['harga_satuan'] ?? 0),
                (float) ($item['subtotal'] ?? 0),
                $item['created_at'] ?? '',
            ];
        }

        $this->writeSheet($writer, 'Items', [
            'Kode Order',
            'Customer',
            'No HP',
            'Jenis Sepeda',
            'Tanggal Pesan',
            'Status Barang',
            'Status Pembayaran',
            'Nama Sparepart',
            'No Part',
            'Jumlah',
            'Harga Satuan',
            'Subtotal',
            'Dibuat',
        ], $rows, [
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Number',
            'Money',
            'Money',
            'Cell',
        ], [120, 170, 120, 130, 110, 135, 145, 180, 110, 80, 120, 120, 150]);
    }

    /**
     * @param list<array<string, mixed>> $payments
     */
    private function writePaymentsSheet(XMLWriter $writer, array $payments): void
    {
        $rows = [];
        foreach ($payments as $payment) {
            $rows[] = [
                $payment['kode_order'] ?? '',
                $payment['nama_customer'] ?? '',
                $payment['no_hp'] ?? '',
                $payment['kode_payment'] ?? '',
                $payment['tanggal_bayar'] ?? '',
                $payment['jenis_pembayaran'] ?? '',
                (float) ($payment['nominal'] ?? 0),
                $payment['metode_pembayaran'] ?? '',
                $payment['keterangan'] ?? '',
                $payment['created_by_name'] ?? '',
                $payment['created_at'] ?? '',
            ];
        }

        $this->writeSheet($writer, 'Payments', [
            'Kode Order',
            'Customer',
            'No HP',
            'Kode Payment',
            'Tanggal Bayar',
            'Jenis Pembayaran',
            'Nominal',
            'Metode',
            'Keterangan',
            'Dicatat Oleh',
            'Dibuat',
        ], $rows, [
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
            'Money',
            'Cell',
            'Cell',
            'Cell',
            'Cell',
        ], [120, 170, 120, 130, 150, 120, 120, 100, 240, 130, 150]);
    }

    /**
     * @param list<string>      $headers
     * @param list<list<mixed>> $rows
     * @param list<string>      $columnStyles
     * @param list<int>         $columnWidths
     */
    private function writeSheet(XMLWriter $writer, string $name, array $headers, array $rows, array $columnStyles = [], array $columnWidths = []): void
    {
        $writer->startElement('Worksheet');
        $writer->writeAttribute('ss:Name', $this->sheetName($name));
        $writer->startElement('Table');

        foreach ($columnWidths as $width) {
            $writer->startElement('Column');
            $writer->writeAttribute('ss:Width', (string) $width);
            $writer->endElement();
        }

        if ($headers !== []) {
            $writer->startElement('Row');
            foreach ($headers as $header) {
                $this->writeCell($writer, $header, 'Header');
            }
            $writer->endElement();
        }

        foreach ($rows as $row) {
            $writer->startElement('Row');
            foreach ($row as $index => $value) {
                $style = $columnStyles[$index] ?? 'Cell';
                if (is_array($value) && array_key_exists('value', $value)) {
                    $style = (string) ($value['style'] ?? $style);
                    $value = $value['value'];
                }

                $this->writeCell($writer, $value, $style);
            }
            $writer->endElement();
        }

        $writer->endElement();
        $writer->endElement();
    }

    private function writeCell(XMLWriter $writer, mixed $value, string $style = 'Cell'): void
    {
        $writer->startElement('Cell');
        $writer->writeAttribute('ss:StyleID', $style);

        $writer->startElement('Data');
        if (is_int($value) || is_float($value)) {
            $writer->writeAttribute('ss:Type', 'Number');
            $writer->text((string) $value);
        } else {
            $writer->writeAttribute('ss:Type', 'String');
            $writer->text((string) $value);
        }
        $writer->endElement();
        $writer->endElement();
    }

    private function sheetName(string $name): string
    {
        return substr(str_replace(['\\', '/', '?', '*', '[', ']'], '', $name), 0, 31);
    }
}
