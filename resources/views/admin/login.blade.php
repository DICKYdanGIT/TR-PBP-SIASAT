<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#122d43">
    <title>Masuk Admin | SIASAT</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="login-page" data-page="login">
    <main class="login-layout">
        <section class="login-showcase" aria-label="Informasi SIASAT">
            <a class="brand brand-light" href="/" aria-label="SIASAT beranda">
                <span class="brand-mark">S</span>
                <span>SIASAT<span class="brand-dot">.</span></span>
            </a>

            <div class="showcase-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> SISTEM INFORMASI AKADEMIK</span>
                <h1>Semua urusan akademik, <em>dalam satu tempat.</em></h1>
                <p>Kelola mahasiswa, perkuliahan, presensi, dan hasil studi dengan lebih teratur.</p>
            </div>

            <div class="showcase-visual" aria-hidden="true">
                <div class="visual-orbit orbit-one"></div>
                <div class="visual-orbit orbit-two"></div>
                <div class="visual-card visual-card-main">
                    <div class="visual-card-heading"><span>Aktivitas akademik</span><span class="live-dot"></span></div>
                    <div class="visual-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="visual-card-foot"><span>Semester berjalan</span><strong>2025 / 2026</strong></div>
                </div>
                <div class="visual-float visual-float-top"><span class="float-icon">✓</span><span><strong>Akademik</strong><small>Lebih terorganisir</small></span></div>
                <div class="visual-float visual-float-bottom"><span class="avatar-stack"><i>AR</i><i>DN</i><i>+</i></span><span><strong>Kolaborasi kampus</strong><small>Terhubung dalam satu sistem</small></span></div>
            </div>

            <div class="showcase-footer"><span>Platform administrasi akademik</span><span>© {{ date('Y') }} SIASAT</span></div>
        </section>

        <section class="login-panel">
            <div class="login-panel-inner">
                <a class="brand brand-dark mobile-brand" href="/" aria-label="SIASAT beranda">
                    <span class="brand-mark">S</span><span>SIASAT<span class="brand-dot">.</span></span>
                </a>
                <div class="login-heading">
                    <span class="eyebrow">PORTAL ADMINISTRATOR</span>
                    <h2>Selamat datang kembali</h2>
                    <p>Masuk untuk melanjutkan ke dashboard akademik.</p>
                </div>

                <form class="login-form" id="login-form">
                    <label for="email">Email administrator</label>
                    <div class="input-wrap">
                        <span class="input-symbol" aria-hidden="true">@</span>
                        <input id="email" name="email" type="email" autocomplete="username" placeholder="admin@siasat.ac.id" required>
                    </div>

                    <div class="label-row">
                        <label for="password">Kata sandi</label>
                        <a href="#" class="text-link" id="forgot-password">Lupa kata sandi?</a>
                    </div>
                    <div class="input-wrap">
                        <span class="input-symbol input-lock" aria-hidden="true">⌑</span>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                        <button class="password-toggle" type="button" aria-label="Tampilkan kata sandi" id="password-toggle">Lihat</button>
                    </div>

                    <div class="login-message" id="login-message" role="status" aria-live="polite"></div>
                    <button class="button button-primary login-submit" type="submit">
                        <span>Masuk ke dashboard</span><span aria-hidden="true">→</span>
                    </button>
                </form>

                <div class="login-divider"><span>AKSES DEMONSTRASI</span></div>
                <div class="demo-hint"><span class="demo-hint-icon">i</span><p>Masukkan email dan kata sandi apa saja untuk melihat pratinjau dashboard.</p></div>
                <p class="login-support">Butuh bantuan? <a href="mailto:admin@siasat.ac.id">Hubungi administrator</a></p>
            </div>
        </section>
    </main>
</body>
</html>
