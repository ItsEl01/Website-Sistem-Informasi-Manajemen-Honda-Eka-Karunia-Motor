<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $statusBarang = status_barang_tampil($order); ?>
<section class="detail-grid">
    <div class="panel">
        <div class="panel-head">
            <div>
                <p class="eyebrow"><?= esc($order['kode_order']) ?></p>
                <h2><?= esc($order['nama_customer']) ?></h2>
            </div>
            <div class="status-stack">
                <span class="<?= status_class($statusBarang) ?>"><?= esc(label_status_barang($statusBarang)) ?></span>
                <span class="<?= status_class($order['status_pembayaran']) ?>"><?= esc(label_status_pembayaran($order['status_pembayaran'])) ?></span>
            </div>
        </div>

        <dl class="info-list">
            <div><dt>No HP</dt><dd><?= esc($order['no_hp']) ?></dd></div>
            <div><dt>Tanggal Pesan</dt><dd><?= tanggal_indo($order['tanggal_pesan']) ?></dd></div>
            <div><dt>Estimasi</dt><dd><?= esc(estimasi_sisa_hari($order)) ?></dd></div>
            <div><dt>Tanggal Tiba</dt><dd><?= tanggal_indo($order['tanggal_barang_datang']) ?></dd></div>
            <div><dt>Tanggal Selesai</dt><dd><?= tanggal_indo($order['tanggal_diambil']) ?></dd></div>
            <div><dt>Catatan</dt><dd><?= esc($order['catatan'] ?: '-') ?></dd></div>
        </dl>

        <div class="table-wrap">
            <table class="data-table item-detail-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Sparepart</th>
                        <th>No. Part</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td>1</td>
                            <td><?= esc($order['sparepart']) ?></td>
                            <td>-</td>
                            <td>1</td>
                            <td><?= rupiah($order['harga_total']) ?></td>
                            <td><?= rupiah($order['harga_total']) ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($item['nama_sparepart']) ?></td>
                            <td><?= esc($item['no_part'] ?: '-') ?></td>
                            <td><?= esc($item['jumlah']) ?></td>
                            <td><?= rupiah($item['harga_satuan']) ?></td>
                            <td><?= rupiah($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5">Total</th>
                        <th><?= rupiah($order['harga_total']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="action-row">
            <a class="btn ghost" href="<?= site_url('/orders/' . $order['id'] . '/edit') ?>">Edit</a>
            <a class="btn ghost" href="<?= site_url('/orders/' . $order['id'] . '/receipt') ?>">Cetak Struk</a>
            <a class="btn ghost" href="<?= site_url('/orders/' . $order['id'] . '/whatsapp') ?>" target="_blank" rel="noopener">Kirim WhatsApp</a>
            <?php if (! in_array($order['status_barang'], ['tiba', 'datang', 'selesai', 'diambil'], true)): ?>
                <form method="post" action="<?= site_url('/orders/' . $order['id'] . '/arrived') ?>">
                    <?= csrf_field() ?>
                    <button class="btn primary" type="submit">Sudah Tiba</button>
                </form>
            <?php endif; ?>
            <?php if (! in_array($order['status_barang'], ['selesai', 'diambil'], true)): ?>
                <form method="post" action="<?= site_url('/orders/' . $order['id'] . '/taken') ?>">
                    <?= csrf_field() ?>
                    <button class="btn primary" type="submit">Selesaikan Pesanan</button>
                </form>
            <?php endif; ?>
            <form method="post" action="<?= site_url('/orders/' . $order['id'] . '/delete') ?>" onsubmit="return confirm('Hapus pesanan ini? Data pembayaran ikut terhapus.');">
                <?= csrf_field() ?>
                <button class="btn danger" type="submit">Hapus</button>
            </form>
        </div>
    </div>

    <aside class="panel finance-panel">
        <p class="eyebrow">Pembayaran</p>
        <div class="money-line"><span>Total Harga</span><strong><?= rupiah($order['harga_total']) ?></strong></div>
        <div class="money-line"><span>Total Dibayar</span><strong><?= rupiah($order['total_dibayar']) ?></strong></div>
        <div class="money-line due"><span>Sisa Pembayaran</span><strong><?= rupiah($order['sisa_pembayaran']) ?></strong></div>

        <?php if ((float) $order['sisa_pembayaran'] > 0): ?>
            <form class="form-stack payment-form" method="post" action="<?= site_url('/orders/' . $order['id'] . '/payments/store') ?>">
                <?= csrf_field() ?>
                <label>
                    Jenis Pembayaran
                    <select name="jenis_pembayaran" required>
                        <option value="dp">DP</option>
                        <option value="pelunasan" selected>Pelunasan</option>
                    </select>
                </label>
                <label>
                    Nominal
                    <input type="number" name="nominal" min="1" max="<?= esc((float) $order['sisa_pembayaran']) ?>" step="1" value="<?= esc((float) $order['sisa_pembayaran']) ?>" required>
                </label>
                <label>
                    Metode
                    <select name="metode_pembayaran">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </label>
                <label>
                    Keterangan
                    <textarea name="keterangan" rows="3"></textarea>
                </label>
                <button class="btn primary wide" type="submit">Submit Pelunasan!</button>
            </form>
        <?php else: ?>
            <div class="paid-note">Pembayaran sudah lunas.</div>
        <?php endif; ?>
    </aside>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Riwayat</p>
            <h2>Transaksi Pembayaran</h2>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="6" class="empty-state">Belum ada riwayat pembayaran.</td></tr>
                <?php endif; ?>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><strong><?= esc($payment['kode_payment']) ?></strong></td>
                        <td><?= tanggal_waktu_indo($payment['tanggal_bayar']) ?></td>
                        <td><?= esc(ucfirst($payment['jenis_pembayaran'])) ?></td>
                        <td><?= esc(ucfirst($payment['metode_pembayaran'])) ?></td>
                        <td><?= rupiah($payment['nominal']) ?></td>
                        <td><?= esc($payment['keterangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
