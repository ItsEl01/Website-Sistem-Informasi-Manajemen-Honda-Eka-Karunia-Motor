<?php
$receiptItems = $items;

if (empty($receiptItems)) {
    $receiptItems = [[
        'nama_sparepart' => $order['sparepart'] ?? '-',
        'jumlah'         => 1,
        'harga_satuan'   => $order['harga_total'] ?? 0,
        'subtotal'       => $order['harga_total'] ?? 0,
    ]];
}

$receiptMoney = static fn ($amount): string => 'Rp. ' . number_format((float) ($amount ?? 0), 0, ',', '.');
$receiptNumber = static fn ($amount): string => number_format((float) ($amount ?? 0), 0, ',', '.');
$receiptDate = static fn (?string $date): string => $date ? date('d/m/Y', strtotime($date)) : date('d/m/Y');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk <?= esc($order['kode_order']) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="receipt-page">
    <main class="receipt">
        <header class="receipt-header">
            <img class="receipt-logo" src="<?= base_url('assets/images/Logo Eka Karunia Motor.png') ?>" alt="Eka Karunia Motor">
            <div class="receipt-date">Tanggal : <?= esc($receiptDate($order['tanggal_pesan'] ?? null)) ?></div>
        </header>

        <table class="receipt-items">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th>Kuantitas</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($receiptItems as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?>.</td>
                        <td><?= esc($item['nama_sparepart'] ?? '-') ?></td>
                        <td><?= esc($item['jumlah'] ?? 1) ?></td>
                        <td><?= esc($receiptNumber($item['harga_satuan'] ?? 0)) ?></td>
                        <td><?= esc($receiptNumber($item['subtotal'] ?? 0)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <section class="receipt-summary" aria-label="Ringkasan pembayaran">
            <div>Total</div>
            <strong><?= esc($receiptMoney($order['harga_total'] ?? 0)) ?></strong>
            <div>Pembayaran</div>
            <strong><?= esc($receiptMoney($order['total_dibayar'] ?? 0)) ?></strong>
            <?php if ((float) ($order['sisa_pembayaran'] ?? 0) > 0): ?>
                <div>Sisa</div>
                <strong><?= esc($receiptMoney($order['sisa_pembayaran'] ?? 0)) ?></strong>
            <?php endif; ?>
        </section>

        <footer class="receipt-footer">
            <section class="receipt-signature">
                <h2>Penerima</h2>
                <p>(................)</p>
            </section>
            <section class="receipt-signature receipt-signature-company">
                <h2>Dengan hormat</h2>
                <strong><?= esc($setting['nama_perusahaan']) ?></strong>
                <p>Administrator</p>
            </section>
            <address class="receipt-contact">
                <strong><?= esc($setting['no_hp_perusahaan']) ?></strong>
                <span><?= esc($setting['alamat']) ?></span>
            </address>
        </footer>
    </main>
    <div class="print-actions">
        <a class="btn ghost" href="<?= site_url('/orders/' . $order['id']) ?>">Kembali</a>
        <button class="btn primary" onclick="window.print()">Print</button>
    </div>
    <script>
        window.addEventListener('load', () => {
            if (new URLSearchParams(location.search).get('auto') === '1') window.print();
        });
    </script>
</body>
</html>
