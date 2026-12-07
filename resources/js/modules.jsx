import StudyPlanCourses from './components/StudyPlanCourses.jsx';
import { ActiveBadge, courseLabel, DAYS, GradeBadge, hhmm, studentLabel, termLabel } from './format.jsx';

const statusOptions = () => [
    { value: 'true', label: 'Aktif' },
    { value: 'false', label: 'Tidak aktif' },
];

// Endpoint untuk data referensi (dropdown) pada form.
export const LOOKUPS = {
    roles: 'roles',
    faculties: 'faculties',
    programs: 'study-programs',
    students: 'students',
    lecturers: 'lecturers',
    courses: 'courses',
    semesters: 'semesters',
    lecturerCourses: 'lecturer-courses',
    studyPlanDetails: 'study-plan-details',
    attendanceStatuses: 'attendance-statuses',
};

const programOptions = (lk) => lk.programs.map((p) => ({ value: p.id, label: p.program_name }));
const semesterOptions = (lk) => lk.semesters.map((s) => ({ value: s.id, label: termLabel(s) }));

const planCredits = (plan) => (plan.study_plan_detail ?? []).reduce((sum, d) => sum + (d.lecturer_course?.course?.credit_units ?? 0), 0);

export const MODULES = {
    users: {
        title: 'Akun pengguna',
        endpoint: 'users',
        lookups: ['programs'],
        hint: 'Akun mahasiswa dan dosen dibuat lewat form ini. Pada mode ubah, hanya password yang dapat diganti.',
        createEndpoint: (v) => (v.role === 'mahasiswa' ? 'auth/register-student' : 'auth/register-lecturer'),
        transform: (payload) => {
            const { role, ...rest } = payload; // eslint-disable-line no-unused-vars
            return rest;
        },
        columns: [
            { label: 'Nomor pengguna', value: (r) => r.user_number },
            { label: 'Peran', value: (r) => r.role?.name ?? '-' },
            { label: 'Nama', value: (r) => r.student?.name || r.lecturer?.name || '-' },
            { label: 'Program studi', value: (r) => r.student?.study_program?.program_name || '-' },
        ],
        fields: {
            create: [
                { name: 'role', label: 'Jenis akun', type: 'select', required: true, default: 'mahasiswa', options: () => [{ value: 'mahasiswa', label: 'Mahasiswa' }, { value: 'dosen', label: 'Dosen' }] },
                { name: 'user_number', label: 'Nomor pengguna (NIM / nomor dosen)', required: true },
                { name: 'password', label: 'Password awal', type: 'password', required: true },
                { name: 'batch_of', label: 'Angkatan', type: 'number', required: true, showIf: (v) => v.role === 'mahasiswa' },
                { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, required: true, options: programOptions, showIf: (v) => v.role === 'mahasiswa' },
                { name: 'name', label: 'Nama lengkap', showIf: (v) => v.role === 'dosen' },
                { name: 'email', label: 'Email', type: 'email', showIf: (v) => v.role === 'dosen' },
            ],
            edit: [{ name: 'password', label: 'Password baru', type: 'password', required: true, wide: true }],
        },
    },

    faculties: {
        title: 'Fakultas',
        endpoint: 'faculties',
        columns: [
            { label: 'Nama fakultas', value: (r) => r.faculty_name },
            { label: 'Jumlah program studi', value: (r) => r.study_program?.length ?? 0 },
        ],
        fields: [{ name: 'faculty_name', label: 'Nama fakultas', required: true, wide: true }],
    },

    studyPrograms: {
        title: 'Program studi',
        endpoint: 'study-programs',
        lookups: ['faculties'],
        columns: [
            { label: 'Kode', value: (r) => r.program_code },
            { label: 'Program studi', value: (r) => r.program_name },
            { label: 'Fakultas', value: (r) => r.faculty?.faculty_name ?? '-' },
        ],
        fields: [
            { name: 'program_code', label: 'Kode prodi (maks. 2 karakter)', required: true, maxLength: 2 },
            { name: 'program_name', label: 'Nama program studi', required: true },
            { name: 'faculty_id', label: 'Fakultas', type: 'select', numeric: true, required: true, wide: true, options: (lk) => lk.faculties.map((f) => ({ value: f.id, label: f.faculty_name })) },
        ],
    },

    students: {
        title: 'Mahasiswa',
        endpoint: 'students',
        lookups: ['programs'],
        createEndpoint: 'auth/register-student',
        columns: [
            { label: 'NIM', value: (r) => r.student_number },
            { label: 'Nama', value: (r) => r.name || 'Belum diisi' },
            { label: 'Program studi', value: (r) => r.study_program?.program_name || '-' },
            { label: 'Angkatan', value: (r) => r.batch_of || '-' },
            { label: 'IPK', value: (r) => r.cummulative_gpa ?? '-' },
            { label: 'Status', value: (r) => <ActiveBadge value={r.is_active} /> },
        ],
        fields: {
            create: [
                { name: 'user_number', label: 'NIM / nomor pengguna', required: true },
                { name: 'password', label: 'Password awal', type: 'password', required: true },
                { name: 'batch_of', label: 'Angkatan', type: 'number', required: true },
                { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, required: true, options: programOptions },
            ],
            edit: [
                { name: 'name', label: 'Nama lengkap', required: true },
                { name: 'batch_of', label: 'Angkatan', type: 'number' },
                { name: 'current_semester', label: 'Semester berjalan', type: 'number' },
                { name: 'total_credits', label: 'Total SKS', type: 'number' },
                { name: 'email', label: 'Email', type: 'email' },
                { name: 'is_active', label: 'Status mahasiswa', type: 'select', boolean: true, options: statusOptions },
                { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, wide: true, options: programOptions },
            ],
        },
    },

    lecturers: {
        title: 'Dosen',
        endpoint: 'lecturers',
        createEndpoint: 'auth/register-lecturer',
        columns: [
            { label: 'Nomor dosen', value: (r) => r.lecturer_number },
            { label: 'Nama', value: (r) => r.name || 'Belum diisi' },
            { label: 'Email', value: (r) => r.email || '-' },
            { label: 'Status', value: (r) => <ActiveBadge value={r.is_active} /> },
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
        lookups: ['programs'],
        columns: [
            { label: 'Kode', value: (r) => r.course_code },
            { label: 'Nama mata kuliah', value: (r) => r.course_name },
            { label: 'SKS', value: (r) => r.credit_units },
            { label: 'Program studi', value: (r) => r.study_program?.program_name || '-' },
            { label: 'Status', value: (r) => <ActiveBadge value={r.status} /> },
        ],
        fields: [
            { name: 'course_code', label: 'Kode mata kuliah', required: true, maxLength: 10 },
            { name: 'course_name', label: 'Nama mata kuliah', required: true },
            { name: 'credit_units', label: 'Jumlah SKS', type: 'number', required: true },
            { name: 'status', label: 'Status', type: 'select', boolean: true, required: true, options: statusOptions },
            { name: 'study_program_id', label: 'Program studi', type: 'select', numeric: true, required: true, wide: true, options: programOptions },
        ],
    },

    semesters: {
        title: 'Periode kuliah',
        endpoint: 'semesters',
        columns: [
            { label: 'Semester', value: (r) => r.semester_name },
            { label: 'Tahun akademik', value: (r) => r.academic_year },
            { label: 'Status', value: (r) => <ActiveBadge value={r.is_active} /> },
        ],
        fields: [
            { name: 'semester_name', label: 'Nama semester', type: 'select', required: true, options: () => ['Ganjil', 'Genap'].map((v) => ({ value: v, label: v })) },
            { name: 'academic_year', label: 'Tahun akademik', type: 'number', required: true },
            { name: 'is_active', label: 'Status', type: 'select', boolean: true, wide: true, options: statusOptions },
        ],
    },

    lecturerCourses: {
        title: 'Jadwal kuliah',
        endpoint: 'lecturer-courses',
        lookups: ['courses', 'lecturers', 'semesters'],
        columns: [
            { label: 'Mata kuliah', value: (r) => courseLabel(r.course) },
            { label: 'Dosen pengampu', value: (r) => r.lecturer?.name || r.lecturer?.lecturer_number || '-' },
            { label: 'Periode', value: (r) => termLabel(r.semester) },
            { label: 'Hari & waktu', value: (r) => `${DAYS[(r.day ?? 1) - 1] ?? '-'}, ${hhmm(r.time_start)}–${hhmm(r.time_end)}` },
            { label: 'Ruang', value: (r) => r.room },
            { label: 'Status', value: (r) => <ActiveBadge value={r.status} /> },
        ],
        fields: [
            { name: 'course_id', label: 'Mata kuliah', type: 'select', numeric: true, required: true, wide: true, options: (lk) => lk.courses.map((c) => ({ value: c.id, label: courseLabel(c) })) },
            { name: 'lecturer_id', label: 'Dosen pengampu', type: 'select', numeric: true, required: true, options: (lk) => lk.lecturers.map((l) => ({ value: l.id, label: l.name || l.lecturer_number })) },
            { name: 'semester_id', label: 'Periode kuliah', type: 'select', numeric: true, required: true, options: semesterOptions },
            { name: 'day', label: 'Hari', type: 'select', numeric: true, required: true, options: () => DAYS.map((d, i) => ({ value: i + 1, label: d })) },
            { name: 'room', label: 'Ruang / kelas', required: true },
            { name: 'time_start', label: 'Jam mulai', type: 'time', required: true },
            { name: 'time_end', label: 'Jam selesai', type: 'time', required: true },
            { name: 'status', label: 'Status', type: 'select', boolean: true, required: true, wide: true, options: statusOptions },
        ],
    },

    studyPlans: {
        title: 'Kartu studi (KST)',
        endpoint: 'study-plans',
        lookups: ['students', 'semesters', 'lecturerCourses'],
        hint: 'Gunakan tombol “Mata kuliah” untuk mengisi mata kuliah yang diambil pada KST. Batas SKS dihitung otomatis oleh server.',
        detail: StudyPlanCourses,
        detailLabel: 'Mata kuliah',
        columns: [
            { label: 'Mahasiswa', value: (r) => studentLabel(r.student) },
            { label: 'Periode', value: (r) => termLabel(r.semester) },
            { label: 'Mata kuliah', value: (r) => r.study_plan_detail?.length ?? 0 },
            { label: 'Total SKS', value: (r) => planCredits(r) },
            { label: 'Status', value: (r) => <ActiveBadge value={r.status} /> },
        ],
        fields: [
            { name: 'student_id', label: 'Mahasiswa', type: 'select', numeric: true, required: true, wide: true, options: (lk) => lk.students.map((s) => ({ value: s.id, label: studentLabel(s) })) },
            { name: 'semester_id', label: 'Periode kuliah', type: 'select', numeric: true, required: true, options: semesterOptions },
            { name: 'status', label: 'Status KST', type: 'select', boolean: true, options: statusOptions },
        ],
    },

    attendances: {
        title: 'Kehadiran & tugas',
        endpoint: 'attendances',
        lookups: ['studyPlanDetails', 'attendanceStatuses'],
        wide: true,
        hint: 'Setiap pertemuan mencatat kehadiran, materi, dan tugas. Nilai tugas (0–100) otomatis dirata-rata menjadi nilai akhir mata kuliah.',
        columns: [
            { label: 'Mahasiswa', value: (r) => studentLabel(r.study_plan_detail?.study_plan?.student) },
            { label: 'Mata kuliah', value: (r) => courseLabel(r.study_plan_detail?.lecturer_course?.course) },
            { label: 'Pertemuan', value: (r) => `Ke-${r.meeting_number}` },
            { label: 'Kehadiran', value: (r) => r.attendance_status?.name ?? '-' },
            { label: 'Tugas', value: (r) => r.task_title || '-' },
            { label: 'Nilai tugas', value: (r) => r.task_score ?? '-' },
        ],
        fields: [
            {
                name: 'study_plan_detail_id', label: 'Peserta KST (mahasiswa · mata kuliah)', type: 'select', numeric: true, required: true, wide: true,
                options: (lk) => lk.studyPlanDetails.map((d) => ({
                    value: d.id,
                    label: `${studentLabel(d.study_plan?.student)} — ${courseLabel(d.lecturer_course?.course)} (${termLabel(d.study_plan?.semester)})`,
                })),
            },
            { name: 'meeting_number', label: 'Pertemuan ke-', type: 'number', required: true },
            { name: 'attendance_status_id', label: 'Status kehadiran', type: 'select', numeric: true, required: true, options: (lk) => lk.attendanceStatuses.map((s) => ({ value: s.id, label: s.name })) },
            { name: 'attendance_date', label: 'Tanggal', type: 'date', required: true },
            { name: 'attendance_time', label: 'Waktu presensi', type: 'datetime-local', required: true },
            { name: 'lesson_material', label: 'Materi perkuliahan', type: 'textarea', wide: true },
            { name: 'task_title', label: 'Judul tugas' },
            { name: 'task_score', label: 'Nilai tugas (0–100)', type: 'number', max: 100 },
            { name: 'task_description', label: 'Deskripsi tugas', type: 'textarea', wide: true },
        ],
    },

    grades: {
        title: 'Nilai mahasiswa',
        endpoint: 'study-plan-details',
        readOnly: true,
        hint: 'Nilai akhir dihitung otomatis dari rata-rata nilai tugas. Untuk mengubah nilai, edit nilai tugas pada menu Kehadiran & tugas.',
        columns: [
            { label: 'Mahasiswa', value: (r) => studentLabel(r.study_plan?.student) },
            { label: 'Mata kuliah', value: (r) => courseLabel(r.lecturer_course?.course) },
            { label: 'Periode', value: (r) => termLabel(r.study_plan?.semester) },
            { label: 'Tugas dinilai', value: (r) => (r.attendance ?? []).filter((a) => a.task_score !== null).length },
            { label: 'Nilai akhir', value: (r) => r.total_score ?? 'Belum dinilai' },
            { label: 'Huruf', value: (r) => <GradeBadge grade={r.grade_letter} /> },
            { label: 'Hasil', value: (r) => (r.total_score === null ? '-' : r.is_passed ? 'Lulus' : 'Tidak lulus') },
        ],
    },
};

export const NAV_GROUPS = [
    { caption: 'MENU UTAMA', items: [{ key: 'overview', label: 'Dashboard', icon: '⌂' }, { key: 'users', label: 'Akun pengguna', icon: '◎' }] },
    {
        caption: 'DATA MASTER',
        items: [
            { key: 'faculties', label: 'Fakultas', icon: '▣' },
            { key: 'studyPrograms', label: 'Program studi', icon: '▥' },
            { key: 'students', label: 'Mahasiswa', icon: '◉' },
            { key: 'lecturers', label: 'Dosen', icon: '♙' },
            { key: 'courses', label: 'Mata kuliah', icon: '▤' },
            { key: 'semesters', label: 'Periode kuliah', icon: '▦' },
            { key: 'lecturerCourses', label: 'Jadwal kuliah', icon: '◷' },
        ],
    },
    {
        caption: 'PROSES AKADEMIK',
        items: [
            { key: 'studyPlans', label: 'KST', icon: '▧' },
            { key: 'attendances', label: 'Kehadiran & tugas', icon: '✓' },
            { key: 'grades', label: 'Nilai', icon: '★' },
        ],
    },
];
