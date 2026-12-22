<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard ML | PLN NPS</title>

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
            --background: #eaf6ff;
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

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* BACKGROUND DAN ROBOT */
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

        /* KARTU RINGKASAN */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            position: relative;
            z-index: 1;
            margin-bottom: 21px;
        }

        .stat-card {
            position: relative;
            min-height: 165px;
            padding: 25px 22px;
            overflow: hidden;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            border: 1px solid #ccecff;
            border-radius: 20px;
            background: rgba(255, 255, 255, .91);
            box-shadow: 0 8px 23px #5ba8e51a;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 27px #5ba8e52a;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 135px;
            height: 85px;
            right: -18px;
            bottom: -42px;
            transform: rotate(-30deg);
            background: var(--card-shape);
            opacity: .8;
        }

        .stat-card.blue {
            --card-shape: #b8edff;
            border-color: #c5ecff;
        }

        .stat-card.green {
            --card-shape: #a9f5d7;
            border-color: #d1f8e7;
            background: linear-gradient(130deg, #fff, #f2fff9);
        }

        .stat-card.purple {
            --card-shape: #dedbff;
            border-color: #dedaff;
            background: linear-gradient(130deg, #fff, #f7f6ff);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-size: 29px;
        }

        .blue .stat-icon {
            color: #0798d7;
            background: #d4f4ff;
        }

        .green .stat-icon {
            color: #0bb57d;
            background: #d2ffeb;
        }

        .purple .stat-icon {
            color: #5548ed;
            background: #e0dcff;
        }

        .stat-content {
            position: relative;
            z-index: 1;
            min-width: 0;
            padding-top: 7px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: #25517e;
            line-height: 1.6;
        }

        .stat-number {
            margin-top: 4px;
            color: #164b7c;
            font-size: 37px;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-description {
            margin-top: 5px;
            color: #7097bc;
            font-size: 11px;
        }

        .progress-ring {
            position: absolute;
            right: 20px;
            top: 29px;
            width: 75px;
            height: 75px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: conic-gradient(#5b4bfa 0deg 112deg, #e2e9ff 112deg 360deg);
        }

        .progress-ring::before {
            content: "";
            position: absolute;
            inset: 9px;
            border-radius: 50%;
            background: #f9f8ff;
        }

        .progress-ring span {
            position: relative;
            color: #4539d8;
            font-size: 15px;
            font-weight: 800;
        }

        /* TABEL REKAP */
        .table-card {
            position: relative;
            z-index: 1;
            padding: 25px 27px 12px;
            border: 1px solid #d6eafa;
            border-radius: 21px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 9px 28px #5ba8e51c;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .table-heading {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .table-heading-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: linear-gradient(140deg, #0795d8, #0876c7);
            color: white;
            font-size: 22px;
            box-shadow: 0 4px 10px #008ed52b;
        }

        .table-heading h2 {
            color: #174779;
            font-size: 18px;
            font-weight: 700;
        }

        .table-heading p {
            margin-top: 3px;
            color: #7c9dbb;
            font-size: 11px;
        }

        .table-tools {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-box {
            width: 270px;
            height: 44px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 13px;
            border: 1px solid #d1e7f8;
            border-radius: 14px;
            background: white;
            color: #5790bd;
        }

        .search-box span {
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

        .export-button {
            height: 44px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid #d1e7f8;
            border-radius: 14px;
            background: white;
            color: #145487;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .export-button:hover {
            background: #eaf8ff;
            border-color: #91d7f4;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
        }

        .unit-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            white-space: nowrap;
        }

        .unit-table thead th {
            padding: 18px 17px;
            text-align: left;
            background: #eaf5ff;
            color: #28618f;
            font-size: 12px;
            font-weight: 700;
        }

        .unit-table thead th:first-child {
            border-radius: 12px 0 0 12px;
        }

        .unit-table thead th:last-child {
            border-radius: 0 12px 12px 0;
        }

        .unit-table tbody td {
            padding: 14px 17px;
            height: 78px;
            border-bottom: 1px solid #e5f1fa;
            font-size: 12px;
            color: #46759e;
        }

        .unit-table tbody tr {
            transition: background .2s;
        }

        .unit-table tbody tr:hover {
            background: #f2faff;
        }

        .unit-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .unit-cell {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #164779;
            font-weight: 700;
        }

        .unit-icon {
            width: 51px;
            height: 51px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            font-size: 22px;
        }

        .unit-icon.blue {
            background: #dcf5ff;
            color: #078ed0;
        }

        .unit-icon.green {
            background: #dcfff0;
            color: #10b981;
        }

        .unit-icon.orange {
            background: #fff0d9;
            color: #ed901b;
        }

        .unit-icon.purple {
            background: #e9e5ff;
            color: #7058e8;
        }

        .score-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 68px;
            padding: 10px 12px;
            border-radius: 24px;
            background: #ddfaed;
            color: #07966a;
            font-weight: 700;
        }

        .difference {
            color: #079d81;
            font-weight: 700;
        }

        .row-actions {
            display: flex;
            gap: 12px;
        }

        .action-button {
            min-width: 114px;
            height: 45px;
            padding: 0 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid #d5eafa;
            border-radius: 12px;
            background: white;
            color: #078bd0;
            box-shadow: 0 3px 9px #438bc20c;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .action-button:hover {
            background: #edf9ff;
            border-color: #8bd8f5;
            transform: translateY(-1px);
        }

        .action-button.export {
            min-width: 114px;
        }

        .empty-state {
            display: none;
            padding: 35px;
            text-align: center;
            color: #819bb5;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .dashboard {
                padding-left: 3%;
                padding-right: 3%;
            }

            .stat-card {
                padding: 20px 16px;
                gap: 11px;
            }

            .stat-icon {
                width: 55px;
                height: 55px;
                font-size: 24px;
            }

            .stat-number {
                font-size: 31px;
            }

            .progress-ring {
                width: 60px;
                height: 60px;
                right: 12px;
            }

            .progress-ring::before {
                inset: 7px;
            }

            .purple .stat-content {
                padding-right: 50px;
            }

            .search-box {
                width: 220px;
            }
        }

        @media (max-width: 760px) {
            .dashboard {
                padding: 27px 16px 45px;
            }

            .robot-bottom {
                width: 145px;
                left: -55px;
                opacity: .2;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                min-height: 125px;
                padding: 19px;
            }

            .stat-icon {
                width: 58px;
                height: 58px;
            }

            .stat-number {
                font-size: 31px;
            }

            .table-card {
                padding: 18px 14px 10px;
                border-radius: 16px;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .table-tools {
                width: 100%;
            }

            .search-box {
                flex: 1;
                width: auto;
                min-width: 0;
            }

            .export-button {
                padding: 0 10px;
            }

            .unit-table thead th,
            .unit-table tbody td {
                padding-left: 12px;
                padding-right: 12px;
            }

            .unit-table tbody td {
                height: 69px;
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


        /* ===== SCORE ML PER SUB AREA ===== */
        .score-subarea-section {
            position: relative;
            z-index: 1;
            margin-top: 28px;
            margin-bottom: 36px;
            padding: 25px 28px 28px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #d5e9fa;
            border-radius: 23px;
            box-shadow: 0 10px 30px rgba(27, 104, 170, 0.08);
            overflow: hidden;
        }

        .score-section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .score-section-header h2 {
            margin: 0 0 7px;
            color: #174b78;
            font-size: 19px;
            font-weight: 700;
        }

        .score-section-header p {
            margin: 0;
            color: #7794ad;
            font-size: 12px;
        }

        .score-legend {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            color: #7890a7;
            font-size: 11px;
        }

        .score-legend span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            display: inline-block;
            border-radius: 3px;
        }

        .legend-dot.green {
            background: #d9f3e7;
        }

        .legend-dot.orange {
            background: #ffedcf;
        }

        .legend-dot.red {
            background: #ffe1e3;
        }

        .score-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        .score-table {
            width: 100%;
            min-width: 1000px;
            border-collapse: separate;
            border-spacing: 0;
            font-family: inherit;
            font-size: 11px;
            color: #315a78;
        }

        .score-table thead th {
            height: 76px;
            padding: 12px 10px;
            background: #eaf5ff;
            color: #32658e;
            font-weight: 700;
            text-align: left;
            border-bottom: 1px solid #d6e9f8;
        }

        .score-table thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        .score-table thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        .score-table .unit-heading {
            min-width: 78px;
            text-align: center;
            vertical-align: middle;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
            padding: 8px;
        }

        .score-table tbody td {
            padding: 8px 10px;
            height: 42px;
            border-bottom: 1px solid #e1edf7;
            background: #fff;
            transition: background 0.2s ease;
        }

        .score-table tbody tr:nth-child(even) td {
            background: #fbfdff;
        }

        .score-table tbody tr:hover td {
            background: #eff8ff;
        }

        .score-table tbody td:nth-child(n+3) {
            text-align: center;
        }

        .score-table tbody tr:last-child td {
            border-bottom: none;
        }

        .score-badge {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 55px;
            min-height: 30px;
            padding: 5px 8px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .score-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(36, 92, 140, 0.12);
        }

        .score-badge.good {
            background: #dff4e9;
            color: #168154;
        }

        .score-badge.medium {
            background: #fff0d9;
            color: #a55b0c;
        }

        .score-badge.low {
            background: #ffe5e6;
            color: #d3313d;
        }

        /* Menyesuaikan layar laptop dan tablet */
        @media (max-width: 768px) {
            .score-subarea-section {
                padding: 18px 14px;
                margin-top: 20px;
                border-radius: 17px;
            }

            .score-section-header h2 {
                font-size: 17px;
            }

            .score-legend {
                gap: 9px;
            }
        }

        .score-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .score-badge:hover {
            transform: translateY(-2px);
            filter: brightness(0.95);
        }

        /* ===== SCORE KPI PER SUB AREA ===== */
        .score-kpi-section {
            position: relative;
            z-index: 1;
            margin-top: 28px;
            margin-bottom: 36px;
            padding: 25px 28px 28px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #d5e9fa;
            border-radius: 23px;
            box-shadow: 0 10px 30px rgba(27, 104, 170, 0.08);
            overflow: hidden;
        }

        .score-kpi-section .table-header {
            margin-bottom: 20px;
        }

        .score-kpi-section .table-heading-icon {
            background: linear-gradient(140deg, #6555ed, #8a78f5);
            box-shadow: 0 4px 10px #6555ed2b;
        }

        .score-kpi-table {
            width: 100%;
            min-width: 850px;
            border-collapse: separate;
            border-spacing: 0;
            font-family: inherit;
            font-size: 11px;
            color: #315a78;
        }

        .score-kpi-table thead th {
            padding: 15px 12px;
            background: #f0efff;
            color: #554b9b;
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            border-bottom: 1px solid #e2defe;
        }

        .score-kpi-table thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        .score-kpi-table thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        .score-kpi-table thead th.unit-heading {
            min-width: 78px;
            text-align: center;
            vertical-align: middle;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
            padding: 8px;
        }

        .score-kpi-table tbody td {
            padding: 12px;
            min-height: 48px;
            border-bottom: 1px solid #e8eafa;
            background: #fff;
            color: #466b91;
            vertical-align: middle;
        }

        .score-kpi-table tbody tr:nth-child(even) td {
            background: #fcfbff;
        }

        .score-kpi-table tbody tr:hover td {
            background: #f6f4ff;
        }

        .score-kpi-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .score-kpi-table tbody td:nth-child(n+4) {
            text-align: center;
        }

        .indicator-code {
            display: inline-flex;
            padding: 5px 9px;
            border-radius: 7px;
            background: #eeeaff;
            color: #6253c7;
            font-weight: 700;
            white-space: nowrap;
        }

        .indicator-name {
            min-width: 180px;
            color: #244f77;
            font-weight: 600;
            white-space: normal;
        }

      .score-kpi-badge {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 58px;
    padding: 7px 10px;
    border-radius: 8px;
    background: #eeeaff;
    color: #6253c7;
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
            color: #a2b3c3;
        }

        @media (max-width: 768px) {
            .score-kpi-section {
                padding: 18px 14px;
                margin-top: 20px;
                border-radius: 17px;
            }

            .score-kpi-section .table-heading h2 {
                font-size: 17px;
            }
        }


        /* ===== CARD TARGET PERUSAHAAN ===== */
        .target-card {
            cursor: pointer;
        }

        .target-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        /* ===== MODAL TARGET PERUSAHAAN ===== */
        .target-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.55);
        }

        .target-modal.show {
            display: flex;
        }

        .target-modal-content {
            width: 100%;
            max-width: 480px;
            padding: 25px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            animation: targetModalShow 0.2s ease;
        }

        @keyframes targetModalShow {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .target-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }

        .target-modal-header h3 {
            margin-bottom: 7px;
            color: #173b70;
            font-size: 19px;
            font-weight: 700;
        }

        .target-modal-header p {
            color: #718096;
            font-size: 12px;
        }

        .target-modal-close {
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
        }

        .target-form-group {
            margin-bottom: 18px;
        }

        .target-form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .target-form-group input,
        .target-form-group select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dbe3ee;
            border-radius: 9px;
            outline: none;
            background: #fff;
            color: #334155;
            font-family: inherit;
            font-size: 13px;
        }

        .target-form-group input:focus,
        .target-form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .target-form-group small {
            display: block;
            margin-top: 6px;
            color: #94a3b8;
            font-size: 11px;
        }

        .target-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-target-cancel,
        .btn-target-save {
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-target-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-target-save {
            background: #174b91;
            color: white;
        }

        .btn-target-save:hover {
            background: #123b75;
        }

        @media (max-width: 480px) {
            .target-modal-content {
                padding: 20px;
            }

            .target-modal-actions {
                flex-direction: column-reverse;
            }

            .btn-target-cancel,
            .btn-target-save {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    @include('Admin.topbar')

    <!-- DASHBOARD -->
    <main class="dashboard">

        <!-- Ganti dengan file robot milikmu jika tersedia -->
        <img src="{{ asset('assets/images/robot-pln.png') }}" class="robot-bottom" alt=""
            onerror="this.style.display='none'">

        <!-- RINGKASAN -->
        <section class="stats-grid">

            <article class="stat-card blue">
                <div class="stat-icon">♟</div>

                <div class="stat-content">
                    <div class="stat-label">Realisasi Nilai ML & KPI</div>

                    <div class="stat-number">
                        {{ $realisasiGabungan !== null ? number_format($realisasiGabungan, 2) : '—' }}
                    </div>

                    <div class="stat-description">
                        ML:
                        {{ $realisasiML !== null ? number_format($realisasiML, 2) : '—' }}
                        |
                        KPI:
                        {{ $realisasiKPI !== null ? number_format($realisasiKPI, 2) : '—' }}
                    </div>
                </div>
            </article>

            <article class="stat-card green target-card" onclick="openTargetModal()" role="button" tabindex="0"
                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openTargetModal(); }">

                <div class="stat-icon">◎</div>

                <div class="stat-content">
                    <div class="stat-label">Target Perusahaan</div>

                    <div class="stat-number" style="font-size: 32px;">
                        {{ $targetPerusahaan !== null ? number_format($targetPerusahaan, 2) : '—' }}
                    </div>

                    <div class="stat-description">
                        {{ $selectedSemester }} - {{ $selectedYear }}
                    </div>

                    <div class="stat-description">
                        ✎ Klik untuk mengatur target
                    </div>
                </div>
            </article>
            <article class="stat-card purple">
                <div class="stat-icon">▦</div>
                <div class="stat-content">
                    <div class="stat-label">Unit mencapai target</div>
                    <div class="stat-number">4 dari 13</div>
                    <div class="stat-description">31% dari seluruh unit</div>
                </div>
                <div class="progress-ring"><span>31%</span></div>
            </article>

        </section>

        <!-- REKAP UNIT -->
        <section class="table-card">

            <div class="table-header">
                <div class="table-heading">
                    <div class="table-heading-icon">▤</div>
                    <div>
                        <h2>Rekap per unit</h2>
                        <p>Ringkasan hasil verifikasi seluruh unit pembangkit</p>
                    </div>
                </div>

                <div class="table-tools">
                    <label class="search-box">
                        <span>⌕</span>
                        <input id="searchUnit" type="search" placeholder="Cari nama unit..."
                            aria-label="Cari nama unit">
                    </label>

                    <button class="export-button" type="button" onclick="exportTable()">
                        Ekspor semua unit
                        <span>⌄</span>
                    </button>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="unit-table" id="unitTable">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>ML</th>
                            <th>KPI</th>
                            <th>Konkin</th>
                            <th>Selisih target</th>
                            <th>Tindakan</th>
                            <th></th>
                        </tr>
                    </thead>


                    <tbody id="unitTableBody">

                        @forelse ($rekapUnits as $unit)
                            <tr data-unit="{{ strtolower($unit['name']) }}">
                                <td>
                                    <div class="unit-cell">
                                        <div class="unit-icon {{ $unit['color'] }}">♟</div>
                                        <span>{{ $unit['name'] }}</span>
                                    </div>
                                </td>

                                <td>
                                    @if ($unit['ml'] !== null)
                                        {{ number_format($unit['ml'], 2) }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    {{ $unit['kpi'] ?? '—' }}
                                </td>

                                <td>
                                    <span class="score-pill">
                                        {{ $unit['konkin'] !== null ? '↑ ' . number_format($unit['konkin'], 2) : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="difference">
                                        {{ $unit['difference'] ?? '—' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="row-actions">

                                        <a class="action-button"
                                            href="{{ route('verifikasiMLUnit', [
                                                'unit_id' => $unit['id'],
                                            ]) }}">
                                            Verifikasi
                                        </a>

                                        <button class="action-button export" type="button"
                                            onclick="exportSingleUnit(@js($unit['name']))">
                                            Ekspor
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Belum ada unit aktif.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="empty-state" id="emptyState">
                    Unit tidak ditemukan. Coba kata kunci lainnya.
                </div>
            </div>
        </section>


        <!-- SCORE ML PER SUB AREA -->
        <section class="score-subarea-section">
            <div class="score-section-header">
                <div>
                    <h2>Score ML per sub area</h2>
                    <p>Pilih nilai untuk membuka detail verifikasi unit dan sub area</p>
                </div>

                <div class="score-legend">
                    <span><i class="legend-dot green"></i> ≥ 3.6</span>
                    <span><i class="legend-dot orange"></i> 2–3.59</span>
                    <span><i class="legend-dot red"></i> &lt; 2</span>
                </div>
            </div>

            <div class="score-table-wrapper">

                <table class="score-table">
                    <thead>
                        <tr>
                            <th>Area</th>
                            <th>Sub area</th>

                            @foreach ($unitList as $unit)
                                <th class="unit-heading">
                                    {{ $unit->nama_unit }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($scorePerSubArea as $subArea)
                            <tr>
                                <td>{{ $subArea['area'] }}</td>

                                <td>{{ $subArea['name'] }}</td>

                                @foreach ($unitList as $unit)
                                    @php
                                        $score = $subArea['scores'][$unit->id] ?? null;
                                    @endphp

                                    <td>
                                        @if ($score !== null)
                                            <a href="{{ route('verifikasiMLUnit', [
                                                'unit_id' => $unit->id,
                                                'sub_area_id' => $subArea['id'],
                                            ]) }}"
                                                class="score-badge
            {{ $score >= 3.6 ? 'good' : ($score >= 2 ? 'medium' : 'low') }}"
                                                title="Lihat verifikasi {{ $unit->nama_unit }} - {{ $subArea['name'] }}">

                                                {{ number_format($score, 2) }}

                                            </a>
                                        @else
                                            <span>—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + $unitList->count() }}" style="text-align:center;">
                                    Belum ada sub area aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </section>


        <!-- SCORE KPI PER SUB AREA -->
        <section class="score-kpi-section">
            <div class="table-header">
                <div class="table-heading">
                    <div class="table-heading-icon">◎</div>
                    <div>
                        <h2>Score KPI per Sub Area</h2>
                        <p>
                            Total poin seluruh indikator KPI dalam setiap sub area untuk masing-masing unit.
                        </p>
                    </div>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="score-kpi-table">
                    <thead>
                        <tr>
                            <th>Kode Sub Area</th>
                            <th>Sub Area</th>

                            @foreach ($units as $unit)
                                <th class="unit-heading">
                                    {{ $unit->nama_unit }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kpiPerSubArea as $subArea)
                            <tr>
                                <td>
                                    <span class="indicator-code">
                                        {{ $subArea['code'] }}
                                    </span>
                                </td>

                                <td>
                                    <div class="indicator-name">
                                        {{ $subArea['name'] }}
                                    </div>
                                </td>

                                @foreach ($units as $unit)
                                    @php
                                        $score = $subArea['scores'][$unit->id] ?? null;
                                    @endphp

                                    <td>
                                        @if ($score !== null)
                                            <span class="score-kpi-badge">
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
                                <td colspan="{{ 2 + $units->count() }}">
                                    <div class="empty-state" style="display:block;">
                                        Belum ada data penilaian KPI.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="score-legend" style="margin-top:16px;">
                <span>
                    Total poin merupakan penjumlahan nilai seluruh indikator KPI
                    dalam sub-area yang sama.
                </span>
            </div>
        </section>


    </main>

    <!-- MODAL PENGATURAN TARGET PERUSAHAAN -->
    <div id="targetModal" class="target-modal">

        <div class="target-modal-content">

            <div class="target-modal-header">
                <div>
                    <h3>Pengaturan Target Perusahaan</h3>
                    <p>Atur target perusahaan berdasarkan tahun dan semester.</p>
                </div>

                <button type="button" class="target-modal-close" onclick="closeTargetModal()">
                    &times;
                </button>
            </div>

            <form action="{{ route('dashboardAdmin.updateTarget') }}" method="POST">

                @csrf

                <div class="target-form-group">
                    <label for="tahun">Tahun</label>

                    <select name="tahun" id="tahun" required>
                        @for ($year = now()->year - 2; $year <= now()->year + 5; $year++)
                            <option value="{{ $year }}"
                                {{ (int) $selectedYear === $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="target-form-group">
                    <label for="semester">Semester</label>

                    <select name="semester" id="semester" required>
                        <option value="Semester 1" {{ $selectedSemester === 'Semester 1' ? 'selected' : '' }}>
                            Semester 1 (Januari - Juni)
                        </option>

                        <option value="Semester 2" {{ $selectedSemester === 'Semester 2' ? 'selected' : '' }}>
                            Semester 2 (Juli - Desember)
                        </option>
                    </select>
                </div>

                <div class="target-form-group">
                    <label for="target_nilai">Nilai Target Perusahaan</label>

                    <input type="number" name="target_nilai" id="target_nilai" min="0" max="5"
                        step="0.01" value="{{ old('target_nilai', $targetPerusahaan) }}"
                        placeholder="Contoh: 3.60" required>

                    <small>Masukkan nilai target dengan rentang 0–5.</small>
                </div>

                <div class="target-modal-actions">
                    <button type="button" class="btn-target-cancel" onclick="closeTargetModal()">
                        Batal
                    </button>

                    <button type="submit" class="btn-target-save">
                        Simpan Target
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        // ==============================
        // MODAL TARGET PERUSAHAAN
        // ==============================

        // Data target dari database.
        const targetValues = @json($targetValues);

        // Elemen form.
        const targetModal = document.getElementById('targetModal');
        const tahunSelect = document.getElementById('tahun');
        const semesterSelect = document.getElementById('semester');
        const targetInput = document.getElementById('target_nilai');

        // Mengambil target sesuai tahun dan semester.
        function updateTargetInput() {
            const tahun = tahunSelect.value;
            const semester = semesterSelect.value;

            const key = tahun + '|' + semester;

            if (Object.prototype.hasOwnProperty.call(targetValues, key)) {
                targetInput.value = targetValues[key];
            } else {
                // Kosong jika periode tersebut belum memiliki target.
                targetInput.value = '';
            }
        }

        // Membuka modal.
        function openTargetModal() {
            targetModal.classList.add('show');
        }

        // Menutup modal.
        function closeTargetModal() {
            targetModal.classList.remove('show');
        }

        // Perbarui nilai ketika tahun berubah.
        tahunSelect.addEventListener('change', function() {
            updateTargetInput();
        });

        // Perbarui nilai ketika semester berubah.
        semesterSelect.addEventListener('change', function() {
            updateTargetInput();
        });

        // Tutup modal ketika klik area luar modal.
        targetModal.addEventListener('click', function(event) {
            if (event.target === targetModal) {
                closeTargetModal();
            }
        });

        // Tutup modal menggunakan tombol Escape.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeTargetModal();
            }
        });

        // Buka modal kembali jika validasi gagal.
        @if ($errors->any())
            openTargetModal();
        @endif


        // ==============================
        // PENCARIAN UNIT
        // ==============================

        const searchInput = document.getElementById('searchUnit');
        const tableRows = document.querySelectorAll('#unitTableBody tr');
        const emptyState = document.getElementById('emptyState');
        const unitTable = document.getElementById('unitTable');

        searchInput.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();
            let visibleCount = 0;

            tableRows.forEach(function(row) {
                const unitName = row.dataset.unit || '';
                const visible = unitName.includes(keyword);

                row.style.display = visible ? '' : 'none';

                if (visible) visibleCount++;
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            unitTable.style.display = visibleCount === 0 ? 'none' : 'table';
        });


        // ==============================
        // EKSPOR TABEL
        // ==============================

        function exportTable() {
            const rows = [...document.querySelectorAll('#unitTable tr')]
                .filter(row => row.style.display !== 'none')
                .map(row => [...row.querySelectorAll('th, td')]
                    .map(cell => cell.innerText.trim().replace(/\s+/g, ' '))
                );

            downloadCSV('rekap-unit-scm.csv', rows);
        }

        function exportSingleUnit(name) {
            const row = [...document.querySelectorAll('#unitTableBody tr')]
                .find(row => row.dataset.unit === name.toLowerCase());

            if (!row) return;

            const headers = [...document.querySelectorAll('#unitTable thead th')]
                .slice(0, 5)
                .map(cell => cell.innerText.trim());

            const values = [...row.querySelectorAll('td')]
                .slice(0, 5)
                .map(cell => cell.innerText.trim().replace(/\s+/g, ' '));

            downloadCSV('rekap-' + name.toLowerCase() + '.csv', [
                headers,
                values
            ]);
        }

        function downloadCSV(filename, rows) {
            const csv = '\uFEFF' + rows.map(row =>
                row.map(value =>
                    '"' + String(value).replace(/"/g, '""') + '"'
                ).join(';')
            ).join('\r\n');

            const blob = new Blob([csv], {
                type: 'text/csv;charset=utf-8;'
            });

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = filename;
            link.click();

            URL.revokeObjectURL(url);
        }
    </script>
</body>

</html>
