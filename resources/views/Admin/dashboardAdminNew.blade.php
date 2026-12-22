<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Baru | ML SCM App</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --navy: #123f70;
            --blue: #087bc5;
            --blue2: #159fe0;
            --cyan: #27c4e8;
            --text: #244f77;
            --muted: #7896b4;
            --border: #dcecf9;
            --bg: #eaf6ff;
            --green: #10b981;
            --purple: #6555ed
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: var(--bg);
            min-height: 100vh
        }

        button,
        select {
            font: inherit
        }

        a {
            text-decoration: none;
            color: inherit
        }

        /* =========================
   TOPBAR
========================= */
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

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 260px;
            flex-shrink: 0;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 13px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.4;
            white-space: nowrap;
        }

        .brand-sub {
            font-size: 10px;
            color: #6f91b3;
        }

        /* NAVIGASI */
        .main-nav {
            height: 74px;
            display: flex;
            align-items: stretch;
            justify-content: center;
            gap: 3px;
            flex: 1;
        }

        .nav-item {
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-link {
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
        }

        .nav-link:hover {
            color: var(--blue);
            background: #f7fbff;
        }

        .nav-link.active {
            color: var(--blue);
            font-weight: 700;
            border-bottom-color: var(--blue);
        }

        /* .chevron {
            font-size: 11px;
            transition: transform .2s ease;
        } */

        /* .nav-item.open .chevron {
            transform: rotate(180deg);
        } */

        /* =========================
   DROPDOWN
========================= */
        .dropdown {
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
            transition: opacity .2s ease,
                transform .2s ease,
                visibility .2s ease;

            z-index: 110;
        }

        .nav-item.open .dropdown {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .dropdown a {
            display: flex;
            align-items: center;

            padding: 11px 13px;
            border-radius: 8px;

            font-size: 11px;
            font-weight: 500;
            line-height: 1.5;

            color: #315b80;
            transition: .2s ease;
        }

        .dropdown a:hover {
            background: #edf7ff;
            color: var(--blue);
            padding-left: 17px;
        }

        /* =========================
   TOP ACTIONS
========================= */
        .top-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 13px;
            flex-shrink: 0;
        }

        .notification {
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: transparent;
            font-size: 20px;
            color: #315b80;
            position: relative;
            cursor: pointer;
        }

        .notification:hover {
            background: #eff8ff;
        }

        .notification:after {
            content: '';
            position: absolute;
            right: 5px;
            top: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
            white-space: nowrap;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e3f3ff;
            color: var(--blue);
            font-size: 18px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 15px
        }

        .notification {
            width: 38px;
            height: 38px;
            border: 0;
            background: transparent;
            font-size: 21px;
            color: #315b80;
            position: relative;
            cursor: pointer
        }

        .notification:after {
            content: '';
            position: absolute;
            right: 5px;
            top: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 600;
            color: var(--navy)
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e3f3ff;
            color: var(--blue);
            font-size: 18px
        }

        /* .page {
            min-height: calc(100vh - 74px);
            padding: 25px 2.5% 42px;
            background: radial-gradient(ellipse at 0 0, #fff 0, transparent 48%), linear-gradient(140deg, #f3faff 0%, #e8f5ff 60%, #e1f2ff 100%)
        } */
        /* BACKGROUND DAN ROBOT */
        .page {
            position: relative;
            isolation: isolate;
            min-height: calc(100vh - 92px);
            padding: 35px 4.3% 65px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 10% 10%, #ffffff 0%, transparent 48%),
                linear-gradient(140deg, #f5fbff 0%, #e6f5ff 55%, #d9f0ff 100%);
        }

        .page::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 0% 45%, #c5efff88, transparent 32%),
                radial-gradient(ellipse at 100% 75%, #a9eaff75, transparent 35%);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 19px
        }

        .page-heading h1 {
            font-size: 27px;
            color: #123f70;
            font-weight: 700
        }

        .page-heading p {
            font-size: 12px;
            color: #6889aa;
            margin-top: 3px
        }

        .period-select,
        .filter-select {
            border: 1px solid #d7e8f7;
            background: #fff;
            border-radius: 22px;
            padding: 10px 14px;
            color: #244f77;
            font-size: 11px;
            outline: none
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 17px
        }

        .stat {
            min-height: 112px;
            padding: 17px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 13px #4e8fc10d
        }

        .stat:after {
            content: '';
            position: absolute;
            width: 115px;
            height: 70px;
            right: -12px;
            bottom: -35px;
            border-radius: 60% 0 0;
            background: #dff2ff
        }

        .stat.green:after {
            background: #d9faf0
        }

        .stat.purple:after {
            background: #eee9ff
        }

        .stat.orange:after {
            background: #fff0d6
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 23px;
            flex-shrink: 0;
            background: #dff3ff;
            color: #078bd0
        }

        .stat.green .stat-icon {
            background: #dcfaf0;
            color: #10a981
        }

        .stat.purple .stat-icon {
            background: #eeeaff;
            color: #705be8
        }

        .stat.orange .stat-icon {
            background: #fff1d9;
            color: #ef9c20
        }

        .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #315e88
        }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: #123f70;
            line-height: 1.35;
            margin-top: 3px
        }

        .stat-note {
            font-size: 10px;
            color: #7896b4;
            margin-top: 3px
        }

        .grid-main {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 13px;
            margin-bottom: 13px
        }

        .grid-bottom {
            display: grid;
            grid-template-columns: 1fr .9fr 1.2fr;
            gap: 13px
        }

        .card {
            background: rgba(255, 255, 255, .96);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 16px 17px;
            box-shadow: 0 4px 14px #4e8fc10d;
            min-width: 0
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid #eaf2f9
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #123f70;
            font-size: 13px;
            font-weight: 700
        }

        .title-icon {
            width: 31px;
            height: 31px;
            border-radius: 10px;
            background: #e4f4ff;
            color: #078bd0;
            display: grid;
            place-items: center;
            font-size: 17px
        }

        .chart-box {
            height: 235px;
            position: relative
        }

        .chart-box.small {
            height: 190px
        }

        .chart-box.radar {
            height: 285px;
            min-width: 0;
            padding: 8px 18px 12px
        }

        .filters {
            display: flex;
            gap: 7px;
            align-items: center
        }

        .filter-select {
            padding: 7px 10px;
            font-size: 10px
        }

        .chart-legend {
            display: flex;
            justify-content: center;
            gap: 16px;
            font-size: 10px;
            color: #55799c;
            margin-top: 5px
        }

        .dot {
            width: 8px;
            height: 8px;
            display: inline-block;
            border-radius: 50%;
            margin-right: 5px
        }

        .unit-score {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
            padding: 10px;
            border-radius: 11px;
            background: #f1f8ff
        }

        .unit-score strong {
            font-size: 22px;
            color: #123f70
        }

        .unit-score span {
            font-size: 10px;
            color: #6d8eae
        }

        .status-good {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #dcfaed;
            color: #078b61;
            font-size: 10px;
            font-weight: 600
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px
        }

        .history-table th {
            text-align: left;
            background: #f0f7ff;
            color: #315e88;
            padding: 9px 7px;
            font-weight: 600
        }

        .history-table td {
            padding: 10px 7px;
            border-bottom: 1px solid #edf3f8;
            color: #426b91
        }

        .history-table tr:last-child td {
            border-bottom: 0
        }

        .muted {
            color: #8aa2ba
        }

        .empty {
            padding: 22px 12px;
            text-align: center;
            color: #819bb5;
            font-size: 11px;
            background: #f7fbff;
            border-radius: 10px
        }

        .btn-link {
            padding: 7px 11px;
            border: 1px solid #d5e8f8;
            border-radius: 18px;
            color: #087bc5;
            font-size: 10px;
            background: #fff
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: #eef7ff;
            color: var(--blue);
            padding: 8px 10px;
            border-radius: 9px;
            font-size: 18px
        }

        @media(max-width:1150px) {
            /* .dashboard {
                padding-left: 3%;
                padding-right: 3%;
            } */

            .brand {
                min-width: 210px
            }

            .nav-link {
                padding: 0 10px;
                font-size: 11px
            }

            .grid-bottom {
                grid-template-columns: 1fr 1fr
            }

            .history-card {
                grid-column: 1/-1
            }
        }

        @media(max-width:850px) {
            /* .dashboard {
                padding: 27px 16px 45px;
            } */

            .topbar {
                min-height: 70px;
                height: auto;
                flex-wrap: wrap;
                padding: 12px 16px;
                gap: 10px;
            }


            .mobile-toggle {
                display: block;
                border: 0;
                background: #eef7ff;
                color: var(--blue);
                padding: 8px 10px;
                border-radius: 9px;
                font-size: 18px;
                cursor: pointer;
            }

            .main-nav {
                display: none;
                order: 4;
                width: 100%;
                height: auto;
                flex: 0 0 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 3px;
            }

            .main-nav.show {
                display: flex;
            }

            .nav-item {
                display: block;
                width: 100%;
            }

            .nav-link {
                height: 43px;
                width: 100%;
                justify-content: space-between;
                padding: 0 13px;
                border-radius: 8px;
            }

            .nav-link.active {
                border-bottom: 0;
                background: #eff8ff;
            }

            .dropdown {
                position: static;
                width: calc(100% - 12px);
                min-width: 0;
                margin: 3px 0 8px 12px;
                box-shadow: none;
                background: #f7fbff;
                border-color: #e7f1fa;
                transform: none;
            }

            .nav-item.open .dropdown {
                transform: none;
            }

            .top-actions {
                margin-left: auto;
            }

            .brand {
                min-width: 0;
            }

            .page {
                padding: 20px 15px
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .grid-main {
                grid-template-columns: 1fr
            }

            .grid-bottom {
                grid-template-columns: 1fr
            }

            .history-card {
                grid-column: auto
            }
        }

        @media(max-width:480px) {
            .brand-name {
                font-size: 11px
            }

            .brand-sub {
                font-size: 8px
            }

            .brand img {
                width: 35px;
                height: 35px
            }

            .profile-name {
                display: none
            }

            .stats {
                grid-template-columns: 1fr
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column
            }

            .page-heading h1 {
                font-size: 23px
            }

            .stat {
                min-height: 95px
            }

            .chart-box {
                height: 210px
            }
        }

        .robot-top {
            position: absolute;
            z-index: -1;
            top: 12px;
            right: 7%;
            width: 280px;
            max-height: 220px;
            object-fit: contain;
            object-position: center;
            opacity: .98;
            pointer-events: none;
            animation: floatRobot 4s ease-in-out infinite;
        }

        .robot-bottom {
            position: absolute;
            z-index: -1;
            left: -75px;
            bottom: -35px;
            width: 270px;
            max-height: 400px;
            object-fit: contain;
            opacity: .38;
            pointer-events: none;
            animation: floatRobot 5s ease-in-out infinite;
        }

        @keyframes floatRobot {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        .robot-top {
            width: 179px;
            right: -8;
            top: 0;
            opacity: .48;
        }

        .robot-bottom {
            width: 145px;
            left: -55px;
            opacity: .2;
        }
    </style>
</head>

<body>
    @include('Admin.topbar')
    <main class="page">
        <!-- Ganti dengan file robot milikmu jika tersedia -->
        <img src="{{ asset('assets/images/robot-pln.png') }}" class="robot-top" alt=""
            onerror="this.style.display='none'">

        <img src="{{ asset('assets/images/robot-pln.png') }}" class="robot-bottom" alt=""
            onerror="this.style.display='none'">
        <section class="page-heading">
            <select class="period-select" aria-label="Periode dashboard">
                <option>Periode data saat ini</option>
            </select>
        </section>

        <section class="stats">
            <article class="stat">
                <div class="stat-icon">▥</div>
                <div>
                    <div class="stat-label">Rata-rata Maturity Level</div>
                    <div class="stat-value">{{ $averageMl !== null ? number_format($averageMl, 2) : '—' }} <small
                            style="font-size:12px;font-weight:500">/ 5.00</small></div>
                    <div class="stat-note">Berdasarkan dokumen bukti yang telah diunggah</div>
                </div>
            </article>
            <article class="stat green">
                <div class="stat-icon">♜</div>
                <div>
                    <div class="stat-label">Rata-rata KPI</div>
                    <div class="stat-value" style="font-size:20px">Belum tersedia</div>
                    <div class="stat-note">Data KPI belum terhubung ke database</div>
                </div>
            </article>
            <article class="stat purple">
                <div class="stat-icon">▦</div>
                <div>
                    <div class="stat-label">Total Unit Aktif</div>
                    <div class="stat-value">{{ $activeUnits->count() }} Unit</div>
                    <div class="stat-note">{{ $units->where('aktif', false)->count() }} unit nonaktif</div>
                </div>
            </article>
            <article class="stat orange">
                <div class="stat-icon">✓</div>
                <div>
                    <div class="stat-label">Unit Terverifikasi</div>
                    <div class="stat-value">{{ $verifiedUnitCount }} / {{ $activeUnits->count() }}</div>
                    <div class="stat-note">Unit dengan seluruh bukti terunggah sudah ditinjau</div>
                </div>
            </article>
        </section>

        <section class="grid-main">
            <article class="card">
                <div class="card-head">
                    <div class="card-title"><span class="title-icon">▥</span>Performa Unit</div>
                    <div class="filters"><span class="filter-select">Maturity Level</span><span
                            class="filter-select">Seluruh Unit</span></div>
                </div>
                @if ($unitChart->whereNotNull('score')->isNotEmpty())
                    <div class="chart-box"><canvas id="unitChart"></canvas></div>
                    <div class="chart-legend"><span><i class="dot" style="background:#78baff"></i>Nilai Maturity
                        Level</span></div>@else<div class="empty">Belum ada data penilaian Maturity Level yang
                        dapat divisualisasikan.</div>
                @endif
            </article>
            <article class="card" id="analisis-unit">
                <div class="card-head">
                    <div class="card-title"><span class="title-icon">◎</span>Spider Chart – Analisis Unit</div>
                    <form method="GET" action="{{ route('dashboardAdminNew') }}"><select class="filter-select"
                            name="unit_id" onchange="this.form.submit()">
                            @foreach ($activeUnits as $unit)
                                <option value="{{ $unit->id }}" @selected($selectedUnit && $selectedUnit->id === $unit->id)>
                                    {{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @if ($selectedUnit && collect($selectedUnitSubAreaScores)->contains(fn($item) => $item['score'] !== null))
                    <div class="chart-box radar"><canvas id="radarChart"></canvas></div>
                    <div class="unit-score">
                        <div><span>Rata-rata ML
                                {{ $selectedUnit->nama_unit }}</span><br><strong>{{ $unitChart->firstWhere('id', $selectedUnit->id)['score'] !== null ? number_format($unitChart->firstWhere('id', $selectedUnit->id)['score'], 2) : '—' }}</strong>
                        </div><span>Nilai dihitung dari kelengkapan unggahan kriteria per sub-area.</span>
                </div>@else<div class="empty">Belum ada nilai sub-area untuk unit ini.</div>
                @endif
            </article>
        </section>

        <section class="grid-bottom" id="tren-penilaian">
            <article class="card">
                <div class="card-head">
                    <div class="card-title"><span class="title-icon">⌁</span>Tren Penilaian Multiyears</div><span
                        class="filter-select">Riwayat periode</span>
                </div>
                <div class="empty">Data snapshot penilaian per tahun/semester belum tersedia. Grafik multiyears akan
                    diaktifkan setelah penyimpanan periode diterapkan.</div>
            </article>
            <article class="card">
                <div class="card-head">
                    <div class="card-title"><span class="title-icon">◉</span>Perbandingan ML & KPI</div>
                </div>
                <div class="empty">Perbandingan belum dapat ditampilkan karena data KPI belum tersedia.</div>
            </article>
            <article class="card history-card" id="riwayat">
                <div class="card-head">
                    <div class="card-title"><span class="title-icon">◷</span>Aktivitas Bukti Terbaru</div><a
                        class="btn-link" href="{{ route('verifikasiMLUnit') }}">Buka verifikasi →</a>
                </div>
                @if ($recentSubmissions->isNotEmpty())
                    <div style="overflow-x:auto">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Unit</th>
                                    <th>Kriteria</th>
                                    <th>Terakhir diperbarui</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentSubmissions as $submission)
                                    <tr>
                                        <td>{{ $submission->unit->nama_unit ?? '—' }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($submission->criterion->nama_kriteria ?? '—', 25) }}
                                        </td>
                                        <td>{{ $submission->updated_at?->format('d/m/Y') ?? '—' }}</td>
                                        <td><span class="status-good"
                                                style="background:{{ $submission->status_verifikasi === 'sesuai' ? '#dcfaed' : ($submission->status_verifikasi === 'tidak_sesuai' ? '#ffe8e8' : '#fff4d9') }};color:{{ $submission->status_verifikasi === 'sesuai' ? '#078b61' : ($submission->status_verifikasi === 'tidak_sesuai' ? '#d64545' : '#a36b0b') }}">{{ ucfirst(str_replace('_', ' ', $submission->status_verifikasi ?? 'menunggu')) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>@else<div class="empty">Belum ada dokumen bukti yang diunggah oleh unit.</div>
                @endif
            </article>
        </section>
    </main>
    <script>
        // =========================
        // NAVIGASI MOBILE
        // =========================
        // const nav = document.getElementById('mainNav');
        // const mobileToggle = document.getElementById('mobileToggle');

        // mobileToggle.addEventListener('click', (e) => {
        //     e.stopPropagation();
        //     nav.classList.toggle('show');
        // });

        // =========================
        // DROPDOWN NAVIGASI
        // =========================
        // const dropdownItems = document.querySelectorAll('.has-dropdown');

        // dropdownItems.forEach(item => {
        //     const button = item.querySelector('button');

        //     button.setAttribute('aria-expanded', 'false');

        //     button.addEventListener('click', (e) => {
        //         e.stopPropagation();

        //         const isAlreadyOpen = item.classList.contains('open');

        // Tutup semua dropdown terlebih dahulu
        // dropdownItems.forEach(otherItem => {
        //     otherItem.classList.remove('open');

        //     const otherButton = otherItem.querySelector('button');
        //     otherButton.setAttribute('aria-expanded', 'false');
        // });

        // Buka dropdown yang diklik jika sebelumnya tertutup
        //         if (!isAlreadyOpen) {
        //             item.classList.add('open');
        //             button.setAttribute('aria-expanded', 'true');
        //         }
        //     });
        // });

        // =========================
        // TUTUP DROPDOWN SAAT KLIK DI LUAR
        // =========================
        // document.addEventListener('click', (e) => {
        //     if (!e.target.closest('.has-dropdown')) {
        //         dropdownItems.forEach(item => {
        //             item.classList.remove('open');

        //             const button = item.querySelector('button');
        //             button.setAttribute('aria-expanded', 'false');
        //         });
        //     }

        // Tutup navigasi mobile jika klik di luar topbar
        //     if (!e.target.closest('.topbar')) {
        //         nav.classList.remove('show');
        //     }
        // });

        // =========================
        // TUTUP DROPDOWN DENGAN ESCAPE
        // =========================
        // document.addEventListener('keydown', (e) => {
        //     if (e.key === 'Escape') {
        //         dropdownItems.forEach(item => {
        //             item.classList.remove('open');

        //             const button = item.querySelector('button');
        //             button.setAttribute('aria-expanded', 'false');
        //         });

        //         nav.classList.remove('show');
        //     }
        // });

        // Tutup dropdown setelah memilih menu
        // document.querySelectorAll('.dropdown a').forEach(link => {
        //     link.addEventListener('click', () => {
        //         dropdownItems.forEach(item => {
        //             item.classList.remove('open');

        //             const button = item.querySelector('button');
        //             button.setAttribute('aria-expanded', 'false');
        //         });

        //         nav.classList.remove('show');
        //     });
        // });

        const unitData = @json($unitChart->filter(fn($item) => $item['score'] !== null)->values());
        if (document.getElementById('unitChart')) {
            new Chart(document.getElementById('unitChart'), {
                type: 'bar',
                data: {
                    labels: unitData.map(item => item.name),
                    datasets: [{
                        label: 'Nilai ML',
                        data: unitData.map(item => item.score),
                        backgroundColor: '#168bd2',
                        borderRadius: 7,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                color: '#e8f1f8'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        const radarItems = @json($selectedUnitSubAreaScores);

        // Label sumbu dipersingkat agar 10 sub-area tidak saling bertumpuk.
        // Nama lengkap tetap tersedia pada tooltip ketika grafik diarahkan.
        const shortenRadarLabel = (label, maxLength = 16) => {
            if (!label) return '';
            return label.length > maxLength ?
                label.substring(0, maxLength - 1).trim() + '…' :
                label;
        };

        if (document.getElementById('radarChart') && radarItems.length > 0) {
            new Chart(document.getElementById('radarChart'), {
                type: 'radar',
                data: {
                    labels: radarItems.map(item => shortenRadarLabel(item.label)),
                    datasets: [{
                        label: 'Nilai unit',
                        data: radarItems.map(item => item.score),
                        borderColor: '#087bc5',
                        backgroundColor: 'rgba(8,123,197,.17)',
                        pointBackgroundColor: '#087bc5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 12,
                            right: 20,
                            bottom: 12,
                            left: 20
                        }
                    },
                    scales: {
                        r: {
                            beginAtZero: true,
                            min: 0,
                            max: 5,
                            ticks: {
                                stepSize: 1,
                                backdropColor: 'transparent',
                                font: {
                                    size: 9
                                }
                            },
                            grid: {
                                color: '#dceaf6'
                            },
                            angleLines: {
                                color: '#dceaf6'
                            },
                            pointLabels: {
                                color: '#315e88',
                                padding: 7,
                                font: {
                                    size: 9,
                                    weight: '500'
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: (items) => {
                                    const index = items[0]?.dataIndex;
                                    return radarItems[index]?.label ?? '';
                                },
                                label: (context) => {
                                    const value = context.raw;
                                    return value === null || value === undefined ?
                                        'Belum ada data' :
                                        ' Nilai: ' + Number(value).toFixed(2);
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>

</html>
