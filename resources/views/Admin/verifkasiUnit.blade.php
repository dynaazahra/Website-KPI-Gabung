<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Unit | ML SCM App</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Perpindahan scroll dibuat halus tanpa memaksa halaman kembali ke atas. */
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 24px;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6f9;
            color: #173451;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
        }

        button,
        input,
        textarea {
            font-family: inherit;
        }

        .page {
            width: calc(100% - 48px);
            max-width: 1500px;
            margin: 20px auto 36px;
        }

        .page-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 16px;
        }

        .back-link {
            color: #0755a0;
            text-decoration: none;
            font-size: 12px;
        }

        .unit-select {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #647b92;
        }

        .unit-select select {
            min-width: 145px;
            padding: 10px 12px;
            border: 1px solid #d5dfeb;
            border-radius: 8px;
            background: white;
            color: #173451;
        }

        /* Sidebar dan konten utama */
        .layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            align-items: start;
            gap: 16px;
            width: 100%;
        }

        .sidebar,
        .main-card {
            border: 1px solid #dce4ed;
            border-radius: 10px;
            background: #fff;
        }

        .sidebar {
            padding: 16px 10px;
            min-width: 0;
        }

        .main-card {
            width: 100%;
            min-width: 0;
            padding: 20px;
            overflow: hidden;
        }

        .sidebar-label {
            margin: 0 5px 3px;
            color: #75869a;
            font-size: 10px;
        }

        .sidebar h3 {
            margin: 0 5px 14px;
            font-size: 13px;
        }

        .side-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 7px;
            margin-bottom: 5px;
            padding: 10px 8px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: #17416b;
            font-size: 10px;
            line-height: 1.5;
        }

        .side-item.active {
            border-color: #1d4774;
            box-shadow: inset 3px 0 #173d63;
            background: #f8fafc;
            font-weight: 600;
        }

        .side-score {
            flex-shrink: 0;
            padding: 4px 7px;
            border-radius: 12px;
            background: #fff0dc;
            color: #a65c05;
            font-size: 9px;
        }

        /* .main-card {
            min-width: 0;
            padding: 20px;
        } */

        /* Kurangi ruang kosong pada bagian judul */
        .overview {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 190px;
            align-items: stretch;
            gap: 22px;
            margin-bottom: 18px;
        }

        .eyebrow {
            color: #657b93;
            font-size: 10px;
        }

        .overview h1 {
            margin: 6px 0;
            color: #153b61;
            font-size: 22px;
        }

        /* .description {
            max-width: 490px;
            margin: 0;
            color: #607994;
            font-size: 11px;
            line-height: 1.7;
        } */

        .description {
            max-width: 650px;
            line-height: 1.65;
        }

        .score-card {
            width: 100%;
            min-width: 0;
            flex-shrink: 0;
            padding: 14px;
            border-left: 2px solid #00a9bd;
            border-radius: 0 7px 7px 0;
            background: #f7f9fb;
        }

        .score-card span {
            color: #657b93;
            font-size: 10px;
        }

        .score-card strong {
            display: block;
            margin: 3px 0;
            font-size: 27px;
        }

        .score-card p {
            margin: 0;
            color: #657b93;
            font-size: 9px;
            line-height: 1.5;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px 0 10px;
        }

        .section-heading small {
            color: #71859a;
            font-size: 10px;
        }

        .section-heading h2 {
            margin: 3px 0 0;
            font-size: 14px;
        }

        .section-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .criteria-count {
            color: #71859a;
            font-size: 10px;
            white-space: nowrap;
        }

        .level-score {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 9px;
            border: 1px solid #d8e2ec;
            border-radius: 8px;
            background: #fff;
        }

        .level-score span {
            color: #657b93;
            font-size: 10px;
            white-space: nowrap;
        }

        .level-score strong {
            display: flex;
            min-width: 33px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: #e1f4f3;
            color: #008c91;
            font-size: 12px;
            font-weight: 600;
        }

        .criteria-card {
            margin-bottom: 10px;
            /* padding: 14px 16px; */
            padding-top: 12px;
            padding-bottom: 12px;
            border: 1px solid #d8e2ec;
            border-radius: 9px;
            background: white;
            width: 100%;

        }

        .criteria-card.locked {
            background: #fbfcfd;
        }

        .criteria-header {
            display: grid;
            grid-template-columns: 27px minmax(0px, 1fr) 108px 168px;
            align-items: center;
            gap: 10px;
        }

        .number {
            display: flex;
            width: 24px;
            height: 24px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e1f4e8;
            color: #17834a;
            font-size: 10px;
        }

        .number.error {
            background: #fde7e5;
            color: #d93025;
        }

        .criteria-title {
            padding-top: 4px;
            font-size: 12px;
            line-height: 1.6;
            font-weight: 500;
        }

        .locked .criteria-title {
            color: #778797;
        }

        .index-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            min-height: 35px;
            padding: 6px 8px;
            border: 1px solid #d9e2ec;
            border-radius: 7px;
            color: #657b93;
            font-size: 9px;
        }

        .index-value {
            display: flex;
            width: 21px;
            height: 21px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e1f4e8;
            color: #17834a;
            font-weight: 600;
        }

        .index-value.zero {
            background: #fde7e5;
            color: #d93025;
        }

        .actions {
            display: flex;
            overflow: hidden;
            min-height: 35px;
            border: 1px solid #d9e2ec;
            border-radius: 7px;
        }

        .actions button {
            flex: 1;
            padding: 6px;
            border: 0;
            border-right: 1px solid #d9e2ec;
            background: white;
            color: #173451;
            font-size: 10px;
            cursor: pointer;
        }

        .actions button:last-child {
            border-right: 0;
        }

        .actions .yes.active {
            background: #e1f4e8;
            color: #17834a;
        }

        .actions .no.active {
            background: #fde7e5;
            color: #c62828;
        }

        .actions button:disabled {
            background: #f8fafc;
            color: #a6b1bd;
            cursor: not-allowed;
        }

        .locked-message {
            margin: 11px 0 12px 31px;
            padding: 10px;
            border-left: 2px solid #d93025;
            background: #fde9e7;
            color: #bd2823;
            font-size: 10px;
            line-height: 1.6;
        }

        .field,
        .evidence,
        .locked-message {
            margin-left: 37px;
        }

        /* .field {
            margin: 12px 0 10px 31px;
        } */

        .field {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #71859a;
            font-size: 10px;
        }

        .field textarea {
            display: block;
            width: 100%;
            min-height: 36px;
            padding: 8px 10px;
            resize: vertical;
            border: 1px solid #d8e2ec;
            border-radius: 7px;
            outline: none;
            color: #173451;
            background: #fff;
            font-size: 10px;
        }

        .field textarea:focus {
            border-color: #69b8d7;
        }

        .field textarea:disabled {
            background: #f7f9fb;
            color: #9aa8b8;
        }

        .save-note {
            margin-top: 5px;
            padding: 6px 10px;
            border: 1px solid #d5e1eb;
            border-radius: 6px;
            background: white;
            color: #087e9d;
            font-size: 10px;
            cursor: pointer;
        }

        .evidence {
            margin-left: 31px;
            /* padding: 11px 10px 9px; */
            padding: 10px;
            border: 1px dashed #d6e0eb;
            border-radius: 8px;
            background: #f8fafc;
        }

        .evidence h4 {
            margin: 0 0 5px;
            font-size: 10px;
            font-weight: 600;
        }

        .evidence-description {
            margin: 0;
            color: #7489a0;
            font-size: 9px;
            line-height: 1.5;
        }

        .evidence-content {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #dce4ed;
        }

        .empty-file {
            padding: 7px 0;
            color: #8797a8;
            font-size: 10px;
        }

        .file-row {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px;
            border: 1px solid #dce4ed;
            border-radius: 7px;
            background: white;
        }

        .file-icon {
            display: flex;
            width: 27px;
            height: 25px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid #91d9e4;
            border-radius: 4px;
            background: #f0fcfd;
            color: #128da3;
            font-size: 8px;
        }

        .file-info {
            flex: 1;
            min-width: 0;
        }

        .file-info strong,
        .file-info span {
            display: block;
            overflow-wrap: anywhere;
        }

        .file-info strong {
            margin-bottom: 4px;
            font-size: 10px;
            font-weight: 500;
        }

        .file-info span {
            color: #7b8da1;
            font-size: 9px;
        }

        .file-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .file-links a {
            color: #087e9d;
            font-size: 9px;
            text-decoration: none;
            white-space: nowrap;
        }

        .file-links .open {
            padding: 7px 12px;
            border: 1px solid #9aafc7;
            border-radius: 6px;
            background: #f8fafc;
            color: #173451;
        }

        .locked .evidence {
            opacity: .7;
        }

        .file-links a.disabled {
            pointer-events: none;
            opacity: .45;
        }

        .flash {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 7px;
            background: #e1f4e8;
            color: #17834a;
        }

        .flash.error {
            background: #fde9e7;
            color: #bd2823;
        }

        .save-note:disabled {
            opacity: .45;
            cursor: not-allowed;
        }



        /* NEW */
        /* Laptop ukuran sedang */
        @media (min-width: 901px) and (max-width: 1200px) {
            .page {
                width: calc(100% - 32px);
            }

            .layout {
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 12px;
            }

            .main-card {
                padding: 16px;
            }

            .overview {
                grid-template-columns: minmax(0, 1fr) 165px;
                gap: 12px;
            }

            .criteria-header {
                grid-template-columns: 25px minmax(0, 1fr) 100px 150px;
                gap: 7px;
            }

            .field,
            .evidence,
            .locked-message {
                margin-left: 32px;
            }
        }

        /* Tablet dan HP */
        @media (max-width: 900px) {
            .page {
                width: calc(100% - 24px);
            }

            .layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar {
                display: none;
            }

            .main-card {
                padding: 16px;
            }
        }

        @media (max-width: 560px) {
            .overview {
                grid-template-columns: minmax(0, 1fr);
            }

            .criteria-header {
                grid-template-columns: 25px minmax(0, 1fr);
                align-items: start;
            }

            .index-box,
            .actions {
                grid-column: 2;
            }

            .field,
            .evidence,
            .locked-message {
                margin-left: 0;
            }

        }

        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .criteria-header {
                grid-template-columns: 27px minmax(0, 1fr) 108px;
            }

            .actions {
                grid-column: 2 / -1;
            }
        }

        @media (max-width: 600px) {
            .page {
                width: calc(100% - 20px);
                margin-top: 14px;
            }

            .main-card {
                padding: 12px;
            }

            .overview {
                flex-direction: column;
            }

            .score-card {
                width: 100%;
            }

            .criteria-header {
                grid-template-columns: 25px minmax(0, 1fr);
            }

            .index-box {
                grid-column: 2;
                width: 130px;
            }

            .actions {
                grid-column: 2;
            }

            .field,
            .evidence,
            .locked-message {
                margin-left: 0;
            }

            .file-row {
                flex-wrap: wrap;
            }

            .file-info {
                flex-basis: calc(100% - 45px);
            }

            .file-links {
                width: 100%;
                justify-content: flex-end;
            }
        }

        @media (max-width: 480px) {
            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-meta {
                width: 100%;
                justify-content: flex-end;
            }
        }

        /* MERAPIKAN HALAMAN NEW */

        /* ========================================
   PERAPIAN HALAMAN VERIFIKASI UNIT
======================================== */

        /* Area halaman */
        .page {
            width: calc(100% - 40px);
            max-width: 1500px;
            margin: 20px auto 35px;
        }

        /* Konten utama */
        .layout {
            grid-template-columns: 250px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }

        .main-card {
            min-width: 0;
            padding: 20px;
            border-radius: 10px;
        }

        /* Header Catalogue */
        .overview {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 190px;
            gap: 22px;
            align-items: stretch;
            margin-bottom: 18px;
        }

        .overview h1 {
            margin: 5px 0 7px;
            font-size: 22px;
            line-height: 1.35;
        }

        .description {
            max-width: 650px;
            line-height: 1.65;
        }

        .score-card {
            width: 100%;
            padding: 14px;
            border-radius: 0 8px 8px 0;
        }

        /* Header Level 1 dan Fire Fighting */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 0 0 10px;
        }

        .section-heading h2 {
            margin: 3px 0 0;
            font-size: 15px;
            line-height: 1.4;
        }

        .section-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .criteria-count {
            white-space: nowrap;
            font-size: 10px;
            color: #657b93;
        }

        .level-score {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 9px;
            border: 1px solid #d8e2ec;
            border-radius: 8px;
            white-space: nowrap;
        }

        .level-score strong {
            min-width: 33px;
            height: 28px;
            border-radius: 6px;
            font-size: 12px;
        }

        /* Kartu kriteria */
        .criteria-card {
            margin: 0 0 10px;
            padding: 13px 14px;
            border: 1px solid #d8e2ec;
            border-radius: 9px;
            background: #fff;
        }

        .criteria-card.locked {
            background: #fcfdfe;
        }

        /* Nomor, judul, indeks, dan tombol sejajar */
        .criteria-header {
            display: grid;
            grid-template-columns: 27px minmax(0, 1fr) 108px 168px;
            align-items: center;
            gap: 10px;
        }

        .number {
            width: 24px;
            height: 24px;
        }

        .criteria-title {
            padding: 0;
            font-size: 11px;
            line-height: 1.55;
            font-weight: 500;
        }

        .index-box {
            min-height: 35px;
            padding: 5px 8px;
        }

        .actions {
            min-height: 35px;
        }

        .actions button {
            padding: 7px 5px;
            font-size: 10px;
        }

        /* Catatan verifikator */
        .field {
            margin: 10px 0 10px 37px;
        }

        .field label {
            margin-bottom: 6px;
            font-size: 10px;
        }

        .field textarea {
            display: block;
            width: 100%;
            min-height: 36px;
            padding: 9px 10px;
            border-radius: 7px;
            font-size: 10px;
            line-height: 1.5;
        }

        /* Tombol simpan catatan */
        .save-note {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            margin-top: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 10px;
        }

        .save-note:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        /* Pesan ketika kriteria terkunci */
        .locked-message {
            margin: 10px 0 10px 37px;
            padding: 9px 11px;
            line-height: 1.55;
            border-left-width: 2px;
            font-size: 10px;
        }

        /* Lampiran bukti */
        .evidence {
            margin-left: 37px;
            padding: 11px;
            border-radius: 8px;
        }

        .evidence h4 {
            margin: 0 0 5px;
            font-size: 10px;
        }

        .evidence-description {
            line-height: 1.55;
        }

        .evidence-content {
            margin-top: 9px;
            padding-top: 8px;
        }

        .file-row {
            min-height: 48px;
            padding: 8px;
            gap: 9px;
        }

        .file-icon {
            width: 27px;
            height: 25px;
        }

        .file-info strong {
            font-size: 10px;
            line-height: 1.45;
        }

        .file-info span {
            font-size: 9px;
        }

        .file-links {
            gap: 12px;
        }

        .file-links .open {
            padding: 7px 12px;
        }

        /* Sidebar agar konsisten */
        .sidebar {
            padding: 15px 10px;
            border-radius: 10px;
        }

        .side-item {
            min-height: 43px;
            margin-bottom: 4px;
            padding: 9px 8px;
        }

        /* Laptop */
        @media (min-width: 901px) {
            .sidebar {
                position: sticky;
                top: 15px;
            }
        }

        /* Laptop kecil dan tablet */
        @media (max-width: 1100px) {
            .layout {
                grid-template-columns: 215px minmax(0, 1fr);
                gap: 12px;
            }

            .main-card {
                padding: 15px;
            }

            .overview {
                grid-template-columns: minmax(0, 1fr) 160px;
                gap: 12px;
            }

            .criteria-header {
                grid-template-columns: 25px minmax(0, 1fr) 100px 150px;
                gap: 7px;
            }

            .field,
            .evidence,
            .locked-message {
                margin-left: 32px;
            }
        }

        /* Tablet dan HP */
        @media (max-width: 900px) {
            .page {
                width: calc(100% - 24px);
            }

            .layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .sidebar {
                display: none;
            }

            .main-card {
                padding: 14px;
            }

            .criteria-header {
                grid-template-columns: 25px minmax(0, 1fr);
                align-items: start;
            }

            .index-box,
            .actions {
                grid-column: 2;
            }
        }

        @media (max-width: 560px) {
            .overview {
                grid-template-columns: minmax(0, 1fr);
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-meta {
                width: 100%;
                justify-content: flex-end;
            }

            .field,
            .evidence,
            .locked-message {
                margin-left: 0;
            }

            .file-row {
                flex-wrap: wrap;
            }

            .file-info {
                flex-basis: calc(100% - 45px);
            }

            .file-links {
                width: 100%;
                justify-content: flex-end;
            }
        }

        /* NEWWWW */

        /* =========================================
   PLN NPS - VISUAL REFINEMENT VERIFIKASI
   Mengikuti desain dashboard admin
========================================= */

        body {
            background:
                radial-gradient(ellipse at 8% 100%,
                    rgba(102, 215, 255, .20), transparent 35%),
                linear-gradient(135deg, #edf8ff 0%, #f5f9fd 55%, #e4f5ff 100%);
            color: #17436b;
            overflow-x: hidden;
        }

        .page {
            position: relative;
            z-index: 1;
            width: calc(100% - 64px);
            max-width: 1600px;
            margin: 24px auto 45px;
        }

        /* Navigasi atas */
        .page-top {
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
            font-weight: 600;
            transition: .2s ease;
        }

        .back-link:hover {
            background: #e7f6ff;
            border-color: #9cdef4;
            transform: translateX(-2px);
        }

        .unit-select {
            color: #66849d;
            font-weight: 500;
        }

        .unit-select select {
            min-height: 42px;
            padding: 10px 35px 10px 14px;
            border: 1px solid #cfe4f4;
            border-radius: 11px;
            background: #fff;
            color: #17436b;
            box-shadow: 0 3px 10px rgba(23, 86, 132, .04);
        }

        .unit-select select:focus {
            outline: none;
            border-color: #12b9d7;
            box-shadow: 0 0 0 3px rgba(18, 185, 215, .12);
        }

        /* Layout utama */
        .layout {
            grid-template-columns: 255px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        /* Sidebar sub-area */
        .sidebar {
            padding: 20px 14px;
            border: 1px solid #d8eaf7;
            border-radius: 18px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 8px 28px rgba(34, 100, 148, .07);
        }

        .sidebar-label {
            color: #7895ad;
            font-size: 11px;
        }

        .sidebar h3 {
            color: #17436b;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .side-item {
            min-height: 43px;
            margin-bottom: 7px;
            padding: 11px 9px;
            border-radius: 10px;
            font-size: 10.5px;
            transition: background .2s, border-color .2s;
        }

        .side-item.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            box-shadow: inset 4px 0 #087fca;
            color: #0755a0;
        }

        .side-score {
            border-radius: 20px;
            padding: 5px 8px;
            background: #fff0dc;
            color: #a65c05;
            font-weight: 700;
        }

        /* Panel utama */
        .main-card {
            padding: 26px;
            border: 1px solid #d7e9f6;
            border-radius: 20px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 10px 32px rgba(28, 94, 145, .075);
        }

        /* Bagian judul dan score ML */
        .overview {
            grid-template-columns: minmax(0, 1fr) 205px;
            gap: 25px;
            margin-bottom: 23px;
        }

        .eyebrow {
            color: #087fca;
            font-weight: 600;
            letter-spacing: .2px;
        }

        .overview h1 {
            color: #17436b;
            font-size: clamp(24px, 2vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .description {
            color: #64839e;
            font-size: 12px;
            line-height: 1.8;
        }

        .score-card {
            padding: 18px;
            border: 1px solid #d6edf9;
            border-left: 4px solid #12b9d7;
            border-radius: 14px;
            background: linear-gradient(145deg, #eefaff, #ffffff);
        }

        .score-card strong {
            color: #17436b;
            font-size: 31px;
            font-weight: 800;
        }

        .score-card p {
            color: #6987a0;
            font-size: 10px;
            line-height: 1.65;
        }

        /* Judul level dan nilai */
        .section-heading {
            margin: 24px 0 14px;
            align-items: center;
        }

        .section-heading h2 {
            color: #17436b;
            font-size: 17px;
            font-weight: 800;
        }

        .section-heading small {
            color: #087fca;
        }

        .section-meta {
            gap: 12px;
        }

        .criteria-count {
            color: #64839e;
            font-size: 11px;
        }

        .level-score {
            padding: 6px 10px;
            border: 1px solid #d6e8f5;
            border-radius: 11px;
            background: #fff;
        }

        .level-score strong {
            background: #dff8f6;
            color: #008f9d;
            border-radius: 8px;
        }

        /* Kartu kriteria */
        .criteria-card {
            margin-bottom: 14px;
            padding: 17px;
            border: 1px solid #d6e7f4;
            border-radius: 15px;
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 4px 15px rgba(28, 94, 145, .035);
            transition: border-color .2s, box-shadow .2s;
        }

        .criteria-card:hover {
            border-color: #b9dff3;
            box-shadow: 0 7px 20px rgba(28, 94, 145, .07);
        }

        .criteria-card.locked {
            background: #f8fafc;
            border-color: #e0e8f0;
            box-shadow: none;
        }

        .criteria-header {
            grid-template-columns: 30px minmax(0, 1fr) 108px 168px;
            gap: 12px;
        }

        .number {
            width: 28px;
            height: 28px;
            background: #dcf7eb;
            color: #16885d;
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

        .index-box {
            min-height: 39px;
            border-color: #d7e7f4;
            border-radius: 10px;
            background: #fbfdff;
        }

        .index-value {
            width: 24px;
            height: 24px;
            background: #dff8eb;
            color: #16885d;
        }

        .index-value.zero {
            background: #ffe8e8;
            color: #d83b48;
        }

        /* Tombol Sesuai dan Tidak sesuai */
        .actions {
            min-height: 39px;
            border-radius: 10px;
            border-color: #d7e7f4;
        }

        .actions button {
            font-size: 10px;
            transition: background .2s, color .2s;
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
            opacity: .65;
        }

        /* Pesan kriteria terkunci */
        .locked-message {
            margin-top: 13px;
            margin-bottom: 13px;
            padding: 11px 13px;
            border-left: 3px solid #e05c64;
            border-radius: 0 9px 9px 0;
            background: #fff0f0;
            color: #bd3b42;
            line-height: 1.7;
        }

        /* Catatan verifikator */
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
            min-height: 80px;
            padding: 12px 14px;
            border: 1px solid #d2e4f1;
            border-radius: 11px;
            background: #fff;
            color: #244b68;
            font-size: 11px;
            line-height: 1.7;
            resize: vertical;
            transition: border-color .2s, box-shadow .2s;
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
            padding: 10px 15px;
            border: 1px solid #cde4f5;
            border-radius: 10px;
            background: #fff;
            color: #087fca;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .save-note:hover {
            background: #eaf7ff;
            border-color: #9bdcf4;
        }

        /* Lampiran bukti */
        .evidence {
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

        /* File yang sudah diunggah unit */
        .file-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid #d9e9f5;
            border-radius: 10px;
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
        }

        .file-row:hover {
            border-color: #a7dff2;
            box-shadow: 0 3px 12px rgba(28, 94, 145, .05);
        }

        .file-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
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
            line-height: 1.6;
        }

        .file-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .file-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 7px 13px;
            border: 1px solid #d2e5f3;
            border-radius: 9px;
            background: #fff;
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .file-links a:hover:not(.disabled) {
            background: #eaf7ff;
            border-color: #9bdcf4;
        }

        .file-links a.open {
            color: #17436b;
        }

        .file-links a.disabled {
            opacity: .45;
            pointer-events: none;
        }

        /* Kondisi unit belum upload dokumen */
        .empty-file {
            padding: 18px 14px;
            border: 1px dashed #d1e1ee;
            border-radius: 9px;
            background: #fff;
            color: #879caf;
            font-size: 11px;
            text-align: center;
        }

        /* Notifikasi sukses / error */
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

        /* Robot watermark */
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
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 8px 18px rgba(18, 115, 173, .15));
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

        /* Responsif */
        @media (max-width: 1100px) {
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
                width: 100%;
            }
        }

        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .main-card {
                padding: 18px;
            }

            .robot-watermark {
                width: 175px;
                opacity: .17;
            }
        }

        @media (max-width: 560px) {
            .page {
                width: calc(100% - 20px);
                margin-top: 12px;
            }

            .page-top {
                align-items: flex-start;
            }

            .overview {
                grid-template-columns: 1fr;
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
            }

            .criteria-header .index-box {
                grid-column: 1 / -1;
            }

            .criteria-header .actions {
                grid-column: 1 / -1;
            }

            .field,
            .evidence,
            .locked-message {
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

        @media (prefers-reduced-motion: reduce) {
            .robot-watermark img {
                animation: none;
            }
        }


        /* =========================================
   TAB LEVEL 1-5 ADMIN
========================================= */

        .level-tabs {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
            margin-bottom: 24px;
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
            text-decoration: none;
            transition: .2s ease;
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
            font-size: 12px;
            font-weight: 700;
        }

        .level-tab-range {
            margin-top: 5px;
            font-size: 10px;
            font-weight: 600;
        }

        .level-tab-value {
            margin-top: 5px;
            color: #657b93;
            font-size: 10px;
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

        @media (max-width: 600px) {
            .level-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .level-tab {
                min-height: 82px;
            }
        }



        /* .criteria-description {
            margin: 6px 0 0;
            color: #6987a0;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.7;
            white-space: pre-line;
        } */


        #kpi-verification-section * {
            box-sizing: border-box;
        }



        #kpi-verification-section {
            margin: 0;
            background:
                radial-gradient(ellipse at 8% 100%, rgba(102, 215, 255, .20), transparent 35%),
                linear-gradient(135deg, #edf8ff 0%, #f5f9fd 55%, #e4f5ff 100%);
            color: #17436b;
            font-family: "Poppins", sans-serif;
            font-size: 12px;
            overflow-x: hidden;
        }



        #kpi-verification-section button,
        #kpi-verification-section textarea {
            font-family: inherit;
        }



        #kpi-verification-section .robot-watermark {
            position: fixed;
            left: -22px;
            bottom: -8px;
            z-index: 0;
            width: 235px;
            pointer-events: none;
            opacity: .27;
        }



        #kpi-verification-section .robot-watermark img {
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



        #kpi-verification-section .page {
            position: relative;
            z-index: 1;
            width: calc(100% - 64px);
            max-width: 1600px;
            margin: 24px auto 45px;
        }



        #kpi-verification-section .page-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 48px;
            margin-bottom: 22px;
        }



        #kpi-verification-section .back-link {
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



        #kpi-verification-section .back-link:hover {
            background: #e7f6ff;
            border-color: #9cdef4;
            transform: translateX(-2px);
        }



        #kpi-verification-section .layout {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }



        #kpi-verification-section .sidebar,
        #kpi-verification-section .main-card {
            border: 1px solid #d8eaf7;
            border-radius: 18px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 8px 28px rgba(34, 100, 148, .07);
        }



        #kpi-verification-section .sidebar {
            position: sticky;
            top: 15px;
            min-width: 0;
            padding: 20px 14px;
        }



        #kpi-verification-section .sidebar-label {
            margin: 0 5px 3px;
            color: #7895ad;
            font-size: 11px;
        }



        #kpi-verification-section .sidebar h3 {
            margin: 0 5px 18px;
            color: #17436b;
            font-size: 15px;
            font-weight: 800;
        }



        #kpi-verification-section .side-item {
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



        #kpi-verification-section .side-item:hover,
        #kpi-verification-section .side-item.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
        }



        #kpi-verification-section .side-item.active {
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }



        #kpi-verification-section .side-score {
            flex-shrink: 0;
            padding: 5px 8px;
            border-radius: 20px;
            background: #eaf5ff;
            color: #087fca;
            font-size: 9px;
            font-weight: 700;
        }



        #kpi-verification-section .main-card {
            min-width: 0;
            padding: 26px;
            overflow: hidden;
        }



        #kpi-verification-section .flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #bcebd5;
            border-radius: 11px;
            background: #e9fbf2;
            color: #168353;
        }



        #kpi-verification-section .flash.error {
            border-color: #f2c9cc;
            background: #fff0f0;
            color: #c83e48;
        }



        #kpi-verification-section .overview {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 205px;
            gap: 25px;
            align-items: stretch;
            margin-bottom: 23px;
        }



        #kpi-verification-section .eyebrow {
            color: #087fca;
            font-size: 10px;
            font-weight: 600;
        }



        #kpi-verification-section .overview h1 {
            margin: 5px 0 7px;
            color: #17436b;
            font-size: clamp(24px, 2vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
            line-height: 1.35;
        }



        #kpi-verification-section .description {
            max-width: 650px;
            margin: 0;
            color: #64839e;
            font-size: 11px;
            line-height: 1.8;
        }



        #kpi-verification-section .score-card {
            padding: 18px;
            border: 1px solid #d6edf9;
            border-left: 4px solid #12b9d7;
            border-radius: 14px;
            background: linear-gradient(145deg, #eefaff, #fff);
        }



        #kpi-verification-section .score-card span {
            color: #6987a0;
            font-size: 10px;
        }



        #kpi-verification-section .score-card strong {
            display: block;
            margin: 3px 0;
            color: #17436b;
            font-size: 31px;
            font-weight: 800;
        }



        #kpi-verification-section .score-card p {
            margin: 0;
            color: #6987a0;
            font-size: 10px;
            line-height: 1.65;
        }



        #kpi-verification-section .info-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }



        #kpi-verification-section .info-chip {
            padding: 7px 11px;
            border: 1px solid #d6e8f5;
            border-radius: 8px;
            background: #f7fbff;
            color: #64839e;
            font-size: 10px;
        }



        #kpi-verification-section .info-chip strong {
            color: #17436b;
        }



        #kpi-verification-section .indicator-heading {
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



        #kpi-verification-section .indicator-heading h2 {
            margin: 0 0 4px;
            color: #17436b;
            font-size: 15px;
            font-weight: 800;
        }



        #kpi-verification-section .indicator-heading p {
            margin: 0;
            color: #7893aa;
            font-size: 10px;
        }



        #kpi-verification-section .indicator-code {
            padding: 7px 11px;
            border-radius: 8px;
            background: #e2f3ff;
            color: #087fca;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }



        #kpi-verification-section .level-tabs {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }



        #kpi-verification-section .level-tab {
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



        #kpi-verification-section .level-tab:hover {
            transform: translateY(-2px);
            border-color: #9acde9;
            background: #f4faff;
        }



        #kpi-verification-section .level-tab.active {
            border-color: #173f73;
            background: #173f73;
            color: #fff;
            box-shadow: 0 4px 12px rgba(23, 63, 115, .16);
        }



        #kpi-verification-section .level-tab-title {
            font-size: 11px;
            font-weight: 700;
        }



        #kpi-verification-section .level-tab-range {
            margin-top: 5px;
            font-size: 9px;
            font-weight: 600;
        }



        #kpi-verification-section .level-tab-value {
            margin-top: 5px;
            color: #657b93;
            font-size: 9px;
        }



        #kpi-verification-section .level-tab.active .level-tab-value,
        #kpi-verification-section .level-tab.active .level-tab-status {
            color: #dbeafe;
        }



        #kpi-verification-section .level-tab-status {
            margin-top: 4px;
            color: #17834a;
            font-size: 9px;
            font-weight: 600;
        }



        #kpi-verification-section .level-tab-status.incomplete {
            color: #657b93;
        }



        #kpi-verification-section .level-panel {
            display: none;
        }



        #kpi-verification-section .level-panel.active {
            display: block;
        }



        #kpi-verification-section .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 24px 0 14px;
        }



        #kpi-verification-section .section-heading small {
            color: #087fca;
            font-size: 10px;
        }



        #kpi-verification-section .section-heading h3 {
            margin: 3px 0 0;
            color: #17436b;
            font-size: 17px;
            font-weight: 800;
        }



        #kpi-verification-section .section-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }



        #kpi-verification-section .criteria-count {
            color: #64839e;
            font-size: 10px;
            white-space: nowrap;
        }



        #kpi-verification-section .level-score {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 10px;
            border: 1px solid #d6e8f5;
            border-radius: 11px;
            background: #fff;
            white-space: nowrap;
        }



        #kpi-verification-section .level-score span {
            color: #657b93;
            font-size: 10px;
        }



        #kpi-verification-section .level-score strong {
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



        #kpi-verification-section .criteria-card {
            margin-bottom: 14px;
            padding: 17px;
            border: 1px solid #d6e7f4;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(28, 94, 145, .035);
            transition: .2s;
        }



        #kpi-verification-section .criteria-card:hover {
            border-color: #b9dff3;
            box-shadow: 0 7px 20px rgba(28, 94, 145, .07);
        }



        #kpi-verification-section .criteria-card.locked {
            border-color: #e0e8f0;
            background: #f8fafc;
            box-shadow: none;
        }



        #kpi-verification-section .criteria-header {
            display: grid;
            grid-template-columns: 30px minmax(0, 1fr) 108px 168px;
            align-items: center;
            gap: 12px;
        }



        #kpi-verification-section .number {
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



        #kpi-verification-section .number.error {
            background: #ffe8e8;
            color: #d83b48;
        }



        #kpi-verification-section .criteria-title {
            color: #17436b;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.7;
        }



        #kpi-verification-section .locked .criteria-title {
            color: #8795a5;
        }



        #kpi-verification-section .index-box {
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



        #kpi-verification-section .index-value {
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



        #kpi-verification-section .index-value.zero {
            background: #ffe8e8;
            color: #d83b48;
        }



        #kpi-verification-section .actions {
            display: flex;
            min-height: 39px;
            overflow: hidden;
            border: 1px solid #d7e7f4;
            border-radius: 10px;
        }



        #kpi-verification-section .actions form {
            flex: 1;
            margin: 0;
        }



        #kpi-verification-section .actions button {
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



        #kpi-verification-section .actions form:last-child button {
            border-right: 0;
        }



        #kpi-verification-section .actions .yes.active {
            background: #dcf7e9;
            color: #148353;
            font-weight: 700;
        }



        #kpi-verification-section .actions .no.active {
            background: #ffe7e7;
            color: #c62835;
            font-weight: 700;
        }



        #kpi-verification-section .actions button:disabled {
            background: #f5f8fb;
            color: #a6b1bd;
            cursor: not-allowed;
        }



        #kpi-verification-section .locked-message {
            margin: 13px 0;
            padding: 11px 13px;
            border-left: 3px solid #e05c64;
            border-radius: 0 9px 9px 0;
            background: #fff0f0;
            color: #bd3b42;
            font-size: 10px;
            line-height: 1.7;
        }



        #kpi-verification-section .field {
            margin: 12px 0 12px 40px;
        }



        #kpi-verification-section .field label {
            display: block;
            margin-bottom: 9px;
            color: #6987a0;
            font-size: 11px;
            font-weight: 600;
        }



        #kpi-verification-section .field textarea {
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



        #kpi-verification-section .field textarea:focus {
            outline: none;
            border-color: #12b9d7;
            box-shadow: 0 0 0 3px rgba(18, 185, 215, .10);
        }



        #kpi-verification-section .field textarea:disabled {
            background: #f5f8fb;
            color: #98a8b7;
        }



        #kpi-verification-section .save-note {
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



        #kpi-verification-section .save-note:hover {
            background: #eaf7ff;
            border-color: #9bdcf4;
        }



        #kpi-verification-section .save-note:disabled {
            opacity: .45;
            cursor: not-allowed;
        }



        #kpi-verification-section .evidence {
            margin-left: 40px;
            padding: 15px;
            border: 1px dashed #c4ddec;
            border-radius: 12px;
            background: #f7fbff;
        }



        #kpi-verification-section .evidence h4 {
            margin: 0 0 5px;
            color: #17436b;
            font-size: 12px;
            font-weight: 700;
        }



        #kpi-verification-section .evidence-description {
            margin: 0;
            color: #7893aa;
            font-size: 10px;
            line-height: 1.7;
        }



        #kpi-verification-section .evidence-content {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #dceaf5;
        }



        #kpi-verification-section .file-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid #d9e9f5;
            border-radius: 10px;
            background: #fff;
        }



        #kpi-verification-section .file-icon {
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



        #kpi-verification-section .file-info {
            flex: 1;
            min-width: 0;
        }



        #kpi-verification-section .file-info strong {
            display: block;
            overflow-wrap: anywhere;
            color: #17436b;
            font-size: 11px;
        }



        #kpi-verification-section .file-info span {
            display: block;
            margin-top: 5px;
            color: #7893aa;
            font-size: 9px;
        }



        #kpi-verification-section .file-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }



        #kpi-verification-section .file-links a {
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



        #kpi-verification-section .file-links a.open {
            color: #17436b;
        }



        #kpi-verification-section .file-links a.disabled {
            opacity: .45;
            pointer-events: none;
        }



        #kpi-verification-section .empty-file,
        #kpi-verification-section .empty-kpi {
            padding: 18px 14px;
            border: 1px dashed #d1e1ee;
            border-radius: 9px;
            background: #fff;
            color: #879caf;
            font-size: 11px;
            text-align: center;
        }



        @media (max-width: 1100px) {


            #kpi-verification-section .page {
                width: calc(100% - 36px);
            }



            #kpi-verification-section .layout {
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 15px;
            }



            #kpi-verification-section .main-card {
                padding: 20px;
            }



            #kpi-verification-section .criteria-header {
                grid-template-columns: 28px minmax(0, 1fr) 100px;
            }



            #kpi-verification-section .criteria-header .actions {
                grid-column: 2 / -1;
            }


        }



        @media (max-width: 900px) {


            #kpi-verification-section .layout {
                grid-template-columns: 1fr;
            }



            #kpi-verification-section .sidebar {
                position: static;
                display: none;
            }



            #kpi-verification-section .robot-watermark {
                width: 175px;
                opacity: .17;
            }


        }



        @media (max-width: 600px) {


            #kpi-verification-section .page {
                width: calc(100% - 20px);
                margin-top: 12px;
            }



            #kpi-verification-section .page-top {
                align-items: flex-start;
            }



            #kpi-verification-section .main-card {
                padding: 14px;
            }



            #kpi-verification-section .overview {
                grid-template-columns: 1fr;
            }



            #kpi-verification-section .indicator-heading {
                align-items: flex-start;
                flex-direction: column;
            }



            #kpi-verification-section .level-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }



            #kpi-verification-section .level-tab {
                min-height: 82px;
            }



            #kpi-verification-section .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }



            #kpi-verification-section .section-meta {
                width: 100%;
                justify-content: space-between;
            }



            #kpi-verification-section .criteria-card {
                padding: 13px;
            }



            #kpi-verification-section .criteria-header {
                grid-template-columns: 28px minmax(0, 1fr);
                align-items: start;
            }



            #kpi-verification-section .criteria-header .index-box,
            #kpi-verification-section .criteria-header .actions {
                grid-column: 1 / -1;
            }



            #kpi-verification-section .field,
            #kpi-verification-section .evidence {
                margin-left: 0;
            }



            #kpi-verification-section .file-row {
                flex-wrap: wrap;
            }



            #kpi-verification-section .file-info {
                flex-basis: calc(100% - 50px);
            }



            #kpi-verification-section .file-links {
                width: 100%;
                justify-content: flex-end;
            }



            #kpi-verification-section .robot-watermark {
                width: 135px;
                left: -25px;
                opacity: .12;
            }


        }



        @media (prefers-reduced-motion: reduce) {


            #kpi-verification-section .robot-watermark img {
                animation: none;
            }


        }



        #kpi-verification-section .indicator-nav {
            width: 100%;
            font-family: inherit;
            text-align: left;
            cursor: pointer;
        }



        #kpi-verification-section .indicator-nav.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }



        /* Navigasi indikator */


        #kpi-verification-section .indicator-nav {
            width: 100%;
            font-family: inherit;
            text-align: left;
            cursor: pointer;
        }



        #kpi-verification-section .indicator-nav.active {
            background: linear-gradient(110deg, #e6f5ff, #f8fcff);
            border-color: #a6ddf5;
            color: #0755a0;
            box-shadow: inset 4px 0 #087fca;
            font-weight: 700;
        }



        /* Hanya satu indikator yang ditampilkan */


        #kpi-verification-section .indicator-section {
            display: none;
        }



        #kpi-verification-section .indicator-section.active {
            display: block;
        }



        @media (max-width: 900px) {


            #kpi-verification-section .sidebar {
                display: block;
                position: static;
            }


        }



        @media (max-width: 600px) {}



        /* Gaya khusus bagian KPI agar tidak mengubah tampilan ML */
        #kpi-verification-section {
            position: relative;
            z-index: 1;
            width: calc(100% - 48px);
            max-width: 1500px;
            margin: 42px auto 50px;
            color: #17436b;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
        }

        #kpi-verification-section * {
            box-sizing: border-box;
        }

        #kpi-verification-section .kpi-divider {
            display: flex;
            align-items: center;
            gap: 22px;
            margin: 0 0 28px;
        }

        #kpi-verification-section .kpi-divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #a9d7ee, transparent);
        }

        #kpi-verification-section .kpi-divider-content {
            text-align: center;
        }

        #kpi-verification-section .kpi-divider-content span {
            color: #087fca;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        #kpi-verification-section .kpi-divider-content h2 {
            margin: 5px 0;
            color: #17436b;
            font-size: 23px;
            font-weight: 800;
        }

        #kpi-verification-section .kpi-divider-content p {
            margin: 0;
            color: #64839e;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            #kpi-verification-section {
                width: calc(100% - 20px);
                margin-top: 30px;
            }

            #kpi-verification-section .kpi-divider {
                gap: 10px;
            }

            #kpi-verification-section .kpi-divider-content h2 {
                font-size: 19px;
            }
        }


        /* =========================================
   TAMPILAN NAVIGASI SUB AREA KPI
========================================= */

        /* Layout utama KPI */
        #kpi-verification-section .layout {
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            align-items: start;
            gap: 24px;
        }

        /* Sidebar Sub Area */
        #kpi-verification-section .sidebar {
            position: sticky;
            top: 20px;
            align-self: start;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        }

        /* Navigasi Sub Area */
        #kpi-verification-section .kpi-subarea-nav {
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        /* Sub Area yang sedang dipilih */
        #kpi-verification-section .kpi-subarea-nav.active {
            background: #e4f3ff;
            color: #0756a8;
            border-left: 4px solid #0874c9;
            font-weight: 600;
        }

        /* Sembunyikan seluruh Sub Area secara default */
        #kpi-verification-section .kpi-subarea-section {
            display: none;
        }

        /* Hanya tampilkan Sub Area yang dipilih */
        #kpi-verification-section .kpi-subarea-section.active {
            display: block;
            animation: kpiFadeIn 0.25s ease;
        }

        /* Konten level */
        #kpi-verification-section .level-panel {
            display: none;
        }

        #kpi-verification-section .level-panel.active {
            display: block;
        }

        /* Animasi perpindahan Sub Area */
        @keyframes kpiFadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsif */
        @media (max-width: 768px) {
            #kpi-verification-section .layout {
                grid-template-columns: 1fr;
            }

            #kpi-verification-section .sidebar {
                position: relative;
                top: 0;
                max-height: none;
            }
        }

        .note-notification {
            display: none;
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .note-notification.show {
            display: block;
            opacity: 1;
        }

        .note-notification.success {
            background: #e8f7ed;
            color: #16803c;
            border: 1px solid #b7e4c7;
        }

        .note-notification.error {
            background: #fdecec;
            color: #c62828;
            border: 1px solid #f5c2c2;
        }

        .kpi-status-toast {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 99999;
            padding: 14px 22px;
            border-radius: 10px;
            color: #fff;
            background: #16834a;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);

            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.25s ease, transform 0.25s ease,
                visibility 0.25s ease;
        }

        .kpi-status-toast.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .kpi-status-toast.error {
            background: #d93025;
        }
    </style>
</head>

<body>
    <!-- Robot dekorasi, berada di belakang konten -->
    <div class="robot-watermark" aria-hidden="true">
        <img src="{{ asset('assets/images/robot-pln.png') }}" alt="">
    </div>

    <section id="ml-verification-section">
        <div class="page">

            <div class="page-top">
                <a href="{{ route('dashboardVerifikasiML') }}" class="back-link">
                    Kembali
                </a>

                <div class="unit-select">
                    <label for="unit">Unit</label>

                    <select id="unit" onchange="changeUnit(this.value)">
                        @foreach ($units as $item)
                            <option value="{{ $item->id }}"
                                {{ $unit && $unit->id === $item->id ? 'selected' : '' }}>
                                {{ $item->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($unit)
                <form action="{{ route('semesterRecap.store') }}" method="POST"
                    style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    @csrf

                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">

                    <div>
                        <label for="tahun">Tahun</label>
                        <input type="number" id="tahun" name="tahun"
                            value="{{ old('tahun', now()->year) }}"
                            min="2020" max="2100" required
                            style="width:90px; padding:9px; border:1px solid #d8e2ec; border-radius:7px;">
                    </div>

                    <div>
                        <label for="semester">Semester</label>
                        <select name="semester" id="semester" required
                            style="padding:9px; border:1px solid #d8e2ec; border-radius:7px;">
                            <option value="1" {{ old('semester', now()->month <= 6 ? 1 : 2) == 1 ? 'selected' : '' }}>
                                Semester 1
                            </option>
                            <option value="2" {{ old('semester', now()->month <= 6 ? 1 : 2) == 2 ? 'selected' : '' }}>
                                Semester 2
                            </option>
                        </select>
                    </div>

                    <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin menyimpan rekap nilai semester untuk unit ini?')"
                        style="padding:10px 16px; background:#1769aa; color:white; border:0; border-radius:7px; cursor:pointer; font-weight:600;">
                        Simpan/Rekap Semester
                    </button>
                </form>
            @endif

            @if (session('success'))
                <div class="flash">
                    {{ session('success') }}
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

            <div class="layout">

                <aside class="sidebar">
                    <p class="sidebar-label">Unit</p>

                    <h3>{{ $unit?->nama_unit ?? 'Pilih Unit' }}</h3>

                    @foreach ($subAreas as $item)
                        @php
                            $scoreSubArea = 0;

                            if ($unit) {
                                $criteriaSubArea = \App\Models\Criterion::with('maturityLevel')
                                    ->where('sub_area_id', $item->id)
                                    ->get();

                                $submissionsSubArea = \App\Models\CriterionSubmission::where('unit_id', $unit->id)
                                    ->whereIn('criterion_id', $criteriaSubArea->pluck('id'))
                                    ->whereNotNull('file_bukti')
                                    ->where('file_bukti', '!=', '')
                                    ->get()
                                    ->keyBy('criterion_id');

                                foreach ($levels as $levelItem) {
                                    $levelNumber = (int) $levelItem->level;

                                    $criteriaLevel = $criteriaSubArea->filter(function ($criterion) use ($levelNumber) {
                                        return (int) $criterion->maturityLevel?->level === $levelNumber;
                                    });

                                    $total = $criteriaLevel->count();

                                    $uploaded = $criteriaLevel
                                        ->filter(function ($criterion) use ($submissionsSubArea) {
                                            return $submissionsSubArea->has($criterion->id);
                                        })
                                        ->count();

                                    $nilai = $total > 0 && $uploaded > 0 ? $levelNumber - 1 + $uploaded / $total : 0;

                                    $scoreSubArea = max($scoreSubArea, $nilai);
                                }
                            }
                        @endphp

                        <a href="{{ route('verifikasiMLUnit', [
                            'unit_id' => $unit?->id,
                            'sub_area_id' => $item->id,
                            'level' => $selectedLevel,
                        ]) }}"
                            class="side-item {{ $subArea?->id === $item->id ? 'active' : '' }}"
                            style="text-decoration: none;">

                            <span>{{ $item->nama_sub_area }}</span>

                            <span class="side-score">
                                {{ number_format($scoreSubArea, 2) }}
                            </span>
                        </a>
                    @endforeach
                </aside>

                <main class="main-card">

                    <div class="overview">
                        <div>
                            <h1>
                                {{ $subArea?->nama_sub_area ?? 'Pilih Sub Area' }}
                            </h1>
                            <p class="description">
                                {{ $subArea?->deskripsi ?? 'Deskripsi sub area belum tersedia.' }}
                            </p>
                        </div>

                        <div class="score-card">
                            <span>Score ML Sub Area</span>

                            <strong>{{ number_format($scoreMlSubArea, 2) }}</strong>

                            <p>
                                Nilai dihitung berdasarkan jumlah dokumen
                                yang telah diunggah oleh unit pada setiap level.
                            </p>
                        </div>

                    </div>




                    <!-- TAB LEVEL 1 - 5 -->
                    <div class="level-tabs">

                        @foreach ($levelTabs as $tab)
                            @php
                                $isActive = $tab['level'] == $selectedLevel;

                                $range =
                                    $tab['level'] == 1 ? '0 < x ≤ 1' : $tab['level'] - 1 . ' < x ≤ ' . $tab['level'];
                            @endphp

                            <a href="{{ route('verifikasiMLUnit', [
                                'unit_id' => $unit->id,
                                'sub_area_id' => $subArea->id,
                                'level' => $tab['level'],
                            ]) }}"
                                class="level-tab {{ $isActive ? 'active' : '' }}">

                                <span class="level-tab-title">
                                    Level {{ $tab['level'] }}
                                </span>

                                <span class="level-tab-range">
                                    {{ $range }}
                                </span>

                                <span class="level-tab-value">
                                    Nilai {{ number_format($tab['value'], 2) }}
                                </span>

                                @if ($tab['complete'])
                                    <span class="level-tab-status">
                                        Selesai
                                    </span>
                                @else
                                    <span class="level-tab-status incomplete">
                                        {{ $tab['uploaded'] }}/{{ $tab['total'] }} dokumen
                                    </span>
                                @endif

                            </a>
                        @endforeach

                    </div>


                    <div class="section-heading" data-level-number="{{ $selectedLevel }}"
                        data-total-criteria="{{ $totalKriteria }}">
                        <div>
                            <small>Level {{ $level?->level ?? '-' }}</small>
                            <h2>{{ $level?->nama_level ?? 'Nama Level Belum Tersedia' }}</h2>
                        </div>

                        <div class="section-meta">
                            <span class="criteria-count">
                                {{ $totalKriteria }} kriteria
                            </span>

                            @php
                                $nilaiLevel = data_get($levelTabs->firstWhere('level', $selectedLevel), 'value', 0);
                            @endphp

                            <div class="level-score">
                                <span>Nilai Level {{ $selectedLevel }}</span>
                                <strong>{{ number_format($nilaiLevel, 2) }}</strong>
                            </div>
                        </div>
                    </div>

                    @forelse ($kriteria as $i => $item)
                        @php
                            // Mengambil data bukti dari tabel criterion_submissions.
                            $submission = $submissions->get($item->id);

                            $status = $submission?->status_verifikasi ?? 'menunggu';

                            $catatan = $submission?->catatan_admin ?? '';

                            $filePath = $submission?->file_bukti;

                            $fileAda = !empty($filePath);

                            $namaFile = $fileAda ? basename($filePath) : null;

                            $ekstensiFile = $fileAda ? strtoupper(pathinfo($filePath, PATHINFO_EXTENSION)) : 'FILE';
                        @endphp

                        <section class="criteria-card" data-criterion-id="{{ $item->id }}"
                            data-unit-id="{{ $unit->id }}" data-file-exists="{{ $fileAda ? '1' : '0' }}"
                            data-status="{{ $status }}"
                            data-status-url="{{ route('verifikasiMLUnit.updateStatus', $item->id) }}"
                            data-note-url="{{ route('verifikasiMLUnit.updateCatatan', $item->id) }}">
                            <div class="criteria-header">
                                <div class="number">
                                    {{ $i + 1 }}
                                </div>

                                <div class="criteria-title">
                                    {{ $item->nama_kriteria }}
                                </div>

                                <div class="index-box">
                                    <span>Indeks dokumen</span>

                                    <strong class="index-value {{ !$fileAda ? 'zero' : '' }}">
                                        {{ $fileAda ? 1 : 0 }}
                                    </strong>
                                </div>

                                <div class="actions">
                                    <button type="button" class="yes {{ $status === 'sesuai' ? 'active' : '' }}"
                                        onclick="submitVerification({{ $i + 1 }}, 'sesuai')">
                                        Sesuai
                                    </button>

                                    <button type="button" class="no {{ $status === 'tidak_sesuai' ? 'active' : '' }}"
                                        onclick="submitVerification({{ $i + 1 }}, 'tidak_sesuai')">
                                        Tidak sesuai
                                    </button>
                                </div>
                            </div>

                            <div class="field">
                                <label>Catatan verifikator</label>

                                <textarea id="note-{{ $item->id }}" placeholder="Tambahkan catatan hasil pemeriksaan">{{ $catatan }}</textarea>

                                <button type="button" class="save-note" onclick="saveNote({{ $i + 1 }})">
                                    Simpan catatan
                                </button>

                                <div class="note-notification"></div>
                            </div>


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
                                                <strong>{{ $namaFile }}</strong>

                                                <span>
                                                    Bukti yang diunggah oleh unit
                                                </span>
                                            </div>

                                            <div class="file-links">
                                                <a href="{{ Storage::disk('public')->url($submission->file_bukti) }}"
                                                    target="_blank" rel="noopener noreferrer">
                                                    Open
                                                </a>

                                                <a href="{{ route('verifikasiMLUnit.download', $submission->id) }}"
                                                    class="btn-download">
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
                            Belum ada kriteria untuk sub area dan level ini.
                        </div>
                    @endforelse
                </main>
            </div>
        </div>
    </section>

    <script>
        async function submitVerification(nomor, status) {
            const cards = [...document.querySelectorAll('#ml-verification-section .criteria-card')];
            const card = cards[nomor - 1];

            if (!card || card.classList.contains('locked')) return;
            const indexValue = card.querySelector('.index-value');

            const fileAda = card.dataset.fileExists === '1';

            if (!fileAda) {
                alert('Kriteria belum dapat diverifikasi karena belum ada lampiran bukti.');
                return;
            }

            const buttons = card.querySelectorAll('.actions button');
            buttons.forEach(button => button.disabled = true);

            try {
                const response = await fetch(card.dataset.statusUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        unit_id: card.dataset.unitId,
                        status: status
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Status gagal disimpan.');
                }

                card.dataset.status = result.status || status;
                updateCriteria();
            } catch (error) {
                alert(error.message || 'Terjadi kesalahan saat menyimpan status.');
            } finally {
                updateCriteria();
            }
        }


        async function saveNote(nomor) {
            const cards = [
                ...document.querySelectorAll(
                    '#ml-verification-section .criteria-card'
                )
            ];

            const card = cards[nomor - 1];

            if (!card || card.classList.contains('locked')) return;

            const textarea = card.querySelector('textarea');
            const saveButton = card.querySelector('.save-note');
            const notification = card.querySelector('.note-notification');

            // Periksa keberadaan lampiran asli, bukan indeks dokumen.
            const fileAda = card.dataset.fileExists === '1';

            if (!fileAda) {
                showNoteNotification(
                    notification,
                    'Catatan belum dapat disimpan karena belum ada lampiran bukti.',
                    'error'
                );
                return;
            }

            saveButton.disabled = true;

            try {
                const response = await fetch(card.dataset.noteUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        unit_id: card.dataset.unitId,
                        catatan: textarea.value
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(
                        result.message || 'Catatan gagal disimpan.'
                    );
                }

                showNoteNotification(
                    notification,
                    result.message || 'Catatan berhasil disimpan.',
                    'success'
                );

            } catch (error) {
                showNoteNotification(
                    notification,
                    error.message || 'Terjadi kesalahan saat menyimpan catatan.',
                    'error'
                );
            } finally {
                saveButton.disabled = false;
                updateCriteria();
            }
        }


        function showNoteNotification(element, message, type = 'success') {
            if (!element) return;

            // Hapus timer notifikasi sebelumnya jika tombol ditekan kembali.
            if (element.hideTimer) {
                clearTimeout(element.hideTimer);
            }

            element.textContent = message;
            element.className = 'note-notification ' + type;

            // Tampilkan notifikasi.
            element.classList.add('show');

            // Hilangkan setelah 3 detik.
            element.hideTimer = setTimeout(() => {
                element.classList.remove('show');

                element.hideTimer = setTimeout(() => {
                    element.textContent = '';
                    element.hideTimer = null;
                }, 300);
            }, 3000);
        }

        // =========================================
        // MENYIMPAN POSISI HALAMAN KPI
        // =========================================

        const KPI_POSITION_KEY = 'kpi_page_position';

        function saveKpiPagePosition() {

            const subAreas = [
                ...document.querySelectorAll(
                    '#kpi-verification-section .kpi-subarea-section'
                )
            ];

            const activeSubAreaIndex = subAreas.findIndex(
                section => section.classList.contains('active')
            );

            const activeSubArea = subAreas[activeSubAreaIndex];

            const activeLevel = activeSubArea?.querySelector(
                '.level-panel.active'
            );

            const position = {
                subAreaIndex: activeSubAreaIndex >= 0 ? activeSubAreaIndex : 0,
                levelId: activeLevel?.id || null,
                scrollY: window.scrollY
            };

            sessionStorage.setItem(
                KPI_POSITION_KEY,
                JSON.stringify(position)
            );
        }

        // =========================================
        // MEMULIHKAN POSISI HALAMAN KPI
        // =========================================

        function restoreKpiPagePosition() {

            const savedPosition = sessionStorage.getItem(
                KPI_POSITION_KEY
            );

            if (!savedPosition) {
                showKpiSubArea(0);
                return;
            }

            try {

                const position = JSON.parse(savedPosition);

                showKpiSubArea(Number(position.subAreaIndex) || 0);

                if (position.levelId) {

                    const activePanel = document.getElementById(
                        position.levelId
                    );

                    if (activePanel) {

                        const subArea = activePanel.closest(
                            '.kpi-subarea-section'
                        );

                        const levelButton = subArea?.querySelector(
                            '.level-tab[onclick*="' + position.levelId + '"]'
                        );

                        if (levelButton) {
                            showKpiLevel(
                                levelButton,
                                position.levelId
                            );
                        }
                    }
                }

                requestAnimationFrame(() => {

                    window.scrollTo({
                        top: Number(position.scrollY) || 0,
                        behavior: 'instant'
                    });

                });

                sessionStorage.removeItem(KPI_POSITION_KEY);

            } catch (error) {

                console.error('Gagal memulihkan posisi KPI:', error);

            }
        }

        // =========================================
        // UPDATE POIN LEVEL ML
        // =========================================

        function updateMlLevelScore() {

            const sectionHeading = document.querySelector(
                '#ml-verification-section .section-heading[data-level-number]'
            );

            if (!sectionHeading) return;

            const levelNumber = Number(sectionHeading.dataset.levelNumber);
            const totalCriteria = Number(sectionHeading.dataset.totalCriteria);

            const cards = [
                ...document.querySelectorAll(
                    '#ml-verification-section .criteria-card'
                )
            ];

            // Hitung kriteria yang dokumennya tersedia
            // dan tidak dinyatakan Tidak Sesuai.
            const validCriteria = cards.filter(card => {

                const fileAda = card.dataset.fileExists === '1';
                const status = card.dataset.status || '';

                return fileAda && status !== 'tidak_sesuai';

            }).length;

            // Menggunakan rumus perhitungan yang sama dengan controller.
            const nilaiLevel = totalCriteria > 0 && validCriteria > 0 ?
                (levelNumber - 1) + (validCriteria / totalCriteria) :
                0;

            // Perbarui tampilan Poin Level.
            const scoreElement = sectionHeading.querySelector(
                '.level-score strong'
            );

            if (scoreElement) {
                scoreElement.textContent = nilaiLevel.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        }

        function updateCriteria() {
            const cards = [...document.querySelectorAll('#ml-verification-section .criteria-card')];

            let sebelumnyaSesuai = true;

            cards.forEach((card) => {
                const indexValue = card.querySelector('.index-value');

                const fileAda = card.dataset.fileExists === '1';

                const terkunci = !sebelumnyaSesuai;

                const status = card.dataset.status || '';

                const indeks = fileAda && status !== 'tidak_sesuai' ? 1 : 0;

                card.classList.toggle('locked', terkunci);

                if (indexValue) {
                    indexValue.textContent = indeks;
                    indexValue.classList.toggle('zero', indeks === 0);
                }

                const number = card.querySelector('.number');

                number.classList.toggle(
                    'error',
                    status === 'tidak_sesuai'
                );

                const buttons = card.querySelectorAll('.actions button');

                buttons.forEach((button) => {
                    const isYes = button.classList.contains('yes');

                    const buttonStatus = isYes ?
                        'sesuai' :
                        'tidak_sesuai';

                    button.disabled = terkunci || !fileAda;

                    button.classList.toggle(
                        'active',
                        status === buttonStatus
                    );
                });

                const textarea = card.querySelector('textarea');

                if (textarea) {
                    textarea.disabled = terkunci || !fileAda;
                }

                const saveButton = card.querySelector('.save-note');

                if (saveButton) {
                    saveButton.disabled = terkunci || !fileAda;
                }

                let message = card.querySelector('.locked-message');

                if (terkunci && !message) {
                    message = document.createElement('div');

                    message.className = 'locked-message';

                    message.textContent =
                        'Indeks otomatis 0 karena kriteria sebelumnya belum terpenuhi. ' +
                        'Selesaikan dan setujui kriteria sebelumnya untuk melanjutkan.';

                    card.querySelector('.criteria-header').after(message);

                } else if (!terkunci && message) {
                    message.remove();
                }

                card.querySelectorAll('.file-links a').forEach((link) => {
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
            updateMlLevelScore();
        }


        // Terapkan status dan penguncian kriteria saat halaman pertama kali dibuka.
        document.addEventListener('DOMContentLoaded', updateCriteria);
    </script>

    <script>
        function changeUnit(unitId) {
            const url = new URL(window.location.href);

            url.searchParams.set('unit_id', unitId);

            window.location.href = url.toString();
        }
    </script>


    <section id="kpi-verification-section">
        <div id="kpi-status-toast" class="kpi-status-toast"></div>

        <div class="kpi-divider">
            <div class="kpi-divider-line"></div>
            <div class="kpi-divider-content">
                <span>VERIFIKASI UNIT</span>
                <h2>Verifikasi KPI</h2>
                <p>Verifikasi dokumen bukti KPI berdasarkan Sub Area dan Level Unit.</p>
            </div>
            <div class="kpi-divider-line"></div>
        </div>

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

            {{-- SIDEBAR SUB AREA KPI --}}
            <aside class="sidebar">

                <p class="sidebar-label">Penilaian KPI</p>

                <h3>{{ $unit?->nama_unit ?? 'Pilih Unit' }}</h3>

                @forelse ($kpiSubAreas as $subAreaKpi)
                    <div class="side-item kpi-subarea-nav {{ $loop->first ? 'active' : '' }}" role="button"
                        tabindex="0" onclick="showKpiSubArea({{ $loop->index }})"
                        onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); showKpiSubArea({{ $loop->index }}); }">

                        <span>{{ $subAreaKpi->nama_sub_area }}</span>

                        @php
                            $criteriaNavKpi = $kpiCriteria->get($subAreaKpi->id, collect());

                            $scoreNavKpi = $criteriaNavKpi
                                ->filter(function ($criterion) {
                                    $lampiran = $criterion->lampiran;

                                    return $lampiran &&
                                        !empty($lampiran->file_path) &&
                                        $lampiran->status_verifikasi !== 'tidak_sesuai';
                                })
                                ->count();
                        @endphp

                        <span class="side-score">
                            {{ number_format($scoreNavKpi, 2, ',', '.') }}
                        </span>

                    </div>
                @empty
                    <p class="description">
                        Belum ada Sub Area KPI.
                    </p>
                @endforelse

            </aside>

            {{-- KONTEN UTAMA KPI --}}
            <main class="main-card">

                <div class="overview">
                    <div>
                        <span class="eyebrow">VERIFIKASI DOKUMEN KPI</span>

                        <h1>{{ $unit?->nama_unit ?? 'Pilih Unit' }}</h1>

                        <p class="description">
                            Periksa dokumen bukti yang telah diunggah oleh Unit.
                            Admin dapat memberikan status verifikasi dan catatan
                            pada setiap kriteria.
                        </p>
                    </div>

                    @php
                        $firstSubAreaKpi = $kpiSubAreas->first();

                        $firstCriteriaKpi = $firstSubAreaKpi
                            ? $kpiCriteria->get($firstSubAreaKpi->id, collect())
                            : collect();

                        $totalScoreKpi = $firstCriteriaKpi
                            ->filter(function ($criterion) {
                                $lampiran = $criterion->lampiran;

                                return $lampiran &&
                                    !empty($lampiran->file_path) &&
                                    $lampiran->status_verifikasi === 'sesuai';
                            })
                            ->count();
                    @endphp

                    <div class="score-card">
                        <span>Score KPI Sub Area</span>

                        <strong>
                            {{ number_format($totalScoreKpi, 2, ',', '.') }}
                        </strong>

                        <p>Total poin dari seluruh dokumen KPI yang memenuhi ketentuan.</p>
                    </div>
                </div>

                @forelse ($kpiSubAreas as $subAreaKpi)

                    @php
                        $criteriaSubArea = $kpiCriteria->get($subAreaKpi->id, collect());

                        $totalKriteriaKpi = $criteriaSubArea->count();

                        $scoreSubAreaKpi = $criteriaSubArea
                            ->filter(function ($criterion) {
                                $lampiran = $criterion->lampiran;

                                return $lampiran &&
                                    !empty($lampiran->file_path) &&
                                    $lampiran->status_verifikasi !== 'tidak_sesuai';
                            })
                            ->count();
                    @endphp

                    <section class="kpi-subarea-section {{ $loop->first ? 'active' : '' }}"
                        data-subarea-index="{{ $loop->index }}">

                        {{-- JUDUL SUB AREA --}}
                        <div class="indicator-heading">
                            <div>
                                <h2>{{ $subAreaKpi->nama_sub_area }}</h2>

                                <p>
                                    Kode Sub Area:
                                    {{ $subAreaKpi->kode_sub_area ?? '-' }}
                                </p>
                            </div>

                            <span class="indicator-code">
                                Score: {{ number_format($scoreSubAreaKpi, 2, ',', '.') }}
                                / {{ number_format($totalKriteriaKpi, 2, ',', '.') }}
                            </span>
                        </div>

                        {{-- TAB LEVEL 1-5 --}}
                        <div class="level-tabs">

                            @foreach ($levelNames as $levelNumber => $levelName)
                                @php
                                    $criterionLevel = $criteriaSubArea->firstWhere('level', $levelNumber);

                                    $lampiranLevel = $criterionLevel?->lampiran;

                                    $fileLevelAda = $lampiranLevel && !empty($lampiranLevel->file_path);

                                    $statusLevel = $fileLevelAda ? $lampiranLevel->status_verifikasi : 'menunggu';
                                @endphp

                                <button type="button" class="level-tab {{ $levelNumber === 1 ? 'active' : '' }}"
                                    onclick="showKpiLevel(
                                    this,
                                    'kpi-level-{{ $subAreaKpi->id }}-{{ $levelNumber }}'
                                )">

                                    <span class="level-tab-title">
                                        Level {{ $levelNumber }}
                                    </span>

                                    <span class="level-tab-range">
                                        {{ $levelNumber === 1 ? '0 < x ≤ 1' : $levelNumber - 1 . ' < x ≤ ' . $levelNumber }}
                                    </span>

                                    <span class="level-tab-value">
                                        {{ $levelName }}
                                    </span>

                                    <span
                                        class="level-tab-status
                                    {{ $statusLevel !== 'sesuai' ? 'incomplete' : '' }}">

                                        @if (!$criterionLevel)
                                            Belum tersedia
                                        @elseif (!$fileLevelAda)
                                            Belum upload
                                        @elseif ($statusLevel === 'sesuai')
                                            Sesuai
                                        @elseif ($statusLevel === 'tidak_sesuai')
                                            Tidak sesuai
                                        @else
                                            Menunggu
                                        @endif

                                    </span>

                                </button>
                            @endforeach

                        </div>

                        {{-- KONTEN SETIAP LEVEL --}}
                        @foreach ($levelNames as $levelNumber => $levelName)
                            @php
                                $criterion = $criteriaSubArea->firstWhere('level', $levelNumber);

                                $lampiran = $criterion?->lampiran;

                                $fileAda = $lampiran && !empty($lampiran->file_path);

                                $filePath = $fileAda ? $lampiran->file_path : null;

                                $status = $fileAda ? $lampiran->status_verifikasi : 'menunggu';

                                $catatan = $lampiran?->catatan_admin ?? '';

                                $namaFile = $fileAda ? basename($filePath) : null;

                                $ekstensiFile = $fileAda ? strtoupper(pathinfo($filePath, PATHINFO_EXTENSION)) : 'FILE';
                            @endphp

                            <div class="level-panel {{ $levelNumber === 1 ? 'active' : '' }}"
                                id="kpi-level-{{ $subAreaKpi->id }}-{{ $levelNumber }}">

                                <div class="section-heading">

                                    <div>
                                        <small>Level {{ $levelNumber }}</small>
                                        <h3>{{ $levelName }}</h3>
                                    </div>

                                    <div class="section-meta">
                                        <span class="criteria-count">
                                            {{ $criterion ? 1 : 0 }} kriteria
                                        </span>

                                        @php
                                            $poinDokumen = $fileAda && $status !== 'tidak_sesuai' ? 1 : 0;
                                        @endphp

                                        <div class="level-score">
                                            <span>Poin</span>
                                            <strong>
                                                {{ number_format($poinDokumen, 2, ',', '.') }}
                                            </strong>
                                        </div>
                                    </div>

                                </div>

                                @if ($criterion)
                                    <section class="criteria-card kpi-criterion-card"
                                        data-level="{{ $levelNumber }}" data-status="{{ $status }}"
                                        data-file="{{ $fileAda ? '1' : '0' }}">

                                        <div class="criteria-header">

                                            <div
                                                class="number
                                            {{ $status === 'tidak_sesuai' ? 'error' : '' }}">
                                                {{ $levelNumber }}
                                            </div>

                                            <div class="criteria-title">

                                                <strong>
                                                    {{ $criterion->indikator ?? 'Kriteria KPI' }}
                                                </strong>

                                                <p>
                                                    {{ $criterion->uraian }}
                                                </p>

                                                @if ($criterion->target)
                                                    <small>
                                                        Target: {{ $criterion->target }}
                                                    </small>
                                                @endif

                                            </div>

                                            <div class="index-box">
                                                <span>Indeks dokumen</span>

                                                <strong class="index-value {{ !$fileAda ? 'zero' : '' }}">
                                                    {{ $fileAda ? 1 : 0 }}
                                                </strong>
                                            </div>

                                            <div class="actions">

                                                @if ($lampiran)
                                                    {{-- STATUS SESUAI --}}
                                                    <form
                                                        action="{{ route('verifikasiKPI.updateStatus', $lampiran->id) }}"
                                                        method="POST" onsubmit="saveKpiPagePosition()">

                                                        @csrf

                                                        <input type="hidden" name="status_verifikasi"
                                                            value="sesuai">

                                                        <button type="submit"
                                                            class="yes {{ $status === 'sesuai' ? 'active' : '' }}"
                                                            {{ !$fileAda ? 'disabled' : '' }}>
                                                            Sesuai
                                                        </button>

                                                    </form>

                                                    {{-- STATUS TIDAK SESUAI --}}
                                                    <form
                                                        action="{{ route('verifikasiKPI.updateStatus', $lampiran->id) }}"
                                                        method="POST" onsubmit="saveKpiPagePosition()">

                                                        @csrf

                                                        <input type="hidden" name="status_verifikasi"
                                                            value="tidak_sesuai">

                                                        <button type="submit"
                                                            class="no {{ $status === 'tidak_sesuai' ? 'active' : '' }}"
                                                            {{ !$fileAda ? 'disabled' : '' }}>
                                                            Tidak sesuai
                                                        </button>

                                                    </form>
                                                @else
                                                    <button type="button" class="yes" disabled>
                                                        Sesuai
                                                    </button>

                                                    <button type="button" class="no" disabled>
                                                        Tidak sesuai
                                                    </button>
                                                @endif

                                            </div>

                                        </div>

                                        {{-- CATATAN ADMIN --}}
                                        <div class="field">

                                            <label>
                                                Catatan verifikator
                                            </label>

                                            @if ($lampiran)
                                                <form
                                                    action="{{ route('verifikasiKPI.updateCatatan', $lampiran->id) }}"
                                                    method="POST" class="kpi-note-form">

                                                    @csrf

                                                    <textarea name="catatan_admin">{{ $lampiran->catatan_admin }}</textarea>

                                                    <button type="submit" class="save-note">
                                                        Simpan Catatan
                                                    </button>

                                                    <small class="kpi-note-feedback"></small>
                                                </form>
                                            @else
                                                <textarea placeholder="Belum ada dokumen untuk diberi catatan" disabled></textarea>

                                                <button type="button" class="save-note" disabled>
                                                    Simpan catatan
                                                </button>
                                            @endif

                                        </div>

                                        {{-- LAMPIRAN BUKTI --}}
                                        <div class="evidence">

                                            <h4>Lampiran bukti</h4>

                                            <p class="evidence-description">
                                                Buka dokumen untuk diperiksa sebelum menentukan hasil verifikasi.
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
                                                            @php
                                                                $fileUrl = Storage::disk('public')->url(
                                                                    $lampiran->file_path,
                                                                );
                                                            @endphp

                                                            <a href="{{ $fileUrl }}" target="_blank"
                                                                rel="noopener noreferrer">
                                                                Open
                                                            </a>

                                                            <a href="{{ route('verifikasiKPI.download', $lampiran->id) }}"
                                                                class="btn-download">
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
                                @else
                                    <div class="empty-file">
                                        Kriteria untuk Level {{ $levelNumber }} belum tersedia.
                                    </div>
                                @endif

                            </div>
                        @endforeach

                    </section>

                @empty

                    <div class="empty-file">
                        Belum ada data Sub Area KPI.
                    </div>

                @endforelse

            </main>

        </div>

    </section>


    <script>
        // =========================================
        // NAVIGASI SUB AREA KPI
        // =========================================

        function showKpiSubArea(index) {

            const sections = [
                ...document.querySelectorAll(
                    '#kpi-verification-section .kpi-subarea-section'
                )
            ];

            const navigation = [
                ...document.querySelectorAll(
                    '#kpi-verification-section .kpi-subarea-nav'
                )
            ];

            if (index < 0 || index >= sections.length) {
                return;
            }

            sections.forEach((section, i) => {
                section.classList.toggle('active', i === index);
            });

            navigation.forEach((nav, i) => {
                nav.classList.toggle('active', i === index);
            });
            saveKpiPagePosition();
            updateKpiScoreDisplay()

        }


        // =========================================
        // NAVIGASI LEVEL KPI
        // =========================================

        function showKpiLevel(button, panelId) {

            const subArea = button.closest(
                '#kpi-verification-section .kpi-subarea-section'
            );

            if (!subArea) {
                return;
            }

            subArea.querySelectorAll('.level-tab').forEach(tab => {
                tab.classList.remove('active');
            });

            subArea.querySelectorAll('.level-panel').forEach(panel => {
                panel.classList.remove('active');
            });

            button.classList.add('active');

            const panel = subArea.querySelector(
                '#' + CSS.escape(panelId)
            );

            if (panel) {
                panel.classList.add('active');
            }
            saveKpiPagePosition();

        }


        // =========================================
        // PENGUNCIAN KRITERIA KPI
        // =========================================


        function updateKpiCriteria() {

            document.querySelectorAll(
                '#kpi-verification-section .kpi-subarea-section'
            ).forEach(subArea => {

                // Ambil panel berdasarkan urutan Level 1 sampai Level 5.
                const panels = [
                    ...subArea.querySelectorAll('.level-panel')
                ];

                let adaPenolakanSebelumnya = false;

                panels.forEach(panel => {

                    const card = panel.querySelector('.kpi-criterion-card');

                    if (!card) return;

                    const fileAda = card.dataset.file === '1';
                    const status = card.dataset.status || '';

                    // Hanya level setelah level yang ditolak yang terkunci.
                    const terkunci = adaPenolakanSebelumnya;

                    card.classList.toggle('locked', terkunci);

                    // Indeks dokumen tetap mengikuti status verifikasi.
                    const indexValue = card.querySelector('.index-value');

                    if (indexValue) {
                        const indeks =
                            fileAda && status !== 'tidak_sesuai' ? 1 : 0;

                        indexValue.textContent = indeks;
                        indexValue.classList.toggle('zero', indeks === 0);
                    }

                    // Tombol verifikasi dinonaktifkan jika level terkunci.
                    card.querySelectorAll('.actions button').forEach(button => {
                        button.disabled = terkunci || !fileAda;
                    });

                    // Form catatan dinonaktifkan jika level terkunci.
                    const textarea = card.querySelector('textarea');

                    if (textarea) {
                        textarea.disabled = terkunci || !fileAda;
                    }

                    const saveButton = card.querySelector('.save-note');

                    if (saveButton) {
                        saveButton.disabled = terkunci || !fileAda;
                    }

                    // Tampilkan pesan pada kartu level yang terkunci.
                    let message = card.querySelector('.locked-message');

                    if (terkunci && !message) {

                        message = document.createElement('div');
                        message.className = 'locked-message';

                        message.textContent =
                            'Level ini terkunci karena dokumen pada level sebelumnya dinyatakan Tidak Sesuai.';

                        card.querySelector('.criteria-header').after(message);

                    } else if (!terkunci && message) {

                        message.remove();

                    }

                    // Tab level dan tautan dokumen TIDAK dinonaktifkan.
                    // Pengguna tetap bisa membuka level dan melihat dokumennya.

                    // Penolakan pada level ini mengunci level setelahnya.
                    if (status === 'tidak_sesuai') {
                        adaPenolakanSebelumnya = true;
                    }

                });

            });

        }


        function hideKpiNotification(feedback) {

            setTimeout(() => {

                feedback.style.transition = 'opacity 0.3s ease';
                feedback.style.opacity = '0';

                setTimeout(() => {
                    feedback.textContent = '';
                    feedback.style.opacity = '1';
                }, 300);

            }, 2000);
        }


        // =========================================
        // INISIALISASI
        // =========================================


        document.addEventListener('DOMContentLoaded', function() {

            restoreKpiPagePosition();

            updateKpiCriteria();

            updateKpiScoreDisplay();

        });

        document.addEventListener('DOMContentLoaded', function() {

            window.addEventListener('scroll', saveKpiPagePosition, {
                passive: true
            });

        });



        document.addEventListener('DOMContentLoaded', function() {

            // Simpan catatan KPI tanpa memuat ulang halaman.
            document.querySelectorAll(
                '#kpi-verification-section .kpi-note-form'
            ).forEach(form => {

                form.addEventListener('submit', async function(event) {

                    event.preventDefault();

                    const button = form.querySelector('.save-note');
                    const feedback = form.querySelector('.kpi-note-feedback');

                    const buttonText = button.textContent;

                    button.disabled = true;
                    button.textContent = 'Menyimpan...';

                    feedback.textContent = '';
                    feedback.style.color = '';

                    try {

                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) {

                            let message = 'Catatan gagal disimpan.';

                            try {
                                const result = await response.json();

                                if (result.errors) {
                                    message = Object.values(result.errors)
                                        .flat()
                                        .join('\n');
                                } else if (result.message) {
                                    message = result.message;
                                }
                            } catch (e) {
                                // Gunakan pesan default.
                            }

                            throw new Error(message);
                        }

                        feedback.textContent = 'Catatan berhasil disimpan.';
                        feedback.style.color = '#16834a';

                        feedback.style.opacity = '1';
                        hideKpiNotification(feedback);

                    } catch (error) {

                        feedback.textContent = error.message;
                        feedback.style.color = '#d93025';

                    } finally {

                        button.disabled = false;
                        button.textContent = buttonText;

                    }

                });

            });

        });

        // =========================================
        // NOTIFIKASI POPUP KPI
        // =========================================

        let kpiToastTimer = null;

        function showKpiToast(message, type = 'success') {
            const toast = document.getElementById('kpi-status-toast');

            if (!toast) return;

            clearTimeout(kpiToastTimer);

            toast.textContent = message;
            toast.classList.remove('error');
            toast.classList.add('show');

            if (type === 'error') {
                toast.classList.add('error');
            }

            // Popup menghilang otomatis setelah 2 detik.
            kpiToastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2000);
        }


        // =========================================
        // UPDATE STATUS KPI TANPA RELOAD
        // =========================================

        document.addEventListener('submit', async function(event) {

            const form = event.target;

            // Hanya menangani form status verifikasi KPI.
            if (
                !form.matches(
                    '#kpi-verification-section form[action*="/verifikasiKPI/"][action$="/status"]'
                )
            ) {
                return;
            }

            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');

            if (!button || button.disabled) return;

            const card = form.closest('.kpi-criterion-card');

            if (!card) return;

            const statusInput = form.querySelector(
                'input[name="status_verifikasi"]'
            );

            const statusBaru = statusInput.value;

            const statusLama = card.dataset.status;

            const buttonText = button.textContent;

            button.disabled = true;
            button.textContent = 'Memproses...';

            try {

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {

                    let message = 'Status verifikasi gagal diperbarui.';

                    try {
                        const result = await response.json();
                        message = result.message || message;
                    } catch (error) {}

                    throw new Error(message);
                }

                // Update status pada elemen kartu.
                card.dataset.status = statusBaru;

                // Update tombol Sesuai dan Tidak Sesuai.
                card.querySelectorAll('.actions button').forEach(btn => {

                    const isYes = btn.classList.contains('yes');

                    btn.classList.toggle(
                        'active',
                        statusBaru === (isYes ? 'sesuai' : 'tidak_sesuai')
                    );

                });

                // Update poin dokumen.
                const indexValue = card.querySelector('.index-value');

                if (indexValue) {

                    const poin = statusBaru === 'tidak_sesuai' ? 0 : 1;

                    indexValue.textContent = poin;
                    indexValue.classList.toggle('zero', poin === 0);

                }

                // Update nilai pada kartu Level.
                const levelScore = card.querySelector('.level-score strong');

                if (levelScore) {

                    const fileAda = card.dataset.file === '1';

                    const poin = fileAda && statusBaru !== 'tidak_sesuai' ? 1 : 0;

                    levelScore.textContent = poin.toLocaleString('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                }

                // Update status pada tab Level.
                const panel = card.closest('.level-panel');
                const subArea = card.closest('.kpi-subarea-section');

                if (panel && subArea) {

                    const levelMatch = panel.id.match(/-(\d+)$/);
                    const levelNumber = levelMatch ? Number(levelMatch[1]) : 0;

                    const tabs = subArea.querySelectorAll('.level-tab');
                    const tab = tabs[levelNumber - 1];

                    if (tab) {

                        const statusLabel = tab.querySelector('.level-tab-status');

                        if (statusLabel) {

                            statusLabel.textContent =
                                statusBaru === 'sesuai' ? 'Sesuai' : 'Tidak sesuai';

                            statusLabel.classList.toggle(
                                'incomplete',
                                statusBaru !== 'sesuai'
                            );

                        }

                    }

                }

                // Hitung kembali poin pada Sub Area.
                updateKpiScoreDisplay();

                // Perbarui mekanisme penguncian Level.
                updateKpiCriteria();

                showKpiToast(
                    statusBaru === 'sesuai' ?
                    'Dokumen berhasil dinyatakan Sesuai.' :
                    'Dokumen dinyatakan Tidak Sesuai.',
                    'success'
                );

            } catch (error) {

                // Kembalikan status lama jika proses gagal.
                card.dataset.status = statusLama;

                showKpiToast(error.message, 'error');

            } finally {

                button.textContent = buttonText;

                // updateKpiCriteria akan mengatur kondisi disabled.
                updateKpiCriteria();

            }

        });


        // =========================================
        // PERBARUI TAMPILAN SCORE KPI
        // =========================================


        function updateKpiScoreDisplay() {

            const section = document.getElementById(
                'kpi-verification-section'
            );

            if (!section) return;

            let totalScore = 0;

            const subAreas = [
                ...section.querySelectorAll('.kpi-subarea-section')
            ];

            subAreas.forEach(subArea => {

                const panels = [
                    ...subArea.querySelectorAll('.level-panel')
                ];

                let score = 0;
                let adaPenolakanSebelumnya = false;

                panels.forEach(panel => {

                    const card = panel.querySelector('.kpi-criterion-card');

                    if (!card) return;

                    const fileAda = card.dataset.file === '1';
                    const status = card.dataset.status || '';

                    // Level yang belum terkena penolakan sebelumnya
                    // mendapatkan 1 poin jika dokumennya tersedia.
                    if (!adaPenolakanSebelumnya && fileAda) {

                        if (status !== 'tidak_sesuai') {
                            score += 1;
                        }

                    }

                    // Penolakan mengunci perhitungan level berikutnya.
                    if (status === 'tidak_sesuai') {
                        adaPenolakanSebelumnya = true;
                    }

                });

                totalScore += score;

                // Perbarui skor pada judul Sub Area.
                const indicator = subArea.querySelector('.indicator-code');

                if (indicator) {

                    indicator.textContent =
                        `Score: ${score.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })} / ${panels.length.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })}`;

                }

            });

            // Perbarui Score KPI berdasarkan Sub Area yang sedang aktif.
            const activeSubArea = section.querySelector(
                '.kpi-subarea-section.active'
            );

            const activeSubAreaScore = activeSubArea ?
                (() => {

                    let score = 0;
                    let adaPenolakanSebelumnya = false;

                    const panels = [
                        ...activeSubArea.querySelectorAll('.level-panel')
                    ];

                    panels.forEach(panel => {

                        const card = panel.querySelector('.kpi-criterion-card');

                        if (!card) return;

                        const fileAda = card.dataset.file === '1';
                        const status = card.dataset.status || '';

                        if (!adaPenolakanSebelumnya && fileAda && status === 'sesuai') {
                            score += 1;
                        }

                        if (status === 'tidak_sesuai') {
                            adaPenolakanSebelumnya = true;
                        }

                    });

                    return score;

                })() :
                0;

            const totalScoreElement = section.querySelector(
                '.score-card strong'
            );

            if (totalScoreElement) {

                totalScoreElement.textContent =
                    activeSubAreaScore.toLocaleString('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

            }

            // Perbarui skor pada sidebar setiap Sub Area.
            const navigation = [
                ...section.querySelectorAll('.kpi-subarea-nav')
            ];

            navigation.forEach((nav, index) => {

                const subArea = subAreas[index];

                if (!subArea) return;

                const panels = [
                    ...subArea.querySelectorAll('.level-panel')
                ];

                let score = 0;
                let adaPenolakanSebelumnya = false;

                panels.forEach(panel => {

                    const card = panel.querySelector('.kpi-criterion-card');

                    if (!card) return;

                    const fileAda = card.dataset.file === '1';
                    const status = card.dataset.status || '';

                    if (!adaPenolakanSebelumnya && fileAda) {

                        if (status !== 'tidak_sesuai') {
                            score += 1;
                        }

                    }

                    if (status === 'tidak_sesuai') {
                        adaPenolakanSebelumnya = true;
                    }

                });

                const scoreElement = nav.querySelector('.side-score');

                if (scoreElement) {

                    scoreElement.textContent =
                        score.toLocaleString('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });

                }

            });

        }
    </script>


</body>

</html>
