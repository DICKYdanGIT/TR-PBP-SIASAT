import { useEffect, useState } from 'react';
import { api, tokenStore } from './api.js';
import Login from './pages/Login.jsx';
import AdminApp from './pages/AdminApp.jsx';
import StudentApp from './pages/StudentApp.jsx';

export default function App() {
    const [user, setUser] = useState(null);
    const [booting, setBooting] = useState(Boolean(tokenStore.get()));
    const [notice, setNotice] = useState('');

    useEffect(() => {
        if (!tokenStore.get()) return;

        api('auth/me')
            .then(({ user: me }) => setUser(me))
            .catch((error) => {
                tokenStore.clear();
                setNotice(error.status === 401 ? 'Sesi berakhir. Silakan masuk kembali.' : error.message);
            })
            .finally(() => setBooting(false));
    }, []);

    const logout = async () => {
        try {
            await api('auth/logout', { method: 'POST' });
        } catch {
            // token lokal tetap dihapus walau server gagal
        }
        tokenStore.clear();
        setUser(null);
        setNotice('');
    };

    if (booting) return null;
    if (!user) return <Login onLogin={setUser} notice={notice} />;
    if (user.role?.name === 'admin') return <AdminApp user={user} onLogout={logout} />;
    return <StudentApp user={user} onLogout={logout} />;
}
