export const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

export const termLabel = (semester) => (semester ? `${semester.semester_name} ${semester.academic_year}` : '-');
export const hhmm = (time) => String(time ?? '').slice(0, 5);
export const scheduleLabel = (lc) => (lc ? `${DAYS[(lc.day ?? 1) - 1] ?? '-'}, ${hhmm(lc.time_start)}–${hhmm(lc.time_end)} · ${lc.room}` : '-');
export const studentLabel = (student) => (student ? `${student.student_number} · ${student.name || 'Mahasiswa'}` : '-');
export const courseLabel = (course) => (course ? `${course.course_code} · ${course.course_name}` : '-');
export const ActiveBadge = ({ value }) => <span className={`badge${value ? '' : ' inactive'}`}>{value ? 'Aktif' : 'Tidak aktif'}</span>;
export const GradeBadge = ({ grade }) => (grade ? <span className="badge grade-badge">{grade}</span> : <span className="badge inactive">–</span>);
