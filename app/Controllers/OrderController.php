<?php

namespace App\Controllers;

use App\Libraries\OrderPeriodBuckets;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;

class OrderController extends BaseController
{
    private OrderModel $orders;
    private OrderItemModel $items;
    private PaymentModel $payments;

    public function __construct()
    {
        $this->orders = new OrderModel();
        $this->items = new OrderItemModel();
        $this->payments = new PaymentModel();
    }

    public function index(bool $finished = false)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $q = trim((string) $this->request->getGet('q'));
        $statusBarang = (string) $this->request->getGet('status_barang');
        $statusPembayaran = (string) $this->request->getGet('status_pembayaran');
        $period = (string) $this->request->getGet('period');

        $builder = $this->orders->orderBy('tanggal_pesan', 'DESC')->orderBy('id', 'DESC');

        if ($finished) {
            $builder->whereIn('status_barang', ['selesai', 'diambil']);
        } else {
            $builder->whereNotIn('status_barang', ['selesai', 'diambil']);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('kode_order', $q)
                ->orLike('nama_customer', $q)
                ->orLike('no_hp', $q)
                ->groupEnd();
        }

        if ($statusBarang === 'terlambat') {
            $builder->where('status_barang', 'menunggu')
                ->where('tanggal_estimasi <', date('Y-m-d'));
        } elseif ($statusBarang !== '') {
            $builder->where('status_barang', $statusBarang === 'tiba' ? 'tiba' : $statusBarang);
        }

        if ($statusPembayaran !== '') {
            $builder->where('status_pembayaran', $statusPembayaran);
        }

        if ($dateBound = OrderPeriodBuckets::queryDateBound($period)) {
            $builder->where('tanggal_pesan ' . $dateBound['operator'], $dateBound['date']);
        }

        $orders = $builder->paginate(25);

        return view('orders/index', [
            'title'             => $finished ? 'Riwayat Pesanan Selesai' : 'Daftar Pesanan',
            'orders'            => $orders,
            'periodGroups'      => OrderPeriodBuckets::group($orders),
            'pager'             => $this->orders->pager,
            'q'                 => $q,
            'status_barang'     => $statusBarang,
            'status_pembayaran' => $statusPembayaran,
            'period'            => $period,
            'finished'          => $finished,
        ]);
    }

    public function history()
    {
        return $this->index(true);
    }

    public function create()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        return view('orders/create', [
            'title' => 'Tambah Pesanan',
            'order' => $this->blankOrder(),
            'items' => $this->blankItems(),
        ]);
    }

    public function store()
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $rules = [
            'nama_customer' => 'required|min_length[2]',
            'no_hp'         => 'required|min_length[8]',
            'jenis_sepeda'  => 'required',
            'tanggal_pesan' => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggalPesan = (string) $this->request->getPost('tanggal_pesan');
        $items = $this->collectItemsFromPost();

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu sparepart harus diisi.');
        }

        $hargaTotal = array_sum(array_column($items, 'subtotal'));
        $dpAwal = max(0, (float) $this->request->getPost('dp_awal'));
        $dpAwal = min($dpAwal, $hargaTotal);
        $tanggalEstimasi = date('Y-m-d', strtotime($tanggalPesan . ' +21 days'));

        $db = db_connect();
        $db->transStart();

        $orderId = $this->orders->insert([
            'kode_order'         => $this->orders->generateOrderCode($tanggalPesan),
            'nama_customer'      => trim((string) $this->request->getPost('nama_customer')),
            'no_hp'              => normalize_phone((string) $this->request->getPost('no_hp')),
            'jenis_sepeda'       => trim((string) $this->request->getPost('jenis_sepeda')),
            'sparepart'          => trim((string) ($items[0]['nama_sparepart'] ?? '')),
            'tanggal_pesan'      => $tanggalPesan,
            'tanggal_estimasi'   => $tanggalEstimasi,
            'harga_total'        => $hargaTotal,
            'total_dibayar'      => 0,
            'sisa_pembayaran'    => $hargaTotal,
            'status_barang'      => 'menunggu',
            'status_pembayaran'  => 'belum_bayar',
            'catatan'            => trim((string) $this->request->getPost('catatan')),
            'created_by'         => $this->session->get('user_id'),
        ]);

        foreach ($items as $item) {
            $this->items->insert([
                'order_id'       => $orderId,
                'nama_sparepart' => $item['nama_sparepart'],
                'no_part'        => $item['no_part'],
                'jumlah'         => $item['jumlah'],
                'harga_satuan'   => $item['harga_satuan'],
                'subtotal'       => $item['subtotal'],
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        if ($dpAwal > 0) {
            $this->payments->insert([
                'order_id'           => $orderId,
                'kode_payment'       => $this->payments->generatePaymentCode(),
                'tanggal_bayar'      => date('Y-m-d H:i:s'),
                'jenis_pembayaran'   => $dpAwal >= $hargaTotal ? 'pelunasan' : 'dp',
                'nominal'            => $dpAwal,
                'metode_pembayaran'  => (string) ($this->request->getPost('metode_pembayaran') ?: 'tunai'),
                'keterangan'         => 'Pembayaran awal saat pesanan dibuat',
                'created_by'         => $this->session->get('user_id'),
                'created_at'         => date('Y-m-d H:i:s'),
            ]);
            $this->recalculatePayment((int) $orderId);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Pesanan gagal disimpan.');
        }

        return redirect()->to('/orders/' . $orderId)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('orders/show', [
            'title'    => 'Detail Pesanan',
            'order'    => $order,
            'items'    => $this->items->where('order_id', $id)->findAll(),
            'payments' => $this->payments->where('order_id', $id)->orderBy('tanggal_bayar', 'DESC')->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('orders/edit', [
            'title' => 'Edit Pesanan',
            'order' => $order,
            'items' => $this->items->where('order_id', $id)->findAll(),
        ]);
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $rules = [
            'nama_customer' => 'required|min_length[2]',
            'no_hp'         => 'required|min_length[8]',
            'jenis_sepeda'  => 'required',
            'tanggal_pesan' => 'required|valid_date',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggalPesan = (string) $this->request->getPost('tanggal_pesan');
        $items = $this->collectItemsFromPost();

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Minimal satu sparepart harus diisi.');
        }

        $hargaTotal = array_sum(array_column($items, 'subtotal'));

        $db = db_connect();
        $db->transStart();

        $this->orders->update($id, [
            'nama_customer'    => trim((string) $this->request->getPost('nama_customer')),
            'no_hp'            => normalize_phone((string) $this->request->getPost('no_hp')),
            'jenis_sepeda'     => trim((string) $this->request->getPost('jenis_sepeda')),
            'sparepart'        => trim((string) ($items[0]['nama_sparepart'] ?? '')),
            'tanggal_pesan'    => $tanggalPesan,
            'tanggal_estimasi' => date('Y-m-d', strtotime($tanggalPesan . ' +21 days')),
            'harga_total'      => $hargaTotal,
            'catatan'          => trim((string) $this->request->getPost('catatan')),
        ]);

        $this->items->where('order_id', $id)->delete();
        foreach ($items as $item) {
            $this->items->insert([
                'order_id'       => $id,
                'nama_sparepart' => $item['nama_sparepart'],
                'no_part'        => $item['no_part'],
                'jumlah'         => $item['jumlah'],
                'harga_satuan'   => $item['harga_satuan'],
                'subtotal'       => $item['subtotal'],
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        $this->recalculatePayment($id);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Pesanan gagal diperbarui.');
        }

        return redirect()->to('/orders/' . $id)->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function arrived(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        if (! $this->findOrder($id)) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $this->orders->update($id, [
            'status_barang'        => 'tiba',
            'tanggal_barang_datang'=> date('Y-m-d'),
        ]);

        return redirect()->back()->with('success', 'Status barang diubah menjadi Sudah Tiba.');
    }

    public function taken(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $order = $this->findOrder($id);
        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ((float) $order['sisa_pembayaran'] > 0) {
            return redirect()->back()->with('error', 'Pesanan belum bisa diselesaikan karena masih ada sisa pembayaran.');
        }

        $this->orders->update($id, [
            'status_barang'   => 'selesai',
            'tanggal_diambil' => date('Y-m-d'),
        ]);

        return redirect()->back()->with('success', 'Pesanan selesai dan masuk riwayat.');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireLogin()) {
            return $redirect;
        }

        $this->orders->delete($id);

        return redirect()->to('/orders')->with('success', 'Pesanan berhasil dihapus.');
    }

    private function recalculatePayment(int $orderId): void
    {
        $order = $this->orders->find($orderId);
        if (! $order) {
            return;
        }

        $totalDibayar = (float) ($this->payments->selectSum('nominal')->where('order_id', $orderId)->first()['nominal'] ?? 0);
        $hargaTotal = (float) $order['harga_total'];
        $sisa = max(0, $hargaTotal - $totalDibayar);

        $statusPembayaran = 'belum_bayar';
        if ($totalDibayar >= $hargaTotal && $hargaTotal > 0) {
            $statusPembayaran = 'lunas';
        } elseif ($totalDibayar > 0) {
            $statusPembayaran = 'dp';
        }

        $this->orders->update($orderId, [
            'total_dibayar'     => $totalDibayar,
            'sisa_pembayaran'   => $sisa,
            'status_pembayaran' => $statusPembayaran,
        ]);
    }

    private function findOrder(int $id): ?array
    {
        return $this->orders->find($id);
    }

    private function blankOrder(): array
    {
        return [
            'nama_customer'   => '',
            'no_hp'           => '',
            'jenis_sepeda'    => '',
            'sparepart'       => '',
            'tanggal_pesan'   => date('Y-m-d'),
            'harga_total'     => 0,
            'catatan'         => '',
        ];
    }

    private function blankItems(): array
    {
        return [
            [
                'nama_sparepart' => '',
                'no_part'        => '',
                'jumlah'         => 1,
                'harga_satuan'   => 0,
                'subtotal'       => 0,
            ],
        ];
    }

    private function collectItemsFromPost(): array
    {
        $names = (array) $this->request->getPost('item_nama_sparepart');
        $partNumbers = (array) $this->request->getPost('item_no_part');
        $quantities = (array) $this->request->getPost('item_jumlah');
        $prices = (array) $this->request->getPost('item_harga_satuan');
        $items = [];

        foreach ($names as $index => $name) {
            $name = trim((string) $name);
            $quantity = max(1, (int) ($quantities[$index] ?? 1));
            $price = max(0, (float) ($prices[$index] ?? 0));

            if ($name === '' && $price <= 0) {
                continue;
            }

            if ($name === '' || $price <= 0) {
                continue;
            }

            $items[] = [
                'nama_sparepart' => $name,
                'no_part'        => trim((string) ($partNumbers[$index] ?? '')),
                'jumlah'         => $quantity,
                'harga_satuan'   => $price,
                'subtotal'       => $quantity * $price,
            ];
        }

        return $items;
    }
}
