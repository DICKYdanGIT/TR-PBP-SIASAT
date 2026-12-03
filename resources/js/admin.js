const page = document.body.dataset.page;

if (page === 'login') {
    const form = document.querySelector('#login-form');
    const password = document.querySelector('#password');
    const toggle = document.querySelector('#password-toggle');
    const message = document.querySelector('#login-message');

    toggle.addEventListener('click', () => {
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';
        toggle.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
        toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    document.querySelector('#forgot-password').addEventListener('click', (event) => {
        event.preventDefault();
        message.textContent = 'Hubungi administrator kampus untuk bantuan akses.';
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        sessionStorage.setItem('siasat-preview-user', document.querySelector('#email').value);
        window.location.assign('/admin');
    });
}

if (page === 'dashboard') {
    const pageData = {
        students: {
            title: 'Mahasiswa',
            description: 'Kelola data mahasiswa, program studi, dan status akademik.',
            columns: [['nim', 'NIM'], ['name', 'Nama mahasiswa'], ['program', 'Program studi'], ['batch', 'Angkatan'], ['semester', 'Semester'], ['status', 'Status']],
            rows: [
                { nim: '2025101001', name: 'Nadia Aulia', program: 'Sistem Informasi', batch: '2025', semester: '1', status: 'Aktif' },
                { nim: '2024102008', name: 'Fajar Pratama', program: 'Informatika', batch: '2024', semester: '3', status: 'Aktif' },
                { nim: '2023103012', name: 'Salsabila Putri', program: 'Manajemen', batch: '2023', semester: '5', status: 'Menunggu' },
                { nim: '2022101015', name: 'Rizky Maulana', program: 'Sistem Informasi', batch: '2022', semester: '7', status: 'Cuti' },
                { nim: '2025102019', name: 'Alya Rahma', program: 'Informatika', batch: '2025', semester: '1', status: 'Aktif' },
            ],
        },
        lecturers: {
            title: 'Dosen',
            description: 'Kelola informasi dosen dan status keaktifan mengajar.',
            columns: [['employeeId', 'NIDN'], ['name', 'Nama dosen'], ['email', 'Email'], ['specialization', 'Bidang keahlian'], ['status', 'Status']],
            rows: [
                { employeeId: '0412087901', name: 'Dr. Rina Amelia, M.Kom', email: 'rina.amelia@kampus.ac.id', specialization: 'Sistem Informasi', status: 'Aktif' },
                { employeeId: '0415068502', name: 'Budi Santoso, M.Kom', email: 'budi.santoso@kampus.ac.id', specialization: 'Basis Data', status: 'Aktif' },
                { employeeId: '0409118203', name: 'Dr. Dimas Pratama', email: 'dimas.pratama@kampus.ac.id', specialization: 'Statistika', status: 'Aktif' },
                { employeeId: '0411018004', name: 'Siti Nurhaliza, M.T', email: 'siti.nur@kampus.ac.id', specialization: 'Jaringan Komputer', status: 'Nonaktif' },
            ],
        },
        programs: {
            title: 'Program studi',
            description: 'Atur program studi, fakultas, dan informasi akademik terkait.',
            columns: [['code', 'Kode'], ['name', 'Nama program studi'], ['faculty', 'Fakultas'], ['head', 'Ketua program'], ['students', 'Mahasiswa'], ['status', 'Status']],
            rows: [
                { code: 'SI', name: 'Sistem Informasi', faculty: 'Fakultas Teknologi', head: 'Dr. Rina Amelia', students: '624', status: 'Aktif' },
                { code: 'IF', name: 'Informatika', faculty: 'Fakultas Teknologi', head: 'Budi Santoso, M.Kom', students: '812', status: 'Aktif' },
                { code: 'MN', name: 'Manajemen', faculty: 'Fakultas Ekonomi', head: 'Dr. Maya Putri', students: '705', status: 'Aktif' },
                { code: 'AK', name: 'Akuntansi', faculty: 'Fakultas Ekonomi', head: 'Dewi Anggraini, M.Ak', students: '345', status: 'Aktif' },
            ],
        },
        courses: {
            title: 'Mata kuliah',
            description: 'Kelola katalog mata kuliah dan beban kredit perkuliahan.',
            columns: [['code', 'Kode MK'], ['name', 'Nama mata kuliah'], ['credits', 'SKS'], ['program', 'Program studi'], ['lecturer', 'Dosen pengampu'], ['status', 'Status']],
            rows: [
                { code: 'IF101', name: 'Pengantar Sistem Informasi', credits: '3', program: 'Sistem Informasi', lecturer: 'Dr. Rina Amelia', status: 'Aktif' },
                { code: 'IF203', name: 'Basis Data', credits: '3', program: 'Informatika', lecturer: 'Budi Santoso', status: 'Aktif' },
                { code: 'SI205', name: 'Statistika Terapan', credits: '2', program: 'Sistem Informasi', lecturer: 'Dr. Dimas Pratama', status: 'Aktif' },
                { code: 'MN110', name: 'Pengantar Manajemen', credits: '3', program: 'Manajemen', lecturer: 'Dr. Maya Putri', status: 'Aktif' },
            ],
        },
        'study-plans': {
            title: 'Kartu rencana studi',
            description: 'Pantau pengajuan KRS, jumlah SKS, dan persetujuan semester.',
            columns: [['studentId', 'NIM'], ['student', 'Mahasiswa'], ['semester', 'Semester'], ['courses', 'Mata kuliah'], ['credits', 'Total SKS'], ['status', 'Status']],
            rows: [
                { studentId: '2025101001', student: 'Nadia Aulia', semester: 'Ganjil 2026/2027', courses: '7 mata kuliah', credits: '21', status: 'Disetujui' },
                { studentId: '2024102008', student: 'Fajar Pratama', semester: 'Ganjil 2026/2027', courses: '6 mata kuliah', credits: '18', status: 'Disetujui' },
                { studentId: '2023103012', student: 'Salsabila Putri', semester: 'Ganjil 2026/2027', courses: '5 mata kuliah', credits: '15', status: 'Menunggu' },
                { studentId: '2022101015', student: 'Rizky Maulana', semester: 'Ganjil 2026/2027', courses: '6 mata kuliah', credits: '18', status: 'Menunggu' },
            ],
        },
        attendance: {
            title: 'Presensi',
            description: 'Lihat rekam kehadiran mahasiswa pada setiap perkuliahan.',
            columns: [['date', 'Tanggal'], ['student', 'Mahasiswa'], ['course', 'Mata kuliah'], ['time', 'Waktu'], ['room', 'Ruang'], ['status', 'Status']],
            rows: [
                { date: '03 Des 2026', student: 'Nadia Aulia', course: 'Pengantar Sistem Informasi', time: '08:04', room: 'A-204', status: 'Hadir' },
                { date: '03 Des 2026', student: 'Fajar Pratama', course: 'Basis Data', time: '10:02', room: 'Lab Komputer 2', status: 'Hadir' },
                { date: '03 Des 2026', student: 'Salsabila Putri', course: 'Statistika Terapan', time: '13:10', room: 'B-105', status: 'Izin' },
                { date: '02 Des 2026', student: 'Rizky Maulana', course: 'Pemrograman Web', time: '—', room: 'A-201', status: 'Alpa' },
            ],
        },
        grades: {
            title: 'Nilai',
            description: 'Kelola nilai, indeks prestasi, dan hasil studi mahasiswa.',
            columns: [['studentId', 'NIM'], ['student', 'Mahasiswa'], ['course', 'Mata kuliah'], ['score', 'Nilai'], ['gradePoint', 'Bobot'], ['status', 'Status']],
            rows: [
                { studentId: '2024102008', student: 'Fajar Pratama', course: 'Basis Data', score: '88', gradePoint: 'A', status: 'Lulus' },
                { studentId: '2025101001', student: 'Nadia Aulia', course: 'Pengantar Sistem Informasi', score: '82', gradePoint: 'A-', status: 'Lulus' },
                { studentId: '2023103012', student: 'Salsabila Putri', course: 'Statistika Terapan', score: '76', gradePoint: 'B+', status: 'Lulus' },
                { studentId: '2022101015', student: 'Rizky Maulana', course: 'Pemrograman Web', score: '—', gradePoint: '—', status: 'Belum dinilai' },
            ],
        },
        users: {
            title: 'Pengguna & akses',
            description: 'Kelola akun pengguna dan peran akses pada sistem.',
            columns: [['name', 'Nama pengguna'], ['email', 'Email'], ['role', 'Peran'], ['lastActive', 'Aktivitas terakhir'], ['status', 'Status']],
            rows: [
                { name: 'Administrator', email: 'admin@siasat.ac.id', role: 'Administrator', lastActive: 'Hari ini, 08:32', status: 'Aktif' },
                { name: 'Dr. Rina Amelia', email: 'rina.amelia@kampus.ac.id', role: 'Dosen', lastActive: 'Hari ini, 07:54', status: 'Aktif' },
                { name: 'Budi Santoso', email: 'budi.santoso@kampus.ac.id', role: 'Dosen', lastActive: 'Kemarin, 16:20', status: 'Aktif' },
                { name: 'Operator Akademik', email: 'operator@kampus.ac.id', role: 'Staf akademik', lastActive: '3 hari lalu', status: 'Nonaktif' },
            ],
        },
    };

    const dashboardView = document.querySelector('#dashboard-view');
    const dataView = document.querySelector('#data-view');
    const tableHead = document.querySelector('#table-head');
    const tableBody = document.querySelector('#table-body');
    const searchInput = document.querySelector('#table-search');
    const emptyState = document.querySelector('#table-empty');
    const modal = document.querySelector('#record-modal');
    const modalFields = document.querySelector('#modal-fields');
    const toast = document.querySelector('#toast');
    let activeKey = '';
    let statusFilter = 'all';
    let statusOptions = [];
    let toastTimer;

    const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);

    const statusClass = (status) => {
        const normalized = String(status).toLocaleLowerCase('id');
        if (['aktif', 'hadir', 'disetujui', 'lulus'].includes(normalized)) return 'status-active';
        if (['menunggu', 'izin', 'belum dinilai'].includes(normalized)) return 'status-pending';
        return 'status-inactive';
    };

    const showToast = (text) => {
        toast.textContent = text;
        toast.classList.remove('hidden');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.add('hidden'), 2800);
    };

    const renderRows = () => {
        const config = pageData[activeKey];
        const query = searchInput.value.trim().toLocaleLowerCase('id');
        const rows = config.rows.filter((row) => {
            const matchesQuery = Object.values(row).some((value) => String(value).toLocaleLowerCase('id').includes(query));
            const matchesStatus = statusFilter === 'all' || String(row.status).toLocaleLowerCase('id') === statusFilter;
            return matchesQuery && matchesStatus;
        });

        tableBody.innerHTML = rows.map((row) => `<tr>${config.columns.map(([key]) => {
            const value = row[key] ?? '—';
            const cell = key === 'status'
                ? `<span class="status-pill ${statusClass(value)}">${escapeHTML(value)}</span>`
                : escapeHTML(value);
            return `<td>${cell}</td>`;
        }).join('')}</tr>`).join('');
        document.querySelector('#record-count').textContent = `${config.rows.length} data`;
        document.querySelector('#pagination-label').textContent = `Menampilkan ${rows.length} dari ${config.rows.length} data`;
        emptyState.classList.toggle('hidden', rows.length > 0);
        tableBody.closest('.table-wrap').classList.toggle('hidden', rows.length === 0);
    };

    const openView = (key) => {
        if (key === 'dashboard') {
            dashboardView.classList.remove('hidden');
            dataView.classList.add('hidden');
            document.querySelector('#breadcrumb-current').textContent = 'Dashboard';
        } else {
            const config = pageData[key];
            if (!config) return;
            activeKey = key;
            statusFilter = 'all';
            statusOptions = [...new Set(config.rows.map((row) => row.status).filter(Boolean))];
            searchInput.value = '';
            dashboardView.classList.add('hidden');
            dataView.classList.remove('hidden');
            document.querySelector('#data-title').textContent = config.title;
            document.querySelector('#data-description').textContent = config.description;
            document.querySelector('#breadcrumb-current').textContent = config.title;
            document.querySelector('#status-filter').innerHTML = 'Semua status <span>⌄</span>';
            tableHead.innerHTML = config.columns.map(([, label]) => `<th>${escapeHTML(label.toLocaleUpperCase('id'))}</th>`).join('');
            renderRows();
        }

        document.querySelectorAll('.nav-item').forEach((item) => {
            item.classList.toggle('active', item.dataset.view === key);
        });
        document.querySelector('#sidebar').classList.remove('sidebar-open');
    };

    document.querySelectorAll('.nav-item').forEach((item) => {
        item.addEventListener('click', () => openView(item.dataset.view));
    });
    document.querySelectorAll('[data-open-view]').forEach((item) => {
        item.addEventListener('click', () => openView(item.dataset.openView));
    });
    searchInput.addEventListener('input', renderRows);

    document.querySelector('#status-filter').addEventListener('click', (event) => {
        const button = event.currentTarget;
        const currentIndex = statusOptions.findIndex((status) => status.toLocaleLowerCase('id') === statusFilter);
        const nextStatus = statusOptions[currentIndex + 1];
        statusFilter = nextStatus ? nextStatus.toLocaleLowerCase('id') : 'all';
        button.innerHTML = `${nextStatus ? `Status: ${escapeHTML(nextStatus)}` : 'Semua status'} <span>⌄</span>`;
        renderRows();
    });

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('modal-open');
    };

    document.querySelector('#add-record').addEventListener('click', () => {
        const config = pageData[activeKey];
        document.querySelector('#modal-title').textContent = `Tambah ${config.title.toLocaleLowerCase('id')}`;
        modalFields.innerHTML = config.columns.map(([key, label]) => {
            const fieldId = `field-${escapeHTML(key)}`;
            const input = key === 'status'
                ? `<select id="${fieldId}" name="${escapeHTML(key)}">${[...new Set(config.rows.map((row) => row.status).filter(Boolean))]
                    .map((status) => `<option value="${escapeHTML(status)}">${escapeHTML(status)}</option>`).join('')}</select>`
                : `<input id="${fieldId}" name="${escapeHTML(key)}" type="text" placeholder="Masukkan ${escapeHTML(label.toLocaleLowerCase('id'))}" required>`;
            return `<div class="modal-field"><label for="${fieldId}">${escapeHTML(label)}</label>${input}</div>`;
        }).join('');
        modal.classList.remove('hidden');
        document.body.classList.add('modal-open');
        modalFields.querySelector('input, select')?.focus();
    });

    document.querySelector('#close-modal').addEventListener('click', closeModal);
    document.querySelector('#cancel-modal').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
    document.querySelector('#record-form').addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(event.currentTarget);
        const record = Object.fromEntries(formData.entries());
        pageData[activeKey].rows.unshift(record);
        closeModal();
        renderRows();
        event.currentTarget.reset();
        showToast('Data berhasil ditambahkan ke pratinjau.');
    });

    document.querySelector('#mobile-menu').addEventListener('click', () => {
        document.querySelector('#sidebar').classList.toggle('sidebar-open');
    });
    document.querySelector('#profile-button').addEventListener('click', () => {
        sessionStorage.removeItem('siasat-preview-user');
        window.location.assign('/');
    });

    document.querySelector('#export-summary').addEventListener('click', () => {
        const csv = [
            ['Ringkasan SIASAT', 'Jumlah'],
            ['Total mahasiswa', '2486'],
            ['Dosen aktif', '148'],
            ['Mata kuliah', '86'],
            ['KRS disetujui', '1924'],
        ].map((row) => row.join(',')).join('\r\n');
        const url = URL.createObjectURL(new Blob([`\uFEFF${csv}`], { type: 'text/csv;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'ringkasan-akademik-siasat.csv';
        link.click();
        URL.revokeObjectURL(url);
    });

    document.querySelector('#today-date').textContent = new Intl.DateTimeFormat('id-ID', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date());
    document.querySelector('#schedule-date').textContent = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date());
}
