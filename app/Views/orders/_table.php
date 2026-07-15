<div class="table-wrap orders-table-wrap">
    <table class="data-table orders-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Pesan</th>
                <th>Estimasi</th>
                <th>Total</th>
                <th>Sisa</th>
                <th>Barang</th>
                <th>Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="empty-state">Belum ada data pesanan.</td></tr>
            <?php endif; ?>

            <?php foreach ($orders as $order): ?>
                <?php $statusBarang = status_barang_tampil($order); ?>
                <tr>
                    <td data-label="Customer">
                        <?= esc($order['nama_customer']) ?><br>
                        <small><?= esc($order['no_hp']) ?></small>
                    </td>
                    <td data-label="Pesan"><?= tanggal_indo($order['tanggal_pesan']) ?></td>
                    <td data-label="Estimasi"><strong><?= esc(estimasi_sisa_hari($order)) ?></strong></td>
                    <td data-label="Total"><?= rupiah($order['harga_total']) ?></td>
                    <td data-label="Sisa"><?= rupiah($order['sisa_pembayaran']) ?></td>
                    <td data-label="Barang"><span class="<?= status_class($statusBarang) ?>"><?= esc(label_status_barang($statusBarang)) ?></span></td>
                    <td data-label="Pembayaran"><span class="<?= status_class($order['status_pembayaran']) ?>"><?= esc(label_status_pembayaran($order['status_pembayaran'])) ?></span></td>
                    <td class="actions-cell" data-label="Aksi">
                        <div class="actions">
                            <a class="icon-action icon-info" href="<?= site_url('/orders/' . $order['id']) ?>" aria-label="Detail" title="Detail">
                                <img src="<?= base_url('assets/images/icon action/information.png') ?>" alt="">
                            </a>
                            <a class="icon-action icon-receipt" href="<?= site_url('/orders/' . $order['id'] . '/receipt') ?>" aria-label="Struk" title="Struk">
                                <img src="<?= base_url('assets/images/icon action/notes.png') ?>" alt="">
                            </a>
                            <?php if (empty($compact)): ?>
                                <a class="icon-action icon-wa" href="<?= site_url('/orders/' . $order['id'] . '/whatsapp') ?>" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">
                                    <img src="<?= base_url('assets/images/icon action/whatsapp.png') ?>" alt="">
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
