import { useEffect, useState } from 'react';
import { api } from '../api.js';
import Shell from '../components/Shell.jsx';
import { courseLabel, GradeBadge, scheduleLabel, termLabel } from '../format.jsx';

const NAV = [{
    caption: 'MENU UTAMA',
    items: [
        { key: 'dashboard-home', label: 'Dashboard', icon: '⌂' },
        { key: 'study-plans-section', label: 'Kartu Studi', icon: '▤' },
        { key: 'student-profile', label: 'Profil akademik', icon: '◉' },
    ],
}];

function AttendanceTable({ attendances }) {
    if (!attendances.length) return <p className="course-lecturer">Belum ada data kehadiran.</p>;

    return (
        <div className="admin-table-wrap">
            <table className="admin-table mini-table">
                <thead><tr><th>Pertemuan</th><th>Tanggal</th><th>Kehadiran</th><th>Materi</th><th>Tugas</th><th>Nilai</th></tr></thead>
                <tbody>
                    {attendances.map((a) => (
                        <tr key={a.id}>
                            <td>Ke-{a.meeting_number}</td>
                            <td>{a.attendance_date}</td>
                            <td>{a.attendance_status?.name ?? '-'}</td>
                            <td>{a.lesson_material || '-'}</td>
                            <td>{a.task_title ? `${a.task_title}${a.task_description ? ` — ${a.task_description}` : ''}` : '-'}</td>
                            <td>{a.task_score ?? '-'}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

export default function StudentApp({ user, onLogout }) {
    const [data, setData] = useState(null);
    const [error, setError] = useState('');
    const [active, setActive] = useState('dashboard-home');

    useEffect(() => {
        api('student-dashboard').then((r) => setData(r.data)).catch((e) => setError(e.message));
    }, []);

    const go = (key) => {
        setActive(key);
        document.getElementById(key)?.scrollIntoView({ behavior: 'smooth' });
    };

    const student = data?.student;
    const plans = data?.study_plans ?? [];
    const displayName = student?.name || student?.student_number || user.user_number;

    return (
        <Shell groups={NAV} active={active} onNavigate={go} pageName="Dashboard mahasiswa" initial={displayName.trim().charAt(0).toUpperCase()} onLogout={onLogout}>
            <section className="dashboard">
                <section id="dashboard-home" className="hero-panel">
                    <div className="hero-copy">
                        <span className="eyebrow"><span className="eyebrow-dot"></span> DASHBOARD MAHASISWA</span>
                        <p className="welcome-line">Halo, <span>{displayName}</span>!</p>
                        <h1>Perjalanan akademikmu, satu semester pada satu waktu.</h1>
                        <p className="hero-description">Semua yang kamu butuhkan untuk tetap selangkah lebih maju.</p>
                        <a className="hero-link" href="#study-plans-section" onClick={(e) => { e.preventDefault(); go('study-plans-section'); }}>Lihat kartu studiku <span aria-hidden="true">↗</span></a>
                    </div>
                    <div className="hero-art" aria-label="Ringkasan semester">
                        <div className="hero-art-orbit" aria-hidden="true"></div>
                        <div className="semester-tiles">
                            {plans.length ? plans.slice(0, 3).map((plan, i) => (
                                <article key={plan.id} className="semester-tile">
                                    <span className="tile-number">{String(i + 1).padStart(2, '0')}</span>
                                    <strong className="tile-name">{plan.semester?.semester_name || 'Semester'}</strong>
                                    <span className="tile-meta">{plan.semester?.academic_year} · {plan.study_plan_detail?.length ?? 0} mata kuliah</span>
                                </article>
                            )) : (
                                <article className="semester-tile">
                                    <span className="tile-number">01</span>
                                    <strong className="tile-name">KST belum tersedia</strong>
                                    <span className="tile-meta">Rencana studimu akan tampil di sini</span>
                                </article>
                            )}
                        </div>
                        <div className="hero-art-caption">RANCANG · JALANI · RAIH</div>
                    </div>
                </section>

                {error && <p className="status-message" role="alert">{error}</p>}

                <section className="dashboard-grid">
                    <div id="study-plans-section" className="study-column">
                        <div className="section-heading">
                            <div>
                                <span className="eyebrow">RENCANA STUDI</span>
                                <h2>Kartu Studi (KST)</h2>
                            </div>
                            <span className="section-note">Daftar semester, jadwal, kehadiran, tugas, dan nilai</span>
                        </div>

                        <div className="plan-list">
                            {data && plans.length === 0 && <div className="empty-state">Belum ada data KST untuk akun ini.</div>}
                            {plans.map((plan) => {
                                const details = plan.study_plan_detail ?? [];
                                const credits = details.reduce((sum, d) => sum + (d.lecturer_course?.course?.credit_units ?? 0), 0);
                                return (
                                    <article key={plan.id} className="plan-card">
                                        <div className="plan-header">
                                            <div>
                                                <span className="plan-index">KARTU STUDI · {credits} SKS</span>
                                                <h3>{plan.semester?.semester_name || 'Semester'}</h3>
                                                <span className="plan-year">Tahun akademik {plan.semester?.academic_year}</span>
                                            </div>
                                            <span className={`badge${plan.status ? '' : ' inactive'}`}>{plan.status ? 'Aktif' : 'Tidak aktif'}</span>
                                        </div>
                                        <ul className="course-list">
                                            {details.length === 0 && <li className="course-item"><span className="course-lecturer">Belum ada mata kuliah pada KST ini.</span></li>}
                                            {details.map((detail) => {
                                                const lc = detail.lecturer_course;
                                                return (
                                                    <li key={detail.id} className="course-item">
                                                        <span>
                                                            <span className="course-title">{lc?.course?.course_name}</span>
                                                            <span className="course-code">{courseLabel(lc?.course).split(' · ')[0]} · {lc?.course?.credit_units} SKS</span>
                                                        </span>
                                                        <span className="course-lecturer">{lc?.lecturer?.name || 'Dosen belum diatur'}</span>
                                                        <div className="course-extra">
                                                            <span className="course-lecturer">{scheduleLabel(lc)}</span>
                                                            <span className="course-grade">
                                                                {detail.total_score !== null && detail.total_score !== undefined ? `Nilai ${detail.total_score}` : 'Belum dinilai'} <GradeBadge grade={detail.grade_letter} />
                                                            </span>
                                                            <details>
                                                                <summary>Kehadiran & tugas ({detail.attendance?.length ?? 0})</summary>
                                                                <AttendanceTable attendances={detail.attendance ?? []} />
                                                            </details>
                                                        </div>
                                                    </li>
                                                );
                                            })}
                                        </ul>
                                    </article>
                                );
                            })}
                        </div>
                    </div>

                    <aside id="student-profile" className="profile-column">
                        <div className="profile-heading">
                            <span className="profile-icon">✳</span>
                            <div>
                                <span className="eyebrow">RINGKASAN</span>
                                <h2>Profil akademik</h2>
                            </div>
                        </div>
                        <div className="profile-list">
                            <div className="profile-row"><span>NIM</span><strong>{student?.student_number}</strong></div>
                            <div className="profile-row"><span>Program studi</span><strong>{student?.study_program?.program_name || 'Belum diatur'}</strong></div>
                            <div className="profile-row"><span>Semester berjalan</span><strong>{student?.current_semester ?? '-'}</strong></div>
                            <div className="profile-row"><span>Total SKS</span><strong>{student?.total_credits ?? 0} SKS</strong></div>
                            <div className="profile-row"><span>IPK kumulatif</span><strong>{student?.cummulative_gpa ?? '-'}</strong></div>
                        </div>
                        <div className="profile-note">
                            <span aria-hidden="true">✦</span>
                            <p>Terus berproses. Setiap semester membawamu lebih dekat pada tujuan.</p>
                        </div>
                    </aside>
                </section>
            </section>
        </Shell>
    );
}
