<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Verifikasi KPI | PLN NPS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #123f70;
            --blue: #078bd0;
            --cyan: #20c5e8;
            --green: #10b981;
            --purple: #6555ed;
            --text: #244f77;
            --muted: #7190b0;
            --border: #dcecf9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: #eaf6ff;
            min-height: 100vh;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        .dashboard {
            position: relative;
            isolation: isolate;
            min-height: calc(100vh - 92px);
            padding: 35px 4.3% 65px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 10% 10%, #ffffff 0%, transparent 48%),
                linear-gradient(140deg, #f5fbff 0%, #e6f5ff 55%, #d9f0ff 100%);
        }

        .dashboard::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 0% 45%, #c5efff88, transparent 32%),
                radial-gradient(ellipse at 100% 75%, #a9eaff75, transparent 35%);
        }

        .robot-bottom {
            position: absolute;
            z-index: -1;
            left: -75px;
            bottom: -35px;
            width: 270px;
            max-height: 400px;
            object-fit: contain;
            opacity: .30;
            pointer-events: none;
        }

        /* HEADER */
        .page-header {
            position: relative;
            z-index: 1;
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #174779;
            font-size: 25px;
            font-weight: 800;
        }

        .page-header p {
            margin-top: 6px;
            color: #7898b5;
            font-size: 12px;
        }

        /* STATISTIK */
        .stats-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 23px;
        }

        .stat-card {
            position: relative;
            min-height: 145px;
            padding: 22px 19px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            overflow: hidden;
            border: 1px solid #ccecff;
            border-radius: 20px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 8px 23px #5ba8e51a;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 27px #5ba8e52a;
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 17px;
            font-size: 25px;
        }

        .stat-card.blue .stat-icon {
            color: #0798d7;
            background: #d4f4ff;
        }

        .stat-card.orange .stat-icon {
            color: #e58a18;
            background: #fff0d9;
        }

        .stat-card.green .stat-icon {
            color: #0bb57d;
            background: #d2ffeb;
        }

        .stat-card.purple .stat-icon {
            color: #5548ed;
            background: #e0dcff;
        }

        .stat-content {
            min-width: 0;
            padding-top: 4px;
        }

        .stat-label {
            color: #25517e;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-number {
            margin-top: 5px;
            color: #164b7c;
            font-size: 34px;
            line-height: 1.3;
            font-weight: 800;
        }

        .stat-description {
            margin-top: 4px;
            color: #7097bc;
            font-size: 10px;
        }

        /* CARD TABEL */
        .content-card {
            position: relative;
            z-index: 1;
            margin-bottom: 25px;
            padding: 25px 27px;
            border: 1px solid #d6eafa;
            border-radius: 21px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 9px 28px #5ba8e51c;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 21px;
        }

        .table-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: linear-gradient(140deg, #0795d8, #0876c7);
            color: white;
            font-size: 21px;
        }

        .table-heading h2 {
            color: #174779;
            font-size: 17px;
            font-weight: 700;
        }

        .table-heading p {
            margin-top: 3px;
            color: #7c9dbb;
            font-size: 10px;
        }

        .table-tools {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            width: 260px;
            height: 43px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 13px;
            border: 1px solid #d1e7f8;
            border-radius: 13px;
            background: white;
        }

        .search-box span {
            color: #5790bd;
            font-size: 20px;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: none;
            color: #244f77;
            background: transparent;
            font-size: 11px;
        }

        .search-box:focus-within {
            border-color: #38bde8;
            box-shadow: 0 0 0 3px #38bde817;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            white-space: nowrap;
        }

        thead th {
            padding: 16px 15px;
            text-align: left;
            background: #eaf5ff;
            color: #28618f;
            font-size: 11px;
            font-weight: 700;
        }

        thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        tbody td {
            padding: 14px 15px;
            height: 70px;
            border-bottom: 1px solid #e5f1fa;
            color: #46759e;
            font-size: 11px;
        }

        tbody tr:hover {
            background: #f2faff;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .unit-name {
            color: #164779;
            font-weight: 700;
        }

        .unit-subtitle {
            display: block;
            margin-top: 3px;
            color: #8aa5bd;
            font-size: 9px;
            font-weight: 400;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.draft {
            color: #a66b0b;
            background: #fff1d6;
        }

        .status.submitted {
            color: #087db8;
            background: #dff4ff;
        }

        .status.verified {
            color: #07845e;
            background: #dcfbed;
        }

        .status.unknown {
            color: #718096;
            background: #edf1f5;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #819bb5;
            font-size: 12px;
        }

        /* INDIKATOR KPI */
        .indicator-code {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            padding: 7px 10px;
            border-radius: 9px;
            background: #e3f5ff;
            color: #087eb9;
            font-weight: 700;
        }

        .criteria-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            padding: 6px 10px;
            border-radius: 15px;
            background: #eeeaff;
            color: #6654d9;
            font-weight: 700;
        }

        .criteria-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 13px 0;
            white-space: normal;
            min-width: 250px;
        }

        .criteria-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: #6385a4;
            font-size: 10px;
            line-height: 1.6;
        }

        .criteria-level {
            min-width: 23px;
            height: 23px;
            display: grid;
            place-items: center;
            border-radius: 7px;
            background: #eaf5ff;
            color: #087db8;
            font-size: 9px;
            font-weight: 700;
        }

        .indicator-name {
            max-width: 350px;
            white-space: normal;
            color: #174779;
            font-weight: 600;
            line-height: 1.6;
        }


        /* SCORE KPI PER SUB AREA */
        .score-kpi-table {
            min-width: 950px;
            font-size: 11px;
        }

        .score-kpi-table thead th {
            text-align: center;
            vertical-align: middle;
        }

        .score-kpi-table thead th:nth-child(1),
        .score-kpi-table thead th:nth-child(2),
        .score-kpi-table thead th:nth-child(3) {
            text-align: left;
        }

        .score-kpi-table .unit-heading {
            min-width: 85px;
            max-width: 110px;
            white-space: normal;
        }

        .score-kpi-table tbody td:nth-child(n+4) {
            text-align: center;
        }

        .score-kpi-table tbody td {
            height: 65px;
        }

        .score-kpi-table .indicator-name {
            min-width: 180px;
            max-width: 300px;
        }

        .score-kpi-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 65px;
            padding: 9px 11px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .score-kpi-badge.good {
            background: #dff4e9;
            color: #168154;
        }

        .score-kpi-badge.medium {
            background: #fff0d9;
            color: #a55b0c;
        }

        .score-kpi-badge.low {
            background: #ffe5e6;
            color: #d3313d;
        }

        .score-empty {
            color: #a0b4c7;
            font-weight: 600;
        }

        .score-legend {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 18px;
            color: #7890a7;
            font-size: 10px;
        }

        .score-legend span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            display: inline-block;
            border-radius: 3px;
        }

        .legend-dot.good {
            background: #dff4e9;
        }

        .legend-dot.medium {
            background: #fff0d9;
        }

        .legend-dot.low {
            background: #ffe5e6;
        }


        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .dashboard {
                padding-left: 3%;
                padding-right: 3%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .dashboard {
                padding: 25px 15px 45px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                min-height: 115px;
            }

            .content-card {
                padding: 18px 14px;
                border-radius: 16px;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .table-tools,
            .search-box {
                width: 100%;
            }

            .page-header h1 {
                font-size: 21px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* REKAP PER UNIT */
        .table-tools {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .export-all-btn {
            min-width: 150px;
            height: 43px;
            padding: 0 15px;
            border: 1px solid #d1e7f8;
            border-radius: 13px;
            background: #fff;
            color: #087db8;
            font-size: 10px;
            font-weight: 700;
            cursor: not-allowed;
            opacity: .75;
        }

        .export-all-btn span {
            margin-left: 8px;
            font-size: 13px;
        }

        .unit-recap-table {
            min-width: 850px;
        }

        .unit-recap-table thead th {
            padding: 18px 16px;
        }

        .unit-recap-table tbody td {
            height: 80px;
            padding: 12px 16px;
        }

        .unit-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .unit-avatar {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-size: 21px;
        }

        .unit-avatar.blue {
            color: #0798d7;
            background: #d9f4ff;
        }

        .unit-avatar.green {
            color: #0bb57d;
            background: #d8fff0;
        }

        .unit-avatar.orange {
            color: #e58a18;
            background: #fff0d9;
        }

        .unit-avatar.purple {
            color: #6555ed;
            background: #e9e5ff;
        }

        .kpi-score {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 65px;
            padding: 8px 12px;
            border-radius: 20px;
            background: #e0f5ff;
            color: #087db8;
            font-size: 11px;
            font-weight: 700;
        }

        .konkin-badge {
            min-width: 68px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 25px;
            background: #ddf8ed;
            color: #0ca879;
            font-size: 12px;
            font-weight: 700;
        }

        .score-placeholder {
            color: #087db8;
            font-weight: 600;
            text-align: center;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .action-btn {
            min-width: 114px;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid #cfe6f8;
            border-radius: 13px;
            background: #fff;
            color: #078bd0;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .2s;
        }

        a.action-btn:hover {
            background: #eaf7ff;
            border-color: #078bd0;
        }

        button.action-btn:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        @media (max-width: 760px) {
            .table-tools {
                flex-direction: column;
                align-items: stretch;
            }

            .export-all-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    @include('Admin.topbar')

    <main class="dashboard">

        <img src="{{ asset('assets/images/robot-pln.png') }}" class="robot-bottom" alt=""
            onerror="this.style.display='none'">

        <!-- JUDUL -->
        <section class="page-header">
            <h1>Dashboard Verifikasi KPI</h1>
            <p>Monitoring dan rekap penilaian Key Performance Indicator seluruh unit PLN NPS.</p>
        </section>

        <!-- STATISTIK -->
        <section class="stats-grid">

            <article class="stat-card blue">
                <div class="stat-icon">▦</div>
                <div class="stat-content">
                    <div class="stat-label">Realisasi Nilai KPI</div>
                    <div class="stat-number">4,25</div>
                    {{-- <div class="stat-description">Seluruh periode penilaian</div> --}}
                </div>
            </article>

            <article class="stat-card orange">
                <div class="stat-icon">◷</div>
                <div class="stat-content">
                    <div class="stat-label">Target</div>
                    <div class="stat-number">3,60</div>
                    <div class="stat-description">Target perusahaan</div>
                </div>
            </article>

            <article class="stat-card blue">
                <div class="stat-icon">✉</div>
                <div class="stat-content">
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <div class="stat-number">{{ $totalSubmitted }}</div>
                    <div class="stat-description">Penilaian telah dikirim unit</div>
                </div>
            </article>

            {{-- <article class="stat-card green">
                <div class="stat-icon">✓</div>
                <div class="stat-content">
                    <div class="stat-label">Terverifikasi</div>
                    <div class="stat-number">{{ $totalVerified }}</div>
                    <div class="stat-description">Penilaian selesai diverifikasi</div>
                </div>
            </article> --}}

        </section>

        <!-- REKAP PENILAIAN PER UNIT -->
        <section class="content-card">

            <div class="table-header">
                <div class="table-heading">
                    <div class="heading-icon">▤</div>
                    <div>
                        <h2>Rekap per Unit</h2>
                        <p>Ringkasan hasil penilaian KPI seluruh unit pembangkit.</p>
                    </div>
                </div>

                <div class="table-tools">
                    <label class="search-box">
                        <span>⌕</span>
                        <input type="search" id="searchUnit" placeholder="Cari nama unit..."
                            aria-label="Cari nama unit">
                    </label>

                    <button type="button" class="export-all-btn" disabled
                        title="Fitur ekspor akan dihubungkan setelah route ekspor dibuat">
                        Ekspor semua unit <span>⌄</span>
                    </button>
                </div>
            </div>

            <div class="table-wrapper">
                <table id="unitRecapTable" class="unit-recap-table">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>ML</th>
                            <th>KPI</th>
                            <th>Konkin</th>
                            <th>Selisih target</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody id="unitRecapBody">

                        @forelse ($units as $index => $unit)
                            @php
                                // Mengambil penilaian terbaru unit pada tahun berjalan.
                                $latestAssessment = $assessments
                                    ->where('unit_id', $unit->id)
                                    ->where('tahun', now()->year)
                                    ->sortByDesc('id')
                                    ->first();

                                // Menghitung rata-rata score KPI yang sudah tersedia.
                                $kpiScores = $latestAssessment
                                    ? $latestAssessment->details
                                        ->pluck('score_kpi')
                                        ->filter(fn($score) => $score !== null)
                                    : collect();

                                $averageKpi = $kpiScores->isNotEmpty() ? $kpiScores->avg() : null;

                                $avatarColors = ['blue', 'green', 'orange', 'purple'];
                                $avatarColor = $avatarColors[$index % count($avatarColors)];
                            @endphp

                            <tr data-unit="{{ strtolower($unit->nama_unit) }}">
                                <td>
                                    <div class="unit-info">
                                        <div class="unit-avatar {{ $avatarColor }}">
                                            ♟
                                        </div>

                                        <div>
                                            <span class="unit-name">
                                                {{ $unit->nama_unit }}
                                            </span>
                                            <span class="unit-subtitle">
                                                {{ $unit->kode_unit }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="score-placeholder">—</td>

                                <td>
                                    @if ($averageKpi !== null)
                                        <span class="kpi-score">
                                            {{ number_format((float) $averageKpi, 2) }}
                                        </span>
                                    @else
                                        <span class="score-placeholder">—</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="konkin-badge">—</span>
                                </td>

                                <td class="score-placeholder">—</td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('verifikasiKPI.show', $unit->id) }}" class="action-btn">
                                            Verifikasi
                                        </a>

                                        <button type="button" class="action-btn" disabled
                                            title="Fitur ekspor KPI belum dihubungkan">
                                            Ekspor
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        Belum ada data unit yang tersedia.
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

                <div class="empty-state" id="unitRecapEmpty" style="display:none;">
                    Unit tidak ditemukan. Coba kata kunci lainnya.
                </div>
            </div>

        </section>

        <!-- SCORE KPI PER SUB AREA -->
        <section class="content-card">

            <div class="table-header">
                <div class="table-heading">
                    <div class="heading-icon">◎</div>
                    <div>
                        <h2>Score KPI per Sub Area</h2>
                        <p>Rekapitulasi nilai KPI setiap unit berdasarkan indikator dan sub area.</p>
                    </div>
                </div>
            </div>

            <div class="table-wrapper">

                <table class="score-kpi-table">
                    <thead>
                        <tr>
                            <th>Kode Area</th>
                            <th>Indikator KPI</th>
                            <th>Sub Area</th>

                            @foreach ($units as $unit)
                                <th class="unit-heading">
                                    {{ $unit->nama_unit }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($indicators as $indicator)
                            <tr>
                                <td>
                                    <span class="indicator-code">
                                        {{ $indicator->kode_area }}
                                    </span>
                                </td>

                                <td>
                                    <div class="indicator-name">
                                        {{ $indicator->nama_indikator }}
                                    </div>
                                </td>

                                <td>
                                    {{ $indicator->nama_sub_area }}
                                </td>

                                @foreach ($units as $unit)
                                    @php
                                        $assessment = $assessments
                                            ->where('unit_id', $unit->id)
                                            ->where('tahun', now()->year)
                                            ->sortByDesc('id')
                                            ->first();

                                        $detail = $assessment
                                            ? $assessment->details->firstWhere('kpi_indicator_id', $indicator->id)
                                            : null;

                                        $score = $detail?->score_kpi;
                                    @endphp

                                    <td>
                                        @if ($score !== null)
                                            <span
                                                class="score-kpi-badge
                                        {{ $score >= 4 ? 'good' : ($score >= 3 ? 'medium' : 'low') }}">
                                                {{ number_format((float) $score, 2) }}
                                            </span>
                                        @else
                                            <span class="score-empty">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ 3 + $units->count() }}">
                                    <div class="empty-state">
                                        Belum ada indikator KPI.
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="score-legend">
                <span><i class="legend-dot good"></i> ≥ 4,00</span>
                <span><i class="legend-dot medium"></i> 3,00–3,99</span>
                <span><i class="legend-dot low"></i> &lt; 3,00</span>
            </div>

        </section>


    </main>

    <script>
        // Pencarian unit pada tabel rekap
        const searchUnit = document.getElementById('searchUnit');
        const unitRows = document.querySelectorAll('#unitRecapBody tr[data-unit]');
        const unitRecapEmpty = document.getElementById('unitRecapEmpty');
        const unitRecapTable = document.getElementById('unitRecapTable');

        searchUnit.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();
            let visibleCount = 0;

            unitRows.forEach(function(row) {
                const unitName = row.dataset.unit || '';
                const visible = unitName.includes(keyword);

                row.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }
            });

            unitRecapEmpty.style.display =
                visibleCount === 0 ? 'block' : 'none';

            unitRecapTable.style.display =
                visibleCount === 0 ? 'none' : 'table';
        });
    </script>

</body>

</html>
