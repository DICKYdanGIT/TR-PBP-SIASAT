const TOKEN_KEY = 'siasat.apiToken';
const appShell = document.querySelector('#app-shell');
const sidebar = document.querySelector('#sidebar');
const sideNav = document.querySelector('#side-nav');
const topbar = document.querySelector('#topbar');
const pageName = document.querySelector('#page-name');
const loginView = document.querySelector('#login-view');
const dashboardView = document.querySelector('#dashboard-view');
const adminView = document.querySelector('#admin-view');
const loginForm = document.querySelector('#login-form');
const loginButton = document.querySelector('#login-button');
const loginMessage = document.querySelector('#login-message');
const logoutButton = document.querySelector('#logout-button');
const recordDialog = document.querySelector('#record-dialog');
const recordForm = document.querySelector('#record-form');
const recordFields = document.querySelector('#record-fields');
const recordMessage = document.querySelector('#record-message');

class ApiError extends Error {
    constructor(message, status) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
    }
}

const adminModules = {
    students: {
        title: 'Mahasiswa',
        endpoint: 'students',
        createEndpoint: 'auth/register-student',
        columns: [
            { label: 'NIM', value: (row) => row.student_number },
            { label: 'Nama', value: (row) => row.name || 'Belum diisi' },
            { label: 'Program studi', value: (row) => row.study_program?.program_name || '-' },
            { label: 'Tahun angkatan', value: (row) => row.batch_of || '-' },
            { label: 'Status', value: (row) => isEnabled(row.is_active) ? 'Aktif' : 'Tidak aktif' },
        ],
        fields: {
            create: [
                { name: 'user_number', label: 'NIM / nomor pengguna', required: true },
                { name: 'password', label: 'Password awal', type: 'password', required: true },
                { name: 'batch_of', label: 'Tahun angkatan', type: 'number', min: 1900, max: new Date().getFullYear() + 1, required: true },
                { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, options: () => adminLookups.programs.map((program) => ({ value: program.id, label: program.program_name })) },
            ],
            edit: [
                { name: 'name', label: 'Nama lengkap', required: true },
                { name: 'batch_of', label: 'Tahun angkatan', type: 'number', min: 1900, max: new Date().getFullYear() + 1 },
                { name: 'current_semester', label: 'Semester berjalan', type: 'number', min: 1, max: 14 },
                { name: 'total_credits', label: 'Total SKS', type: 'number', min: 0, max: 200 },
                { name: 'email', label: 'Email', type: 'email' },
                { name: 'is_active', label: 'Status mahasiswa', type: 'select', boolean: true, options: statusOptions },
                { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, options: () => adminLookups.programs.map((program) => ({ value: program.id, label: program.program_name })) },
            ],
        },
    },
    lecturers: {
        title: 'Dosen',
        endpoint: 'lecturers',
        createEndpoint: 'auth/register-lecturer',
        columns: [
            { label: 'Nomor dosen', value: (row) => row.lecturer_number },
            { label: 'Nama', value: (row) => row.name || 'Belum diisi' },
            { label: 'Email', value: (row) => row.email || '-' },
            { label: 'Status', value: (row) => isEnabled(row.is_active) ? 'Aktif' : 'Tidak aktif' },
        ],
        fields: {
            create: [
                { name: 'user_number', label: 'Nomor dosen / pengguna', required: true },
                { name: 'password', label: 'Password awal', type: 'password', required: true },
                { name: 'name', label: 'Nama lengkap' },
                { name: 'email', label: 'Email', type: 'email' },
            ],
            edit: [
                { name: 'name', label: 'Nama lengkap', required: true },
                { name: 'email', label: 'Email', type: 'email' },
                { name: 'is_active', label: 'Status dosen', type: 'select', boolean: true, options: statusOptions },
            ],
        },
    },
    courses: {
        title: 'Mata kuliah',
        endpoint: 'courses',
        columns: [
            { label: 'Kode', value: (row) => row.course_code },
            { label: 'Nama mata kuliah', value: (row) => row.course_name },
            { label: 'SKS', value: (row) => row.credit_units },
            { label: 'Program studi', value: (row) => row.study_program?.program_name || '-' },
            { label: 'Status', value: (row) => isEnabled(row.status) ? 'Aktif' : 'Tidak aktif' },
        ],
        fields: {
            create: courseFields,
            edit: courseFields,
        },
    },
    semesters: {
        title: 'Semester',
        endpoint: 'semesters',
        columns: [
            { label: 'Semester', value: (row) => row.semester_name },
            { label: 'Tahun akademik', value: (row) => row.academic_year },
            { label: 'Status', value: (row) => isEnabled(row.is_active) ? 'Aktif' : 'Tidak aktif' },
        ],
        fields: {
            create: semesterFields,
            edit: semesterFields,
        },
    },
    studyPlans: {
        title: 'Kartu studi (KST)',
        endpoint: 'study-plans',
        columns: [
            { label: 'Mahasiswa', value: (row) => row.student?.name || row.student?.student_number || '-' },
            { label: 'Semester', value: (row) => `${row.semester?.semester_name || '-'} ${row.semester?.academic_year || ''}` },
            { label: 'Mata kuliah', value: (row) => row.study_plan_detail?.length ?? 0 },
            { label: 'Status', value: (row) => isEnabled(row.status) ? 'Aktif' : 'Tidak aktif' },
        ],
        fields: {
            create: studyPlanFields,
            edit: studyPlanFields,
        },
    },
    faculties: {
        title: 'Fakultas',
        endpoint: 'faculties',
        columns: [
            { label: 'Nama fakultas', value: (row) => row.faculty_name },
        ],
        fields: {
            create: facultyFields,
            edit: facultyFields,
        },
    },
    studyPrograms: {
        title: 'Program studi',
        endpoint: 'study-programs',
        columns: [
            { label: 'Kode', value: (row) => row.program_code },
            { label: 'Nama program studi', value: (row) => row.program_name },
            { label: 'Fakultas', value: (row) => row.faculty?.faculty_name || '-' },
        ],
        fields: {
            create: studyProgramFields,
            edit: studyProgramFields,
        },
    },
    lecturerCourses: {
        title: 'Jadwal dosen',
        endpoint: 'lecturer-courses',
        columns: [
            { label: 'Mata kuliah', value: (row) => row.course?.course_name || '-' },
            { label: 'Dosen', value: (row) => row.lecturer?.name || '-' },
            { label: 'Hari', value: (row) => dayName(row.day) },
            { label: 'Waktu', value: (row) => `${formatTime(row.time_start)}–${formatTime(row.time_end)}` },
            { label: 'Ruang', value: (row) => row.room },
            { label: 'Semester', value: (row) => `${row.semester?.semester_name || '-'} ${row.semester?.academic_year || ''}` },
        ],
        fields: {
            create: lecturerCourseFields,
            edit: lecturerCourseFields,
        },
    },
    studyPlanDetails: {
        title: 'Detail KST',
        endpoint: 'study-plan-details',
        columns: [
            { label: 'KST mahasiswa', value: (row) => studyPlanLabel(row.study_plan) },
            { label: 'Mata kuliah', value: (row) => row.lecturer_course?.course?.course_name || '-' },
            { label: 'Dosen', value: (row) => row.lecturer_course?.lecturer?.name || '-' },
            { label: 'SKS', value: (row) => row.lecturer_course?.course?.credit_units ?? '-' },
            { label: 'Total nilai', value: (row) => row.total_score ?? 'Belum dinilai' },
            { label: 'Grade', value: (row) => row.grade_letter || 'Belum dinilai' },
        ],
        fields: {
            create: studyPlanDetailFields,
            edit: studyPlanDetailFields,
        },
    },
    attendances: {
        title: 'Presensi & tugas',
        endpoint: 'attendances',
        columns: [
            { label: 'Mahasiswa · mata kuliah', value: (row) => attendanceDetailLabel(row.study_plan_detail) },
            { label: 'Pertemuan', value: (row) => row.meeting_number },
            { label: 'Status', value: (row) => row.attendance_status?.name || '-' },
            { label: 'Tanggal', value: (row) => row.attendance_date || '-' },
            { label: 'Tugas', value: (row) => row.task_title || '-' },
            { label: 'Nilai tugas', value: (row) => row.task_score ?? '-' },
        ],
        fields: {
            create: attendanceFields,
            edit: attendanceFields,
        },
    },
};

function statusOptions() {
    return [
        { value: 'true', label: 'Aktif' },
        { value: 'false', label: 'Tidak aktif' },
    ];
}

function isEnabled(value) {
    return value === true || value === 1 || value === '1' || value === 'true';
}

function courseFields() {
    return [
        { name: 'course_code', label: 'Kode mata kuliah', required: true },
        { name: 'course_name', label: 'Nama mata kuliah', required: true },
        { name: 'credit_units', label: 'Jumlah SKS', type: 'number', min: 1, max: 20, required: true },
        { name: 'status', label: 'Status', type: 'select', boolean: true, options: statusOptions, required: true },
        { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, options: () => adminLookups.programs.map((program) => ({ value: program.id, label: program.program_name })), required: true },
    ];
}

function semesterFields() {
    return [
        { name: 'semester_name', label: 'Nama semester', type: 'select', options: () => ['Ganjil', 'Genap'].map((value) => ({ value, label: value })), required: true },
        { name: 'academic_year', label: 'Tahun akademik', type: 'number', required: true },
        { name: 'is_active', label: 'Status', type: 'select', boolean: true, options: statusOptions },
    ];
}

function studyPlanFields() {
    return [
        { name: 'student_id', label: 'Mahasiswa', type: 'select', numeric: true, options: () => adminLookups.students.map((student) => ({ value: student.id, label: `${student.student_number} · ${student.name || 'Mahasiswa'}` })), required: true },
        { name: 'semester_id', label: 'Semester', type: 'select', numeric: true, options: () => adminLookups.semesters.map((semester) => ({ value: semester.id, label: `${semester.semester_name} ${semester.academic_year}` })), required: true },
        { name: 'status', label: 'Status KST', type: 'select', boolean: true, options: statusOptions },
    ];
}

function facultyFields() {
    return [
        { name: 'faculty_name', label: 'Nama fakultas', required: true },
    ];
}

function studyProgramFields() {
    return [
        { name: 'program_code', label: 'Kode program studi', required: true },
        { name: 'program_name', label: 'Nama program studi', required: true },
        { name: 'faculty_id', label: 'Fakultas', type: 'select', numeric: true, options: () => adminLookups.faculties.map((faculty) => ({ value: faculty.id, label: faculty.faculty_name })), required: true },
    ];
}

function lecturerCourseFields() {
    return [
        { name: 'lecturer_id', label: 'Dosen', type: 'select', numeric: true, options: () => adminLookups.lecturers.map((lecturer) => ({ value: lecturer.id, label: lecturer.name || lecturer.lecturer_number })), required: true },
        { name: 'course_id', label: 'Mata kuliah', type: 'select', numeric: true, options: () => adminLookups.courses.map((course) => ({ value: course.id, label: `${course.course_code} · ${course.course_name} (${course.credit_units} SKS)` })), required: true },
        { name: 'semester_id', label: 'Semester', type: 'select', numeric: true, options: () => adminLookups.semesters.map((semester) => ({ value: semester.id, label: `${semester.semester_name} ${semester.academic_year}` })), required: true },
        { name: 'day', label: 'Hari', type: 'select', numeric: true, options: () => dayOptions(), required: true },
        { name: 'time_start', label: 'Jam mulai', type: 'time', required: true },
        { name: 'time_end', label: 'Jam selesai', type: 'time', required: true },
        { name: 'room', label: 'Ruang', required: true },
        { name: 'status', label: 'Status jadwal', type: 'select', boolean: true, options: statusOptions, required: true },
    ];
}

function studyPlanDetailFields() {
    return [
        { name: 'study_plan_id', label: 'KST', type: 'select', numeric: true, options: () => adminLookups.studyPlans.map((plan) => ({ value: plan.id, label: studyPlanLabel(plan) })), required: true },
        { name: 'lecturer_course_id', label: 'Jadwal mata kuliah', type: 'select', numeric: true, options: () => adminLookups.lecturerCourses.map((slot) => ({ value: slot.id, label: `${slot.course?.course_code || ''} · ${slot.course?.course_name || 'Mata kuliah'} — ${slot.lecturer?.name || 'Dosen'}` })), required: true },
    ];
}

function attendanceFields() {
    return [
        { name: 'study_plan_detail_id', label: 'Mahasiswa · mata kuliah', type: 'select', numeric: true, options: () => adminLookups.studyPlanDetails.map((detail) => ({ value: detail.id, label: attendanceDetailLabel(detail) })), required: true },
        { name: 'meeting_number', label: 'Pertemuan ke-', type: 'number', min: 1, required: true },
        { name: 'attendance_status_id', label: 'Status kehadiran', type: 'select', numeric: true, options: () => adminLookups.attendanceStatuses.map((status) => ({ value: status.id, label: status.name })), required: true },
        { name: 'attendance_date', label: 'Tanggal pertemuan', type: 'date', required: true },
        { name: 'attendance_time', label: 'Waktu pertemuan', type: 'datetime-local', required: true },
        { name: 'lesson_material', label: 'Materi pertemuan', type: 'textarea' },
        { name: 'task_title', label: 'Judul tugas' },
        { name: 'task_description', label: 'Deskripsi tugas', type: 'textarea' },
        { name: 'task_score', label: 'Nilai tugas', type: 'number', min: 0, max: 100 },
    ];
}

function dayOptions() {
    return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']
        .map((label, index) => ({ value: index + 1, label }));
}

function dayName(day) {
    return dayOptions().find((option) => Number(option.value) === Number(day))?.label || '-';
}

function formatTime(value) {
    return value ? String(value).slice(0, 5) : '-';
}

function studyPlanLabel(plan) {
    if (!plan) {
        return '-';
    }

    const student = plan.student?.name || plan.student?.student_number || 'Mahasiswa';
    const semester = `${plan.semester?.semester_name || 'Semester'} ${plan.semester?.academic_year || ''}`.trim();
    return `${student} · ${semester}`;
}

function attendanceDetailLabel(detail) {
    if (!detail) {
        return '-';
    }

    const student = detail.study_plan?.student?.name || detail.study_plan?.student?.student_number || 'Mahasiswa';
    const course = detail.lecturer_course?.course?.course_name || 'Mata kuliah';
    return `${student} · ${course}`;
}

let adminData = {};
let adminLookups = {
    faculties: [],
    programs: [],
    students: [],
    lecturers: [],
    courses: [],
    semesters: [],
    studyPlans: [],
    lecturerCourses: [],
    studyPlanDetails: [],
    attendanceStatuses: [],
};
let activeAdminModule = 'overview';
let editingRecord = null;

async function request(path, { token, ...options } = {}) {
    const headers = new Headers(options.headers);
    headers.set('Accept', 'application/json');

    if (options.body) {
        headers.set('Content-Type', 'application/json');
    }

    if (token) {
        headers.set('Authorization', `Bearer ${token}`);
    }

    const response = await fetch(`/api/${path}`, { ...options, headers });
    const payload = await response.json();

    if (!response.ok) {
        const validationMessage = Object.values(payload.errors ?? {}).flat()[0];
        throw new ApiError(validationMessage ?? payload.message ?? 'Permintaan gagal.', response.status);
    }

    return payload;
}

function showLogin(message = '') {
    appShell.classList.remove('is-authenticated');
    sidebar.hidden = true;
    topbar.hidden = true;
    loginView.hidden = false;
    dashboardView.hidden = true;
    adminView.hidden = true;
    loginMessage.textContent = message;
}

function showDashboard() {
    appShell.classList.add('is-authenticated');
    sidebar.hidden = false;
    topbar.hidden = false;
    loginView.hidden = true;
    dashboardView.hidden = false;
    adminView.hidden = true;
    pageName.textContent = 'Dashboard mahasiswa';
    sideNav.classList.remove('admin-nav');
    sideNav.innerHTML = `
        <a class="nav-link active" href="#dashboard-home"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="#study-plans-section"><span class="nav-icon">▤</span>Kartu Studi</a>
        <a class="nav-link" href="#student-profile"><span class="nav-icon">◉</span>Profil akademik</a>`;
}

function showAdmin(user) {
    appShell.classList.add('is-authenticated');
    sidebar.hidden = false;
    topbar.hidden = false;
    loginView.hidden = true;
    dashboardView.hidden = true;
    adminView.hidden = false;
    pageName.textContent = 'Dashboard admin';
    sideNav.classList.add('admin-nav');
    document.querySelector('#admin-name').textContent = user.name || user.user_number;
    document.querySelector('#avatar-initials').textContent = (user.name || user.user_number || 'A').trim().charAt(0).toUpperCase();
    sideNav.innerHTML = `
        <a class="nav-link active" href="#admin-home" data-admin-module="overview"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="students"><span class="nav-icon">◉</span>Mahasiswa</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="lecturers"><span class="nav-icon">♙</span>Dosen</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="courses"><span class="nav-icon">▤</span>Mata kuliah</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="semesters"><span class="nav-icon">▦</span>Semester</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="faculties"><span class="nav-icon">⌂</span>Fakultas</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="studyPrograms"><span class="nav-icon">◈</span>Program studi</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="lecturerCourses"><span class="nav-icon">◷</span>Jadwal dosen</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="studyPlans"><span class="nav-icon">▧</span>KST</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="studyPlanDetails"><span class="nav-icon">▤</span>Detail KST</a>
        <a class="nav-link" href="#admin-manager" data-admin-module="attendances"><span class="nav-icon">✓</span>Presensi &amp; tugas</a>`;
    setAdminModule('overview');
}

function escapeHtml(value) {
    return String(value ?? '-').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function renderDashboard({ student, study_plans: studyPlans = [] }) {
    document.querySelector('#student-name').textContent = student.name || student.student_number;
    document.querySelector('#avatar-initials').textContent = (student.name || student.student_number).trim().charAt(0).toUpperCase();
    document.querySelector('#student-number').textContent = student.student_number;
    document.querySelector('#study-program').textContent = student.study_program?.program_name || 'Belum diatur';
    document.querySelector('#current-semester').textContent = student.current_semester ?? '-';
    document.querySelector('#total-credits').textContent = student.total_credits ?? '0';
    document.querySelector('#gpa').textContent = student.cummulative_gpa ?? '-';

    const semesterTiles = document.querySelector('#semester-tiles');
    semesterTiles.innerHTML = studyPlans.length
        ? studyPlans.slice(0, 3).map((plan, index) => {
            const semester = plan.semester;
            const courseCount = plan.study_plan_detail?.length ?? 0;
            return `<article class="semester-tile">
                <span class="tile-number">${String(index + 1).padStart(2, '0')}</span>
                <strong class="tile-name">${escapeHtml(semester?.semester_name || 'Semester')}</strong>
                <span class="tile-meta">${escapeHtml(semester?.academic_year)} · ${courseCount} mata kuliah</span>
            </article>`;
        }).join('')
        : `<article class="semester-tile">
            <span class="tile-number">01</span>
            <strong class="tile-name">KST belum tersedia</strong>
            <span class="tile-meta">Rencana studimu akan tampil di sini</span>
        </article>`;

    const plansElement = document.querySelector('#study-plans');
    if (studyPlans.length === 0) {
        plansElement.innerHTML = '<div class="empty-state">Belum ada data KST untuk akun ini.</div>';
        return;
    }

    plansElement.innerHTML = studyPlans.map((plan) => {
        const semester = plan.semester;
        const details = plan.study_plan_detail ?? [];
        const courses = details.length
            ? details.map((detail) => {
                const course = detail.lecturer_course?.course;
                const lecturer = detail.lecturer_course?.lecturer?.name;
                return `<li class="course-item">
                    <span><span class="course-title">${escapeHtml(course?.course_name)}</span>
                    <span class="course-code">${escapeHtml(course?.course_code)}</span></span>
                    <span class="course-lecturer">${escapeHtml(lecturer || 'Dosen belum diatur')}</span>
                </li>`;
            }).join('')
            : '<li class="course-item"><span class="course-lecturer">Belum ada mata kuliah pada KST ini.</span></li>';

        return `<article class="plan-card">
            <div class="plan-header">
                <div>
                    <span class="plan-index">KARTU STUDI</span>
                    <h3>${escapeHtml(semester?.semester_name || 'Semester')}</h3>
                    <span class="plan-year">Tahun akademik ${escapeHtml(semester?.academic_year)}</span>
                </div>
                <span class="badge${isEnabled(plan.status) ? '' : ' inactive'}">${isEnabled(plan.status) ? 'Aktif' : 'Tidak aktif'}</span>
            </div>
            <ul class="course-list">${courses}</ul>
        </article>`;
    }).join('');
}

async function loadAdmin(token, user) {
    const selectedModule = activeAdminModule;
    const [
        faculties,
        programs,
        students,
        lecturers,
        courses,
        semesters,
        lecturerCourses,
        studyPlans,
        studyPlanDetails,
        attendances,
        attendanceStatuses,
    ] = await Promise.all([
        request('faculties', { token }),
        request('study-programs', { token }),
        request('students', { token }),
        request('lecturers', { token }),
        request('courses', { token }),
        request('semesters', { token }),
        request('lecturer-courses', { token }),
        request('study-plans', { token }),
        request('study-plan-details', { token }),
        request('attendances', { token }),
        request('attendance-statuses', { token }),
    ]);

    adminData = {
        faculties: faculties.data,
        studyPrograms: programs.data,
        students: students.data,
        lecturers: lecturers.data,
        courses: courses.data,
        semesters: semesters.data,
        lecturerCourses: lecturerCourses.data,
        studyPlans: studyPlans.data,
        studyPlanDetails: studyPlanDetails.data,
        attendances: attendances.data,
    };
    adminLookups = {
        faculties: faculties.data,
        programs: programs.data,
        students: students.data,
        lecturers: lecturers.data,
        courses: courses.data,
        semesters: semesters.data,
        studyPlans: studyPlans.data,
        lecturerCourses: lecturerCourses.data,
        studyPlanDetails: studyPlanDetails.data,
        attendanceStatuses: attendanceStatuses.data,
    };

    document.querySelector('#admin-student-count').textContent = adminData.students.length;
    document.querySelector('#admin-lecturer-count').textContent = adminData.lecturers.length;
    document.querySelector('#admin-course-count').textContent = adminData.courses.length;
    document.querySelector('#admin-plan-count').textContent = adminData.studyPlans.length;
    document.querySelector('#admin-resource-count').textContent = `${adminData.students.length + adminData.lecturers.length + adminData.courses.length + adminData.semesters.length} DATA AKADEMIK`;
    showAdmin(user);
    if (adminModules[selectedModule]) {
        setAdminModule(selectedModule);
    }
}

async function loadDashboard(token) {
    const { user } = await request('auth/me', { token });
    if (user.role?.name === 'admin') {
        await loadAdmin(token, user);
        return;
    }

    if (user.role?.name !== 'mahasiswa') {
        throw new Error('Halaman ini tersedia untuk akun mahasiswa dan admin.');
    }

    const response = await request('student-dashboard', { token });
    renderDashboard(response.data);
    showDashboard();
}

function setAdminModule(moduleName) {
    activeAdminModule = moduleName;
    const isOverview = moduleName === 'overview';
    document.querySelector('#admin-home').hidden = !isOverview;
    document.querySelector('#admin-stat-grid').hidden = !isOverview;
    document.querySelector('#admin-manager').hidden = isOverview;

    sideNav.querySelectorAll('[data-admin-module]').forEach((link) => {
        link.classList.toggle('active', link.dataset.adminModule === moduleName);
    });

    if (isOverview) {
        pageName.textContent = 'Dashboard admin';
        return;
    }

    const module = adminModules[moduleName];
    pageName.textContent = module.title;
    document.querySelector('#admin-module-title').textContent = module.title;
    document.querySelector('#admin-alert').textContent = '';
    document.querySelector('#create-record-button').hidden = false;
    renderAdminTable();
}

function renderAdminTable() {
    const module = adminModules[activeAdminModule];
    const rows = adminData[activeAdminModule] ?? [];
    document.querySelector('#admin-table-head').innerHTML = `<tr>
        ${module.columns.map((column) => `<th scope="col">${escapeHtml(column.label)}</th>`).join('')}
        <th scope="col"><span class="sr-only">Aksi</span></th>
    </tr>`;
    document.querySelector('#admin-table-body').innerHTML = rows.map((row) => `<tr>
        ${module.columns.map((column) => `<td>${escapeHtml(column.value(row))}</td>`).join('')}
        <td><div class="table-actions">
            <button class="table-action" type="button" data-action="edit" data-id="${row.id}">Ubah</button>
            <button class="table-action danger" type="button" data-action="delete" data-id="${row.id}">Hapus</button>
        </div></td>
    </tr>`).join('');
    document.querySelector('#admin-empty').hidden = rows.length > 0;
}

function getModuleFields(module, mode) {
    const fields = module.fields[mode];
    return typeof fields === 'function' ? fields() : fields;
}

function openRecordDialog(record = null) {
    const module = adminModules[activeAdminModule];
    editingRecord = record;
    const mode = record ? 'edit' : 'create';
    const fields = getModuleFields(module, mode);
    document.querySelector('#record-dialog-title').textContent = `${record ? 'Ubah' : 'Tambah'} ${module.title.toLowerCase()}`;
    document.querySelector('#save-record-button').disabled = false;
    recordMessage.textContent = '';
    recordFields.innerHTML = fields.map((field) => {
        let value = record?.[field.name] ?? '';
        if (record && field.boolean) {
            value = isEnabled(value) ? 'true' : 'false';
        } else if (field.type === 'time' && value) {
            value = String(value).slice(0, 5);
        } else if (field.type === 'datetime-local' && value) {
            value = String(value).replace(' ', 'T').slice(0, 16);
        }
        const required = field.required ? ' required' : '';
        const step = field.step ? ` step="${escapeHtml(field.step)}"` : '';
        const min = field.min !== undefined ? ` min="${escapeHtml(field.min)}"` : '';
        const max = field.max !== undefined ? ` max="${escapeHtml(field.max)}"` : '';
        if (field.type === 'select') {
            const options = field.options().map((option) => `<option value="${escapeHtml(option.value)}"${String(option.value) === String(value) ? ' selected' : ''}>${escapeHtml(option.label)}</option>`).join('');
            return `<label class="field admin-field" for="record-${field.name}">${escapeHtml(field.label)}
                <select id="record-${field.name}" name="${field.name}"${required}>${options}</select>
            </label>`;
        }

        if (field.type === 'textarea') {
            return `<label class="field admin-field" for="record-${field.name}">${escapeHtml(field.label)}
                <textarea id="record-${field.name}" name="${field.name}"${required}>${escapeHtml(value)}</textarea>
            </label>`;
        }

        return `<label class="field admin-field" for="record-${field.name}">${escapeHtml(field.label)}
            <input id="record-${field.name}" name="${field.name}" type="${field.type || 'text'}" value="${escapeHtml(value)}"${min}${max}${step}${required}>
        </label>`;
    }).join('');
    recordDialog.showModal();
}

function serializeRecord(formData, fields) {
    return fields.reduce((record, field) => {
        const value = formData.get(field.name);
        if (field.type === 'password' && !value) {
            return record;
        }
        if (field.boolean) {
            record[field.name] = value === 'true';
        } else if (field.numeric) {
            record[field.name] = value === '' ? null : Number(value);
        } else if (field.type === 'number') {
            record[field.name] = value === '' ? null : Number(value);
        } else {
            record[field.name] = value || null;
        }
        return record;
    }, {});
}

async function saveRecord(event) {
    event.preventDefault();
    const module = adminModules[activeAdminModule];
    const mode = editingRecord ? 'edit' : 'create';
    const fields = getModuleFields(module, mode);
    const record = serializeRecord(new FormData(recordForm), fields);
    const token = sessionStorage.getItem(TOKEN_KEY);
    const saveButton = document.querySelector('#save-record-button');
    saveButton.disabled = true;
    recordMessage.textContent = '';

    try {
        const path = editingRecord
            ? `${module.endpoint}/${editingRecord.id}`
            : module.createEndpoint || module.endpoint;
        await request(path, {
            method: editingRecord ? 'PUT' : 'POST',
            token,
            body: JSON.stringify(record),
        });
        recordDialog.close();
        await loadAdmin(token, { name: document.querySelector('#admin-name').textContent });
        setAdminModule(activeAdminModule);
    } catch (error) {
        recordMessage.textContent = error.message || 'Data gagal disimpan.';
    } finally {
        saveButton.disabled = false;
    }
}

async function deleteRecord(id) {
    const module = adminModules[activeAdminModule];
    if (!window.confirm(`Hapus data ${module.title.toLowerCase()} ini?`)) {
        return;
    }

    const alert = document.querySelector('#admin-alert');
    alert.textContent = '';
    try {
        const token = sessionStorage.getItem(TOKEN_KEY);
        await request(`${module.endpoint}/${id}`, { method: 'DELETE', token });
        await loadAdmin(token, { name: document.querySelector('#admin-name').textContent });
        setAdminModule(activeAdminModule);
    } catch (error) {
        alert.textContent = error.message || 'Data gagal dihapus.';
    }
}

loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    loginButton.disabled = true;
    loginMessage.textContent = '';

    const formData = new FormData(loginForm);
    try {
        const response = await request('auth/login', {
            method: 'POST',
            body: JSON.stringify({
                user_number: formData.get('user_number'),
                password: formData.get('password'),
            }),
        });

        sessionStorage.setItem(TOKEN_KEY, response.token);
        await loadDashboard(response.token);
    } catch (error) {
        sessionStorage.removeItem(TOKEN_KEY);
        showLogin(error.message || 'Tidak dapat terhubung ke server.');
    } finally {
        loginButton.disabled = false;
    }
});

sideNav.addEventListener('click', (event) => {
    const link = event.target.closest('[data-admin-module]');
    if (!link) {
        return;
    }
    event.preventDefault();
    setAdminModule(link.dataset.adminModule);
});

document.querySelector('#admin-home').addEventListener('click', (event) => {
    const link = event.target.closest('[data-admin-module]');
    if (link) {
        event.preventDefault();
        setAdminModule(link.dataset.adminModule);
    }
});

document.querySelector('#create-record-button').addEventListener('click', () => openRecordDialog());
document.querySelector('#admin-table-body').addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');
    if (!button) {
        return;
    }
    const record = (adminData[activeAdminModule] ?? []).find((item) => String(item.id) === button.dataset.id);
    if (button.dataset.action === 'edit' && record) {
        openRecordDialog(record);
    } else if (button.dataset.action === 'delete') {
        deleteRecord(button.dataset.id);
    }
});

recordForm.addEventListener('submit', saveRecord);
document.querySelector('#close-record-dialog').addEventListener('click', () => recordDialog.close());
document.querySelector('#cancel-record-button').addEventListener('click', () => recordDialog.close());

logoutButton.addEventListener('click', async () => {
    const token = sessionStorage.getItem(TOKEN_KEY);
    logoutButton.disabled = true;

    try {
        if (token) {
            await request('auth/logout', { method: 'POST', token });
        }
        sessionStorage.removeItem(TOKEN_KEY);
        showLogin();
    } catch (error) {
        sessionStorage.removeItem(TOKEN_KEY);
        showLogin(`Logout server gagal: ${error.message}. Sesi lokal sudah dihapus.`);
    } finally {
        logoutButton.disabled = false;
    }
});

const savedToken = sessionStorage.getItem(TOKEN_KEY);
if (savedToken) {
    loadDashboard(savedToken).catch((error) => {
        if (error instanceof ApiError && error.status === 401) {
            sessionStorage.removeItem(TOKEN_KEY);
            showLogin('Sesi berakhir. Silakan masuk kembali.');
            return;
        }

        showLogin(error.message || 'Dashboard gagal dimuat.');
    });
}
