<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Unit | ML SCM App</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f3f7fc;
            color: #24364b;
        }

        .topbar {
            height: 70px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #123f70;
            font-weight: 700;
            font-size: 17px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #087bc5, #27c4e8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .back-link {
            text-decoration: none;
            color: #1768a8;
            font-size: 13px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #009fc1;
        }

        .main-content {
            padding: 35px;
            max-width: 1500px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            color: #123f70;
            font-size: 25px;
            font-weight: 700;
        }

        .page-heading p {
            color: #7b8b9d;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            border: none;
            border-radius: 9px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            color: white;
            background: linear-gradient(135deg, #087bc5, #16a9d5);
            box-shadow: 0 4px 10px rgba(8, 123, 197, .18);
        }

        .btn-primary:hover {
            opacity: .9;
        }

        .btn-light {
            background: #edf4fa;
            color: #45647f;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(24, 70, 110, .05);
            border: 1px solid #edf2f7;
        }

        .summary-card .label {
            font-size: 12px;
            color: #8292a3;
            margin-bottom: 7px;
        }

        .summary-card h2 {
            color: #173d50;
            font-size: 27px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .icon-total {
            background: #e8f4ff;
            color: #1681c5;
        }

        .icon-active {
            background: #e6f8ef;
            color: #1aaf70;
        }

        .icon-inactive {
            background: #fff0e8;
            color: #ed8a48;
        }

        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e8f8ef;
            color: #16834e;
            border: 1px solid #c7efd8;
        }

        .alert-error {
            background: #fff0f0;
            color: #c33b3b;
            border: 1px solid #f5cccc;
        }

        .alert-error ul {
            padding-left: 18px;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 4px 15px rgba(24, 70, 110, .05);
            border: 1px solid #edf2f7;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .table-header h3 {
            color: #173d50;
            font-size: 16px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #91a2b3;
            font-size: 12px;
        }

        .form-control {
            border: 1px solid #dce6ef;
            border-radius: 8px;
            padding: 10px 12px;
            outline: none;
            color: #40566c;
            font-size: 12px;
            background: white;
        }

        .search-box input {
            width: 220px;
            padding-left: 34px;
        }

        .form-control:focus {
            border-color: #16a9d5;
            box-shadow: 0 0 0 3px rgba(22, 169, 213, .09);
        }

        .filter-form select {
            min-width: 135px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #f3f8fc;
        }

        th {
            color: #668098;
            font-size: 11px;
            font-weight: 600;
            text-align: left;
            padding: 14px 13px;
            white-space: nowrap;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf2f6;
            font-size: 12px;
            color: #506579;
        }

        tbody tr:hover {
            background: #f9fcff;
        }

        .unit-code {
            color: #1768a8;
            font-weight: 600;
        }

        .unit-name {
            color: #29475f;
            font-weight: 600;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 20px;
            padding: 6px 11px;
            font-size: 10px;
            font-weight: 600;
        }

        .status-active {
            background: #e6f8ef;
            color: #15945a;
        }

        .status-inactive {
            background: #fff0e8;
            color: #d97836;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .edit-btn {
            background: #e8f4ff;
            color: #1681c5;
        }

        .toggle-btn {
            background: #fff2e8;
            color: #df873d;
        }

        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 11px;
            color: #8292a3;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination-wrapper nav svg {
            width: 15px;
        }

        .pagination-wrapper nav a,
        .pagination-wrapper nav span {
            font-size: 11px;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 42, 66, .48);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 470px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .15);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .modal-header h3 {
            color: #123f70;
            font-size: 17px;
        }

        .close-modal {
            border: none;
            background: transparent;
            color: #8091a1;
            font-size: 20px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #506579;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
        }

        .form-group small {
            color: #8999a9;
            font-size: 10px;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 23px;
        }

        @media(max-width: 768px) {
            .topbar {
                padding: 0 18px;
            }

            .main-content {
                padding: 23px 16px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .table-card {
                padding: 17px;
            }

            .table-header {
                align-items: flex-start;
            }

            .filter-form {
                width: 100%;
            }

            .search-box {
                flex: 1;
            }

            .search-box input {
                width: 100%;
            }

            .filter-form select {
                flex: 1;
            }
        }


        /* PAGINATION */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            padding: 18px 20px;
            border-top: 1px solid #eaf1f8;
        }

        .pagination-info {
            font-size: 12px;
            color: #7896b4;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .pagination-links a,
        .pagination-links span {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dceaf6;
            border-radius: 9px;
            background: #fff;
            color: #315e88;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s ease;
        }

        .pagination-links a:hover {
            background: #eaf6ff;
            border-color: #087bc5;
            color: #087bc5;
        }

        .pagination-links .active {
            background: #087bc5;
            border-color: #087bc5;
            color: #fff;
        }

        .pagination-links .disabled {
            color: #b4c3d1;
            background: #f7fafd;
            cursor: not-allowed;
        }

        @media(max-width: 600px) {
            .pagination-container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>

    @include('Admin.topbar')

    <main class="main-content">

        <div class="page-heading">
            <div>
                <h1>Manajemen Unit</h1>
                <p>Kelola data unit kerja yang terdaftar pada sistem ML SCM App.</p>
            </div>

            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Tambah Unit
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Data belum berhasil disimpan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="summary-grid">

            <div class="summary-card">
                <div>
                    <div class="label">Total Unit</div>
                    <h2>{{ $totalUnit }}</h2>
                </div>
                <div class="summary-icon icon-total">
                    <i class="fas fa-building"></i>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="label">Unit Aktif</div>
                    <h2>{{ $totalAktif }}</h2>
                </div>
                <div class="summary-icon icon-active">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <div class="summary-card">
                <div>
                    <div class="label">Unit Nonaktif</div>
                    <h2>{{ $totalNonaktif }}</h2>
                </div>
                <div class="summary-icon icon-inactive">
                    <i class="fas fa-pause-circle"></i>
                </div>
            </div>

        </section>

        <section class="table-card">

            <div class="table-header">
                <h3>Daftar Unit Kerja</h3>

                <form action="{{ route('manajemenUnit.index') }}" method="GET" class="filter-form">

                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari kode atau nama unit..." value="{{ request('search') }}">
                    </div>

                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>

                    <a href="{{ route('manajemenUnit.index') }}" class="btn btn-light">
                        Reset
                    </a>

                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Unit</th>
                            <th>Nama Unit</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($units as $index => $unit)
                            <tr>
                                <td>{{ $units->firstItem() + $index }}</td>

                                <td class="unit-code">
                                    {{ $unit->kode_unit }}
                                </td>

                                <td class="unit-name">
                                    {{ $unit->nama_unit }}
                                </td>

                                <td>
                                    {{ $unit->lokasi ?: '-' }}
                                </td>

                                <td>
                                    @if ($unit->aktif)
                                        <span class="status status-active">
                                            <span class="status-dot"></span> Aktif
                                        </span>
                                    @else
                                        <span class="status status-inactive">
                                            <span class="status-dot"></span> Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button type="button" class="action-btn edit-btn" title="Edit unit"
                                            onclick="openEditModal(
                                            {{ $unit->id }},
                                            @js($unit->kode_unit),
                                            @js($unit->nama_unit),
                                            @js($unit->lokasi)
                                        )">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <form action="{{ route('manajemenUnit.toggleStatus', $unit->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin {{ $unit->aktif ? 'menonaktifkan' : 'mengaktifkan' }} unit ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-btn toggle-btn"
                                                title="{{ $unit->aktif ? 'Nonaktifkan unit' : 'Aktifkan unit' }}">
                                                <i class="fas {{ $unit->aktif ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:35px; color:#91a2b3;">
                                    <i class="fas fa-folder-open"
                                        style="font-size:25px; display:block; margin-bottom:10px;"></i>
                                    Tidak ada data unit yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                <span>
                    Menampilkan {{ $units->firstItem() ?? 0 }}–{{ $units->lastItem() ?? 0 }}
                    dari {{ $units->total() }} unit
                </span>


                @if ($units->hasPages())
                    <div class="pagination-container">

                        <div class="pagination-info">
                            Menampilkan {{ $units->firstItem() }}
                            sampai {{ $units->lastItem() }}
                            dari {{ $units->total() }} unit
                        </div>

                        <div class="pagination-links">

                            {{-- Previous --}}
                            @if ($units->onFirstPage())
                                <span class="disabled">‹ Previous</span>
                            @else
                                <a href="{{ $units->previousPageUrl() }}">
                                    ‹ Previous
                                </a>
                            @endif

                            {{-- Nomor halaman --}}
                            @foreach ($units->getUrlRange(1, $units->lastPage()) as $page => $url)
                                @if ($page == $units->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}">{{ $page }}</a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if ($units->hasMorePages())
                                <a href="{{ $units->nextPageUrl() }}">
                                    Next ›
                                </a>
                            @else
                                <span class="disabled">Next ›</span>
                            @endif

                        </div>
                    </div>
                @endif

            </div>

        </section>

    </main>

    <!-- MODAL TAMBAH UNIT -->
    <div class="modal" id="addModal">
        <div class="modal-content">

            <div class="modal-header">
                <h3>Tambah Unit Baru</h3>
                <button type="button" class="close-modal" onclick="closeModal('addModal')">
                    &times;
                </button>
            </div>

            <form action="{{ route('manajemenUnit.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Unit</label>
                    <input type="text" name="kode_unit" class="form-control" required
                        placeholder="Masukkan kode unit" value="{{ old('kode_unit') }}" required>
                </div>

                <div class="form-group">
                    <label>Nama Unit</label>
                    <input type="text" name="nama_unit" class="form-control" required
                        placeholder="Masukkan nama unit" value="{{ old('nama_unit') }}" required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Masukkan lokasi unit"
                        value="{{ old('lokasi') }}" required>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-light" onclick="closeModal('addModal')">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Unit
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- MODAL EDIT UNIT -->
    <div class="modal" id="editModal">
        <div class="modal-content">

            <div class="modal-header">
                <h3>Edit Data Unit</h3>
                <button type="button" class="close-modal" onclick="closeModal('editModal')">
                    &times;
                </button>
            </div>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kode Unit</label>
                    <input type="text" name="kode_unit" id="edit_kode_unit" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Unit</label>
                    <input type="text" name="nama_unit" id="edit_nama_unit" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" id="edit_lokasi" class="form-control" required>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-light" onclick="closeModal('editModal')">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('show');
        }

        function openEditModal(id, kode, nama, lokasi) {
            const form = document.getElementById('editForm');

            form.action = "{{ url('/manajemenUnit') }}/" + id;

            document.getElementById('edit_kode_unit').value = kode || '';
            document.getElementById('edit_nama_unit').value = nama || '';
            document.getElementById('edit_lokasi').value = lokasi || '';

            document.getElementById('editModal').classList.add('show');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('show');
        }

        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('show');
            }
        });
    </script>

</body>

</html>
