import { useCallback, useEffect, useMemo, useState } from 'react';
import { api } from '../api.js';
import { LOOKUPS, MODULES } from '../modules.jsx';
import RecordDialog from './RecordDialog.jsx';

const flat = (value) => {
    if (value === null || value === undefined) return '';
    if (typeof value === 'object') return Object.values(value).map(flat).join(' ');
    return String(value);
};

const fieldsFor = (module, mode) => (Array.isArray(module.fields) ? module.fields : module.fields?.[mode] ?? []);

function initialValue(field, record) {
    if (field.type === 'password') return '';
    let value = record ? record[field.name] : field.default;

    if (field.boolean) return value === undefined || value === null ? 'true' : String(Boolean(value));
    if (value === undefined || value === null) return '';

    value = String(value);
    if (field.type === 'time') return value.slice(0, 5);
    if (field.type === 'date') return value.slice(0, 10);
    if (field.type === 'datetime-local') return value.slice(0, 16).replace(' ', 'T');
    return value;
}

function RecordForm({ module, record, lookups, onSaved, onCancel }) {
    const mode = record ? 'edit' : 'create';
    const fields = fieldsFor(module, mode);
    const [values, setValues] = useState(() => Object.fromEntries(fields.map((f) => [f.name, initialValue(f, record)])));
    const [message, setMessage] = useState('');
    const [busy, setBusy] = useState(false);

    const set = (name, value) => setValues((current) => ({ ...current, [name]: value }));
    const visible = fields.filter((f) => !f.showIf || f.showIf(values));

    const submit = async (event) => {
        event.preventDefault();
        setBusy(true);
        setMessage('');

        const payload = {};
        for (const field of visible) {
            const value = values[field.name];
            if (field.type === 'password' && !value) continue;
            if (field.boolean) payload[field.name] = value === 'true';
            else if (field.numeric || field.type === 'number') payload[field.name] = value === '' ? null : Number(value);
            else payload[field.name] = value === '' ? null : value;
        }

        const body = module.transform ? module.transform(payload, mode) : payload;
        let path = `${module.endpoint}/${record?.id}`;
        if (!record) {
            const create = module.createEndpoint ?? module.endpoint;
            path = typeof create === 'function' ? create(values) : create;
        }

        try {
            await api(path, { method: record ? 'PUT' : 'POST', body });
            onSaved();
        } catch (error) {
            setMessage(error.message || 'Data gagal disimpan.');
            setBusy(false);
        }
    };

    return (
        <form className="record-form" onSubmit={submit}>
            <div className="dialog-heading">
                <div>
                    <span className="eyebrow">DATA AKADEMIK</span>
                    <h2>{record ? 'Ubah' : 'Tambah'} {module.title.toLowerCase()}</h2>
                </div>
                <button className="dialog-close" type="button" aria-label="Tutup" onClick={onCancel}>×</button>
            </div>

            <div className="record-fields">
                {visible.map((field) => {
                    const id = `record-${field.name}`;
                    const common = { id, name: field.name, required: field.required, value: values[field.name], onChange: (e) => set(field.name, e.target.value) };

                    let control;
                    if (field.type === 'select') {
                        const options = field.options(lookups);
                        control = (
                            <select {...common}>
                                {!field.boolean && <option value="">{field.required ? 'Pilih…' : '— Tidak ada —'}</option>}
                                {options.map((o) => <option key={o.value} value={o.value}>{o.label}</option>)}
                            </select>
                        );
                    } else if (field.type === 'textarea') {
                        control = <textarea {...common} rows={3} />;
                    } else {
                        control = (
                            <input
                                {...common}
                                type={field.type || 'text'}
                                min={field.type === 'number' ? 0 : undefined}
                                max={field.max}
                                maxLength={field.maxLength}
                                step={field.step}
                                autoComplete={field.type === 'password' ? 'new-password' : 'off'}
                            />
                        );
                    }

                    return (
                        <label key={field.name} className={`field admin-field${field.wide || field.type === 'textarea' ? ' wide' : ''}`} htmlFor={id}>
                            {field.label}
                            {control}
                        </label>
                    );
                })}
            </div>

            <p className="status-message" role="alert" aria-live="polite">{message}</p>
            <div className="dialog-actions">
                <button className="secondary-button" type="button" onClick={onCancel}>Batal</button>
                <button className="primary-button" type="submit" disabled={busy}>Simpan data</button>
            </div>
        </form>
    );
}

export default function CrudPage({ moduleKey }) {
    const module = MODULES[moduleKey];
    const [rows, setRows] = useState([]);
    const [lookups, setLookups] = useState({});
    const [loading, setLoading] = useState(true);
    const [alert, setAlert] = useState('');
    const [query, setQuery] = useState('');
    const [dialog, setDialog] = useState(null); // { record } saat form terbuka
    const [detailId, setDetailId] = useState(null);

    const canCreate = !module.readOnly && module.canCreate !== false;
    const canEdit = !module.readOnly && module.canEdit !== false;
    const canDelete = !module.readOnly && module.canDelete !== false;

    const load = useCallback(async () => {
        setLoading(true);
        const keys = module.lookups ?? [];
        try {
            const [list, ...refs] = await Promise.all([api(module.endpoint), ...keys.map((k) => api(LOOKUPS[k]))]);
            setRows(list.data ?? []);
            setLookups(Object.fromEntries(keys.map((k, i) => [k, refs[i].data ?? []])));
            setAlert('');
        } catch (error) {
            setAlert(error.message);
        } finally {
            setLoading(false);
        }
    }, [module]);

    useEffect(() => { load(); }, [load]);

    const shown = useMemo(() => {
        const q = query.trim().toLowerCase();
        return q ? rows.filter((row) => flat(row).toLowerCase().includes(q)) : rows;
    }, [rows, query]);

    const remove = async (row) => {
        if (!window.confirm(`Hapus data ${module.title.toLowerCase()} ini?`)) return;
        try {
            await api(`${module.endpoint}/${row.id}`, { method: 'DELETE' });
            await load();
        } catch (error) {
            setAlert(error.message || 'Data gagal dihapus.');
        }
    };

    const saved = async () => {
        setDialog(null);
        await load();
    };

    const Detail = module.detail;
    const detailRow = detailId ? rows.find((r) => r.id === detailId) : null;

    return (
        <section className="admin-manager">
            <div className="admin-manager-heading">
                <div>
                    <span className="eyebrow">MANAJEMEN AKADEMIK</span>
                    <h2>{module.title}</h2>
                </div>
                {canCreate && (
                    <button className="primary-button create-button" type="button" onClick={() => setDialog({ record: null })}>
                        Tambah data <span aria-hidden="true">＋</span>
                    </button>
                )}
            </div>

            {module.hint && <p className="hint-text">{module.hint}</p>}
            <div className="table-toolbar">
                <input className="table-search" type="search" placeholder="Cari data…" value={query} onChange={(e) => setQuery(e.target.value)} />
                <span className="section-note">{shown.length} data</span>
            </div>
            <p className="status-message" role="status" aria-live="polite">{alert}</p>

            <div className="admin-table-wrap">
                <table className="admin-table">
                    <thead>
                        <tr>
                            {module.columns.map((c) => <th key={c.label} scope="col">{c.label}</th>)}
                            {(canEdit || canDelete || Detail) && <th scope="col"><span className="sr-only">Aksi</span></th>}
                        </tr>
                    </thead>
                    <tbody>
                        {shown.map((row) => (
                            <tr key={row.id}>
                                {module.columns.map((c) => <td key={c.label}>{c.value(row)}</td>)}
                                {(canEdit || canDelete || Detail) && (
                                    <td>
                                        <div className="table-actions">
                                            {Detail && <button className="table-action" type="button" onClick={() => setDetailId(row.id)}>{module.detailLabel}</button>}
                                            {canEdit && <button className="table-action" type="button" onClick={() => setDialog({ record: row })}>Ubah</button>}
                                            {canDelete && <button className="table-action danger" type="button" onClick={() => remove(row)}>Hapus</button>}
                                        </div>
                                    </td>
                                )}
                            </tr>
                        ))}
                    </tbody>
                </table>
                {!loading && shown.length === 0 && <div className="empty-state">Belum ada data untuk ditampilkan.</div>}
                {loading && <div className="empty-state">Memuat data…</div>}
            </div>

            <RecordDialog open={dialog !== null} onClose={() => setDialog(null)} wide={module.wide}>
                {dialog && <RecordForm module={module} record={dialog.record} lookups={lookups} onSaved={saved} onCancel={() => setDialog(null)} />}
            </RecordDialog>

            {Detail && (
                <RecordDialog open={Boolean(detailRow)} onClose={() => setDetailId(null)} wide>
                    {detailRow && <Detail plan={detailRow} lecturerCourses={lookups.lecturerCourses ?? []} onChanged={load} onClose={() => setDetailId(null)} />}
                </RecordDialog>
            )}
        </section>
    );
}
