<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$exportQuery = http_build_query([
    'scope'             => $finished ? 'history' : 'active',
    'q'                 => $q,
    'status_barang'     => $status_barang,
    'status_pembayaran' => $status_pembayaran,
    'period'            => $period,
]);
?>
<section class="panel">
    <div class="panel-head orders-panel-head">
        <div>
            <p class="eyebrow">Export Data</p>
            <h2><?= $finished ? 'Riwayat Pesanan' : 'Pesanan Aktif' ?></h2>
        </div>
        <a class="btn ghost" href="<?= site_url('/backups/excel') . '?' . $exportQuery ?>">Export Excel</a>
    </div>

    <form class="filter-bar" method="get" action="<?= site_url($finished ? '/orders/history' : '/orders') ?>">
        <input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari kode, customer, atau nomor HP">
        <select name="status_barang">
            <option value="">Semua Status Barang</option>
            <?php foreach (['menunggu' => 'Menunggu', 'tiba' => 'Sudah Tiba', 'terlambat' => 'Terlambat'] as $value => $label): ?>
                <option value="<?= esc($value) ?>" <?= $status_barang === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status_pembayaran">
            <option value="">Semua Status Bayar</option>
            <?php foreach (['belum_bayar' => 'Belum Bayar', 'dp' => 'DP', 'lunas' => 'Lunas'] as $value => $label): ?>
                <option value="<?= esc($value) ?>" <?= $status_pembayaran === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="period">
            <option value="">Semua Periode</option>
            <?php foreach (['week' => '7 Hari Terakhir', 'month' => '30 Hari Terakhir', 'older' => 'Lebih Lama'] as $value => $label): ?>
                <option value="<?= esc($value) ?>" <?= $period === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="filter-actions">
            <button class="btn primary" type="submit">Filter</button>
            <a class="btn ghost" href="<?= site_url($finished ? '/orders/history' : '/orders') ?>">Reset</a>
        </div>
    </form>

    <?php if (empty($orders)): ?>
        <div class="empty-state">Belum ada data pesanan.</div>
    <?php endif; ?>

    <?php $openedGroup = false; ?>
    <?php foreach ($periodGroups as $group): ?>
        <?php if ((int) $group['count'] === 0) {
            continue;
        } ?>
        <details class="period-group" <?= $openedGroup ? '' : 'open' ?>>
            <?php $openedGroup = true; ?>
            <summary>
                <span>
                    <strong><?= esc($group['label']) ?></strong>
                    <small><?= esc($group['hint']) ?></small>
                </span>
                <em><?= (int) $group['count'] ?> pesanan</em>
            </summary>
            <div class="period-content">
                <?php foreach ($group['days'] as $date => $dailyOrders): ?>
                    <div class="date-group">
                        <h2><?= tanggal_indo($date) ?></h2>
                        <?= view('orders/_table', ['orders' => $dailyOrders, 'finished' => $finished]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </details>
    <?php endforeach; ?>
    <div class="pager"><?= $pager->only(['q', 'status_barang', 'status_pembayaran', 'period'])->links() ?></div>
</section>
<?= $this->endSection() ?>
