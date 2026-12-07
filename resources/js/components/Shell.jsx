import { Fragment, useState } from 'react';

export default function Shell({ groups, active, onNavigate, pageName, initial, onLogout, children }) {
    const [open, setOpen] = useState(false);

    const go = (key) => {
        setOpen(false);
        onNavigate(key);
    };

    return (
        <div className={`app-shell is-authenticated${open ? ' mobile-nav-open' : ''}`}>
            <aside className="sidebar" aria-label="Navigasi utama">
                <div className="sidebar-mobile-head">
                    <a className="brand" href="/" aria-label="Siasat PBP">
                        <span className="brand-mark">S</span>
                        <span>SIASAT<span className="brand-light">PBP</span></span>
                    </a>
                    <button className="mobile-nav-close" type="button" aria-label="Tutup navigasi" onClick={() => setOpen(false)}>×</button>
                </div>

                {groups.map((group) => (
                    <Fragment key={group.caption}>
                        <span className="nav-caption">{group.caption}</span>
                        <nav className="side-nav">
                            {group.items.map((item) => (
                                <a
                                    key={item.key}
                                    className={`nav-link${active === item.key ? ' active' : ''}`}
                                    href={`#${item.key}`}
                                    onClick={(event) => { event.preventDefault(); go(item.key); }}
                                >
                                    <span className="nav-icon">{item.icon}</span>{item.label}
                                </a>
                            ))}
                        </nav>
                    </Fragment>
                ))}

                <div className="sidebar-note">
                    <span className="note-spark">✳</span>
                    <p>Langkah kecil hari ini, kemajuan besar esok hari.</p>
                    <span className="note-label">SEMANGAT KULIAH!</span>
                </div>
                <div className="sidebar-footer">PORTAL AKADEMIK · SIASAT</div>
            </aside>

            <div className="main-column">
                <header className="topbar">
                    <div className="topbar-left">
                        <button className="mobile-nav-button" type="button" aria-expanded={open} aria-label="Buka navigasi" onClick={() => setOpen(true)}>
                            <span></span><span></span><span></span>
                        </button>
                        <div>
                            <span className="topbar-label">PORTAL AKADEMIK</span>
                            <span className="topbar-divider">/</span>
                            <span>{pageName}</span>
                        </div>
                    </div>
                    <div className="topbar-user">
                        <span className="avatar">{initial}</span>
                        <button className="logout-button" type="button" onClick={onLogout}>Keluar <span aria-hidden="true">↗</span></button>
                    </div>
                </header>
                <main className="content-area">{children}</main>
            </div>
        </div>
    );
}
