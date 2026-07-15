<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\SettingModel;

class WhatsAppController extends BaseController
{
    public function send(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = (new OrderModel())->find($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $setting = (new SettingModel())->profile();
        $items = (new OrderItemModel())->where('order_id', $id)->findAll();
        $statusBarang = label_status_barang(status_barang_tampil($order));
        $statusPembayaran = label_status_pembayaran($order['status_pembayaran']);
        $itemLines = '';

        if (! empty($items)) {
            foreach ($items as $index => $item) {
                $itemLines .= ($index + 1) . ". {$item['nama_sparepart']} x{$item['jumlah']} - " . rupiah($item['subtotal']) . "\n";
            }
        } else {
            $itemLines = "1. {$order['sparepart']} x1 - " . rupiah($order['harga_total']) . "\n";
        }

        $message = "*Halo* *Bapak/Ibu* *{$order['nama_customer']}*,\n\n"
            . "Berikut informasi pesanan sparepart Anda:\n"
            . "Kode Pesanan: {$order['kode_order']}\n"
            . "Detail Barang:\n{$itemLines}"
            . "Tanggal Pesan: " . tanggal_indo($order['tanggal_pesan']) . "\n"
            . "Estimasi: " . estimasi_sisa_hari($order) . " (" . tanggal_indo($order['tanggal_estimasi']) . ")\n"
            . "Total Harga: " . rupiah($order['harga_total']) . "\n"
            . "Total Dibayar: " . rupiah($order['total_dibayar']) . "\n"
            . "Sisa Pembayaran: " . rupiah($order['sisa_pembayaran']) . "\n"
            . "Status Pembayaran: {$statusPembayaran}\n"
            . "Status Barang: {$statusBarang}\n\n"
            . "Terima kasih.\n{$setting['nama_perusahaan']}";

        return redirect()->to('https://wa.me/' . normalize_phone($order['no_hp']) . '?text=' . rawurlencode($message));
    }
}
