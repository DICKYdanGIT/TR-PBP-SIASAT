<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8fb">
    <title>Dashboard Admin | SIASAT</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-page" data-page="dashboard">
    <div class="admin-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand brand-dark sidebar-brand" href="/admin">
                <span class="brand-mark">S</span><span>SIASAT<span class="brand-dot">.</span></span>
            </a>
            <div class="sidebar-campus"><span class="campus-avatar">U</span><span><strong>Universitas Nusantara</strong><small>Panel administrator</small></span><span class="chevron">⌄</span></div>

            <nav class="side-nav" aria-label="Navigasi utama">
                <span class="nav-caption">MENU UTAMA</span>
                <button class="nav-item active" type="button" data-view="dashboard"><span class="nav-glyph">▦</span>Dashboard</button>
                <span class="nav-caption nav-caption-spaced">DATA AKADEMIK</span>
                <button class="nav-item" type="button" data-view="students"><span class="nav-glyph">MH</span>Mahasiswa</button>
                <button class="nav-item" type="button" data-view="lecturers"><span class="nav-glyph">DS</span>Dosen</button>
                <button class="nav-item" type="button" data-view="programs"><span class="nav-glyph">PR</span>Program studi</button>
                <button class="nav-item" type="button" data-view="courses"><span class="nav-glyph">MK</span>Mata kuliah</button>
                <button class="nav-item" type="button" data-view="study-plans"><span class="nav-glyph">KR</span>Kartu rencana studi</button>
                <button class="nav-item" type="button" data-view="attendance"><span class="nav-glyph">AT</span>Presensi</button>
                <button class="nav-item" type="button" data-view="grades"><span class="nav-glyph">NL</span>Nilai</button>
                <span class="nav-caption nav-caption-spaced">PENGELOLAAN</span>
                <button class="nav-item" type="button" data-view="users"><span class="nav-glyph">US</span>Pengguna &amp; akses</button>
            </nav>

            <div class="sidebar-bottom">
                <div class="help-card"><span class="help-icon">?</span><strong>Perlu bantuan?</strong><p>Hubungi tim support SIASAT.</p><a href="mailto:admin@siasat.ac.id">Hubungi support <span>↗</span></a></div>
                <button class="profile-button" type="button" id="profile-button">
                    <span class="profile-avatar">AD</span><span class="profile-copy"><strong>Administrator</strong><small>admin@siasat.ac.id</small></span><span class="profile-menu">•••</span>
                </button>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div class="topbar-left"><button class="icon-button mobile-menu" type="button" id="mobile-menu" aria-label="Buka menu">☰</button><div class="breadcrumbs"><span>SIASAT</span><b>/</b><strong id="breadcrumb-current">Dashboard</strong></div></div>
                <div class="topbar-actions"><span class="semester-chip"><span class="live-dot"></span>Semester Ganjil 2026/2027</span><button class="icon-button notification-button" type="button" aria-label="Notifikasi"><span>♧</span><i></i></button><span class="topbar-separator"></span><span class="topbar-date" id="today-date"></span></div>
            </header>

            <div class="page-content">
                <section id="dashboard-view" class="dashboard-view">
                    <div class="welcome-row">
                        <div><div class="eyebrow">RINGKASAN AKADEMIK</div><h1>Selamat pagi, Administrator <span class="wave">✦</span></h1><p>Berikut ringkasan aktivitas akademik kampus saat ini.</p></div>
                        <button type="button" class="button button-outline" id="export-summary"><span class="download-symbol">↓</span> Unduh ringkasan</button>
                    </div>

                    <div class="stats-grid">
                        <article class="stat-card"><div class="stat-top"><span>Total mahasiswa</span><span class="stat-icon stat-blue">MH</span></div><div class="stat-number">2.486</div><div class="stat-foot"><span class="trend-up">↗ 8,2%</span><span>dari semester lalu</span></div><div class="stat-spark spark-blue"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                        <article class="stat-card"><div class="stat-top"><span>Dosen aktif</span><span class="stat-icon stat-purple">DS</span></div><div class="stat-number">148</div><div class="stat-foot"><span class="trend-up">↗ 3,4%</span><span>dari semester lalu</span></div><div class="stat-spark spark-purple"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                        <article class="stat-card"><div class="stat-top"><span>Mata kuliah</span><span class="stat-icon stat-orange">MK</span></div><div class="stat-number">86</div><div class="stat-foot"><span class="stat-neutral">Semester ini</span><span>tersedia</span></div><div class="stat-spark spark-orange"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                        <article class="stat-card"><div class="stat-top"><span>KRS disetujui</span><span class="stat-icon stat-green">KR</span></div><div class="stat-number">1.924</div><div class="stat-foot"><span class="trend-up">77,4%</span><span>dari total mahasiswa</span></div><div class="stat-spark spark-green"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                    </div>

                    <div class="dashboard-grid">
                        <article class="panel activity-panel">
                            <div class="panel-heading"><div><h2>Aktivitas akademik</h2><p>Ringkasan mahasiswa aktif per bulan</p></div><button class="select-button" type="button">Tahun ini <span>⌄</span></button></div>
                            <div class="chart-summary"><strong>2.486</strong><span class="trend-up">↗ 12,8%</span><small>dibanding tahun lalu</small></div>
                            <div class="chart" aria-label="Grafik tren mahasiswa Januari sampai Desember">
                                <div class="chart-y-labels"><span>2.500</span><span>2.000</span><span>1.500</span><span>1.000</span></div>
                                <div class="chart-plot"><div class="chart-grid-lines"><i></i><i></i><i></i><i></i></div><div class="chart-columns"><i style="--bar:42%"></i><i style="--bar:48%"></i><i style="--bar:45%"></i><i style="--bar:58%"></i><i style="--bar:53%"></i><i style="--bar:66%"></i><i style="--bar:61%"></i><i style="--bar:72%"></i><i style="--bar:69%"></i><i style="--bar:82%"></i><i style="--bar:77%"></i><i class="bar-current" style="--bar:92%"></i></div><div class="chart-x-labels"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span><span>Agu</span><span>Sep</span><span>Okt</span><span>Nov</span><span>Des</span></div></div>
                            </div>
                            <div class="chart-legend"><span><i></i>Mahasiswa terdaftar</span><span class="legend-muted"><i></i>Target akademik</span></div>
                        </article>

                        <article class="panel schedule-panel">
                            <div class="panel-heading"><div><h2>Jadwal hari ini</h2><p id="schedule-date"></p></div><button class="more-button" type="button" aria-label="Lihat opsi">•••</button></div>
                            <div class="schedule-list">
                                <div class="schedule-item"><time>08:00<small>09:40</small></time><span class="schedule-line line-blue"></span><div><strong>Pengantar Sistem Informasi</strong><small>IF101 · Ruang A-204</small><span class="schedule-meta"><i class="avatar-mini">RA</i> Dr. Rina Amelia <b>·</b> 42 mahasiswa</span></div></div>
                                <div class="schedule-item"><time>10:00<small>11:40</small></time><span class="schedule-line line-purple"></span><div><strong>Basis Data</strong><small>IF203 · Lab Komputer 2</small><span class="schedule-meta"><i class="avatar-mini avatar-lilac">BS</i> Budi Santoso, M.Kom <b>·</b> 36 mahasiswa</span></div></div>
                                <div class="schedule-item"><time>13:00<small>14:40</small></time><span class="schedule-line line-orange"></span><div><strong>Statistika Terapan</strong><small>SI205 · Ruang B-105</small><span class="schedule-meta"><i class="avatar-mini avatar-peach">DP</i> Dr. Dimas Pratama <b>·</b> 28 mahasiswa</span></div></div>
                            </div>
                            <button class="panel-link" type="button" data-open-view="courses">Lihat semua jadwal <span>→</span></button>
                        </article>
                    </div>

                    <div class="dashboard-grid bottom-grid">
                        <article class="panel table-panel">
                            <div class="panel-heading"><div><h2>Mahasiswa terbaru</h2><p>Data mahasiswa yang baru terdaftar</p></div><button class="panel-link inline-link" type="button" data-open-view="students">Lihat semua <span>→</span></button></div>
                            <div class="table-wrap"><table><thead><tr><th>MAHASISWA</th><th>NIM</th><th>PROGRAM STUDI</th><th>STATUS</th></tr></thead><tbody>
                                <tr><td><span class="person-cell"><i class="person-avatar avatar-rose">NA</i><span><strong>Nadia Aulia</strong><small>nadia.aulia@email.id</small></span></span></td><td>2025101001</td><td>Sistem Informasi</td><td><span class="status-pill status-active">Aktif</span></td></tr>
                                <tr><td><span class="person-cell"><i class="person-avatar avatar-mint">FP</i><span><strong>Fajar Pratama</strong><small>fajar.pratama@email.id</small></span></span></td><td>2025102008</td><td>Informatika</td><td><span class="status-pill status-active">Aktif</span></td></tr>
                                <tr><td><span class="person-cell"><i class="person-avatar avatar-sky">SL</i><span><strong>Salsabila Putri</strong><small>salsabila.putri@email.id</small></span></span></td><td>2025103012</td><td>Manajemen</td><td><span class="status-pill status-pending">Menunggu</span></td></tr>
                            </tbody></table></div>
                        </article>
                        <article class="panel attendance-panel">
                            <div class="panel-heading"><div><h2>Ringkasan presensi</h2><p>Rata-rata kehadiran perkuliahan</p></div><button class="more-button" type="button" aria-label="Lihat opsi">•••</button></div>
                            <div class="attendance-score"><div class="donut"><span><strong>92<span>%</span></strong><small>Hadir</small></span></div><div class="attendance-legend"><span><i class="legend-present"></i>Hadir <strong>92%</strong></span><span><i class="legend-absent"></i>Izin <strong>5%</strong></span><span><i class="legend-missed"></i>Alpa <strong>3%</strong></span></div></div>
                            <div class="attendance-note"><span>↗</span> Kehadiran meningkat <strong>4,6%</strong> dari bulan lalu</div>
                        </article>
                    </div>
                    <footer class="page-footer"><span>© {{ date('Y') }} SIASAT · Sistem Informasi Akademik</span><span>Versi 1.0.0</span></footer>
                </section>

                <section id="data-view" class="data-view hidden">
                    <div class="welcome-row data-welcome"><div><div class="eyebrow">PENGELOLAAN DATA</div><h1 id="data-title">Mahasiswa</h1><p id="data-description">Kelola data akademik dalam satu tempat.</p></div><button type="button" class="button button-primary" id="add-record"><span class="plus-symbol">+</span> Tambah data</button></div>
                    <article class="panel data-panel">
                        <div class="data-toolbar"><div class="data-count"><strong id="record-count">0 data</strong><span>Data simulasi untuk pratinjau tampilan</span></div><div class="toolbar-actions"><label class="table-search"><span aria-hidden="true">⌕</span><input type="search" id="table-search" placeholder="Cari data..." aria-label="Cari data"></label><button class="button button-outline filter-button" id="status-filter" type="button">Semua status <span>⌄</span></button></div></div>
                        <div class="table-wrap data-table-wrap"><table><thead><tr id="table-head"></tr></thead><tbody id="table-body"></tbody></table></div>
                        <div class="table-empty hidden" id="table-empty"><span>⌕</span><strong>Data tidak ditemukan</strong><p>Coba ubah kata kunci pencarian.</p></div>
                        <div class="table-pagination"><span id="pagination-label">Menampilkan data</span><div><button type="button" class="pagination-button" disabled aria-label="Halaman sebelumnya">←</button><button type="button" class="pagination-current" aria-label="Halaman 1">1</button><button type="button" class="pagination-button" disabled aria-label="Halaman berikutnya">→</button></div></div>
                    </article>
                    <footer class="page-footer"><span>© {{ date('Y') }} SIASAT · Sistem Informasi Akademik</span><span>Versi 1.0.0</span></footer>
                </section>
            </div>
        </main>
    </div>

    <div class="modal-backdrop hidden" id="record-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <form class="modal-card" id="record-form"><button class="modal-close" type="button" id="close-modal" aria-label="Tutup">×</button><span class="eyebrow">FORM DATA AKADEMIK</span><h2 id="modal-title">Tambah data</h2><p>Data akan ditambahkan ke pratinjau ini.</p><div class="modal-fields" id="modal-fields"></div><div class="modal-actions"><button type="button" class="button button-outline" id="cancel-modal">Batal</button><button type="submit" class="button button-primary">Simpan data <span>→</span></button></div></form>
    </div>
    <div class="toast hidden" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
