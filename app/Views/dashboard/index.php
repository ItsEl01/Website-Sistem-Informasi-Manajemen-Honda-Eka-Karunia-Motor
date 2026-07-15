<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="stats-grid">
    <div class="stat"><span>Total Pesanan</span><strong><?= esc($stats['total']) ?></strong></div>
    <div class="stat"><span>Menunggu</span><strong><?= esc($stats['menunggu']) ?></strong></div>
    <div class="stat alert-stat"><span>Terlambat</span><strong><?= esc($stats['terlambat']) ?></strong></div>
    <div class="stat"><span>Sudah Tiba</span><strong><?= esc($stats['tiba']) ?></strong></div>
    <div class="stat"><span>Selesai</span><strong><?= esc($stats['selesai']) ?></strong></div>
    <div class="stat alert-stat"><span>Belum Lunas</span><strong><?= esc($stats['belum_lunas']) ?></strong></div>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Monitoring Cepat</p>
            <h2>Pesanan Terbaru</h2>
        </div>
        <a class="btn ghost" href="<?= site_url('/orders') ?>">Lihat Semua</a>
    </div>
    <?= view('orders/_table', ['orders' => $orders, 'compact' => true]) ?>
</section>

<section class="panel backup-panel <?= ! empty($backupStatus['due']) ? 'backup-due' : '' ?>">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Backup Excel</p>
            <h2><?= ! empty($backupStatus['due']) ? 'Backup Mingguan Perlu Diunduh' : 'Backup Data Terakhir Aman' ?></h2>
            <p class="panel-note">
                <?php if (! empty($backupStatus['last_backup_at'])): ?>
                    Backup terakhir: <?= tanggal_waktu_indo($backupStatus['last_backup_at']) ?>
                    <?php if ($backupStatus['order_count'] !== null): ?>
                        (<?= (int) $backupStatus['order_count'] ?> pesanan).
                    <?php endif; ?>
                <?php else: ?>
                    Belum ada catatan backup Excel. Rekomendasi: unduh backup mingguan setiap akhir minggu.
                <?php endif; ?>
            </p>
        </div>
        <div class="backup-actions">
            <a class="btn primary" href="<?= site_url('/backups/excel?range=weekly&scope=all') ?>">Backup Mingguan</a>
            <a class="btn ghost" href="<?= site_url('/backups/excel?range=monthly&scope=all') ?>">Backup Bulanan</a>
            <a class="btn ghost" href="<?= site_url('/backups/excel?range=all&scope=all') ?>">Semua Data</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
