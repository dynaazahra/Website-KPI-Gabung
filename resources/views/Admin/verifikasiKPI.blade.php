<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi KPI | PLN NPS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(ellipse at 8% 100%, rgba(102, 215, 255, .20), transparent 35%),
                linear-gradient(135deg, #edf8ff 0%, #f5f9fd 55%, #e4f5ff 100%);
            color: #17436b;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            overflow-x: hidden;
        }

        button,
        textarea {
            font-family: inherit;
        }

        .robot-watermark {
            position: fixed;
            left: -22px;
            bottom: -8px;
            z-index: 0;
            width: 235px;
            pointer-events: none;
            opacity: .27;
        }

        .robot-watermark img {
            width: 100%;
            height: auto;
            display: block;
            animation: robotFloat 4s ease-in-out infinite;
        }

        @keyframes robotFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        .page {
            position: relative;
            z-index: 1;
            width: calc(100% - 64px);
            max-width: 1600px;
            margin: 24px auto 45px;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 48px;
            margin-bottom: 22px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid #d6eafb;
            border-radius: 11px;
            background: rgba(255, 255, 255, .9);
            color: #087fca;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .back-link:hover {
            background: #e7f6ff;
            border-color: #9cdef4;
            transform: translateX(-2px);
        }

        .layout {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .sidebar,
        .main-card {
            border: 1px solid #d8eaf7;
            border-radius: 18px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 8px 28px rgba(34, 100, 148, .07);
        }

        .sidebar {
            position: sticky;
            top: 15px;
            min-width: 0;
            padding: 20px 14px;
        }

        .sidebar-label {
            margin: 0 5px 3px;
            color: #7895ad;
            font-size: 11px;
        }

        .sidebar h3 {
            margin: 0 5px 18px;
            color: #17436b;
            font-size: 15px;
            font-weight: 800;
        }

        .side-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 7px;
            min-height: 43px;
            margin-bottom: 7px;
            padding: 11px 9px;
            border: 1px solid transparent;
            border-radius: 10px;
            color: #17436b;
            font-size: 10px;
            line-height: 1.5;
            text-decoration: none;
            transition: .2s;
        }

        .side-item:hover,
        .side-item.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
        }

        .side-item.active {
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }

        .side-score {
            flex-shrink: 0;
            padding: 5px 8px;
            border-radius: 20px;
            background: #eaf5ff;
            color: #087fca;
            font-size: 9px;
            font-weight: 700;
        }

        .main-card {
            min-width: 0;
            padding: 26px;
            overflow: hidden;
        }

        .flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #bcebd5;
            border-radius: 11px;
            background: #e9fbf2;
            color: #168353;
        }

        .flash.error {
            border-color: #f2c9cc;
            background: #fff0f0;
            color: #c83e48;
        }

        .overview {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 205px;
            gap: 25px;
            align-items: stretch;
            margin-bottom: 23px;
        }

        .eyebrow {
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
        }

        .overview h1 {
            margin: 5px 0 7px;
            color: #17436b;
            font-size: clamp(24px, 2vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
            line-height: 1.35;
        }

        .description {
            max-width: 650px;
            margin: 0;
            color: #64839e;
            font-size: 11px;
            line-height: 1.8;
        }

        .score-card {
            padding: 18px;
            border: 1px solid #d6edf9;
            border-left: 4px solid #12b9d7;
            border-radius: 14px;
            background: linear-gradient(145deg, #eefaff, #fff);
        }

        .score-card span {
            color: #6987a0;
            font-size: 10px;
        }

        .score-card strong {
            display: block;
            margin: 3px 0;
            color: #17436b;
            font-size: 31px;
            font-weight: 800;
        }

        .score-card p {
            margin: 0;
            color: #6987a0;
            font-size: 10px;
            line-height: 1.65;
        }

        .info-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }

        .info-chip {
            padding: 7px 11px;
            border: 1px solid #d6e8f5;
            border-radius: 8px;
            background: #f7fbff;
            color: #64839e;
            font-size: 10px;
        }

        .info-chip strong {
            color: #17436b;
        }

        .indicator-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 10px 0 16px;
            padding: 14px 16px;
            border-left: 4px solid #12b9d7;
            border-radius: 0 10px 10px 0;
            background: #f2faff;
        }

        .indicator-heading h2 {
            margin: 0 0 4px;
            color: #17436b;
            font-size: 15px;
            font-weight: 800;
        }

        .indicator-heading p {
            margin: 0;
            color: #7893aa;
            font-size: 10px;
        }

        .indicator-code {
            padding: 7px 11px;
            border-radius: 8px;
            background: #e2f3ff;
            color: #087fca;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .level-tabs {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .level-tab {
            display: flex;
            min-width: 0;
            min-height: 90px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 8px;
            border: 1px solid #d8e2ec;
            border-radius: 11px;
            background: #fff;
            color: #17436b;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .level-tab:hover {
            transform: translateY(-2px);
            border-color: #9acde9;
            background: #f4faff;
        }

        .level-tab.active {
            border-color: #173f73;
            background: #173f73;
            color: #fff;
            box-shadow: 0 4px 12px rgba(23, 63, 115, .16);
        }

        .level-tab-title {
            font-size: 11px;
            font-weight: 700;
        }

        .level-tab-range {
            margin-top: 5px;
            font-size: 9px;
            font-weight: 600;
        }

        .level-tab-value {
            margin-top: 5px;
            color: #657b93;
            font-size: 9px;
        }

        .level-tab.active .level-tab-value,
        .level-tab.active .level-tab-status {
            color: #dbeafe;
        }

        .level-tab-status {
            margin-top: 4px;
            color: #17834a;
            font-size: 9px;
            font-weight: 600;
        }

        .level-tab-status.incomplete {
            color: #657b93;
        }

        .level-panel {
            display: none;
        }

        .level-panel.active {
            display: block;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 24px 0 14px;
        }

        .section-heading small {
            color: #087fca;
            font-size: 10px;
        }

        .section-heading h3 {
            margin: 3px 0 0;
            color: #17436b;
            font-size: 17px;
            font-weight: 800;
        }

        .section-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .criteria-count {
            color: #64839e;
            font-size: 10px;
            white-space: nowrap;
        }

        .level-score {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 10px;
            border: 1px solid #d6e8f5;
            border-radius: 11px;
            background: #fff;
            white-space: nowrap;
        }

        .level-score span {
            color: #657b93;
            font-size: 10px;
        }

        .level-score strong {
            display: flex;
            min-width: 33px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #dff8f6;
            color: #008f9d;
            font-size: 12px;
        }

        .criteria-card {
            margin-bottom: 14px;
            padding: 17px;
            border: 1px solid #d6e7f4;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(28, 94, 145, .035);
            transition: .2s;
        }

        .criteria-card:hover {
            border-color: #b9dff3;
            box-shadow: 0 7px 20px rgba(28, 94, 145, .07);
        }

        .criteria-card.locked {
            border-color: #e0e8f0;
            background: #f8fafc;
            box-shadow: none;
        }

        .criteria-header {
            display: grid;
            grid-template-columns: 30px minmax(0, 1fr) 108px 168px;
            align-items: center;
            gap: 12px;
        }

        .number {
            display: flex;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcf7eb;
            color: #16885d;
            font-size: 10px;
            font-weight: 700;
        }

        .number.error {
            background: #ffe8e8;
            color: #d83b48;
        }

        .criteria-title {
            color: #17436b;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.7;
        }

        .locked .criteria-title {
            color: #8795a5;
        }

        .index-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            min-height: 39px;
            padding: 5px 8px;
            border: 1px solid #d7e7f4;
            border-radius: 10px;
            background: #fbfdff;
            color: #657b93;
            font-size: 9px;
        }

        .index-value {
            display: flex;
            width: 24px;
            height: 24px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dff8eb;
            color: #16885d;
            font-weight: 700;
        }

        .index-value.zero {
            background: #ffe8e8;
            color: #d83b48;
        }

        .actions {
            display: flex;
            min-height: 39px;
            overflow: hidden;
            border: 1px solid #d7e7f4;
            border-radius: 10px;
        }

        .actions form {
            flex: 1;
            margin: 0;
        }

        .actions button {
            width: 100%;
            height: 100%;
            padding: 7px 5px;
            border: 0;
            border-right: 1px solid #d7e7f4;
            background: #fff;
            color: #173451;
            font-size: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .actions form:last-child button {
            border-right: 0;
        }

        .actions .yes.active {
            background: #dcf7e9;
            color: #148353;
            font-weight: 700;
        }

        .actions .no.active {
            background: #ffe7e7;
            color: #c62835;
            font-weight: 700;
        }

        .actions button:disabled {
            background: #f5f8fb;
            color: #a6b1bd;
            cursor: not-allowed;
        }

        .locked-message {
            margin: 13px 0;
            padding: 11px 13px;
            border-left: 3px solid #e05c64;
            border-radius: 0 9px 9px 0;
            background: #fff0f0;
            color: #bd3b42;
            font-size: 10px;
            line-height: 1.7;
        }

        .field {
            margin: 12px 0 12px 40px;
        }

        .field label {
            display: block;
            margin-bottom: 9px;
            color: #6987a0;
            font-size: 11px;
            font-weight: 600;
        }

        .field textarea {
            display: block;
            width: 100%;
            min-height: 75px;
            padding: 12px 14px;
            border: 1px solid #d2e4f1;
            border-radius: 11px;
            background: #fff;
            color: #244b68;
            font-size: 11px;
            line-height: 1.7;
            resize: vertical;
        }

        .field textarea:focus {
            outline: none;
            border-color: #12b9d7;
            box-shadow: 0 0 0 3px rgba(18, 185, 215, .10);
        }

        .field textarea:disabled {
            background: #f5f8fb;
            color: #98a8b7;
        }

        .save-note {
            margin-top: 9px;
            padding: 9px 14px;
            border: 1px solid #cde4f5;
            border-radius: 10px;
            background: #fff;
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .save-note:hover {
            background: #eaf7ff;
            border-color: #9bdcf4;
        }

        .save-note:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .evidence {
            margin-left: 40px;
            padding: 15px;
            border: 1px dashed #c4ddec;
            border-radius: 12px;
            background: #f7fbff;
        }

        .evidence h4 {
            margin: 0 0 5px;
            color: #17436b;
            font-size: 12px;
            font-weight: 700;
        }

        .evidence-description {
            margin: 0;
            color: #7893aa;
            font-size: 10px;
            line-height: 1.7;
        }

        .evidence-content {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #dceaf5;
        }

        .file-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid #d9e9f5;
            border-radius: 10px;
            background: #fff;
        }

        .file-icon {
            display: flex;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid #a8e2f4;
            border-radius: 8px;
            background: #eafaff;
            color: #0786b9;
            font-size: 9px;
            font-weight: 700;
        }

        .file-info {
            flex: 1;
            min-width: 0;
        }

        .file-info strong {
            display: block;
            overflow-wrap: anywhere;
            color: #17436b;
            font-size: 11px;
        }

        .file-info span {
            display: block;
            margin-top: 5px;
            color: #7893aa;
            font-size: 9px;
        }

        .file-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .file-links a {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            padding: 7px 13px;
            border: 1px solid #d2e5f3;
            border-radius: 9px;
            background: #fff;
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .file-links a.open {
            color: #17436b;
        }

        .file-links a.disabled {
            opacity: .45;
            pointer-events: none;
        }

        .empty-file,
        .empty-kpi {
            padding: 18px 14px;
            border: 1px dashed #d1e1ee;
            border-radius: 9px;
            background: #fff;
            color: #879caf;
            font-size: 11px;
            text-align: center;
        }

        @media(max-width: 1100px) {
            .page {
                width: calc(100% - 36px);
            }

            .layout {
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 15px;
            }

            .main-card {
                padding: 20px;
            }

            .criteria-header {
                grid-template-columns: 28px minmax(0, 1fr) 100px;
            }

            .criteria-header .actions {
                grid-column: 2 / -1;
            }
        }

        @media(max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
                display: none;
            }

            .robot-watermark {
                width: 175px;
                opacity: .17;
            }
        }

        @media(max-width: 600px) {
            .page {
                width: calc(100% - 20px);
                margin-top: 12px;
            }

            .page-top {
                align-items: flex-start;
            }

            .main-card {
                padding: 14px;
            }

            .overview {
                grid-template-columns: 1fr;
            }

            .indicator-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .level-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .level-tab {
                min-height: 82px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-meta {
                width: 100%;
                justify-content: space-between;
            }

            .criteria-card {
                padding: 13px;
            }

            .criteria-header {
                grid-template-columns: 28px minmax(0, 1fr);
                align-items: start;
            }

            .criteria-header .index-box,
            .criteria-header .actions {
                grid-column: 1 / -1;
            }

            .field,
            .evidence {
                margin-left: 0;
            }

            .file-row {
                flex-wrap: wrap;
            }

            .file-info {
                flex-basis: calc(100% - 50px);
            }

            .file-links {
                width: 100%;
                justify-content: flex-end;
            }

            .robot-watermark {
                width: 135px;
                left: -25px;
                opacity: .12;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .robot-watermark img {
                animation: none;
            }
        }

        .indicator-nav {
            width: 100%;
            font-family: inherit;
            text-align: left;
            cursor: pointer;
        }

        .indicator-nav.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }

        /* Navigasi indikator */
        .indicator-nav {
            width: 100%;
            font-family: inherit;
            text-align: left;
            cursor: pointer;
        }

        .indicator-nav.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }

        /* Hanya satu indikator yang ditampilkan */
        .indicator-section {
            display: none;
        }

        .indicator-section.active {
            display: block;
        }

        /* Navigasi halaman indikator */
        .indicator-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #dceaf5;
        }

        .indicator-pagination button {
            padding: 10px 16px;
            border: 1px solid #cde4f5;
            border-radius: 9px;
            background: #fff;
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .indicator-pagination button:hover:not(:disabled) {
            background: #eaf7ff;
        }

        .indicator-pagination button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .indicator-pagination span {
            color: #64839e;
            font-size: 10px;
            font-weight: 600;
        }

        @media(max-width: 900px) {
            .sidebar {
                display: block;
                position: static;
            }
        }

        @media(max-width: 600px) {
            .indicator-pagination {
                flex-wrap: wrap;
            }

            .indicator-pagination button {
                flex: 1;
            }

            .indicator-pagination span {
                order: -1;
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>



<body>
    <div class="robot-watermark" aria-hidden="true">
        <img src="{{ asset('assets/images/robot-pln.png') }}" alt="">
    </div>

    <div class="page">

        <div class="page-top">
            <a href="{{ route('dashboardVerifikasiKPI') }}" class="back-link">
                Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="flash">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="flash error">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $levelNames = [
                1 => 'Fire Fighting',
                2 => 'Stabilizing',
                3 => 'Preventing',
                4 => 'Optimizing',
                5 => 'Excellence',
            ];
        @endphp

        <div class="layout">

            {{-- SIDEBAR INDIKATOR --}}
            <aside class="sidebar">
                <p class="sidebar-label">Penilaian KPI</p>

                <h3>{{ $assessment->unit->nama_unit ?? 'Unit' }}</h3>

                @forelse ($assessment->details as $detail)
                    <button type="button" class="side-item indicator-nav {{ $loop->first ? 'active' : '' }}"
                        onclick="showIndicator({{ $loop->index }})">

                        <span>
                            {{ $detail->indicator->nama_indikator ?? 'Indikator KPI' }}
                        </span>

                        <span class="side-score">
                            {{ $detail->selectedCriteria->count() }}
                        </span>
                    </button>
                @empty
                    <p class="description">
                        Belum ada indikator KPI.
                    </p>
                @endforelse
            </aside>

            {{-- KONTEN UTAMA --}}
            <main class="main-card">

                {{-- INFORMASI PENILAIAN --}}
                <div class="overview">
                    <div>
                        <span class="eyebrow">
                            VERIFIKASI PENILAIAN KPI
                        </span>

                        <h1>
                            {{ $assessment->unit->nama_unit ?? 'Unit' }}
                        </h1>

                        <p class="description">
                            Verifikasi dokumen bukti dan hasil penilaian KPI
                            berdasarkan kriteria pada setiap level.
                        </p>

                        <div class="info-list">
                            <div class="info-chip">
                                Periode:
                                <strong>
                                    {{ $assessment->tahun }} - {{ $assessment->semester }}
                                </strong>
                            </div>

                            <div class="info-chip">
                                Status:
                                <strong>
                                    {{ ucfirst($assessment->status) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="score-card">
                        <span>Status Penilaian</span>

                        <strong>
                            {{ $assessment->status === 'submitted' ? 'Review' : ucfirst($assessment->status) }}
                        </strong>

                        <p>
                            Status penilaian KPI unit yang sedang diperiksa oleh admin.
                        </p>
                    </div>
                </div>

                {{-- DAFTAR INDIKATOR --}}
                @forelse ($assessment->details as $detail)

                    <section class="indicator-section {{ $loop->first ? 'active' : '' }}"
                        id="indikator-{{ $detail->id }}" data-indicator-index="{{ $loop->index }}">

                        {{-- JUDUL INDIKATOR --}}
                        <div class="indicator-heading">
                            <div>
                                <h2>
                                    {{ $detail->indicator->nama_indikator ?? 'Indikator KPI' }}
                                </h2>

                                <p>
                                    Sub Area:
                                    {{ $detail->indicator->kode_sub_area ?? '' }}
                                    {{ $detail->indicator->nama_sub_area ?? '-' }}
                                </p>
                            </div>

                            <span class="indicator-code">
                                {{ $detail->indicator->kode_area ?? '-' }}
                            </span>
                        </div>

                        {{-- TAB LEVEL 1-5 --}}
                        <div class="level-tabs">

                            @foreach ($levelNames as $levelNumber => $levelName)
                                @php
                                    $levelCriteria = $detail->selectedCriteria->filter(
                                        fn($selected) => (int) ($selected->criterion->level_number ?? 0) ===
                                            $levelNumber,
                                    );

                                    $totalSesuaiLevel = $levelCriteria->where('status_verifikasi', 'sesuai')->count();

                                    $range =
                                        $levelNumber === 1 ? '0 < x ≤ 1' : $levelNumber - 1 . ' < x ≤ ' . $levelNumber;
                                @endphp

                                <button type="button" class="level-tab {{ $levelNumber === 1 ? 'active' : '' }}"
                                    onclick="showLevel(this, 'level-{{ $detail->id }}-{{ $levelNumber }}')">

                                    <span class="level-tab-title">
                                        Level {{ $levelNumber }}
                                    </span>

                                    <span class="level-tab-range">
                                        {{ $range }}
                                    </span>

                                    <span class="level-tab-value">
                                        {{ $levelName }}
                                    </span>

                                    <span class="level-tab-status {{ $totalSesuaiLevel < 5 ? 'incomplete' : '' }}">
                                        {{ $totalSesuaiLevel }}/1 Sesuai
                                    </span>
                                </button>
                            @endforeach

                        </div>

                        {{-- KONTEN SETIAP LEVEL --}}
                        @foreach ($levelNames as $levelNumber => $levelName)
                            @php
                                $levelCriteria = $detail->selectedCriteria
                                    ->filter(
                                        fn($selected) => (int) ($selected->criterion->level_number ?? 0) ===
                                            $levelNumber,
                                    )
                                    ->sortBy('criterion.id')
                                    ->values();

                                $totalLevel = $levelCriteria->count();

                                $totalSesuaiLevel = $levelCriteria->where('status_verifikasi', 'sesuai')->count();
                            @endphp

                            <div class="level-panel {{ $levelNumber === 1 ? 'active' : '' }}"
                                id="level-{{ $detail->id }}-{{ $levelNumber }}">

                                <div class="section-heading">
                                    <div>
                                        <small>Level {{ $levelNumber }}</small>
                                        <h3>{{ $levelName }}</h3>
                                    </div>

                                    <div class="section-meta">
                                        <span class="criteria-count">
                                            {{ $totalLevel }} kriteria
                                        </span>

                                        <div class="level-score">
                                            <span>Sesuai</span>
                                            <strong>
                                                {{ $totalSesuaiLevel }}/5
                                            </strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- DAFTAR KRITERIA --}}
                                @forelse ($levelCriteria as $i => $item)
                                    @php
                                        $status = $item->status_verifikasi ?? 'menunggu';

                                        $fileAda = !empty($item->file_bukti);

                                        $filePath = $item->file_bukti;

                                        $namaFile = $fileAda ? basename($filePath) : null;

                                        $ekstensiFile = $fileAda
                                            ? strtoupper(pathinfo($filePath, PATHINFO_EXTENSION))
                                            : 'FILE';
                                    @endphp

                                    <section class="criteria-card" data-status="{{ $status }}"
                                        data-file="{{ $fileAda ? '1' : '0' }}">

                                        <div class="criteria-header">

                                            <div class="number {{ $status === 'tidak_sesuai' ? 'error' : '' }}">
                                                {{ $i + 1 }}
                                            </div>

                                            <div class="criteria-title">
                                                {{ $item->criterion->criterion_text ?? 'Kriteria tidak ditemukan' }}
                                            </div>

                                            <div class="index-box">
                                                <span>Indeks dokumen</span>

                                                <strong class="index-value {{ !$fileAda ? 'zero' : '' }}">
                                                    {{ $fileAda ? 1 : 0 }}
                                                </strong>
                                            </div>

                                            <div class="actions">

                                                {{-- TOMBOL SESUAI --}}
                                                <form action="{{ route('verifikasiKPI.updateStatus', $item->id) }}"
                                                    method="POST">

                                                    @csrf

                                                    <input type="hidden" name="status_verifikasi" value="sesuai">

                                                    <button type="submit"
                                                        class="yes {{ $status === 'sesuai' ? 'active' : '' }}"
                                                        {{ !$fileAda || $assessment->status !== 'submitted' ? 'disabled' : '' }}>
                                                        Sesuai
                                                    </button>
                                                </form>

                                                {{-- TOMBOL TIDAK SESUAI --}}
                                                <form action="{{ route('verifikasiKPI.updateStatus', $item->id) }}"
                                                    method="POST">

                                                    @csrf

                                                    <input type="hidden" name="status_verifikasi" value="tidak_sesuai">

                                                    <button type="submit"
                                                        class="no {{ $status === 'tidak_sesuai' ? 'active' : '' }}"
                                                        {{ !$fileAda || $assessment->status !== 'submitted' ? 'disabled' : '' }}>
                                                        Tidak sesuai
                                                    </button>
                                                </form>

                                            </div>
                                        </div>

                                        {{-- CATATAN VERIFIKATOR --}}
                                        <div class="field">
                                            <label for="note-{{ $item->id }}">
                                                Catatan verifikator
                                            </label>

                                            <form action="{{ route('verifikasiKPI.updateCatatan', $item->id) }}"
                                                method="POST">

                                                @csrf

                                                <textarea id="note-{{ $item->id }}" name="catatan_admin" placeholder="Tambahkan catatan hasil pemeriksaan"
                                                    {{ !$fileAda || $assessment->status !== 'submitted' ? 'disabled' : '' }}>{{ old('catatan_admin', $item->catatan_admin) }}</textarea>

                                                <button type="submit" class="save-note"
                                                    {{ !$fileAda || $assessment->status !== 'submitted' ? 'disabled' : '' }}>
                                                    Simpan catatan
                                                </button>
                                            </form>
                                        </div>

                                        {{-- LAMPIRAN BUKTI --}}
                                        <div class="evidence">
                                            <h4>Lampiran bukti</h4>

                                            <p class="evidence-description">
                                                Buka file untuk diperiksa, lalu tentukan hasil verifikasinya.
                                            </p>

                                            <div class="evidence-content">

                                                @if ($fileAda)
                                                    <div class="file-row">

                                                        <div class="file-icon">
                                                            {{ $ekstensiFile }}
                                                        </div>

                                                        <div class="file-info">
                                                            <strong>
                                                                {{ $namaFile }}
                                                            </strong>

                                                            <span>
                                                                Bukti yang diunggah oleh unit
                                                            </span>
                                                        </div>

                                                        <div class="file-links">

                                                            <a class="open"
                                                                href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($filePath) }}"
                                                                target="_blank" rel="noopener noreferrer">
                                                                Open
                                                            </a>

                                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($filePath) }}"
                                                                download>
                                                                Download
                                                            </a>

                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="empty-file">
                                                        Belum ada lampiran yang diunggah oleh unit.
                                                    </div>
                                                @endif

                                            </div>
                                        </div>

                                    </section>

                                @empty

                                    <div class="empty-file">
                                        Belum ada kriteria pada level {{ $levelNumber }}.
                                    </div>
                                @endforelse

                            </div>
                        @endforeach

                    </section>

                    @empty

                        <div class="empty-kpi">
                            Belum ada detail penilaian KPI untuk unit ini.
                        </div>
                    @endforelse

                    {{-- NAVIGASI ANTAR INDIKATOR --}}
                    @if ($assessment->details->count() > 0)
                        <div class="indicator-pagination">

                            <button type="button" id="prevIndicator" onclick="navigateIndicator(-1)" disabled>
                                Sebelumnya
                            </button>

                            <span id="indicatorPage">
                                Indikator 1 dari {{ $assessment->details->count() }}
                            </span>

                            <button type="button" id="nextIndicator" onclick="navigateIndicator(1)"
                                {{ $assessment->details->count() <= 1 ? 'disabled' : '' }}>
                                Selanjutnya
                            </button>

                        </div>
                    @endif

                </main>
            </div>
        </div>

        <script>
            // =========================================
            // NAVIGASI ANTAR INDIKATOR
            // =========================================

            let currentIndicator = 0;

            function showIndicator(index) {
                const indicators = document.querySelectorAll('.indicator-section');
                const navigation = document.querySelectorAll('.indicator-nav');

                if (index < 0 || index >= indicators.length) {
                    return;
                }

                currentIndicator = index;

                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === index);
                });

                navigation.forEach((nav, i) => {
                    nav.classList.toggle('active', i === index);
                });

                const prevButton = document.getElementById('prevIndicator');
                const nextButton = document.getElementById('nextIndicator');
                const pageText = document.getElementById('indicatorPage');

                if (prevButton) {
                    prevButton.disabled = index === 0;
                }

                if (nextButton) {
                    nextButton.disabled = index === indicators.length - 1;
                }

                if (pageText) {
                    pageText.textContent =
                        `Indikator ${index + 1} dari ${indicators.length}`;
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function navigateIndicator(direction) {
                showIndicator(currentIndicator + direction);
            }


            // =========================================
            // NAVIGASI LEVEL
            // =========================================

            function showLevel(button, panelId) {
                const indicator = button.closest('.indicator-section');

                indicator.querySelectorAll('.level-tab').forEach(tab => {
                    tab.classList.remove('active');
                });

                indicator.querySelectorAll('.level-panel').forEach(panel => {
                    panel.classList.remove('active');
                });

                button.classList.add('active');

                const panel = document.getElementById(panelId);

                if (panel) {
                    panel.classList.add('active');
                }
            }


            // =========================================
            // PENGUNCIAN KRITERIA
            // =========================================

            function updateCriteria() {
                document.querySelectorAll('.level-panel').forEach(panel => {

                    const cards = [
                        ...panel.querySelectorAll('.criteria-card')
                    ];

                    let sebelumnyaSesuai = true;

                    cards.forEach(card => {

                        const fileAda = card.dataset.file === '1';
                        const status = card.dataset.status || '';

                        const terkunci = !sebelumnyaSesuai;
                        const indeks = !terkunci && fileAda ? 1 : 0;

                        card.classList.toggle('locked', terkunci);

                        const indexValue = card.querySelector('.index-value');

                        if (indexValue) {
                            indexValue.textContent = indeks;
                            indexValue.classList.toggle('zero', indeks === 0);
                        }

                        const number = card.querySelector('.number');

                        if (number) {
                            number.classList.toggle(
                                'error',
                                status === 'tidak_sesuai'
                            );
                        }

                        card.querySelectorAll('.actions button').forEach(button => {

                            button.disabled =
                                terkunci ||
                                !fileAda ||
                                {{ $assessment->status === 'submitted' ? 'false' : 'true' }};

                            const isYes = button.classList.contains('yes');

                            const buttonStatus = isYes ?
                                'sesuai' :
                                'tidak_sesuai';

                            button.classList.toggle(
                                'active',
                                status === buttonStatus
                            );
                        });

                        const textarea = card.querySelector('textarea');

                        if (textarea) {
                            textarea.disabled =
                                terkunci ||
                                !fileAda ||
                                {{ $assessment->status === 'submitted' ? 'false' : 'true' }};
                        }

                        const saveButton = card.querySelector('.save-note');

                        if (saveButton) {
                            saveButton.disabled =
                                terkunci ||
                                !fileAda ||
                                {{ $assessment->status === 'submitted' ? 'false' : 'true' }};
                        }

                        // Pesan kriteria terkunci
                        let message = card.querySelector('.locked-message');

                        if (terkunci && !message) {

                            message = document.createElement('div');

                            message.className = 'locked-message';

                            message.textContent =
                                'Indeks otomatis 0 karena kriteria sebelumnya belum terpenuhi. Selesaikan dan setujui kriteria sebelumnya untuk melanjutkan.';

                            card.querySelector('.criteria-header')
                                .after(message);

                        } else if (!terkunci && message) {

                            message.remove();

                        }

                        // Mengunci tautan lampiran
                        card.querySelectorAll('.file-links a').forEach(link => {

                            link.classList.toggle('disabled', terkunci);

                            if (terkunci) {
                                link.setAttribute('aria-disabled', 'true');
                                link.setAttribute('tabindex', '-1');
                            } else {
                                link.removeAttribute('aria-disabled');
                                link.removeAttribute('tabindex');
                            }

                        });

                        sebelumnyaSesuai =
                            sebelumnyaSesuai &&
                            fileAda &&
                            status === 'sesuai';

                    });

                });
            }


            // =========================================
            // INISIALISASI HALAMAN
            // =========================================

            document.addEventListener('DOMContentLoaded', function() {

                showIndicator(0);

                updateCriteria();

            });
        </script>

    </body>

    </html>


    </html>
