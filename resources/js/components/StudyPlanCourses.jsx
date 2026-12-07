import { useState } from 'react';
import { api } from '../api.js';
import { courseLabel, GradeBadge, scheduleLabel, studentLabel, termLabel } from '../format.jsx';

// Dialog untuk mengelola mata kuliah di dalam satu KST (study-plan-details).
export default function StudyPlanCourses({ plan, lecturerCourses, onChanged, onClose }) {
    const [selected, setSelected] = useState('');
    const [message, setMessage] = useState('');
    const [busy, setBusy] = useState(false);

    const details = plan.study_plan_detail ?? [];
    const taken = new Set(details.map((d) => d.lecturer_course_id));
    const credits = details.reduce((sum, d) => sum + (d.lecturer_course?.course?.credit_units ?? 0), 0);

    const options = lecturerCourses.filter((lc) => lc.semester_id === plan.semester_id && lc.status && lc.course?.status && !taken.has(lc.id));

    const add = async (event) => {
        event.preventDefault();
        if (!selected) return;
        setBusy(true);
        setMessage('');
        try {
            await api('study-plan-details', { method: 'POST', body: { study_plan_id: plan.id, lecturer_course_id: Number(selected) } });
            setSelected('');
            await onChanged();
        } catch (error) {
            setMessage(error.message);
        } finally {
            setBusy(false);
        }
    };

    const remove = async (detail) => {
        if (!window.confirm('Hapus mata kuliah ini dari KST? Data kehadiran dan nilainya ikut terhapus.')) return;
        setMessage('');
        try {
            await api(`study-plan-details/${detail.id}`, { method: 'DELETE' });
            await onChanged();
        } catch (error) {
            setMessage(error.message);
        }
    };

    return (
        <div className="record-form">
            <div className="dialog-heading">
                <div>
                    <span className="eyebrow">KARTU STUDI · {termLabel(plan.semester).toUpperCase()}</span>
                    <h2>{plan.student?.name || studentLabel(plan.student)}</h2>
                </div>
                <button className="dialog-close" type="button" aria-label="Tutup" onClick={onClose}>×</button>
            </div>

            <form className="inline-form" onSubmit={add}>
                <label className="field admin-field" htmlFor="plan-course">
                    Tambah mata kuliah (jadwal periode {termLabel(plan.semester)})
                    <select id="plan-course" value={selected} onChange={(e) => setSelected(e.target.value)}>
                        <option value="">{options.length ? 'Pilih jadwal kuliah…' : 'Tidak ada jadwal aktif yang tersedia'}</option>
                        {options.map((lc) => (
                            <option key={lc.id} value={lc.id}>{courseLabel(lc.course)} · {lc.course?.credit_units} SKS · {scheduleLabel(lc)}</option>
                        ))}
                    </select>
                </label>
                <button className="primary-button" type="submit" disabled={busy || !selected}>Tambah</button>
            </form>
            <p className="status-message" role="alert" aria-live="polite">{message}</p>

            <div className="admin-table-wrap">
                <table className="admin-table">
                    <thead>
                        <tr><th>Mata kuliah</th><th>SKS</th><th>Dosen</th><th>Jadwal</th><th>Nilai</th><th><span className="sr-only">Aksi</span></th></tr>
                    </thead>
                    <tbody>
                        {details.map((d) => (
                            <tr key={d.id}>
                                <td>{courseLabel(d.lecturer_course?.course)}</td>
                                <td>{d.lecturer_course?.course?.credit_units ?? '-'}</td>
                                <td>{d.lecturer_course?.lecturer?.name || '-'}</td>
                                <td>{scheduleLabel(d.lecturer_course)}</td>
                                <td><GradeBadge grade={d.grade_letter} /></td>
                                <td><div className="table-actions"><button className="table-action danger" type="button" onClick={() => remove(d)}>Hapus</button></div></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
                {details.length === 0 && <div className="empty-state">Belum ada mata kuliah pada KST ini.</div>}
            </div>
            <div className="dialog-actions">
                <span className="section-note plan-total">Total {credits} SKS</span>
                <button className="secondary-button" type="button" onClick={onClose}>Tutup</button>
            </div>
        </div>
    );
}
