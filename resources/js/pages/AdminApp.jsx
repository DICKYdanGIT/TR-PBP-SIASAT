import { useEffect, useState } from 'react';
import { api } from '../api.js';
import Shell from '../components/Shell.jsx';
import CrudPage from '../components/CrudPage.jsx';
import { MODULES, NAV_GROUPS } from '../modules.jsx';

const STATS = [
    { key: 'students', label: 'Mahasiswa', note: 'Data terdaftar', endpoint: 'students', tone: '' },
    { key: 'lecturers', label: 'Dosen', note: 'Data terdaftar', endpoint: 'lecturers', tone: ' stat-purple' },
    { key: 'courses', label: 'Mata kuliah', note: 'Dalam katalog', endpoint: 'courses', tone: ' stat-yellow' },
    { key: 'studyPlans', label: 'KST', note: 'Kartu studi', endpoint: 'study-plans', tone: ' stat-paper' },
    { key: 'faculties', label: 'Fakultas', note: 'Induk program studi', endpoint: 'faculties', tone: ' stat-paper' },
    { key: 'studyPrograms', label: 'Program studi', note: 'Terhubung fakultas', endpoint: 'study-programs', tone: ' stat-yellow' },
    { key: 'lecturerCourses', label: 'Jadwal kuliah', note: 'Kelas dibuka', endpoint: 'lecturer-courses', tone: ' stat-purple' },
    { key: 'semesters', label: 'Periode kuliah', note: 'Semester akademik', endpoint: 'semesters', tone: '' },
];

function Overview({ user, onOpen }) {
    const [counts, setCounts] = useState({});

    useEffect(() => {
        Promise.all(STATS.map((s) => api(s.endpoint).then((r) => (r.data ?? []).length).catch(() => 0)))
            .then((values) => setCounts(Object.fromEntries(STATS.map((s, i) => [s.key, values[i]]))));
    }, []);

    const total = (counts.students ?? 0) + (counts.lecturers ?? 0) + (counts.courses ?? 0) + (counts.semesters ?? 0);

    return (
        <section className="dashboard">
            <section className="hero-panel">
                <div className="hero-copy">
                    <span className="eyebrow"><span className="eyebrow-dot"></span> RUANG KENDALI ADMIN</span>
                    <p className="welcome-line">Selamat datang, <span>{user.user_number}</span>.</p>
                    <h1>Kelola perjalanan akademik dengan lebih mudah.</h1>
                    <p className="hero-description">Data akademik terpusat, tetap jelas dan teratur.</p>
                    <a className="hero-link" href="#students" onClick={(e) => { e.preventDefault(); onOpen('students'); }}>Kelola data mahasiswa <span aria-hidden="true">↗</span></a>
                </div>
                <div className="hero-art admin-hero-art" aria-label="Ringkasan pengelolaan akademik">
                    <div className="hero-art-orbit" aria-hidden="true"></div>
                    <div className="admin-art-card">
                        <span className="tile-number">SIASAT · ADMIN</span>
                        <strong>Akademik<br />terorganisir.</strong>
                        <span className="tile-meta">{total} DATA AKADEMIK</span>
                    </div>
                    <div className="admin-art-accent">✳</div>
                    <div className="hero-art-caption">PANTAU · KELOLA · KEMBANGKAN</div>
                </div>
            </section>

            <section className="admin-stat-grid" aria-label="Ringkasan data akademik">
                {STATS.map((s) => (
                    <article key={s.key} className={`admin-stat-card${s.tone} stat-clickable`} onClick={() => onOpen(s.key)}>
                        <span>{s.label}</span>
                        <strong>{counts[s.key] ?? 0}</strong>
                        <small>{s.note}</small>
                    </article>
                ))}
            </section>
        </section>
    );
}

export default function AdminApp({ user, onLogout }) {
    const [active, setActive] = useState('overview');
    const pageName = active === 'overview' ? 'Dashboard admin' : MODULES[active].title;

    return (
        <Shell
            groups={NAV_GROUPS}
            active={active}
            onNavigate={setActive}
            pageName={pageName}
            initial={(user.user_number || 'A').trim().charAt(0).toUpperCase()}
            onLogout={onLogout}
        >
            {active === 'overview' ? <Overview user={user} onOpen={setActive} /> : <CrudPage key={active} moduleKey={active} />}
        </Shell>
    );
}
