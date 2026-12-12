@php
    $role = auth()->user()->role ?? '';
    $active = $active ?? '';

    $isAdmin = $role === 'admin';
    $isGuru = $role === 'guru';
    $isMurid = $role === 'murid';

    $isSiswaMenu = request('role') === 'murid';
    $isGuruMenu = request('role') === 'guru';

    $violationActive = request()->is('admin/pelanggaran*');

    $feedbackActive = $active === 'saran-sarana'
        || request()->routeIs('admin.saran-sarana.*');

    $managementActive = $active === 'users'
    || $isSiswaMenu
    || $isGuruMenu
    || request()->routeIs('admin.kelas-jurusan.*')
    || request()->routeIs('admin.password-recovery.*');

   $surveyMenuActive = in_array($active, [
    'surveys', 'questions', 'results', 'periods',
    'rekap-penilaian', 'categories'
]) || request()->routeIs(
    'admin.kategori-survei.*',
    'admin.rekap-penilaian.*'
);

    $reportMenuActive = in_array($active, [
        'reports', 'monitoring', 'respondents', 'violations'
    ]) || $violationActive
        || request()->routeIs('admin.reports.*')
        || request()->routeIs('admin.monitoring.*')
        || request()->routeIs('admin.respondents.*')
        || request()->routeIs('admin.activity-logs.*');

    $mainMenuActive = $active === 'statistik'
        || $surveyMenuActive
        || request()->routeIs('admin.statistik')
        || request()->routeIs('surveys.trash');
@endphp

@if($isAdmin || $isGuru)
    <link rel="stylesheet" href="{{ asset('css/guru-theme.css') }}">
    <script src="{{ asset('js/guru-theme.js') }}" defer></script>
@endif

<style>
:root {
    --sidebar-width: 255px;
    --sidebar-bg: #102b50;
    --sidebar-hover: #1b416e;
    --sidebar-active: #2563eb;
    --sidebar-text: #dce9fa;
    --sidebar-muted: #91a9c9;
}

* {
    box-sizing: border-box;
}

.sidebar {
    position: fixed;
    inset: 0 auto 0 0;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    width: var(--sidebar-width);
    height: 100vh;
    height: 100dvh;
    padding: 20px 15px 14px;
    overflow: hidden;
    color: white;
    background:
        radial-gradient(ellipse at top left, rgba(59,130,246,.2), transparent 48%),
        linear-gradient(180deg, #102b50, #08182e);
    border-right: 1px solid rgba(255,255,255,.07);
    transition: width .25s ease, transform .25s ease;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 5px 8px 22px;
    flex-shrink: 0;
}

.brand-logo {
    width: 47px;
    height: 47px;
    object-fit: contain;
    padding: 5px;
    border-radius: 13px;
    background: white;
}

.brand-text {
    color: white;
    font-size: 20px;
    font-weight: 800;
}

.brand-text span {
    color: #60a5fa;
}

.brand-text small {
    display: block;
    margin-top: 3px;
    color: #a9beda;
    font-size: 9px;
    font-weight: 500;
}

.sidebar-menu-area {
    display: flex;
    flex: 1;
    min-height: 0;
    flex-direction: column;
}

.sidebar-scroll {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 3px;
}

.sidebar-scroll::-webkit-scrollbar {
    width: 4px;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.2);
    border-radius: 10px;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.menu-title,
.menu-group-toggle {
    margin: 19px 11px 9px;
    color: var(--sidebar-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 46px;
    padding: 8px 11px;
    border: 1px solid transparent;
    border-radius: 11px;
    color: var(--sidebar-text);
    font-size: 13px;
    text-decoration: none;
    transition: .2s ease;
}

.menu-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 10px;
    background: rgba(255,255,255,.09);
    font-size: 17px;
}

.menu a:hover {
    color: white;
    background: var(--sidebar-hover);
    transform: translateX(2px);
}

.menu a.active {
    color: white;
    background: linear-gradient(120deg, #2563eb, #3b82f6);
    border-color: rgba(255,255,255,.15);
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(37,99,235,.25);
}

.menu a.active .menu-icon {
    background: rgba(255,255,255,.2);
}

/* Dropdown */
.menu-group {
    margin-bottom: 5px;
}

.menu-group-toggle {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    min-height: 40px;
    margin: 8px 0 4px;
    padding: 8px 12px;
    border: 0;
    border-radius: 9px;
    color: var(--sidebar-muted);
    background: transparent;
    cursor: pointer;
    text-align: left;
}

.menu-group-toggle:hover,
.menu-group-toggle.open {
    color: white;
    background: rgba(255,255,255,.07);
}

.dropdown-arrow {
    transition: transform .2s ease;
}

.menu-group-toggle.open .dropdown-arrow {
    transform: rotate(180deg);
}

.submenu {
    display: none;
    padding-left: 8px;
}

.submenu.open {
    display: block;
}

/* Bagian akun */
.sidebar-bottom {
    flex-shrink: 0;
    padding-top: 13px;
    border-top: 1px solid rgba(255,255,255,.13);
}

.sidebar-bottom .menu-title {
    margin: 0 11px 9px;
}

.account-link,
.logout-button {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    min-height: 44px;
    padding: 8px 11px;
    margin-bottom: 5px;
    border: 0;
    border-radius: 10px;
    color: var(--sidebar-text);
    background: transparent;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
}

.account-link:hover,
.logout-button:hover {
    color: white;
    background: var(--sidebar-hover);
}

.account-link.active {
    color: white;
    background: var(--sidebar-active);
}

.logout-button {
    color: #fca5a5;
}

.sidebar-bottom form {
    margin: 0;
}

/* Tombol sidebar */
.sidebar-toggle {
    position: fixed;
    top: 18px;
    left: 238px;
    z-index: 1100;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 10px;
    color: white;
    background: #2563eb;
    cursor: pointer;
    transition: left .25s ease;
}

.main {
    min-width: 0;
    margin-left: var(--sidebar-width);
    transition: margin-left .25s ease;
}

.sidebar.is-collapsed {
    width: 76px;
}

.sidebar.is-collapsed .brand-text,
.sidebar.is-collapsed .menu-title,
.sidebar.is-collapsed .menu a,
.sidebar.is-collapsed .menu-group-toggle,
.sidebar.is-collapsed .account-link,
.sidebar.is-collapsed .logout-button {
    font-size: 0;
    white-space: nowrap;
}

.sidebar.is-collapsed .menu a,
.sidebar.is-collapsed .account-link,
.sidebar.is-collapsed .logout-button {
    justify-content: center;
    padding: 5px;
}

.sidebar.is-collapsed .menu-icon {
    font-size: 17px;
}

.sidebar.is-collapsed .submenu {
    display: none;
}

.sidebar.is-collapsed ~ .sidebar-toggle {
    left: 59px;
}

.main.sidebar-collapsed {
    margin-left: 76px;
}

.sidebar-toggle.is-collapsed {
    left: 59px;
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 255px;
    }

    .sidebar.mobile-open {
        transform: translateX(0);
    }

    .main,
    .main.sidebar-collapsed {
        margin-left: 0;
    }

    .sidebar-toggle,
    .sidebar.is-collapsed ~ .sidebar-toggle {
        left: 15px;
    }

    .sidebar.is-collapsed {
        width: 255px;
    }
}

/* Penyempurnaan tampilan sidebar */
.sidebar {
    background:
        radial-gradient(ellipse at 15% 0%,rgba(59,130,246,.22),transparent 38%),
        radial-gradient(ellipse at 90% 100%,rgba(37,99,235,.12),transparent 35%),
        linear-gradient(180deg,#0c2346 0%,#081a35 100%);
    box-shadow:8px 0 28px rgba(8,26,53,.08);
}
.brand { padding:7px 8px 23px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:8px; }
.brand-logo { width:49px;height:49px;border-radius:15px;box-shadow:0 5px 14px rgba(0,0,0,.12); }
.brand-text { letter-spacing:-.35px; }
.menu { gap:6px; }
.menu-title,.menu-group-toggle { letter-spacing:1.15px; }
.menu a { min-height:48px;border-radius:13px;font-weight:600; }
.menu-icon { width:36px;height:36px;border:1px solid rgba(255,255,255,.055);background:rgba(255,255,255,.075); }
.menu a.active { background:linear-gradient(115deg,#1760df,#347cf1);box-shadow:0 8px 20px rgba(37,99,235,.28); }
.menu-group-toggle { border-radius:11px; }
.submenu { padding-left:7px;border-left:1px solid rgba(148,163,184,.2);margin-left:8px; }
.sidebar-bottom { padding:15px 3px 3px;background:linear-gradient(180deg,transparent,rgba(3,12,28,.18)); }
.account-link,.logout-button { min-height:47px;border-radius:12px;font-weight:600; }
.logout-button { justify-content:center;margin-top:8px;border:1px solid rgba(248,113,113,.2);background:rgba(239,68,68,.07); }
.logout-button:hover { background:rgba(239,68,68,.15); }
.sidebar-toggle { width:39px;height:39px;border-radius:12px;box-shadow:0 6px 16px rgba(37,99,235,.22); }
@media(max-width:768px) { .sidebar { box-shadow:14px 0 35px rgba(2,6,23,.25); } }

</style>

<aside class="sidebar {{ $isMurid ? 'sidebar-murid' : '' }}" id="mainSidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-smaknis.png') }}"
             alt="Logo SMAKNIS" class="brand-logo">

        <div class="brand-text">
            SMAK<span>NIS</span>
            <small>Sistem Informasi Survei Sekolah</small>
        </div>
    </div>

    <div class="sidebar-menu-area">
        <div class="sidebar-scroll">
            <nav class="menu">

                @if($isAdmin)

                    <a href="{{ url('/admin') }}"
                       class="{{ request()->is('admin') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>Dashboard Admin
                    </a>

                    <div class="menu-group">
                        <button type="button"
                                class="menu-group-toggle {{ $mainMenuActive ? 'open' : '' }}">
                            MENU UTAMA <span class="dropdown-arrow">⌄</span>
                        </button>
                        <div class="submenu {{ $mainMenuActive ? 'open' : '' }}">
                            <a href="{{ route('admin.statistik') }}"
                               class="{{ request()->routeIs('admin.statistik') ? 'active' : '' }}">
                                <span class="menu-icon">▥</span>Statistik
                            </a>
                            <a href="{{ route('surveys.trash') }}"
                               class="{{ request()->routeIs('surveys.trash') ? 'active' : '' }}">
                                <span class="menu-icon">♻</span>Pemulihan Data
                            </a>
                        </div>
                    </div>

                    <div class="menu-group">
                        <button type="button"
                                class="menu-group-toggle {{ $managementActive ? 'open' : '' }}">
                            MANAJEMEN DATA <span class="dropdown-arrow">⌄</span>
                        </button>
                        <div class="submenu {{ $managementActive ? 'open' : '' }}">
                            <a href="{{ url('/admin/users') }}"
                               class="{{ $active === 'users' && !$isSiswaMenu && !$isGuruMenu ? 'active' : '' }}">
                                <span class="menu-icon">♟</span>Manajemen Pengguna
                            </a>
                            <a href="{{ url('/admin/users?role=murid') }}"
                               class="{{ $isSiswaMenu ? 'active' : '' }}">
                                <span class="menu-icon">♙</span>Data Siswa
                            </a>
                            <a href="{{ route('admin.kelas-jurusan') }}"
                               class="{{ request()->routeIs('admin.kelas-jurusan.*') ? 'active' : '' }}">
                                <span class="menu-icon">🏫</span>Kelas & Jurusan
                            </a>
                            <a href="{{ url('/admin/users?role=guru') }}"
                               class="{{ $isGuruMenu ? 'active' : '' }}">
                                <span class="menu-icon">♟</span>Data Guru
                            </a>

                            <a href="{{ route('admin.password-recovery.index') }}"
   class="{{ request()->routeIs('admin.password-recovery.*') ? 'active' : '' }}">
    <span class="menu-icon">🔐</span>Permintaan Reset Kata Sandi
</a>

                        </div>
                    </div>

                    <div class="menu-group">
                        <button type="button"
                                class="menu-group-toggle {{ $surveyMenuActive ? 'open' : '' }}">
                            PENGELOLAAN SURVEI <span class="dropdown-arrow">⌄</span>
                        </button>
                        <div class="submenu {{ $surveyMenuActive ? 'open' : '' }}">
                            <a href="{{ route('surveys.index', ['menu' => 'data']) }}"
                               class="{{ $active === 'surveys' ? 'active' : '' }}">
                                <span class="menu-icon">▤</span>Data Survei
                            </a>
                            <a href="{{ route('admin.kategori-survei') }}"
                               class="{{ request()->routeIs('admin.kategori-survei.*') || $active === 'categories' ? 'active' : '' }}">
                                <span class="menu-icon">▦</span>Kategori Survei
                            </a>

                            <a href="{{ route('admin.rekap-penilaian.index') }}"
                                class="{{ request()->routeIs('admin.rekap-penilaian.*') ? 'active' : '' }}">
                                 <span class="menu-icon">♙</span>Rekap Penilaian Siswa
                            </a>
                        </div>
                    </div>

                    <div class="menu-group">
                        <button type="button"
                                class="menu-group-toggle {{ $reportMenuActive || $feedbackActive ? 'open' : '' }}">
                            LAPORAN & MASUKAN <span class="dropdown-arrow">⌄</span>
                        </button>
                        <div class="submenu {{ $reportMenuActive || $feedbackActive ? 'open' : '' }}">
                            <a href="{{ route('admin.reports.index') }}"
                               class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                                <span class="menu-icon">▧</span>Laporan
                            </a>
                            <a href="{{ route('admin.activity-logs.index') }}"
                               class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                                <span class="menu-icon">◷</span>Log Aktivitas
                            </a>
                            <a href="{{ route('admin.saran-sarana.index') }}"
                               class="{{ $feedbackActive ? 'active' : '' }}">
                                <span class="menu-icon">💬</span>Saran & Sarana
                            </a>
                            <a href="{{ url('/admin/pelanggaran') }}"
                               class="{{ $violationActive ? 'active' : '' }}">
                                <span class="menu-icon">⚠</span>Pelanggaran Siswa
                            </a>
                        </div>
                    </div>

               

@elseif($isGuru)

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ url('/guru') }}"
       class="{{ request()->is('guru') ? 'active' : '' }}">
        <span class="menu-icon">⌂</span>Dashboard
    </a>

    <div class="menu-title">SURVEI</div>

    <a href="{{ route('surveys.index', ['menu' => 'data']) }}"
       class="{{ request()->routeIs('surveys.index') && request('menu') === 'data' ? 'active' : '' }}">
        <span class="menu-icon">▤</span>Survei Pembelajaran
    </a>

    <a href="{{ route('guru.rekap-penilaian.index') }}"
       class="{{ request()->routeIs('guru.rekap-penilaian.*') ? 'active' : '' }}">
        <span class="menu-icon">♙</span>Rekap Penilaian Siswa
    </a>
    
<a href="{{ route('saran-sarana.create') }}"
   class="menu-item {{ request()->routeIs('saran-sarana.create') ? 'active' : '' }}">
    <span class="menu-icon">✉</span>
    <span>Saran & Sarana</span>
</a>



                @elseif($isMurid)

                    <div class="menu-title">MENU UTAMA</div>
                    <a href="{{ url('/murid') }}"
                       class="{{ request()->is('murid') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>Dashboard Siswa
                    </a>

                    <div class="menu-title">SURVEI & MASUKAN</div>
                    <a href="{{ route('murid.surveys.index') }}"
                       class="{{ request()->routeIs('murid.surveys.index') || request()->routeIs('murid.surveys.show') ? 'active' : '' }}">
                        <span class="menu-icon">▤</span>Daftar Survei
                    </a>
                    <a href="{{ route('murid.surveys.history') }}"
                       class="{{ request()->routeIs('murid.surveys.history') ? 'active' : '' }}">
                        <span class="menu-icon">◷</span>Riwayat Survei
                    </a>
                    <a href="{{ route('saran-sarana.create') }}"
                       class="{{ request()->routeIs('saran-sarana.*') ? 'active' : '' }}">
                        <span class="menu-icon">💬</span>Saran & Sarana
                    </a>

                @endif

            </nav>
        </div>
    </div>

    
<div class="sidebar-bottom">
    <div class="menu-title">AKUN</div>

    @if($isAdmin)
        <a href="{{ route('admin.profile') }}"
           class="account-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>Profil
        </a>

        <a href="{{ route('admin.profile.setting') }}"
           class="account-link {{ request()->routeIs('admin.profile.setting') ? 'active' : '' }}">
            <span class="menu-icon">⚙</span>Pengaturan
        </a>

    
@elseif($isGuru)
    <a href="{{ route('guru.profile') }}"
       class="account-link {{ request()->routeIs('guru.profile') ? 'active' : '' }}">
        <span class="menu-icon">♙</span>Profil
    </a>

    <a href="{{ route('guru.profile.setting') }}"
       class="account-link {{ request()->routeIs('guru.profile.setting') ? 'active' : '' }}">
        <span class="menu-icon">⚙</span>Pengaturan Profil
    </a>

    @elseif($isMurid)
        <a href="{{ route('murid.profile.edit') }}"
           class="account-link {{ request()->routeIs('murid.profile.*') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>Profil Siswa
        </a>
    @endif


        @if($isAdmin || $isGuru)
            <button type="button" class="guru-theme-button" id="guruThemeToggle">
                <span class="guru-theme-icon" id="guruThemeIcon">☾</span>
                <span id="guruThemeLabel">Mode Gelap</span>
            </button>
        @endif

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                <span class="menu-icon">↪</span>Logout
            </button>
        </form>
    </div>
</aside>

<button type="button" class="sidebar-toggle" id="sidebarToggle"
        aria-label="Tampilkan atau sembunyikan sidebar">☰</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.menu-group-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const submenu = button.nextElementSibling;
            if (!submenu) return;

            const isOpen = submenu.classList.toggle('open');
            button.classList.toggle('open', isOpen);
        });
    });

    const sidebar = document.getElementById('mainSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const main = document.querySelector('.main');

    if (sidebar && toggle) {
        toggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
                return;
            }

            const collapsed = sidebar.classList.toggle('is-collapsed');
            toggle.classList.toggle('is-collapsed', collapsed);

            if (main) {
                main.classList.toggle('sidebar-collapsed', collapsed);
            }

            toggle.textContent = collapsed ? '☰' : '✕';
        });
    }
});
</script>

@include('components.notifikasi')