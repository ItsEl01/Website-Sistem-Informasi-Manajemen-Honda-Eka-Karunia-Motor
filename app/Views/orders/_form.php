<?php $isEdit = ! empty($order['id']); ?>
<?php
    $items = $items ?? [];
    if (empty($items)) {
        $items = [[
            'nama_sparepart' => $order['sparepart'] ?? '',
            'no_part'        => '',
            'jumlah'         => 1,
            'harga_satuan'   => (float) ($order['harga_total'] ?? 0),
            'subtotal'       => (float) ($order['harga_total'] ?? 0),
        ]];
    }
?>
<form class="form-grid" method="post" action="<?= $isEdit ? site_url('/orders/' . $order['id'] . '/update') : site_url('/orders/store') ?>">
    <?= csrf_field() ?>
    <label>
        Nama Customer
        <input type="text" name="nama_customer" value="<?= old('nama_customer', $order['nama_customer']) ?>" required>
    </label>
    <label>
        No HP WhatsApp
        <input type="text" name="no_hp" value="<?= old('no_hp', $order['no_hp']) ?>" required>
    </label>
    <label>
        Jenis Sepeda/Motor
        <input type="text" name="jenis_sepeda" value="<?= old('jenis_sepeda', $order['jenis_sepeda']) ?>" required>
    </label>
    <label>
        Tanggal Pesan
        <input type="date" name="tanggal_pesan" value="<?= old('tanggal_pesan', $order['tanggal_pesan']) ?>" required>
    </label>
    <div class="span-2 items-editor">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Detail Sparepart</p>
                <h2>Barang yang Dipesan</h2>
            </div>
            <button class="btn ghost" type="button" id="add-item">Tambah Barang</button>
        </div>
        <div class="table-wrap">
            <table class="data-table item-table" id="item-table">
                <thead>
                    <tr>
                        <th>Nama Sparepart</th>
                        <th>No. Part</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><input type="text" name="item_nama_sparepart[]" value="<?= esc($item['nama_sparepart'] ?? '') ?>" required></td>
                            <td><input type="text" name="item_no_part[]" value="<?= esc($item['no_part'] ?? '') ?>"></td>
                            <td><input class="item-qty" type="number" name="item_jumlah[]" min="1" step="1" value="<?= esc((int) ($item['jumlah'] ?? 1)) ?>" required></td>
                            <td><input class="item-price" type="number" name="item_harga_satuan[]" min="0" step="1" value="<?= esc((float) ($item['harga_satuan'] ?? 0)) ?>" required></td>
                            <td><strong class="item-subtotal"><?= rupiah($item['subtotal'] ?? 0) ?></strong></td>
                            <td><button class="btn small danger remove-item" type="button">Hapus</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Total</th>
                        <th colspan="2" id="items-total"><?= rupiah($order['harga_total'] ?? 0) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php if (! $isEdit): ?>
        <label>
            DP Awal
            <input type="number" name="dp_awal" min="0" step="1" value="<?= old('dp_awal', 0) ?>">
        </label>
        <label>
            Metode Pembayaran DP
            <select name="metode_pembayaran">
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </label>
    <?php endif; ?>
    <label class="span-2">
        Catatan
        <textarea name="catatan" rows="4"><?= old('catatan', $order['catatan']) ?></textarea>
    </label>
    <div class="form-actions span-2">
        <a class="btn ghost" href="<?= site_url('/orders') ?>">Batal</a>
        <button class="btn primary" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pesanan' ?></button>
    </div>
</form>

<script>
    const table = document.querySelector('#item-table tbody');
    const addButton = document.querySelector('#add-item');
    const totalTarget = document.querySelector('#items-total');
    const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

    function recalculateItems() {
        let total = 0;
        table.querySelectorAll('tr').forEach((row) => {
            const qty = Number(row.querySelector('.item-qty')?.value || 0);
            const price = Number(row.querySelector('.item-price')?.value || 0);
            const subtotal = qty * price;
            total += subtotal;
            row.querySelector('.item-subtotal').textContent = rupiah.format(subtotal).replace(/\s/g, '');
        });
        totalTarget.textContent = rupiah.format(total).replace(/\s/g, '');
    }

    function bindRow(row) {
        row.querySelectorAll('.item-qty, .item-price').forEach((input) => {
            input.addEventListener('input', recalculateItems);
        });
        row.querySelector('.remove-item').addEventListener('click', () => {
            if (table.querySelectorAll('tr').length > 1) {
                row.remove();
                recalculateItems();
            }
        });
    }

    addButton?.addEventListener('click', () => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" name="item_nama_sparepart[]" required></td>
            <td><input type="text" name="item_no_part[]"></td>
            <td><input class="item-qty" type="number" name="item_jumlah[]" min="1" step="1" value="1" required></td>
            <td><input class="item-price" type="number" name="item_harga_satuan[]" min="0" step="1" value="0" required></td>
            <td><strong class="item-subtotal">Rp0</strong></td>
            <td><button class="btn small danger remove-item" type="button">Hapus</button></td>
        `;
        table.appendChild(row);
        bindRow(row);
        recalculateItems();
    });

    table?.querySelectorAll('tr').forEach(bindRow);
    recalculateItems();
</script>
