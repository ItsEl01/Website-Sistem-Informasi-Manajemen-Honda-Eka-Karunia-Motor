<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Sistem Sparepart Honda') ?></title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="<?= site_url('/dashboard') ?>" aria-label="Dashboard">
                <span class="brand-mark">
                    <img src="<?= base_url('assets/images/honda-logo-png_seeklogo-284902 copy.png') ?>" alt="Honda">
                </span>
                <span>
                    <strong>Honda Parts</strong>
                    <small>Order Monitoring</small>
                </span>
            </a>
            <nav class="nav">
                <a href="<?= site_url('/dashboard') ?>" class="<?= uri_string() === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                <a href="<?= site_url('/orders') ?>" class="<?= str_starts_with(uri_string(), 'orders') ? 'active' : '' ?>">Pesanan</a>
                <a href="<?= site_url('/orders/history') ?>">Riwayat Selesai</a>
                <a href="<?= site_url('/orders/create') ?>">Tambah Pesanan</a>
            </nav>
            <div class="user-panel">
                <span><?= esc(session('user_name') ?? 'Admin') ?></span>
                <a href="<?= site_url('/logout') ?>">Logout</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Sistem Informasi</p>
                    <h1><?= esc($title ?? 'Monitoring Order Sparepart') ?></h1>
                </div>
                <a class="btn primary" href="<?= site_url('/orders/create') ?>">Tambah Pesanan</a>
            </header>

            <?php if (session('success')): ?>
                <div class="alert success"><?= esc(session('success')) ?></div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="alert danger"><?= esc(session('error')) ?></div>
            <?php endif; ?>

            <?php if (session('errors')): ?>
                <div class="alert danger">
                    <?php foreach (session('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</body>
</html>
