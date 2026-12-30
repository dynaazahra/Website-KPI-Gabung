<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $user = auth()->user();
        $namaUnit = $user?->unit?->nama_unit ?? 'Unit';
        $namaPekerja = $user?->name ?? 'Pekerja';
        $inisial = strtoupper(substr($namaUnit, 0, 1));

        $nilaiMl = (float) ($totalScoreMl ?? 0);
        $nilaiKpi = (float) ($totalScoreKpi ?? 0);
        $totalRealisasi = ($nilaiMl + $nilaiKpi) / 2;

        $riwayatSemester = $riwayatSemester ?? collect();
        $daftarPeriode = $daftarPeriode ?? collect();
        $selectedPeriod = $selectedPeriod ?? null;
        $periodeId = $periodeId ?? $selectedPeriod?->id;
        $canUpload = $canUpload ?? false;

        $notifikasiTerbaru = $notifikasiTerbaru ?? collect();
        $jumlahNotifikasiBelumDibaca = (int) ($jumlahNotifikasiBelumDibaca ?? 0);

        $semesterLabels = $riwayatSemester->map(fn ($item) => $item->tahun . ' - S' . $item->semester)->values();
        $nilaiMLSemester = $riwayatSemester->map(fn ($item) => (float) $item->nilai_ml)->values();
        $nilaiKPISemester = $riwayatSemester->map(fn ($item) => (float) $item->nilai_kpi)->values();
        $nilaiRataRataSemester = $riwayatSemester->map(fn ($item) => ((float) $item->nilai_ml + (float) $item->nilai_kpi) / 2)->values();

        $radarMl = collect($daftarSubArea ?? [])
            ->filter(fn ($item) => $item->nilai_tertinggi !== null)
            ->map(fn ($item) => ['label' => $item->nama_sub_area, 'score' => (float) $item->nilai_tertinggi])
            ->values();

        $radarKpi = collect($daftarKpi ?? [])
            ->filter(fn ($item) => $item->nilai_tertinggi !== null)
            ->map(fn ($item) => ['label' => $item->nama_sub_area, 'score' => (float) $item->nilai_tertinggi])
            ->values();
    @endphp

    <title>Portal Unit - {{ $namaUnit }} | PLN NPS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:#123f70;
            --blue:#078bd0;
            --cyan:#20c5e8;
            --green:#10b981;
            --text:#244f77;
            --muted:#7190b0;
            --border:#dcecf9;
            --background:#eaf6ff;
        }

        * {
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body {
            font-family:'Poppins',sans-serif;
            color:var(--text);
            background:var(--background);
            min-height:100vh;
        }

        button,a {
            -webkit-tap-highlight-color:transparent;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            min-height:92px;
            padding:12px 2.7%;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            background:rgba(255,255,255,.96);
            border-bottom:1px solid #dceefa;
            position:relative;
            z-index:100;
        }

        .brand,.profile,.topbar-actions {
            display:flex;
            align-items:center;
            gap:15px;
        }

        .brand-logo img {
            width:50px;
            height:50px;
            object-fit:contain;
        }

        .brand-name {
            font-size:15px;
            font-weight:800;
            color:var(--navy);
        }

        .brand-subtitle {
            font-size:11px;
            margin-top:3px;
            color:var(--muted);
        }

        .topbar-actions {
            gap:17px;
        }

        .profile {
            gap:12px;
        }

        .avatar {
            width:49px;
            height:49px;
            display:grid;
            place-items:center;
            background:#d8f6ff;
            color:#087bc1;
            border-radius:16px;
            font-size:24px;
            font-weight:800;
            flex-shrink:0;
        }

        .profile-name {
            font-size:13px;
            font-weight:700;
            color:var(--navy);
        }

        .profile-role {
            color:#7e9bb7;
            font-size:11px;
            margin-top:3px;
        }

        .logout-button {
            width:80px;
            height:45px;
            display:grid;
            place-items:center;
            color:#28649b;
            background:white;
            border:1px solid #d7eafa;
            border-radius:14px;
            font-family:inherit;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
        }

        .logout-button:hover {
            background:#fff1f1;
            color:#dc4545;
            border-color:#ffcaca;
        }
        
        /* =========================================
        NOTIFICATION WRAPPER
        ========================================= */

        .notification-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =========================================
        NOTIFICATION BUTTON
        ========================================= */

        .notification-toggle {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            padding: 0;
            border: 1px solid #dcecf9;
            border-radius: 12px;
            background: #f0f7ff;
            color: #0756a4;
            cursor: pointer;
            transition: background 0.2s ease,
                        transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .notification-toggle:hover {
            background: #dceeff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(7, 86, 164, 0.10);
        }

        .notification-toggle:focus-visible {
            outline: 3px solid rgba(7, 139, 208, 0.25);
            outline-offset: 3px;
        }

        .notification-toggle svg {
            display: block;
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        /* =========================================
        NOTIFICATION COUNT
        ========================================= */

        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            border-radius: 20px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
        }

        /* =========================================
        NOTIFICATION DROPDOWN
        ========================================= */

        .notification-menu {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 1000;
            width: 365px;
            max-width: calc(100vw - 30px);
            max-height: 470px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dcecf9;
            border-radius: 17px;
            box-shadow: 0 15px 40px rgba(20, 75, 120, 0.17);
        }

        .notification-menu[hidden] {
            display: none !important;
        }

        /* =========================================
        DROPDOWN HEADER
        ========================================= */

        .notification-menu-header {
            padding: 17px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #e7f1f9;
            background: #fff;
        }

        .notification-menu-header h3 {
            margin: 0;
            color: #123f70;
            font-size: 14px;
            font-weight: 800;
        }

        .notification-menu-header span {
            color: #078bd0;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* =========================================
        NOTIFICATION LIST
        ========================================= */

        .notification-list {
            max-height: 370px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .notification-list::-webkit-scrollbar {
            width: 5px;
        }

        .notification-list::-webkit-scrollbar-thumb {
            background: #c9deee;
            border-radius: 10px;
        }

        .notification-list::-webkit-scrollbar-track {
            background: #f5faff;
        }

        /* =========================================
        NOTIFICATION ITEM
        ========================================= */

        .notification-item {
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            border-bottom: 1px solid #edf3f8;
            background: #fff;
            transition: background 0.2s ease;
        }

        .notification-item:hover {
            background: #f8fbff;
        }

        .notification-item.unread {
            background: #f1f9ff;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        /* =========================================
        NOTIFICATION ICON
        ========================================= */

        .notification-item-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #e3f5ff;
            color: #078bd0;
            font-size: 17px;
            font-weight: 800;
        }

        /* =========================================
        NOTIFICATION CONTENT
        ========================================= */

        .notification-item-content {
            flex: 1;
            min-width: 0;
        }

        .notification-item-title {
            color: #174779;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .notification-item-message {
            margin-top: 4px;
            color: #6685a3;
            font-size: 10px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .notification-item-time {
            display: block;
            margin-top: 6px;
            color: #91a8bc;
            font-size: 9px;
        }

        /* =========================================
        UNREAD INDICATOR
        ========================================= */

        .notification-unread-dot {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            margin-top: 5px;
            border-radius: 50%;
            background: #078bd0;
        }

        /* =========================================
        EMPTY NOTIFICATION
        ========================================= */

        .notification-empty {
            padding: 30px 18px;
            text-align: center;
            color: #7896b1;
            font-size: 11px;
            line-height: 1.7;
        }

        .notification-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: #078bd0;
        }

        .notification-empty-icon svg {
            display: block;
        }

        .notification-empty strong {
            display: block;
            color: #174779;
            font-size: 12px;
            font-weight: 800;
        }

        .notification-empty p {
            margin: 5px 0 0;
        }

        /* =========================================
        NOTIFICATION FOOTER
        ========================================= */

        .notification-menu-footer {
            padding: 13px 16px;
            border-top: 1px solid #e7f1f9;
            background: #fbfdff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .notification-menu-footer a {
            color: #078bd0;
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
        }

        .notification-menu-footer a:hover {
            color: #075b9a;
            text-decoration: underline;
        }

        /* =========================================
        READ NOTIFICATION BUTTON
        ========================================= */

        .notification-read-form {
            margin: 5px 0 0;
        }

        .notification-read-button {
            padding: 0;
            border: none;
            background: transparent;
            color: #078bd0;
            font-family: inherit;
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
        }

        .notification-read-button:hover {
            color: #075b9a;
            text-decoration: underline;
        }

        .notification-read-button:focus-visible {
            outline: 2px solid #078bd0;
            outline-offset: 3px;
        }

        /* =========================================
        RESPONSIVE NOTIFICATION
        ========================================= */

        @media (max-width: 480px) {
            .notification-menu {
                position: fixed;
                top: 75px;
                right: 15px;
                left: 15px;
                width: auto;
                max-width: none;
                max-height: calc(100vh - 100px);
            }

            .notification-menu-footer {
                flex-wrap: wrap;
            }
        }


        /* =========================
           DASHBOARD
        ========================= */

        .dashboard {
            position:relative;
            isolation:isolate;
            min-height:calc(100vh - 92px);
            padding:35px 4.3% 65px;
            overflow:hidden;
            background:
                radial-gradient(ellipse at 10% 10%,#fff 0%,transparent 48%),
                linear-gradient(140deg,#f5fbff 0%,#e6f5ff 55%,#d9f0ff 100%);
        }

        .dashboard:before {
            content:"";
            position:absolute;
            inset:0;
            z-index:-2;
            pointer-events:none;
            background:
                radial-gradient(ellipse at 0% 45%,#c5efff88,transparent 32%),
                radial-gradient(ellipse at 100% 75%,#a9eaff75,transparent 35%);
        }

        .robot-top {
            position:absolute;
            z-index:-1;
            top:12px;
            right:7%;
            width:280px;
            max-height:220px;
            object-fit:contain;
            opacity:.98;
            pointer-events:none;
            animation:floatRobot 4s ease-in-out infinite;
        }

        .robot-bottom {
            position:absolute;
            z-index:-1;
            left:-75px;
            bottom:-35px;
            width:270px;
            max-height:400px;
            object-fit:contain;
            opacity:.25;
            pointer-events:none;
        }

        @keyframes floatRobot {
            0%,100% {transform:translateY(0)}
            50% {transform:translateY(-9px)}
        }

        .page-heading {
            position:relative;
            z-index:1;
            margin-bottom:22px;
        }

        .page-heading h1 {
            color:#103f78;
            font-size:clamp(25px,2.2vw,37px);
            line-height:1.35;
            font-weight:800;
            letter-spacing:-1px;
        }

        .title-underline {
            width:49px;
            height:5px;
            margin:14px 0 17px;
            border-radius:10px;
            background:linear-gradient(90deg,#20c9f0,#70e4f7);
        }

        .page-heading p {
            color:#6c94ba;
            font-size:13px;
            line-height:1.8;
        }

        .alert {
            padding:13px 17px;
            margin-bottom:20px;
            border-radius:12px;
            font-size:12px;
            font-weight:600;
        }

        .alert-success {
            color:#087b55;
            background:#dcfce9;
            border:1px solid #b7efd0;
        }

        .alert-danger {
            color:#b42318;
            background:#fff0ee;
            border:1px solid #ffd1cb;
        }

        .alert ul {
            margin-left:18px;
        }

        /* =========================
           PERIODE
        ========================= */

        .period-selector {
            position:relative;
            z-index:2;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            margin:0 0 25px;
            padding:17px 20px;
            background:rgba(255,255,255,.95);
            border:1px solid #cfe8f8;
            border-radius:17px;
            box-shadow:0 7px 22px #5ba8e51a;
        }

        .period-info {
            display:flex;
            align-items:center;
            gap:13px;
            min-width:0;
        }

        .period-icon {
            width:43px;
            height:43px;
            display:grid;
            place-items:center;
            flex-shrink:0;
            border-radius:13px;
            background:#e1f5ff;
            color:#078bd0;
            font-size:22px;
        }

        .period-info h2 {
            font-size:13px;
            color:var(--navy);
            font-weight:800;
        }

        .period-info p {
            font-size:10px;
            color:var(--muted);
            margin-top:3px;
            line-height:1.5;
        }

        .period-form {
            display:flex;
            align-items:center;
            gap:9px;
        }

        .period-dropdown {
            min-width:230px;
            max-width:100%;
            height:43px;
            padding:0 38px 0 13px;
            border:1px solid #bcdcf1;
            border-radius:11px;
            background:#fafdff;
            color:#174779;
            font:600 11px 'Poppins',sans-serif;
            outline:none;
            cursor:pointer;
        }

        .period-dropdown:focus {
            border-color:#078bd0;
            box-shadow:0 0 0 3px #078bd01a;
        }

        .period-current {
            position:relative;
            z-index:1;
            margin:-13px 0 22px 4px;
            color:#7190b0;
            font-size:10px;
        }

        .period-current strong {
            color:#145487;
        }

        .period-dot {
            display:inline-block;
            width:7px;
            height:7px;
            margin-right:6px;
            border-radius:50%;
            background:#10b981;
        }

        /* =========================
           STATISTIK
        ========================= */

        .stats-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
            position:relative;
            z-index:1;
            margin-bottom:24px;
        }

        .stat-card {
            position:relative;
            min-height:150px;
            padding:25px 22px;
            overflow:hidden;
            display:flex;
            align-items:flex-start;
            gap:16px;
            border:1px solid #ccecff;
            border-radius:20px;
            background:rgba(255,255,255,.91);
            box-shadow:0 8px 23px #5ba8e51a;
            transition:.2s;
        }

        .stat-card:hover {
            transform:translateY(-3px);
            box-shadow:0 12px 27px #5ba8e52a;
        }

        .stat-card:after {
            content:"";
            position:absolute;
            width:135px;
            height:85px;
            right:-18px;
            bottom:-42px;
            transform:rotate(-30deg);
            background:var(--card-shape);
            opacity:.8;
        }

        .stat-card.blue {
            --card-shape:#b8edff;
            border-color:#c5ecff;
        }

        .stat-card.green {
            --card-shape:#a9f5d7;
            border-color:#d1f8e7;
            background:linear-gradient(130deg,#fff,#f2fff9);
        }

        .stat-icon {
            width:65px;
            height:65px;
            flex-shrink:0;
            display:grid;
            place-items:center;
            border-radius:50%;
            font-size:28px;
        }

        .blue .stat-icon {
            color:#0798d7;
            background:#d4f4ff;
        }

        .green .stat-icon {
            color:#0bb57d;
            background:#d2ffeb;
        }

        .stat-content {
            position:relative;
            z-index:1;
            min-width:0;
            padding-top:5px;
        }

        .stat-label {
            font-size:12px;
            font-weight:600;
            color:#25517e;
            line-height:1.6;
        }

        .stat-number {
            margin-top:4px;
            color:#164b7c;
            font-size:35px;
            line-height:1.3;
            font-weight:800;
        }

        .stat-description {
            margin-top:5px;
            color:#7097bc;
            font-size:11px;
        }

        /* =========================
           PEMISAH KPI
        ========================= */

        .kpi-divider {
            display:flex;
            align-items:center;
            gap:22px;
            margin:38px 0 30px;
            position:relative;
            z-index:1;
        }

        .kpi-divider-line {
            flex:1;
            height:2px;
            background:linear-gradient(90deg,transparent,#a8d8f5,#20c5e8,#a8d8f5,transparent);
            border-radius:10px;
        }

        .kpi-divider-content {
            text-align:center;
            flex-shrink:0;
            max-width:520px;
        }

        .kpi-divider-content span {
            display:inline-block;
            color:#078bd0;
            font-size:10px;
            font-weight:800;
            letter-spacing:2px;
            margin-bottom:7px;
        }

        .kpi-divider-content h2 {
            color:#123f70;
            font-size:23px;
            font-weight:800;
        }

        .kpi-divider-content p {
            margin-top:6px;
            color:#7190b0;
            font-size:12px;
            line-height:1.7;
        }

        /* =========================
           TABEL
        ========================= */

        .table-card {
            position:relative;
            z-index:1;
            width:100%;
            padding:25px 27px 20px;
            border:1px solid #d6eafa;
            border-radius:21px;
            background:rgba(255,255,255,.94);
            box-shadow:0 9px 28px #5ba8e51c;
            margin-bottom:25px;
        }

        .table-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            margin-bottom:20px;
        }

        .table-heading {
            display:flex;
            align-items:flex-start;
            gap:14px;
            min-width:0;
            flex:1;
        }

        .table-heading-icon {
            width:43px;
            height:43px;
            display:grid;
            place-items:center;
            flex-shrink:0;
            border-radius:13px;
            background:linear-gradient(140deg,#0795d8,#0876c7);
            color:white;
            font-size:22px;
        }

        .table-heading-text {
            min-width:0;
        }

        .table-heading h2 {
            color:#174779;
            font-size:16px;
            font-weight:700;
            line-height:1.6;
        }

        .table-heading p {
            margin-top:3px;
            color:#7c9dbb;
            font-size:11px;
        }

        .history-button {
            min-height:39px;
            padding:0 14px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:9px;
            border:1px solid #cce6f8;
            border-radius:11px;
            background:white;
            color:#145487;
            font-family:inherit;
            font-size:11px;
            font-weight:600;
            text-decoration:none;
            white-space:nowrap;
            transition:.2s;
        }

        .history-button:hover {
            background:#eaf8ff;
            border-color:#91d7f4;
            transform:translateY(-2px);
        }

        .history-icon {
            width:22px;
            height:22px;
            display:grid;
            place-items:center;
            border-radius:7px;
            background:#e6f5ff;
            color:#078bd0;
        }

        .history-action {
            margin-top:12px;
        }

        .table-header-right {
            display:flex;
            align-items:center;
            justify-content:flex-end;
            flex-shrink:0;
            margin-left:auto;
        }

        .total-score-box {
            position:relative;
            min-width:158px;
            padding:13px 18px 12px 20px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            overflow:hidden;
            background:linear-gradient(145deg,#fffafa,#fff1f2);
            border:1px solid #fecaca;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(220,38,38,.08);
        }

        .total-score-box:before {
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:4px;
            height:100%;
            background:linear-gradient(180deg,#f87171,#dc2626);
        }

        .total-score-label {
            position:relative;
            z-index:1;
            color:#c24141;
            font-size:9px;
            font-weight:800;
            letter-spacing:1px;
        }

        .total-score-value {
            position:relative;
            z-index:1;
            margin-top:4px;
            color:#b91c1c;
            font-size:29px;
            font-weight:800;
        }

        .total-score-caption {
            position:relative;
            z-index:1;
            margin-top:4px;
            color:#a47777;
            font-size:9px;
        }

        .table-wrapper {
            display:block;
            width:100%;
            max-width:100%;
            overflow-x:auto;
            border-radius:12px;
            -webkit-overflow-scrolling:touch;
        }

        .table-unit {
            width:100%;
            min-width:900px;
            table-layout:fixed;
            border-collapse:separate;
            border-spacing:0;
            font-family:'Poppins',sans-serif;
        }

        .table-unit th:nth-child(1),
        .table-unit td:nth-child(1) {width:6%}

        .table-unit th:nth-child(2),
        .table-unit td:nth-child(2) {width:39%}

        .table-unit th:nth-child(3),
        .table-unit td:nth-child(3) {width:18%}

        .table-unit th:nth-child(4),
        .table-unit td:nth-child(4) {width:20%}

        .table-unit th:nth-child(5),
        .table-unit td:nth-child(5) {width:17%}

        .table-unit thead th {
            padding:17px 15px;
            text-align:left;
            vertical-align:middle;
            background:#eaf5ff;
            color:#28618f;
            font-size:12px;
            font-weight:700;
            white-space:nowrap;
        }

        .table-unit thead th:first-child {
            border-radius:12px 0 0 12px;
        }

        .table-unit thead th:last-child {
            border-radius:0 12px 12px 0;
        }

        .table-unit tbody td {
            padding:15px;
            height:70px;
            vertical-align:middle;
            border-bottom:1px solid #e5f1fa;
            font-size:12px;
            color:#46759e;
        }

        .table-unit tbody tr:hover td {
            background:#f2faff;
        }

        .table-unit tbody tr:last-child td {
            border-bottom:none;
        }

        .table-unit td:nth-child(2) {
            white-space:normal;
            overflow-wrap:anywhere;
            line-height:1.6;
        }

        .table-unit td strong {
            display:block;
            color:#164779;
            font-size:13px;
            font-weight:700;
            line-height:1.6;
            margin-bottom:3px;
        }

        .table-unit td small {
            display:block;
            color:#7c9dbb;
            font-size:11px;
        }

        .table-unit td:nth-child(3),
        .table-unit td:nth-child(4),
        .table-unit td:nth-child(5) {
            white-space:nowrap;
        }

        .table-unit .btn-action {
            min-height:34px;
            padding:8px 16px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            background:white;
            border:1px solid #cce6f8;
            border-radius:9px;
            color:#078bd0;
            font-size:11px;
            font-weight:600;
            font-family:inherit;
            text-decoration:none;
            cursor:pointer;
            transition:.2s;
        }

        .table-unit .btn-action:hover {
            background:#eaf8ff;
            border-color:#80cfee;
            color:#086eae;
        }

        .table-unit .action-group {
            display:flex;
            align-items:center;
            gap:7px;
        }

        .table-unit .kpi-upload-form {
            display:inline-flex;
            align-items:center;
            margin:0;
        }

        .table-unit .kpi-upload-form label {
            cursor:pointer;
            margin:0;
        }

        .empty-table {
            padding:30px 15px;
            text-align:center;
            color:#7c9dbb;
            white-space:normal;
        }

        .status-badge {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:7px 13px;
            border-radius:20px;
            font-size:10px;
            font-weight:700;
            white-space:nowrap;
        }

        .status-success {
            color:#07875e;
            background:#d9fbed;
            border:1px solid #b7efd0;
        }

        .status-warning {
            color:#b7791f;
            background:#fff0d9;
            border:1px solid #ffe0ad;
        }

        /* =========================
           RIWAYAT SEMESTER
        ========================= */

        .semester-history {
            position:relative;
            z-index:1;
            margin:30px 0;
            padding:26px;
            background:rgba(255,255,255,.96);
            border:1px solid var(--border);
            border-radius:20px;
            box-shadow:0 9px 28px #5ba8e51c;
        }

        .semester-history-header {
            margin-bottom:22px;
        }

        .semester-history-header h2 {
            color:var(--navy);
            font-size:20px;
            font-weight:800;
        }

        .semester-history-header p {
            color:var(--muted);
            font-size:12px;
            line-height:1.7;
            margin-top:5px;
        }

        .semester-chart-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
            margin:22px 0;
        }

        .semester-chart-card {
            min-width:0;
            padding:21px;
            border:1px solid #dcecf9;
            border-radius:15px;
            background:#fff;
            box-shadow:0 7px 22px rgba(50,112,160,.07);
        }

        .semester-chart-card h3 {
            color:#123f70;
            font-size:13px;
            font-weight:700;
            margin-bottom:16px;
        }

        .semester-chart-card.chart-wide {
            grid-column:1/-1;
        }

        .semester-chart-container {
            position:relative;
            width:100%;
            height:235px;
        }

        .semester-chart-container.radar-container {
            height:285px;
        }

        .chart-empty {
            min-height:220px;
            display:grid;
            place-items:center;
            padding:24px;
            text-align:center;
            border:1px dashed #c8deef;
            border-radius:12px;
            background:#f8fcff;
            color:#7190b0;
            font-size:12px;
            line-height:1.7;
        }

        .semester-note {
            margin-top:12px;
            color:var(--muted);
            font-size:10px;
            line-height:1.7;
        }

        .semester-table-wrapper {
            width:100%;
            overflow-x:auto;
            margin-top:20px;
            border:1px solid #e4eff8;
            border-radius:12px;
        }

        .semester-table {
            width:100%;
            min-width:570px;
            border-collapse:collapse;
        }

        .semester-table th {
            background:#edf7ff;
            color:var(--navy);
            font-size:11px;
            font-weight:700;
            padding:14px;
            text-align:center;
            white-space:nowrap;
        }

        .semester-table td {
            padding:14px;
            text-align:center;
            border-bottom:1px solid #e8f1f8;
            color:var(--text);
            font-size:12px;
        }

        .semester-table tbody tr:last-child td {
            border-bottom:none;
        }

        .semester-table tbody tr:hover {
            background:#f7fbff;
        }

        .semester-average {
            font-weight:800;
            color:var(--blue)!important;
        }

        .semester-empty {
            padding:38px 20px;
            text-align:center;
            border:1px dashed #b8d5ec;
            border-radius:13px;
            background:#f8fcff;
            color:var(--muted);
            font-size:13px;
        }

        .semester-empty-icon {
            font-size:32px;
            margin-bottom:10px;
            color:var(--blue);
        }

        .semester-empty strong {
            display:block;
            color:var(--navy);
            font-size:14px;
        }

        .semester-empty p {
            margin-top:7px;
            line-height:1.7;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width:1100px) {
            .dashboard {
                padding-left:3%;
                padding-right:3%;
            }

            .stat-card {
                padding:20px 16px;
                gap:11px;
            }

            .stat-icon {
                width:55px;
                height:55px;
                font-size:24px;
            }

            .stat-number {
                font-size:31px;
            }

            .table-card {
                padding-left:20px;
                padding-right:20px;
            }

            .table-heading h2 {
                font-size:14px;
            }
        }

        @media(max-width:768px) {
            .topbar {
                min-height:76px;
                padding:12px 16px;
            }

            .brand-name {
                font-size:11px;
            }

            .brand-subtitle {
                font-size:9px;
            }

            .brand-logo img {
                width:42px;
                height:42px;
            }

            .profile-name,.profile-role {
                display:none;
            }

            .profile {
                gap:8px;
            }

            .avatar {
                width:40px;
                height:40px;
                font-size:19px;
            }

            .topbar-actions {
                gap:9px;
            }

            .notification-toggle {
                width:40px;
                height:40px;
                font-size:19px;
            }

            .notification-menu {
                right:-90px;
                width:min(365px,calc(100vw - 24px));
            }

            .dashboard {
                padding:27px 16px 45px;
            }

            .page-heading h1 {
                font-size:27px;
            }

            .robot-top {
                width:135px;
                right:0;
                top:0;
                opacity:.48;
            }

            .robot-bottom {
                width:145px;
                left:-55px;
                opacity:.15;
            }

            .period-selector {
                align-items:flex-start;
                flex-direction:column;
                padding:15px;
            }

            .period-form {
                width:100%;
            }

            .period-dropdown {
                width:100%;
                min-width:0;
            }

            .stats-grid {
                grid-template-columns:1fr;
                gap:12px;
            }

            .stat-card {
                min-height:125px;
                padding:19px;
            }

            .table-card {
                padding:20px 15px 15px;
            }

            .table-header {
                flex-wrap:wrap;
                align-items:flex-start;
            }

            .table-heading {
                flex-basis:100%;
                gap:10px;
            }

            .table-heading-text {
                flex:1;
            }

            .table-heading h2 {
                font-size:13px;
            }

            .table-heading p {
                font-size:10px;
            }

            .table-header-right {
                width:100%;
                justify-content:flex-end;
            }

            .table-unit {
                min-width:900px;
            }

            .total-score-box {
                min-width:145px;
                padding:10px 15px 10px 17px;
            }

            .total-score-value {
                font-size:25px;
            }

            .kpi-divider {
                gap:10px;
                margin:30px 0 24px;
            }

            .kpi-divider-content {
                max-width:75%;
            }

            .kpi-divider-content h2 {
                font-size:18px;
            }

            .kpi-divider-content p {
                font-size:10px;
            }

            .kpi-divider-content span {
                font-size:9px;
            }

            .semester-history {
                padding:18px;
            }

            .semester-chart-grid {
                grid-template-columns:1fr;
            }

            .semester-chart-container {
                height:250px;
            }

            .semester-chart-container.radar-container {
                height:270px;
            }

            .semester-chart-card.chart-wide {
                grid-column:auto;
            }

            .semester-history-header h2 {
                font-size:17px;
            }
        }

        @media(max-width:420px) {
            .brand {
                gap:8px;
            }

            .brand-name {
                max-width:190px;
                font-size:10px;
            }

            .logout-button {
                width:65px;
                height:40px;
                font-size:11px;
            }

            .avatar {
                display:none;
            }

            .stat-number {
                font-size:30px;
            }

            .table-heading-icon {
                width:37px;
                height:37px;
            }

            .total-score-label {
                font-size:8px;
            }

            .semester-chart-card {
                padding:14px;
            }

            .notification-menu {
                right:-75px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">

    <div class="brand">
        <div class="brand-logo">
            <img
                src="{{ asset('assets/images/logopln.png') }}"
                alt="Logo PLN"
                onerror="this.style.display='none'"
            >
        </div>

        <div>
            <div class="brand-name">
                SELF ASSESMENT, MATURITY LEVEL - KPI STREAM SCM
            </div>

            <div class="brand-subtitle">
                PT PLN Nusantara Power Services
            </div>
        </div>
    </div>

    <div class="topbar-actions">

        {{-- NOTIFIKASI --}}
        <div class="notification-wrap">

    <button
        type="button"
        class="notification-toggle"
        id="notificationToggle"
        aria-label="Buka notifikasi"
        aria-expanded="false"
        aria-controls="notificationMenu"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            width="22"
            height="22"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>

        @if (($jumlahNotifikasiBelumDibaca ?? 0) > 0)
            <span class="notification-count">
                {{ $jumlahNotifikasiBelumDibaca > 99 ? '99+' : $jumlahNotifikasiBelumDibaca }}
            </span>
        @endif
    </button>

    <div
        class="notification-menu"
        id="notificationMenu"
        hidden
    >

        <div class="notification-menu-header">
            <h3>Notifikasi Terbaru</h3>

            <span>
                {{ $jumlahNotifikasiBelumDibaca ?? 0 }} belum dibaca
            </span>
        </div>

        <div class="notification-list">

            @forelse (($notifikasiTerbaru ?? collect()) as $notification)

                @php
                    $data = $notification->data ?? [];
                    $isUnread = is_null($notification->read_at);

                    $notificationTitle = $data['title'] ?? 'Pemberitahuan';
                    $notificationMessage = $data['message'] ?? 'Ada pemberitahuan terbaru.';
                    $notificationType = $data['type'] ?? 'info';

                    $notificationIcon = match ($notificationType) {
                        'approved' => '✓',
                        'revision' => '!',
                        'rejected' => '×',
                        'pending' => '◷',
                        default => '●',
                    };
                @endphp

                <div class="notification-item {{ $isUnread ? 'unread' : '' }}">

                    <div class="notification-item-icon">
                        {{ $notificationIcon }}
                    </div>

                    <div class="notification-item-content">

                        <div class="notification-item-title">
                            {{ $notificationTitle }}
                        </div>

                        <div class="notification-item-message">
                            {{ $notificationMessage }}
                        </div>

                        <span class="notification-item-time">
                            {{ $notification->created_at?->diffForHumans() ?? '' }}
                        </span>

                        @if ($isUnread)
                            <form
                                action="{{ route('unit.notifications.read', $notification->id) }}"
                                method="POST"
                                class="notification-read-form"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="notification-read-button"
                                >
                                    Tandai sudah dibaca
                                </button>
                            </form>
                        @endif

                    </div>

                    @if ($isUnread)
                        <span class="notification-unread-dot"></span>
                    @endif

                </div>

            @empty

                <div class="notification-empty">

                    <div class="notification-empty-icon">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="32"
                            height="32"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>
                    </div>

                    <strong>Belum ada notifikasi</strong>

                    <p>
                        Pemberitahuan terbaru akan muncul di sini.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="notification-menu-footer">

            <a href="{{ route('unit.notifications.index') }}">
                Lihat Semua Notifikasi →
            </a>

            @if (($jumlahNotifikasiBelumDibaca ?? 0) > 0)
                <form
                    action="{{ route('unit.notifications.readAll') }}"
                    method="POST"
                >
                    @csrf

                    <button
                        type="submit"
                        class="notification-read-button"
                    >
                        Baca semua
                    </button>
                </form>
            @endif

        </div>

    </div>
</div>

        {{-- PROFIL UNIT --}}
        <div class="profile">

            <div class="avatar">{{ $inisial }}</div>

            <div class="profile-info">
                <div class="profile-name">{{ $namaUnit }}</div>
                <div class="profile-role">{{ $namaPekerja }} · Pekerja</div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    Keluar
                </button>
            </form>

        </div>

    </div>

</header>

<main class="dashboard">

    <img
        src="{{ asset('assets/images/robot-pln.png') }}"
        class="robot-top"
        alt="Maskot PLN"
        onerror="this.style.display='none'"
    >

    <img
        src="{{ asset('assets/images/robot-pln.png') }}"
        class="robot-bottom"
        alt=""
        onerror="this.style.display='none'"
    >

    <section class="page-heading">
        <h1>Portal Unit {{ $namaUnit }}</h1>

        <div class="title-underline"></div>

        <p>
            Lengkapi dokumen bukti dan pantau capaian self-assessment unit Anda.
        </p>
    </section>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DROPDOWN PERIODE --}}
    <section class="period-selector">

        <div class="period-info">
            <div class="period-icon">▦</div>

            <div>
                <h2>Periode Penilaian</h2>

                <p>
                    Pilih periode triwulan untuk melihat dokumen dan capaian unit.
                </p>
            </div>
        </div>

        @if ($daftarPeriode->isNotEmpty())

            <form
                class="period-form"
                action="{{ route('dashboardUnit') }}"
                method="GET"
            >

                <select
                    class="period-dropdown"
                    name="periode"
                    aria-label="Pilih periode penilaian"
                    onchange="this.form.submit()"
                >

                    @foreach ($daftarPeriode as $period)

                        <option
                            value="{{ $period->id }}"
                            @selected((string) $periodeId === (string) $period->id)
                        >
                            {{ $period->nama_periode ?? $period->nama ?? $period->kode }}

                            @if (!empty($period->status))
                                — {{ ucfirst($period->status) }}
                            @endif
                        </option>

                    @endforeach

                </select>

            </form>

        @else

            <div class="period-form">
                <span
                    class="period-dropdown"
                    style="display:flex;align-items:center;color:#9a6b22;background:#fffaf0;border-color:#f4dfb7"
                >
                    Periode belum tersedia
                </span>
            </div>

        @endif

    </section>

    @if ($selectedPeriod)

        <div class="period-current">
            <span class="period-dot"></span>

            Sedang menampilkan:

            <strong>
                {{ $selectedPeriod->nama_periode ?? $selectedPeriod->nama ?? $selectedPeriod->kode }}
            </strong>

            <span>
                · {{ $canUpload ? 'Periode aktif - upload diizinkan' : 'Hanya lihat - upload ditutup' }}
            </span>
        </div>

    @endif

    {{-- STATISTIK --}}
    <section class="stats-grid">

        <article class="stat-card blue">

            <div class="stat-icon">♟</div>

            <div class="stat-content">

                <div class="stat-label">
                    Rata-rata Realisasi ML dan KPI
                </div>

                <div class="stat-number">
                    {{ number_format($totalRealisasi, 2, ',', '.') }}
                </div>

                <div class="stat-description">
                    Rata-rata nilai Maturity Level dan KPI
                </div>

            </div>

        </article>

        <article class="stat-card green">

            <div class="stat-icon">◎</div>

            <div class="stat-content">

                <div class="stat-label">
                    Target Kontrak Kinerja
                </div>

                <div class="stat-number">
                    {{ $nilaiKonkin ?? '-' }}
                </div>

                <div class="stat-description">
                    Target capaian
                </div>

            </div>

        </article>

    </section>

    {{-- TABEL MATURITY LEVEL --}}
    <section class="table-card">

        <div class="table-header">

            <div class="table-heading">

                <div class="table-heading-icon">▤</div>

                <div class="table-heading-text">

                    <h2>
                        LAMPIRAN PEDOMAN MATURITY LEVEL SUPPLY CHAIN MANAGEMENT (MATURITY)
                    </h2>

                    <p>
                        Pilih Sub Area untuk melengkapi atau meninjau dokumen bukti.
                    </p>

                    <div class="history-action">

                        <a
                            href="{{ route('riwayatKpi', ['periode' => $periodeId]) }}"
                            class="history-button"
                        >
                            <span class="history-icon">↶</span>
                            Riwayat KPI
                            <span>→</span>
                        </a>

                    </div>

                </div>

            </div>

            <div class="table-header-right">

                <aside class="total-score-box">

                    <div class="total-score-label">
                        TOTAL SCORE ML
                    </div>

                    <div class="total-score-value">
                        {{ number_format($nilaiMl, 2, ',', '.') }}
                    </div>

                    <div class="total-score-caption">
                        Indeks Maturity Level
                    </div>

                </aside>

            </div>

        </div>

        <div class="table-wrapper">
            @include('Unit.tabel_sub_area')
        </div>

    </section>

    {{-- PEMISAH KPI --}}
    <div class="kpi-divider">

        <div class="kpi-divider-line"></div>

        <div class="kpi-divider-content">

            <span>PENILAIAN UNIT</span>

            <h2>INPUT PENILAIAN KPI</h2>

            <p>
                Input dokumen bukti KPI berdasarkan Sub Area dan Level Unit.
            </p>

        </div>

        <div class="kpi-divider-line"></div>

    </div>

    {{-- TABEL KPI --}}
    <section class="table-card">

        <div class="table-header">

            <div class="table-heading">

                <div class="table-heading-icon">▤</div>

                <div class="table-heading-text">

                    <h2>
                        LAMPIRAN PEDOMAN MATURITY LEVEL SUPPLY CHAIN MANAGEMENT (KPI)
                    </h2>

                    <p>
                        Pilih Sub Area KPI untuk melengkapi atau meninjau dokumen KPI.
                    </p>

                </div>

            </div>

            <div class="table-header-right">

                <aside class="total-score-box">

                    <div class="total-score-label">
                        TOTAL SCORE KPI
                    </div>

                    <div class="total-score-value">
                        {{ number_format($nilaiKpi, 2, ',', '.') }}
                    </div>

                    <div class="total-score-caption">
                        Indeks KPI
                    </div>

                </aside>

            </div>

        </div>

        <div class="table-wrapper">
            @include('Unit.tabel_lampiran_kpi')
        </div>

    </section>

    {{-- RIWAYAT REKAP SEMESTER --}}
    <section class="semester-history">

        <div class="semester-history-header">

            <h2>RIWAYAT REKAP SEMESTER</h2>

            <p>
                Pantau perbandingan nilai Maturity Level dan KPI serta perkembangan
                capaian unit berdasarkan rekap semester yang telah disimpan Admin.
            </p>

        </div>

        <div class="semester-chart-grid">

            {{-- RADAR MATURITY LEVEL --}}
            <div class="semester-chart-card">

                <h3>Spider Chart Maturity Level per Sub Area</h3>

                @if ($radarMl->isNotEmpty())

                    <div class="semester-chart-container radar-container">
                        <canvas id="unitRadarML"></canvas>
                    </div>

                    <p class="semester-note">
                        Capaian nilai setiap Sub Area Maturity Level unit pada skala 0–5.
                    </p>

                @else

                    <div class="chart-empty">
                        Data nilai Maturity Level per Sub Area belum tersedia.
                    </div>

                @endif

            </div>

            {{-- RADAR KPI --}}
            <div class="semester-chart-card">

                <h3>Spider Chart KPI per Sub Area</h3>

                @if ($radarKpi->isNotEmpty())

                    <div class="semester-chart-container radar-container">
                        <canvas id="unitRadarKPI"></canvas>
                    </div>

                    <p class="semester-note">
                        Capaian nilai setiap Sub Area KPI unit pada skala 0–5.
                    </p>

                @else

                    <div class="chart-empty">
                        Data nilai KPI per Sub Area belum tersedia.
                    </div>

                @endif

            </div>

            {{-- PERBANDINGAN NILAI --}}
            <div class="semester-chart-card chart-wide">

                <h3>
                    Perbandingan Nilai Maturity Level dan KPI Saat Ini
                </h3>

                <div class="semester-chart-container">
                    <canvas id="chartPerbandinganSemester"></canvas>
                </div>

                <p class="semester-note">
                    Grafik menggunakan nilai berjalan pada dashboard Unit untuk periode yang dipilih.
                </p>

            </div>

            {{-- GRAFIK PERTUMBUHAN --}}
            <div class="semester-chart-card chart-wide">

                <h3>
                    Grafik Pertumbuhan Rata-rata Nilai Semester
                </h3>

                @if ($riwayatSemester->isNotEmpty())

                    <div class="semester-chart-container">
                        <canvas id="chartTrenSemester"></canvas>
                    </div>

                    <p class="semester-note">
                        Nilai merupakan rata-rata ML dan KPI dari setiap rekap semester yang disimpan Admin.
                    </p>

                @else

                    <div class="semester-empty">

                        <div class="semester-empty-icon">▤</div>

                        <strong>Data Pertumbuhan Belum Tersedia</strong>

                        <p>
                            Grafik pertumbuhan akan muncul setelah Admin menyimpan
                            rekap semester untuk unit ini.
                        </p>

                    </div>

                @endif

            </div>

        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="semester-table-wrapper">

            <table class="semester-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tahun</th>
                        <th>Semester</th>
                        <th>Nilai ML</th>
                        <th>Nilai KPI</th>
                        <th>Rata-rata</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($riwayatSemester as $index => $rekap)

                        @php
                            $rataRataSemester =
                                ((float) $rekap->nilai_ml + (float) $rekap->nilai_kpi) / 2;
                        @endphp

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>{{ $rekap->tahun }}</td>

                            <td>Semester {{ $rekap->semester }}</td>

                            <td>
                                {{ number_format((float) $rekap->nilai_ml, 2, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format((float) $rekap->nilai_kpi, 2, ',', '.') }}
                            </td>

                            <td class="semester-average">
                                {{ number_format($rataRataSemester, 2, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-table">
                                Belum ada rekap semester yang disimpan Admin.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</main>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const nilaiMLSekarang = @json($nilaiMl);
    const nilaiKPISekarang = @json($nilaiKpi);

    const semesterLabels = @json($semesterLabels);
    const nilaiRataRata = @json($nilaiRataRataSemester);

    const dataRadarML = @json($radarMl);
    const dataRadarKPI = @json($radarKpi);

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    Chart.defaults.font.family = 'Poppins';
    Chart.defaults.color = '#315e88';

    function buatRadarChart(canvasId, daftarData, labelDataset) {

        const canvas = document.getElementById(canvasId);

        if (!canvas || !daftarData || daftarData.length === 0) {
            return;
        }

        new Chart(canvas, {
            type: 'radar',

            data: {
                labels: daftarData.map(item => item.label),

                datasets: [{
                    label: labelDataset,

                    data: daftarData.map(item => Number(item.score) || 0),

                    borderColor: '#087bc5',
                    backgroundColor: 'rgba(8, 123, 197, .17)',

                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,

                    pointBackgroundColor: '#087bc5',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,

                    fill: true
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 16,

                            font: {
                                family: 'Poppins',
                                size: 10
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                labelDataset + ': ' +
                                Number(context.raw).toFixed(2)
                        }
                    }
                },

                scales: {
                    r: {
                        min: 0,
                        max: 5,
                        beginAtZero: true,

                        ticks: {
                            stepSize: 1,
                            backdropColor: 'transparent',
                            color: '#7190b0',

                            font: {
                                family: 'Poppins',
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
                            padding: 8,

                            font: {
                                family: 'Poppins',
                                size: 10,
                                weight: '600'
                            }
                        }
                    }
                }
            }
        });
    }

    buatRadarChart('unitRadarML', dataRadarML, 'Maturity Level');
    buatRadarChart('unitRadarKPI', dataRadarKPI, 'KPI');

    // PERBANDINGAN NILAI ML DAN KPI
    const canvasPerbandingan =
        document.getElementById('chartPerbandinganSemester');

    if (canvasPerbandingan) {

        new Chart(canvasPerbandingan, {
            type: 'bar',

            data: {
                labels: ['Periode Terpilih'],

                datasets: [
                    {
                        label: 'Maturity Level',
                        data: [nilaiMLSekarang],
                        backgroundColor: '#078bd0',
                        borderRadius: 6,
                        maxBarThickness: 65
                    },

                    {
                        label: 'KPI',
                        data: [nilaiKPISekarang],
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        maxBarThickness: 65
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18,

                            font: {
                                size: 11
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                context.dataset.label + ': ' +
                                Number(context.raw).toFixed(2)
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // GRAFIK PERTUMBUHAN SEMESTER
    const canvasTren =
        document.getElementById('chartTrenSemester');

    if (
        canvasTren &&
        semesterLabels.length > 0 &&
        nilaiRataRata.length > 0
    ) {

        new Chart(canvasTren, {
            type: 'line',

            data: {
                labels: semesterLabels,

                datasets: [{
                    label: 'Rata-rata ML dan KPI',

                    data: nilaiRataRata,

                    borderColor: '#078bd0',
                    backgroundColor: 'rgba(7, 139, 208, 0.12)',

                    fill: true,
                    tension: .3,

                    pointRadius: 5,
                    pointHoverRadius: 7,

                    pointBackgroundColor: '#078bd0',
                    borderWidth: 3
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18,

                            font: {
                                size: 11
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                'Rata-rata: ' +
                                Number(context.raw).toFixed(2)
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

});
</script>

{{-- JAVASCRIPT DROPDOWN NOTIFIKASI --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationToggle = document.getElementById('notificationToggle');
    const notificationMenu = document.getElementById('notificationMenu');

    if (!notificationToggle || !notificationMenu) {
        return;
    }

    function openNotificationMenu() {
        notificationMenu.hidden = false;
        notificationToggle.setAttribute('aria-expanded', 'true');
    }

    function closeNotificationMenu() {
        notificationMenu.hidden = true;
        notificationToggle.setAttribute('aria-expanded', 'false');
    }

    notificationToggle.addEventListener('click', function (event) {
        event.stopPropagation();

        if (notificationMenu.hidden) {
            openNotificationMenu();
        } else {
            closeNotificationMenu();
        }
    });

    notificationMenu.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function () {
        closeNotificationMenu();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeNotificationMenu();
        }
    });
});
</script>

</body>
</html>
