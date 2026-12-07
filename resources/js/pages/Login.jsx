import { useState } from 'react';
import { api, tokenStore } from '../api.js';

export default function Login({ onLogin, notice = '' }) {
    const [message, setMessage] = useState(notice);
    const [busy, setBusy] = useState(false);

    const submit = async (event) => {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setBusy(true);
        setMessage('');

        try {
            const { token } = await api('auth/login', {
                method: 'POST',
                body: { user_number: form.get('user_number'), password: form.get('password') },
            });
            tokenStore.set(token);
            const { user } = await api('auth/me');

            if (!['admin', 'mahasiswa'].includes(user.role?.name)) {
                await api('auth/logout', { method: 'POST' }).catch(() => {});
                throw new Error('Halaman ini tersedia untuk akun mahasiswa dan admin.');
            }

            onLogin(user);
        } catch (error) {
            tokenStore.clear();
            setMessage(error.message || 'Tidak dapat terhubung ke server.');
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="app-shell">
            <div className="main-column">
                <main className="content-area">
                    <section className="login-layout">
                        <div className="login-story">
                            <a className="brand login-brand" href="/" aria-label="Siasat PBP">
                                <span className="brand-mark">S</span>
                                <span>SIASAT<span className="brand-light">PBP</span></span>
                            </a>
                            <div className="story-copy">
                                <span className="eyebrow"><span className="eyebrow-dot"></span> RUANG AKADEMIK ANDA</span>
                                <h1>Mulai langkah<br />hebat berikutnya.</h1>
                                <p>Pantau perjalanan kuliah dan rencanakan semester dengan lebih terarah.</p>
                            </div>
                            <div className="story-art" aria-hidden="true">
                                <div className="art-sun"></div>
                                <div className="art-orbit orbit-one"></div>
                                <div className="art-orbit orbit-two"></div>
                                <div className="art-card art-card-yellow"><span>01</span><strong>Belajar<br />terarah.</strong><i>↗</i></div>
                                <div className="art-card art-card-purple"><span>02</span><strong>Terus<br />bertumbuh.</strong><i>✳</i></div>
                                <div className="art-caption">SEMESTER BARU, CERITA BARU.</div>
                            </div>
                        </div>

                        <div className="login-side">
                            <div className="login-card">
                                <span className="eyebrow">SELAMAT DATANG KEMBALI</span>
                                <h2>Masuk ke akunmu</h2>
                                <p className="login-subtitle">Lihat informasi akademik dan KST milikmu.</p>
                                <div className="login-role-tags" aria-label="Jenis akun">
                                    <span>Mahasiswa</span>
                                    <span>Admin</span>
                                </div>
                                <form className="login-form" onSubmit={submit}>
                                    <label className="field" htmlFor="user-number">
                                        Nomor pengguna
                                        <input id="user-number" name="user_number" type="text" autoComplete="username" placeholder="Masukkan NIM atau nomor pengguna" required />
                                    </label>
                                    <label className="field" htmlFor="password">
                                        Password
                                        <input id="password" name="password" type="password" autoComplete="current-password" placeholder="Masukkan password" required />
                                    </label>
                                    <button className="primary-button" type="submit" disabled={busy}>Masuk <span aria-hidden="true">↗</span></button>
                                </form>
                                <p className="status-message" role="alert" aria-live="polite">{message}</p>
                            </div>
                            <span className="login-footer">SIASAT PBP <span>·</span> PORTAL MAHASISWA</span>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    );
}
