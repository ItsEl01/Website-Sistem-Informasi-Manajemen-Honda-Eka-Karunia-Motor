<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    public function store(int $orderId)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $orders = new OrderModel();
        $payments = new PaymentModel();
        $order = $orders->find($orderId);

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $nominal = (float) $this->request->getPost('nominal');
        $jenisPembayaran = (string) $this->request->getPost('jenis_pembayaran');
        $sisa = (float) $order['sisa_pembayaran'];

        if ($nominal <= 0) {
            return redirect()->back()->with('error', 'Nominal pembayaran harus lebih dari 0.');
        }

        if ($sisa > 0 && $nominal > $sisa) {
            return redirect()->back()->with('error', 'Nominal pembayaran melebihi sisa pembayaran.');
        }

        if ($jenisPembayaran === 'pelunasan' && abs($nominal - $sisa) > 0.01) {
            return redirect()->back()->with('error', 'Nominal pelunasan harus sama dengan sisa pembayaran.');
        }

        $payments->insert([
            'order_id'          => $orderId,
            'kode_payment'      => $payments->generatePaymentCode(),
            'tanggal_bayar'     => date('Y-m-d H:i:s'),
            'jenis_pembayaran'  => $jenisPembayaran,
            'nominal'           => $nominal,
            'metode_pembayaran' => (string) ($this->request->getPost('metode_pembayaran') ?: 'tunai'),
            'keterangan'        => trim((string) $this->request->getPost('keterangan')),
            'created_by'        => $this->session->get('user_id'),
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        $totalDibayar = (float) ($payments->selectSum('nominal')->where('order_id', $orderId)->first()['nominal'] ?? 0);
        $hargaTotal = (float) $order['harga_total'];
        $sisaBaru = max(0, $hargaTotal - $totalDibayar);
        $status = 'belum_bayar';

        if ($totalDibayar >= $hargaTotal && $hargaTotal > 0) {
            $status = 'lunas';
        } elseif ($totalDibayar > 0) {
            $status = 'dp';
        }

        $orders->update($orderId, [
            'total_dibayar'     => $totalDibayar,
            'sisa_pembayaran'   => $sisaBaru,
            'status_pembayaran' => $status,
        ]);

        return redirect()->to('/orders/' . $orderId)->with('success', 'Pembayaran berhasil dicatat.');
    }
}
