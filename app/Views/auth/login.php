<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Sistem Sparepart Honda Eka Karunia Motor </title>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">

    <!-- app.css: asumsi sudah berisi build Tailwind v4.1.17 kamu -->
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

    <!-- Font modern untuk kesan elegan (tidak mengubah warna, hanya tipografi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="login-page min-h-screen flex items-center justify-center p-6 font-[Inter]">
    <main class="login-shell w-full max-w-5xl grid grid-cols-1 md:grid-cols-[1.05fr_1fr] rounded-[22px] overflow-hidden shadow-[0_30px_60px_-20px_rgba(0,0,0,0.35),0_10px_24px_-12px_rgba(0,0,0,0.25)] min-h-[560px]">

        <!-- PANEL VISUAL (KIRI) -->
        <section class="login-visual relative isolate overflow-hidden flex flex-col justify-between p-9 md:p-11">

            <!-- Aksen dekoratif: pakai bg-current + opacity rendah, jadi warnanya otomatis
                 ikut warna teks panel ini, bukan warna baru -->
            <div class="pointer-events-none absolute -right-20 -top-40 w-[480px] h-[480px] rounded-full bg-current opacity-[0.06] -z-10"></div>
            <div class="pointer-events-none absolute -left-28 -bottom-36 w-80 h-80 rounded-[40%_60%_55%_45%/45%_40%_60%_55%] bg-current opacity-[0.05] -z-10"></div>

            <div class="brand large flex items-center gap-4">
                <span class="brand-mark flex items-center justify-center w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-sm p-2 shrink-0">
                    <img src="<?= base_url('assets/images/honda-logo-png_seeklogo-284902 copy.png') ?>" alt="Honda" class="w-full h-full object-contain">
                </span>
                <span>
                    <strong class="block font-[Plus_Jakarta_Sans] text-xl font-bold tracking-tight leading-tight">Honda Parts Eka Karunia Motor</strong>
                    <small class="block text-[12.5px] font-medium tracking-wider uppercase opacity-70 mt-0.5">Order Monitoring</small>
                </span>
            </div>

            <div>
                <h2 class="font-[Plus_Jakarta_Sans] text-[27px] font-semibold leading-snug tracking-tight max-w-[360px] mt-9 mb-2 opacity-95">
                    Kelola pemesanan sparepart lebih cepat &amp; tertata.
                </h2>
                <p class="text-sm leading-relaxed max-w-[340px] opacity-65">
                    Pantau estimasi kedatangan barang, status pembayaran, hingga cetak struk dalam satu dashboard.
                </p>
            </div>

            <div class="visual-grid grid grid-cols-2 sm:grid-cols-2 gap-3 mt-auto pt-8">
                <span class="flex items-center gap-2.5 text-[13px] font-medium px-3.5 py-3 rounded-2xl bg-white/[0.08] border border-white/10 backdrop-blur-sm leading-tight before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-current before:opacity-80 before:shrink-0">Estimasi +21 Hari</span>
                <span class="flex items-center gap-2.5 text-[13px] font-medium px-3.5 py-3 rounded-2xl bg-white/[0.08] border border-white/10 backdrop-blur-sm leading-tight before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-current before:opacity-80 before:shrink-0">DP &amp; Pelunasan</span>
                <span class="flex items-center gap-2.5 text-[13px] font-medium px-3.5 py-3 rounded-2xl bg-white/[0.08] border border-white/10 backdrop-blur-sm leading-tight before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-current before:opacity-80 before:shrink-0">Cetak Struk</span>
                <span class="flex items-center gap-2.5 text-[13px] font-medium px-3.5 py-3 rounded-2xl bg-white/[0.08] border border-white/10 backdrop-blur-sm leading-tight before:content-[''] before:w-1.5 before:h-1.5 before:rounded-full before:bg-current before:opacity-80 before:shrink-0">WhatsApp Manual</span>
            </div>
        </section>

        <!-- PANEL FORM (KANAN) -->
        <section class="login-card flex flex-col justify-center p-10 md:p-12">
            <p class="eyebrow text-[12.5px] font-semibold tracking-widest uppercase opacity-55 mb-2.5">Admin Internal</p>
            <h1 class="font-[Plus_Jakarta_Sans] text-3xl font-bold tracking-tight mb-2">Masuk Sistem</h1>
            <p class="text-sm opacity-60 leading-relaxed mb-8">Silakan masuk menggunakan akun admin untuk mengakses sistem monitoring sparepart Honda.</p>

<?php if (session('success')): ?>
            <div class="alert success rounded-2xl px-4 py-3 text-[13.5px] font-medium mb-5"><?= esc(session('success')) ?></div>
<?php endif; ?>

<?php if (session('error')): ?>
            <div class="alert danger rounded-2xl px-4 py-3 text-[13.5px] font-medium mb-5"><?= esc(session('error')) ?></div>
<?php endif; ?>

            <form action="<?= site_url('/login') ?>" method="post" class="form-stack flex flex-col gap-5 mt-1">
<?= csrf_field() ?>
                <label class="flex flex-col gap-2 text-[13px] font-semibold tracking-wide">
                    Username
                    <div class="relative flex items-center">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-4 w-[18px] h-[18px] opacity-30 pointer-events-none">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <input type="text" name="username" value="<?= old('username', 'admin') ?>" required autofocus
                            class="w-full text-[14.5px] font-medium pl-[46px] pr-4 py-3.5 rounded-2xl border-[1.5px] border-black/10 outline-none transition focus:border-black/35 focus:ring-4 focus:ring-black/[0.06]">
                    </div>
                </label>
                <label class="flex flex-col gap-2 text-[13px] font-semibold tracking-wide">
                    Password
                    <div class="relative flex items-center">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-4 w-[18px] h-[18px] opacity-30 pointer-events-none">
                            <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input type="password" name="password" placeholder="admin123" required
                            class="w-full text-[14.5px] font-medium pl-[46px] pr-4 py-3.5 rounded-2xl border-[1.5px] border-black/10 outline-none transition focus:border-black/35 focus:ring-4 focus:ring-black/[0.06]">
                    </div>
                </label>

                <button type="submit"
                    class="btn primary wide w-full font-[Plus_Jakarta_Sans] text-[15px] font-bold tracking-wide px-5 py-4 rounded-2xl mt-1.5 transition hover:-translate-y-0.5 hover:brightness-[1.04] hover:shadow-[0_14px_24px_-10px_rgba(0,0,0,0.35)] active:translate-y-0">
                    Login
                </button>
            </form>

            <p class="text-center text-[12.5px] opacity-50 mt-7">&copy; <?= date('Y') ?> Honda Parts &mdash; Order Monitoring System</p>
        </section>

    </main>
</body>
</html>