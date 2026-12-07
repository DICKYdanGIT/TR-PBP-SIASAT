<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIASAT PBP - Portal Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="app-shell" class="app-shell">
        <aside id="sidebar" class="sidebar" aria-label="Navigasi utama" hidden>
            <div class="sidebar-mobile-head">
                <a class="brand" href="#dashboard-home" aria-label="Siasat PBP - Dashboard">
                    <span class="brand-mark">S</span>
                    <span>SIASAT<span class="brand-light">PBP</span></span>
                </a>
                <button id="close-mobile-nav" class="mobile-nav-close" type="button" aria-label="Tutup navigasi">×</button>
            </div>

            <span class="nav-caption">MENU UTAMA</span>
            <nav id="side-nav" class="side-nav">
                <a class="nav-link active" href="#dashboard-home">
                    <span class="nav-icon">⌂</span>Dashboard
                </a>
                <a class="nav-link" href="#study-plans-section">
                    <span class="nav-icon">▤</span>Kartu Studi
                </a>
                <a class="nav-link" href="#student-profile">
                    <span class="nav-icon">◉</span>Profil akademik
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-spark">✳</span>
                <p>Langkah kecil hari ini, kemajuan besar esok hari.</p>
                <span class="note-label">SEMANGAT KULIAH!</span>
            </div>
            <div class="sidebar-footer">PORTAL AKADEMIK · SIASAT</div>
        </aside>

        <div class="main-column">
            <header id="topbar" class="topbar" hidden>
                <div class="topbar-left">
                    <button id="open-mobile-nav" class="mobile-nav-button" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Buka navigasi">
                        <span></span><span></span><span></span>
                    </button>
                    <div>
                        <span class="topbar-label">PORTAL AKADEMIK</span>
                        <span class="topbar-divider">/</span>
                        <span id="page-name">Dashboard mahasiswa</span>
                    </div>
                </div>
                <div class="topbar-user">
                    <span id="avatar-initials" class="avatar">S</span>
                    <button id="logout-button" class="logout-button" type="button">Keluar <span aria-hidden="true">↗</span></button>
                </div>
            </header>

            <main class="content-area">
                <section id="login-view" class="login-layout">
                    <div class="login-story">
                        <a class="brand login-brand" href="/" aria-label="Siasat PBP">
                            <span class="brand-mark">S</span>
                            <span>SIASAT<span class="brand-light">PBP</span></span>
                        </a>
                        <div class="story-copy">
                            <span class="eyebrow"><span class="eyebrow-dot"></span> RUANG AKADEMIK ANDA</span>
                            <h1>Mulai langkah<br>hebat berikutnya.</h1>
                            <p>Pantau perjalanan kuliah dan rencanakan semester dengan lebih terarah.</p>
                        </div>
                        <div class="story-art" aria-hidden="true">
                            <div class="art-sun"></div>
                            <div class="art-orbit orbit-one"></div>
                            <div class="art-orbit orbit-two"></div>
                            <div class="art-card art-card-yellow"><span>01</span><strong>Belajar<br>terarah.</strong><i>↗</i></div>
                            <div class="art-card art-card-purple"><span>02</span><strong>Terus<br>bertumbuh.</strong><i>✳</i></div>
                            <div class="art-caption">SEMESTER BARU, CERITA BARU.</div>
                        </div>
                    </div>

                    <div class="login-side">
                        <div class="login-card">
                            <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
                            <h2>Masuk ke akunmu</h2>
                            <p class="login-subtitle">Lihat informasi akademik dan KST milikmu.</p>
                            <div class="login-role-tags" aria-label="Jenis akun">
                                <span>Mahasiswa</span>
                                <span>Admin</span>
                            </div>
                            <form id="login-form" class="login-form">
                                <label class="field" for="user-number">
                                    Nomor pengguna
                                    <input id="user-number" name="user_number" type="text" autocomplete="username" placeholder="Masukkan NIM atau nomor pengguna" required>
                                </label>
                                <label class="field" for="password">
                                    Password
                                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
                                </label>
                                <button id="login-button" class="primary-button" type="submit">Masuk <span aria-hidden="true">↗</span></button>
                            </form>
                            <p id="login-message" class="status-message" role="alert" aria-live="polite"></p>
                        </div>
                        <span class="login-footer">SIASAT PBP <span>·</span> PORTAL MAHASISWA</span>
                    </div>
                </section>

                <section id="dashboard-view" class="dashboard" hidden>
                    <section id="dashboard-home" class="hero-panel">
                        <div class="hero-copy">
                            <span class="eyebrow"><span class="eyebrow-dot"></span> DASHBOARD MAHASISWA</span>
                            <p class="welcome-line">Halo, <span id="student-name"></span>!</p>
                            <h1>Perjalanan akademikmu, satu semester pada satu waktu.</h1>
                            <p class="hero-description">Semua yang kamu butuhkan untuk tetap selangkah lebih maju.</p>
                            <a class="hero-link" href="#study-plans-section">Lihat kartu studiku <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="hero-art" aria-label="Ringkasan semester">
                            <div class="hero-art-orbit" aria-hidden="true"></div>
                            <div id="semester-tiles" class="semester-tiles"></div>
                            <div class="hero-art-caption">RANCANG · JALANI · RAIH</div>
                        </div>
                    </section>

                    <section class="dashboard-grid">
                        <div id="study-plans-section" class="study-column">
                            <div class="section-heading">
                                <div>
                                    <span class="eyebrow">RENCANA STUDI</span>
                                    <h2>Kartu Studi (KST)</h2>
                                </div>
                                <span class="section-note">Daftar semester dan mata kuliahmu</span>
                            </div>
                            <div id="study-plans" class="plan-list"></div>
                        </div>

                        <aside id="student-profile" class="profile-column">
                            <div class="profile-heading">
                                <span class="profile-icon">✳</span>
                                <div>
                                    <span class="eyebrow">RINGKASAN</span>
                                    <h2>Profil akademik</h2>
                                </div>
                            </div>
                            <div class="profile-list">
                                <div class="profile-row"><span>NIM</span><strong id="student-number"></strong></div>
                                <div class="profile-row"><span>Program studi</span><strong id="study-program"></strong></div>
                                <div class="profile-row"><span>Semester berjalan</span><strong id="current-semester"></strong></div>
                                <div class="profile-row"><span>Total SKS</span><strong><span id="total-credits"></span> SKS</strong></div>
                                <div class="profile-row"><span>IPK kumulatif</span><strong id="gpa"></strong></div>
                            </div>
                            <div class="profile-note">
                                <span aria-hidden="true">✦</span>
                                <p>Terus berproses. Setiap semester membawamu lebih dekat pada tujuan.</p>
                            </div>
                        </aside>
                    </section>
                </section>

                <section id="admin-view" class="dashboard" hidden>
                    <section id="admin-home" class="hero-panel">
                        <div class="hero-copy">
                            <span class="eyebrow"><span class="eyebrow-dot"></span> RUANG KENDALI ADMIN</span>
                            <p class="welcome-line">Selamat datang, <span id="admin-name"></span>.</p>
                            <h1>Kelola perjalanan akademik dengan lebih mudah.</h1>
                            <p class="hero-description">Data akademik terpusat, tetap jelas dan teratur.</p>
                            <a class="hero-link" href="#admin-manager" data-admin-module="students">Kelola data mahasiswa <span aria-hidden="true">↗</span></a>
                        </div>
                        <div class="hero-art admin-hero-art" aria-label="Ringkasan pengelolaan akademik">
                            <div class="hero-art-orbit" aria-hidden="true"></div>
                            <div class="admin-art-card">
                                <span class="tile-number">SIASAT · ADMIN</span>
                                <strong>Akademik<br>terorganisir.</strong>
                                <span id="admin-resource-count" class="tile-meta"></span>
                            </div>
                            <div class="admin-art-accent">✳</div>
                            <div class="hero-art-caption">PANTAU · KELOLA · KEMBANGKAN</div>
                        </div>
                    </section>

                    <section id="admin-stat-grid" class="admin-stat-grid" aria-label="Ringkasan data akademik">
                        <article class="admin-stat-card"><span>Mahasiswa</span><strong id="admin-student-count">0</strong><small>Data terdaftar</small></article>
                        <article class="admin-stat-card stat-purple"><span>Dosen</span><strong id="admin-lecturer-count">0</strong><small>Data terdaftar</small></article>
                        <article class="admin-stat-card stat-yellow"><span>Mata kuliah</span><strong id="admin-course-count">0</strong><small>Dalam katalog</small></article>
                        <article class="admin-stat-card stat-paper"><span>KST</span><strong id="admin-plan-count">0</strong><small>Kartu studi</small></article>
                    </section>

                    <section id="admin-manager" class="admin-manager" hidden>
                        <div class="admin-manager-heading">
                            <div>
                                <span class="eyebrow">MANAJEMEN AKADEMIK</span>
                                <h2 id="admin-module-title">Mahasiswa</h2>
                            </div>
                            <button id="create-record-button" class="primary-button create-button" type="button">Tambah data <span aria-hidden="true">＋</span></button>
                        </div>
                        <p id="admin-alert" class="status-message" role="status" aria-live="polite"></p>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead id="admin-table-head"></thead>
                                <tbody id="admin-table-body"></tbody>
                            </table>
                            <div id="admin-empty" class="empty-state" hidden>Belum ada data untuk ditampilkan.</div>
                        </div>
                    </section>
                </section>

                <dialog id="record-dialog" class="record-dialog">
                    <form id="record-form" class="record-form">
                        <div class="dialog-heading">
                            <div>
                                <span class="eyebrow">DATA AKADEMIK</span>
                                <h2 id="record-dialog-title">Tambah data</h2>
                            </div>
                            <button id="close-record-dialog" class="dialog-close" type="button" aria-label="Tutup">×</button>
                        </div>
                        <div id="record-fields" class="record-fields"></div>
                        <p id="record-message" class="status-message" role="alert" aria-live="polite"></p>
                        <div class="dialog-actions">
                            <button id="cancel-record-button" class="secondary-button" type="button">Batal</button>
                            <button id="save-record-button" class="primary-button" type="submit">Simpan data</button>
                        </div>
                    </form>
                </dialog>
            </main>
        </div>
    </div>
</body>
</html>
