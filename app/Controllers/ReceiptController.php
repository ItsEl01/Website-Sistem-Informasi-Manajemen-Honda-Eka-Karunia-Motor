<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;
use App\Models\SettingModel;

class ReceiptController extends BaseController
{
    public function show(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = (new OrderModel())->find($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('receipts/print', [
            'title'    => 'Cetak Struk',
            'order'    => $order,
            'items'    => (new OrderItemModel())->where('order_id', $id)->findAll(),
            'payments' => (new PaymentModel())->where('order_id', $id)->orderBy('tanggal_bayar', 'ASC')->findAll(),
            'setting'  => (new SettingModel())->profile(),
        ]);
    }
}
