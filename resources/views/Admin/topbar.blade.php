<style>
    :root {
        --navy: #123f70;
        --blue: #087bc5;
        --border: #dcecf9;
    }

    .topbar {
        min-height: 74px;
        padding: 0 2.2%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: rgba(255, 255, 255, .98);
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .topbar .brand {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 260px;
        flex-shrink: 0;
        text-decoration: none;
    }

    .topbar .brand img {
        width: 42px;
        height: 42px;
        object-fit: contain;
    }

    .topbar .brand-name {
        font-size: 13px;
        font-weight: 800;
        color: var(--navy);
        line-height: 1.4;
        white-space: nowrap;
    }

    .topbar .brand-sub {
        font-size: 10px;
        color: #6f91b3;
    }

    .topbar .main-nav {
        height: 74px;
        display: flex;
        align-items: stretch;
        justify-content: center;
        gap: 3px;
        flex: 1;
    }

    .topbar .nav-item {
        position: relative;
        display: flex;
        align-items: center;
    }

    .topbar .nav-link {
        height: 100%;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: none;
        border-bottom: 3px solid transparent;
        background: transparent;
        color: #234c73;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
        text-decoration: none;
    }

    .topbar .nav-link:hover {
        color: var(--blue);
        background: #f7fbff;
    }

    .topbar .nav-link.active {
        color: var(--blue);
        font-weight: 700;
        border-bottom-color: var(--blue);
    }

    .topbar .dropdown {
        display: block;
        position: absolute;
        top: calc(100% - 1px);
        left: 0;
        min-width: 235px;
        padding: 7px;
        background: #fff;
        border: 1px solid #e0edf8;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(23, 75, 119, .14);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(8px);
        transition: opacity .2s ease, transform .2s ease, visibility .2s ease;
        z-index: 110;
    }

    .topbar .nav-item.open .dropdown {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

    .topbar .dropdown a {
        display: flex;
        align-items: center;
        padding: 11px 13px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.5;
        color: #315b80;
        text-decoration: none;
        transition: .2s ease;
    }

    .topbar .dropdown a:hover {
        background: #edf7ff;
        color: var(--blue);
        padding-left: 17px;
    }

    .topbar .top-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 15px;
        flex-shrink: 0;
    }

    .topbar .notification {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 50%;
        background: transparent;
        font-size: 21px;
        color: #315b80;
        position: relative;
        cursor: pointer;
    }

    .topbar .notification:hover {
        background: #eff8ff;
    }

    .topbar .notification:after {
        content: '';
        position: absolute;
        right: 5px;
        top: 4px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
    }

    .topbar .profile {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 12px;
        font-weight: 600;
        color: var(--navy);
        white-space: nowrap;
    }

    .topbar .avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #e3f3ff;
        color: var(--blue);
        font-size: 18px;
    }

    .topbar .mobile-toggle {
        display: none;
        border: 0;
        background: #eef7ff;
        color: var(--blue);
        padding: 8px 10px;
        border-radius: 9px;
        font-size: 18px;
        cursor: pointer;
    }

    @media(max-width:1150px) {
        .topbar .brand {
            min-width: 210px;
        }

        .topbar .nav-link {
            padding: 0 10px;
            font-size: 11px;
        }
    }

    @media(max-width:850px) {
        .topbar {
            min-height: 70px;
            height: auto;
            flex-wrap: wrap;
            padding: 12px 16px;
            gap: 10px;
        }

        .topbar .mobile-toggle {
            display: block;
        }

        .topbar .main-nav {
            display: none;
            order: 4;
            width: 100%;
            height: auto;
            flex: 0 0 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 3px;
        }

        .topbar .main-nav.show {
            display: flex;
        }

        .topbar .nav-item {
            display: block;
            width: 100%;
        }

        .topbar .nav-link {
            height: 43px;
            width: 100%;
            justify-content: space-between;
            padding: 0 13px;
            border-radius: 8px;
        }

        .topbar .nav-link.active {
            border-bottom: 0;
            background: #eff8ff;
        }

        .topbar .dropdown {
            position: static;
            width: calc(100% - 12px);
            min-width: 0;
            margin: 3px 0 8px 12px;
            box-shadow: none;
            background: #f7fbff;
            border-color: #e7f1fa;
            transform: none;
        }

        .topbar .nav-item.open .dropdown {
            transform: none;
        }

        .topbar .brand {
            min-width: 0;
        }

        .topbar .top-actions {
            margin-left: auto;
        }
    }

    @media(max-width:480px) {
        .topbar .brand-name {
            font-size: 11px;
        }

        .topbar .brand-sub {
            font-size: 8px;
        }

        .topbar .brand img {
            width: 35px;
            height: 35px;
        }

        .topbar .profile-name {
            display: none;
        }
    }

    /* =========================================
   DROPDOWN PROFILE ADMIN
========================================= */

    .topbar .profile-menu {
        position: relative;
    }

    .topbar .profile-trigger {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 7px 10px;
        border: none;
        border-radius: 10px;
        background: transparent;
        cursor: pointer;
        color: var(--navy);
        transition: .2s ease;
    }

    .topbar .profile-trigger:hover,
    .topbar .profile-menu.open .profile-trigger {
        background: #eff8ff;
    }

    .topbar .profile-arrow {
        font-size: 12px;
        transition: transform .2s ease;
    }

    .topbar .profile-menu.open .profile-arrow {
        transform: rotate(180deg);
    }

    .topbar .profile-dropdown {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 220px;
        padding: 8px;
        background: #fff;
        border: 1px solid #e0edf8;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(23, 75, 119, .14);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(8px);
        transition: .2s ease;
        z-index: 120;
    }

    .topbar .profile-menu.open .profile-dropdown {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

    .topbar .profile-info {
        padding: 11px 12px;
        border-bottom: 1px solid #e8f1f9;
        margin-bottom: 6px;
    }

    .topbar .profile-info strong {
        display: block;
        color: var(--navy);
        font-size: 12px;
        font-weight: 700;
    }

    .topbar .profile-info span {
        display: block;
        margin-top: 4px;
        color: #7b96af;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .topbar .logout-button {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 11px 12px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #dc3545;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: .2s ease;
    }

    .topbar .logout-button:hover {
        background: #fff0f1;
    }
</style>

<header class="topbar">
    <a class="brand" href="{{ route('dashboardAdminNew') }}">
        <img src="{{ asset('assets/images/logopln.png') }}" alt="Logo PLN" onerror="this.style.display='none'">

        <div>
            <div class="brand-name">
                SELF ASSESMENT, MATURITY LEVEL & KPI STREAM SCM
            </div>
            <div class="brand-sub">
                PLN Nusantara Power Services
            </div>
        </div>
    </a>

    <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Buka navigasi">
        ☰
    </button>

    <nav class="main-nav" id="mainNav">

        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboardAdminNew') ? 'active' : '' }}"
                href="{{ route('dashboardAdminNew') }}">
                Dashboard
            </a>
        </div>

        <div class="nav-item has-dropdown">
            <button class="nav-link {{ request()->routeIs('manajemenUnit.*') ? 'active' : '' }}" type="button">
                Manajemen
            </button>

            <div class="dropdown">
                <a href="{{ route('manajemenUnit.index') }}">
                    Manajemen Unit
                </a>
            </div>
        </div>

        <div class="nav-item has-dropdown">
            <button
                class="nav-link {{ request()->routeIs('dashboardVerifikasiML', 'dashboardVerifikasiKPI') ? 'active' : '' }}"
                type="button">
                Verifikasi
            </button>

            <div class="dropdown">
                <a href="{{ route('dashboardVerifikasiML') }}"
                    class="{{ request()->routeIs('dashboardVerifikasiML') ? 'active' : '' }}">
                    Verifikasi Maturity Level & KPI
                </a>

                {{-- <a href="{{ route('dashboardVerifikasiKPI') }}"
                    class="{{ request()->routeIs('dashboardVerifikasiKPI') ? 'active' : '' }}">
                    Verifikasi Key Performance Indicator (KPI)
                </a> --}}
            </div>
        </div>

        <div class="nav-item has-dropdown">
            <button class="nav-link" type="button">
                Analisis
            </button>

            <div class="dropdown">
                <a href="{{ route('dashboardAdminNew') }}#analisis-unit">
                    Analisis Keseluruhan
                </a>

                <a href="{{ route('dashboardAdminNew') }}#analisis-unit">
                    Analisis per Unit
                </a>

                <a href="{{ route('dashboardAdminNew') }}#tren-penilaian">
                    Perbandingan Semester
                </a>
            </div>
        </div>

        <div class="nav-item">
            <a class="nav-link" href="{{ route('dashboardAdminNew') }}#riwayat">
                Riwayat
            </a>
        </div>

    </nav>

    <div class="top-actions">
        <button class="notification" type="button" title="Notifikasi">
            ♧
        </button>

        <div class="profile-menu">

            <button type="button" class="profile-trigger" id="profileTrigger" aria-expanded="false"
                aria-haspopup="true">

                <div class="avatar">♙</div>

                <span class="profile-name">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>

                <span class="profile-arrow">⌄</span>

            </button>

            <div class="profile-dropdown">

                <div class="profile-info">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>

                    <span>{{ auth()->user()->email ?? '-' }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        <span>↪</span>
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </div>
</header>

<script>
    (() => {

        const topbar = document.querySelector('.topbar');

        if (!topbar || topbar.dataset.initialized === 'true') {
            return;
        }

        topbar.dataset.initialized = 'true';

        const nav = topbar.querySelector('#mainNav');
        const mobileToggle = topbar.querySelector('#mobileToggle');

        const dropdownItems = topbar.querySelectorAll('.has-dropdown');

        const profileMenu = topbar.querySelector('.profile-menu');
        const profileTrigger = topbar.querySelector('#profileTrigger');

        // =========================================
        // MENU MOBILE
        // =========================================

        mobileToggle?.addEventListener('click', (e) => {

            e.stopPropagation();

            nav?.classList.toggle('show');

        });

        // =========================================
        // DROPDOWN NAVIGASI
        // =========================================

        dropdownItems.forEach(item => {

            const button = item.querySelector('button');

            button?.setAttribute('aria-expanded', 'false');

            button?.addEventListener('click', (e) => {

                e.stopPropagation();

                const isAlreadyOpen = item.classList.contains('open');

                // Tutup dropdown lainnya.
                dropdownItems.forEach(otherItem => {

                    otherItem.classList.remove('open');

                    otherItem.querySelector('button')
                        ?.setAttribute('aria-expanded', 'false');

                });

                profileMenu?.classList.remove('open');

                profileTrigger?.setAttribute('aria-expanded', 'false');

                // Buka dropdown yang dipilih.
                if (!isAlreadyOpen) {

                    item.classList.add('open');

                    button.setAttribute('aria-expanded', 'true');

                }

            });

        });

        // =========================================
        // DROPDOWN PROFILE
        // =========================================

        profileTrigger?.addEventListener('click', (e) => {

            e.stopPropagation();

            const isAlreadyOpen = profileMenu.classList.contains('open');

            // Tutup dropdown navigasi.
            dropdownItems.forEach(item => {

                item.classList.remove('open');

                item.querySelector('button')
                    ?.setAttribute('aria-expanded', 'false');

            });

            // Toggle dropdown profil.
            profileMenu.classList.toggle('open', !isAlreadyOpen);

            profileTrigger.setAttribute(
                'aria-expanded',
                String(!isAlreadyOpen)
            );

        });

        // =========================================
        // KLIK DI LUAR DROPDOWN
        // =========================================

        document.addEventListener('click', (e) => {

            if (!e.target.closest('.topbar .has-dropdown')) {

                dropdownItems.forEach(item => {

                    item.classList.remove('open');

                    item.querySelector('button')
                        ?.setAttribute('aria-expanded', 'false');

                });

            }

            if (!e.target.closest('.topbar .profile-menu')) {

                profileMenu?.classList.remove('open');

                profileTrigger?.setAttribute('aria-expanded', 'false');

            }

            if (!e.target.closest('.topbar')) {

                nav?.classList.remove('show');

            }

        });

        // =========================================
        // TOMBOL ESCAPE
        // =========================================

        document.addEventListener('keydown', (e) => {

            if (e.key === 'Escape') {

                dropdownItems.forEach(item => {

                    item.classList.remove('open');

                    item.querySelector('button')
                        ?.setAttribute('aria-expanded', 'false');

                });

                profileMenu?.classList.remove('open');

                profileTrigger?.setAttribute('aria-expanded', 'false');

                nav?.classList.remove('show');

            }

        });

        // =========================================
        // KLIK LINK NAVIGASI
        // =========================================

        topbar.querySelectorAll('.dropdown a').forEach(link => {

            link.addEventListener('click', () => {

                dropdownItems.forEach(item => {
                    item.classList.remove('open');
                });

                nav?.classList.remove('show');

            });

        });

    })();
</script>
