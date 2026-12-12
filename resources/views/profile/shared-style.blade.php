<style>
.profile-shell {
    --accent: #2563eb;
    --accent-dark: #173f80;
    --accent-soft: #eaf1ff;
    --accent-border: #d5e4ff;
    --accent-text: #1e40af;
    --page-bg: #f3f6fb;
    --card-bg: #ffffff;
    --surface-bg: #f8fafc;
    --text-main: #263b59;
    --text-muted: #94a3b8;
    --border-color: #e8edf5;
    display: flex;
    flex-direction: column;
    gap: 22px;
    color: var(--text-main);
    font-family: Arial, sans-serif;
}

.profile-shell.role-guru {
    --accent: #087e75;
    --accent-dark: #103b55;
    --accent-soft: #e5f7f4;
    --accent-border: #c9eee8;
    --accent-text: #17675f;
}

.profile-shell.role-murid {
    --accent: #1686a5;
    --accent-dark: #174a78;
    --accent-soft: #e5f5fa;
    --accent-border: #ccebf3;
    --accent-text: #12627b;
}

.profile-shell .profile-heading {
    margin-bottom: 2px;
}

.profile-shell .breadcrumb-text {
    color: var(--text-muted);
    font-size: 12px;
    margin-bottom: 9px;
}

.profile-shell .page-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    color: var(--accent-dark);
    font-size: 26px;
    font-weight: 800;
    margin: 0;
}

.profile-shell .page-subtitle {
    color: var(--text-muted);
    font-size: 13px;
    margin: 8px 0 0;
}

.profile-shell .settings-link {
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: var(--accent-soft);
    color: var(--accent);
    text-decoration: none;
    font-size: 19px;
    transition: .2s;
}

.profile-shell .settings-link:hover {
    background: var(--accent);
    color: #fff;
    transform: rotate(12deg);
}

.profile-shell .profile-banner {
    position: relative;
    overflow: hidden;
    padding: 30px;
    border-radius: 20px;
    color: white;
    background: linear-gradient(
        120deg,
        var(--accent-dark),
        var(--accent),
        #249caa
    );
    box-shadow: 0 10px 25px rgba(15, 40, 80, .12);
}

.profile-shell .profile-banner::before,
.profile-shell .profile-banner::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
    pointer-events: none;
}

.profile-shell .profile-banner::before {
    width: 300px;
    height: 300px;
    right: -80px;
    top: -170px;
}

.profile-shell .profile-banner::after {
    width: 220px;
    height: 220px;
    right: 130px;
    bottom: -160px;
}

.profile-shell .profile-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 22px;
}

.profile-shell .profile-photo,
.profile-shell .profile-initial {
    width: 100px;
    height: 100px;
    min-width: 100px;
    border: 3px solid rgba(255,255,255,.75);
    border-radius: 22px;
}

.profile-shell .profile-photo {
    object-fit: cover;
    background: #dbeafe;
}

.profile-shell .profile-initial {
    display: grid;
    place-items: center;
    background: rgba(255,255,255,.2);
    color: white;
    font-size: 38px;
    font-weight: 800;
}

.profile-shell .profile-banner h2 {
    margin: 0 0 8px;
    font-size: 24px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.profile-shell .profile-subtitle {
    margin: 0 0 12px;
    color: rgba(255,255,255,.8);
    font-size: 13px;
}

.profile-shell .role-badge {
    display: inline-flex;
    align-items: center;
    padding: 8px 15px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 30px;
    background: rgba(255,255,255,.17);
    color: white;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .4px;
}

.profile-shell .profile-status {
    margin-top: 12px;
    color: #d1fae5;
    font-size: 12px;
}

.profile-shell .profile-status span {
    display: inline-block;
    width: 8px;
    height: 8px;
    margin-right: 6px;
    border-radius: 50%;
    background: #4ade80;
}

.profile-shell .banner-label {
    position: absolute;
    right: 25px;
    bottom: 20px;
    color: rgba(255,255,255,.6);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.profile-shell .profile-layout {
    display: grid;
    grid-template-columns: minmax(240px,.85fr) minmax(0,1.7fr);
    gap: 20px;
    align-items: start;
}

.profile-shell .profile-column {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
}

.profile-shell .panel {
    min-width: 0;
    padding: 23px;
    border: 1px solid var(--border-color);
    border-radius: 17px;
    background: var(--card-bg);
    box-shadow: 0 4px 16px rgba(15,23,42,.035);
}

.profile-shell .panel-heading {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 19px;
}

.profile-shell .panel-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 12px;
    background: var(--accent-soft);
    color: var(--accent);
    font-size: 18px;
}

.profile-shell .panel-title {
    margin: 0 0 4px;
    color: var(--accent-dark);
    font-size: 16px;
    font-weight: 800;
}

.profile-shell .panel-description {
    margin: 0;
    color: var(--text-muted);
    font-size: 11px;
}

.profile-shell .account-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.profile-shell .account-item,
.profile-shell .info-item {
    min-width: 0;
    padding: 14px;
    border: 1px solid var(--border-color);
    border-radius: 11px;
    background: var(--surface-bg);
}

.profile-shell .account-label,
.profile-shell .info-label {
    display: block;
    margin-bottom: 7px;
    color: var(--text-muted);
    font-size: 10px;
    font-weight: 800;
}

.profile-shell .account-value,
.profile-shell .info-value {
    display: block;
    margin: 0;
    color: var(--text-main);
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
    white-space: pre-line;
}

.profile-shell .details-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 12px;
}

.profile-shell .info-item {
    padding: 15px;
    transition: .2s;
}

.profile-shell .info-item:hover {
    border-color: var(--accent-border);
    background: var(--accent-soft);
}

.profile-shell .access-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 15px;
    color: var(--text-main);
    font-size: 12px;
    line-height: 1.7;
}

.profile-shell .access-check {
    width: 23px;
    height: 23px;
    min-width: 23px;
    display: grid;
    place-items: center;
    border-radius: 7px;
    background: #dcfce7;
    color: #15803d;
    font-weight: 800;
}

.profile-shell .access-note,
.profile-shell .security-note {
    padding: 14px;
    border: 1px solid var(--accent-border);
    border-radius: 11px;
    background: var(--accent-soft);
    color: var(--accent-text);
    font-size: 11px;
    line-height: 1.8;
}

.profile-shell .access-note {
    margin-top: 17px;
}

.profile-shell .bio-box {
    padding: 16px;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    background: var(--surface-bg);
    color: var(--text-main);
    font-size: 12px;
    line-height: 1.8;
    overflow-wrap: anywhere;
    white-space: pre-line;
}

.profile-shell .security-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 12px;
}

.profile-shell .security-note:last-child {
    margin-bottom: 0;
}

.profile-shell .security-icon {
    flex-shrink: 0;
    font-size: 18px;
}

.profile-shell .profile-edit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 9px;
    background: var(--accent);
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: 750;
    transition: .2s;
}

.profile-shell .profile-edit:hover {
    background: var(--accent-dark);
    color: white;
    transform: translateY(-1px);
}

.profile-shell .status-active,
.profile-shell .status-pending {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.profile-shell .status-active { color: #15803d; }
.profile-shell .status-pending { color: #b7791f; }

.profile-shell .status-active span,
.profile-shell .status-pending span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.profile-shell .status-active span { background: #22c55e; }
.profile-shell .status-pending span { background: #eab308; }

.profile-shell .profile-footer {
    padding: 20px 0 5px;
    color: var(--text-muted);
    font-size: 11px;
    text-align: center;
}

.profile-shell .profile-alert {
    padding: 13px 16px;
    border-radius: 11px;
    font-size: 12px;
    line-height: 1.7;
}

.profile-shell .profile-alert.success {
    background: #e8f8ef;
    color: #166534;
}

.profile-shell .profile-alert.error {
    background: #fff1f2;
    color: #9f1239;
}

html[data-theme="dark"] .profile-shell {
    --page-bg: #0f172a;
    --card-bg: #1e293b;
    --surface-bg: #172337;
    --text-main: #e2e8f0;
    --text-muted: #94a3b8;
    --border-color: #334155;
}

html[data-theme="dark"] .profile-shell .panel-title,
html[data-theme="dark"] .profile-shell .page-title {
    color: #f1f5f9;
}

html[data-theme="dark"] .profile-shell .info-item:hover {
    background: #1d304b;
}

html[data-theme="dark"] .profile-shell .access-item {
    color: #cbd5e1;
}

html[data-theme="dark"] .profile-shell .access-note,
html[data-theme="dark"] .profile-shell .security-note {
    background: #172554;
    border-color: #334155;
    color: #bfdbfe;
}

html[data-theme="dark"] .profile-shell.role-guru .access-note,
html[data-theme="dark"] .profile-shell.role-guru .security-note {
    background: #123b3b;
    border-color: #24615b;
    color: #b8eee4;
}

html[data-theme="dark"] .profile-shell .settings-link {
    background: #263b59;
    color: #bfdbfe;
}

html[data-theme="dark"] .profile-shell .bio-box {
    background: #172337;
    border-color: #334155;
    color: #cbd5e1;
}

@media(max-width:1050px) {
    .profile-shell .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-shell .profile-column:first-child {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width:768px) {
    .profile-shell .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-shell .profile-column:first-child {
        grid-template-columns: 1fr;
    }

    .profile-shell .profile-banner {
        padding: 24px;
    }

    .profile-shell .profile-photo,
    .profile-shell .profile-initial {
        width: 85px;
        height: 85px;
        min-width: 85px;
    }

    .profile-shell .banner-label {
        display: none;
    }
}

@media(max-width:550px) {
    .profile-shell .profile-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-shell .profile-banner {
        padding: 22px 19px;
    }

    .profile-shell .profile-banner h2 {
        font-size: 21px;
    }

    .profile-shell .page-title {
        font-size: 22px;
    }

    .profile-shell .details-grid {
        grid-template-columns: 1fr;
    }

    .profile-shell .panel {
        padding: 18px;
    }
}

/* PENYESUAIAN TEMA GELAP MURID */
html[data-theme="dark"] .profile-shell.role-murid {
    --page-bg: #0f172a;
    --card-bg: #1e293b;
    --surface-bg: #172337;
    --text-main: #e2e8f0;
    --text-muted: #94a3b8;
    --border-color: #334155;
}

html[data-theme="dark"] .profile-shell.role-murid .panel-title,
html[data-theme="dark"] .profile-shell.role-murid .page-title {
    color: #f1f5f9;
}

html[data-theme="dark"] .profile-shell.role-murid .info-item:hover {
    background: #1d304b;
}

html[data-theme="dark"] .profile-shell.role-murid .access-item {
    color: #cbd5e1;
}

html[data-theme="dark"] .profile-shell.role-murid .access-note,
html[data-theme="dark"] .profile-shell.role-murid .security-note {
    background: #172554;
    border-color: #334155;
    color: #bfdbfe;
}

html[data-theme="dark"] .profile-shell.role-murid .settings-link {
    background: #263b59;
    color: #bfdbfe;
}

html[data-theme="dark"] .profile-shell.role-murid .bio-box {
    background: #172337;
    border-color: #334155;
    color: #cbd5e1;
}
</style>