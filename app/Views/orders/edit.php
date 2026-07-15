<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow"><?= esc($order['kode_order']) ?></p>
            <h2>Edit Pesanan</h2>
        </div>
    </div>
    <?= view('orders/_form', ['order' => $order]) ?>
</section>
<?= $this->endSection() ?>
