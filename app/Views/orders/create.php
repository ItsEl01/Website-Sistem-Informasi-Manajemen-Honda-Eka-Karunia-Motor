<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Order Baru</p>
            <h2>Data Customer dan Sparepart</h2>
        </div>
    </div>
    <?= view('orders/_form', ['order' => $order]) ?>
</section>
<?= $this->endSection() ?>
