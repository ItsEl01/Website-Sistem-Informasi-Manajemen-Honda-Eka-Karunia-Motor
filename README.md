# Sistem Informasi Monitoring Order Sparepart Honda

Aplikasi web internal berbasis CodeIgniter 4 untuk mencatat pemesanan sparepart, memantau estimasi pengambilan, status barang, DP/pelunasan, riwayat pembayaran, cetak struk, dan kirim ringkasan struk via WhatsApp manual.

## Fitur

- Login admin sederhana dengan session.
- Dashboard ringkasan: total pesanan, menunggu, sudah tiba, terlambat, selesai, dan belum lunas.
- CRUD pesanan sparepart.
- Estimasi ambil otomatis: tanggal pesan + 21 hari.
- Status barang: menunggu, sudah tiba, selesai, dengan status terlambat dihitung otomatis saat tampil.
- Pembayaran DP dan pelunasan dengan riwayat transaksi.
- Cetak struk browser.
- Link WhatsApp manual `wa.me` dengan pesan otomatis.
- Filter periode pesanan: 7 hari terakhir, 30 hari terakhir, dan data lama.
- Tampilan daftar pesanan dikelompokkan per periode dan bisa dibuka-tutup.
- Backup Excel mingguan, bulanan, semua data, dan export sesuai filter pesanan.
- SQL database siap import untuk XAMPP/Laragon.

## Akun Demo

Username: `admin`
Password: `admin123`

## Setup Lokal dengan Spark

1. Buat database MySQL bernama `db_sparepart`.
2. Jalankan migration dan seeder:

```bash
php spark migrate
php spark db:seed InitialSetupSeeder
```

Alternatif cepat untuk data contoh: import file [database/db_sparepart.sql](database/db_sparepart.sql).

Untuk menambahkan data skenario pengujian semua kondisi order:

```bash
php spark db:seed OrderScenarioSeeder
```

3. Pastikan konfigurasi `.env` sesuai:

```ini
database.default.hostname = localhost
database.default.database = db_sparepart
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

4. Jalankan server:

```bash
php spark serve
```

5. Buka `http://localhost:8080`.

## Setup XAMPP

1. Copy folder project ke `C:\xampp\htdocs\web_monitoring_order_spareparthonda`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import [database/db_sparepart.sql](database/db_sparepart.sql).
5. Ubah `.env`:

```ini
app.baseURL = 'http://localhost/web_monitoring_order_spareparthonda/public/'
```

6. Buka `http://localhost/web_monitoring_order_spareparthonda/public`.

## Catatan Scope

Sistem ini dibuat untuk penggunaan lokal/internal. Tidak memakai hosting, payment gateway, WhatsApp Business API, atau multi-cabang kompleks.

## Maintenance

- Gunakan migration untuk perubahan struktur database baru.
- Jangan commit `.env`, `vendor/`, `node_modules/`, atau isi folder `writable/`.
- Backup database secara rutin, minimal harian untuk data order aktif.
- Unduh backup Excel mingguan dari dashboard untuk arsip operasional perusahaan.
- Ganti password admin default setelah setup pertama.
- Jalankan test sebelum perubahan besar:

```bash
composer test
```

## Backup Excel

Dashboard menampilkan pengingat backup mingguan. File backup Excel memakai format `.xls` berbasis XML agar bisa dibuka langsung oleh Excel/LibreOffice tanpa library tambahan.

Pilihan backup:

- Backup Mingguan: data 7 hari terakhir.
- Backup Bulanan: data 30 hari terakhir.
- Semua Data: seluruh pesanan, item, dan pembayaran.
- Export Excel di halaman Pesanan/Riwayat: mengikuti filter yang sedang aktif.

Isi file backup sudah memakai format tabel dengan header, border, lebar kolom, dan nominal berformat Rupiah:

- `Summary`: ringkasan jumlah dan nominal.
- `Pemesan`: ringkasan detail pemesan/customer.
- `Orders`: data utama pesanan, status, nominal, dan admin pencatat.
- `Items`: detail sparepart per pesanan termasuk data pemesan.
- `Payments`: riwayat pembayaran termasuk data pemesan dan admin pencatat.
