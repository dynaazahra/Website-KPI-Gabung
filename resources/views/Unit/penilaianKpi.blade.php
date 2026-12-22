
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian KPI - PLN NPS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F8FAFC;
        }

        .modal-backdrop {
            background: rgba(15, 23, 42, .60);
            backdrop-filter: blur(3px);
        }

        .file-preview-area {
            min-height: 220px;
        }

        button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .document-frame {
            width: 100%;
            height: 70vh;
            min-height: 400px;
            border: 0;
            background: white;
        }
    </style>
</head>

<body class="min-h-screen p-4 md:p-6 text-gray-800">

@php
    $periode = $periode ?? null;
    $periodeId = $periodeId ?? ($periode?->id ?? request('periode'));
    $canUpload = (bool) ($canUpload ?? false);
    $nilaiSubArea = $assessment->nilai_sub_area ?? null;

    $formatNilai = function ($value) {
        if ($value === null || $value === '') {
            return '-';
        }

        return is_numeric($value)
            ? rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.')
            : $value;
    };
@endphp

{{-- HEADER --}}
<div class="max-w-7xl mx-auto mb-6 flex items-center justify-between">

    <a href="{{ route('dashboardUnit', ['periode' => $periodeId]) }}"
       class="text-sm font-semibold text-blue-700 hover:text-blue-900">
        ← Kembali
    </a>

    <span class="text-sm font-semibold text-gray-500">
        Penilaian KPI
    </span>

</div>

<div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6">

    {{-- SIDEBAR --}}
    <aside class="w-full lg:w-1/4 bg-white rounded-xl shadow-sm border border-gray-200 p-4 h-fit">

        <div class="mb-5">
            <h1 class="text-xl font-extrabold text-blue-900">
                KPI ASSESSMENT
            </h1>

            <p class="text-xs text-gray-500 mt-1">
                PLN Nusantara Power Services
            </p>
        </div>

        <a href="{{ route('dashboardUnit', ['periode' => $periodeId]) }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-blue-700 mb-5">
            ← Dashboard
        </a>

        <div class="border-t border-gray-100 pt-4">

            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                Sub Area Penilaian KPI
            </h3>

            <div class="space-y-2">

                @foreach($subAreas as $area)

                    @php
                        $areaStatus = $statusSubArea[$area->id]['status'] ?? 'belum_upload';

                        $active = $area->id == $subArea->id;

                        $statusLabel = 'Belum lengkap';
                        $statusClass = 'bg-gray-100 text-gray-600';

                        if (in_array($areaStatus, ['disetujui', 'sesuai', 'lengkap'])) {
                            $statusLabel = 'Disetujui';
                            $statusClass = 'bg-green-100 text-green-700';
                        } elseif ($areaStatus === 'menunggu') {
                            $statusLabel = 'Menunggu verifikasi';
                            $statusClass = 'bg-yellow-100 text-yellow-700';
                        } elseif ($areaStatus === 'tidak_sesuai') {
                            $statusLabel = 'Perlu perbaikan';
                            $statusClass = 'bg-red-100 text-red-700';
                        } elseif ($areaStatus === 'proses') {
                            $statusLabel = 'Dalam proses';
                            $statusClass = 'bg-blue-100 text-blue-700';
                        }
                    @endphp

                    <a href="{{ route('Unit.penilaianKpi', ['id' => $area->id, 'periode' => $periodeId]) }}"
                       class="block p-3 rounded-lg border transition
                       {{ $active
                            ? 'bg-blue-50 border-blue-200 text-blue-800'
                            : 'bg-white border-transparent hover:bg-gray-50 text-gray-700' }}">

                        <p class="text-sm font-semibold leading-snug">
                            {{ $area->nama_sub_area }}
                        </p>

                        <span class="inline-block mt-2 text-[10px] font-semibold px-2 py-1 rounded-full {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>

                    </a>

                @endforeach

            </div>

        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="w-full lg:w-3/4 flex flex-col gap-6">

        {{-- JUDUL SUB AREA --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <p class="text-sm font-semibold text-blue-700 mb-2">
                Sub Area Penilaian KPI
            </p>

            <h1 class="text-2xl font-extrabold text-gray-900">
                {{ $subArea->nama_sub_area }}
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Unggah dokumen pendukung pada setiap tingkatan Maturity KPI.
                Pastikan dokumen yang diunggah sesuai dengan indikator dan target penilaian.
            </p>

            <div class="mt-4 rounded-lg px-4 py-3 text-xs font-semibold {{ $canUpload ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                {{ $periode?->nama_periode ?? 'Periode penilaian' }}
                ·
                {{ $canUpload ? 'Periode aktif - upload diizinkan' : 'Mode lihat saja - upload tidak tersedia' }}
            </div>

            @if(session('success'))
                <div class="mt-5 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mt-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </section>

        {{-- NILAI SUB AREA KPI --}}
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        Nilai Sub Area KPI
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Ringkasan hasil penilaian KPI Sub Area.
                    </p>
                </div>

                <div class="min-w-[150px] bg-blue-50 border border-blue-100 rounded-xl px-6 py-4">

                    <p class="text-xs font-semibold text-blue-600">
                        Nilai Sub Area KPI
                    </p>

                    <p class="text-3xl font-extrabold text-blue-900 mt-2">
                        {{ $formatNilai($nilaiSubArea) }}
                    </p>

                </div>

            </div>

        </section>

        {{-- DAFTAR KRITERIA KPI --}}
        <section class="flex flex-col gap-5">

            @forelse($kriteria as $index => $criterion)

                @php
                    $lampiran = $criterion->lampiran ?? null;

                    $sudahUpload = $lampiran && !empty($lampiran->file_path);

                    $status = $lampiran->status_verifikasi ?? 'belum_upload';

                    $isApproved = $sudahUpload && $status === 'sesuai';
                    $isRejected = $sudahUpload && $status === 'tidak_sesuai';

                    $bolehUpload = $canUpload && (!$sudahUpload || $isRejected);
                    $bolehRevisi = $canUpload && $isRejected;

                    $extension = $sudahUpload
                        ? strtolower(pathinfo($lampiran->file_path, PATHINFO_EXTENSION))
                        : '';

                    $fileName = $sudahUpload
                        ? basename($lampiran->file_path)
                        : '';

                    $fileUrl = $sudahUpload
                        ? asset('storage/' . $lampiran->file_path)
                        : '';

                    $statusText = 'Belum diunggah';
                    $statusClass = 'bg-gray-100 text-gray-600';

                    if ($status === 'menunggu') {
                        $statusText = 'Menunggu verifikasi';
                        $statusClass = 'bg-yellow-100 text-yellow-700';
                    } elseif ($status === 'sesuai') {
                        $statusText = 'Sesuai';
                        $statusClass = 'bg-green-100 text-green-700';
                    } elseif ($status === 'tidak_sesuai') {
                        $statusText = 'Tidak sesuai';
                        $statusClass = 'bg-red-100 text-red-700';
                    }

                    $deskripsi = $criterion->uraian
                        ?? $criterion->deskripsi
                        ?? $criterion->nama_kriteria
                        ?? '-';

                    $target = $criterion->target ?? '-';
                @endphp

                <div class="criterion-card bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                    {{-- HEADER LEVEL --}}
                    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-extrabold">
                                {{ $index + 1 }}
                            </div>

                            <div>
                                <h3 class="font-bold text-gray-900">
                                    {{ $criterion->nama_kriteria ?? $criterion->nama ?? 'Indikator KPI ' . ($index + 1) }}
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Tingkatan Maturity KPI
                                </p>
                            </div>

                        </div>

                        <span class="w-fit text-xs font-semibold px-3 py-1.5 rounded-full {{ $statusClass }}">
                            {{ $statusText }}
                        </span>

                    </div>

                    {{-- ISI LEVEL --}}
                    <div class="p-5">

                        <div class="mb-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                                Uraian Indikator
                            </p>

                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $deskripsi }}
                            </p>
                        </div>

                        <div class="mb-5">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                                Target Penilaian
                            </p>

                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $target }}
                            </p>
                        </div>

                        {{-- DOKUMEN SUDAH DIUNGGAH --}}
                        @if($sudahUpload)

                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">

                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                                    <div class="flex items-center gap-3 min-w-0">

                                        <div class="w-10 h-10 shrink-0 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="w-5 h-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M14 3v5h5M9 13h6M9 17h6"/>

                                            </svg>

                                        </div>

                                        <div class="min-w-0">

                                            <p class="text-sm font-semibold text-gray-800 break-all">
                                                {{ $fileName }}
                                            </p>

                                            <p class="text-xs text-gray-500 mt-1">
                                                Dokumen pendukung
                                            </p>

                                        </div>

                                    </div>

                                    {{-- TOMBOL AKSI --}}
                                    <div class="flex items-center gap-2 flex-wrap shrink-0">

                                        <button type="button"
                                            class="preview-saved-btn inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition"
                                            data-url="{{ $fileUrl }}"
                                            data-name="{{ $fileName }}"
                                            data-extension="{{ $extension }}">

                                            Preview

                                        </button>

                                        @if($bolehRevisi)

                                            <button type="button"
                                                class="replace-btn inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-blue-200 bg-white hover:bg-blue-50 text-blue-700 text-xs font-semibold transition">

                                                Ganti Dokumen

                                            </button>

                                            <form action="{{ route('Unit.kpi.hapus', ['subAreaId' => $subArea->id, 'criterionId' => $criterion->id, 'periode' => $periodeId]) }}"
                                                method="POST"
                                                class="delete-form">

                                                @csrf
                                                @method('DELETE')

                                                <input type="hidden" name="periode" value="{{ $periodeId }}">

                                                <button type="button"
                                                    class="delete-btn inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-red-200 bg-white hover:bg-red-50 text-red-600 text-xs font-semibold transition">

                                                    Hapus

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </div>

                                {{-- CATATAN ADMIN --}}
                                @if(!empty($lampiran->catatan_admin))

                                    <div class="mt-4 pt-3 border-t border-gray-200">

                                        <p class="text-xs font-bold text-gray-500 mb-1">
                                            Catatan Admin
                                        </p>

                                        <p class="text-sm text-gray-700">
                                            {{ $lampiran->catatan_admin }}
                                        </p>

                                    </div>

                                @endif

                                @if($isApproved)

                                    <p class="text-xs text-green-700 mt-3">
                                        Dokumen telah disetujui dan tidak dapat diganti atau dihapus.
                                    </p>

                                @endif

                                @if($sudahUpload && $status === 'menunggu')

                                    <p class="text-xs text-amber-700 mt-3">
                                        Dokumen sedang menunggu verifikasi Admin dan belum dapat diganti atau dihapus.
                                    </p>

                                @elseif($isRejected && !$canUpload)

                                    <p class="text-xs text-red-700 mt-3">
                                        Dokumen perlu perbaikan, tetapi periode ini sedang ditutup.
                                        Revisi tersedia saat periode dibuka kembali.
                                    </p>

                                @elseif($isRejected && $canUpload)

                                    <p class="text-xs text-red-700 mt-3">
                                        Dokumen ditolak. Silakan unggah dokumen revisi sesuai catatan Admin.
                                    </p>

                                @endif

                            </div>

                        @else

                            <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-4">

                                <p class="text-sm text-gray-500">
                                    Belum ada dokumen yang diunggah untuk indikator ini.
                                </p>

                            </div>

                        @endif

                        {{-- FORM UPLOAD --}}
                        @if($bolehUpload)

                            <form action="{{ route('Unit.kpi.upload', ['subAreaId' => $subArea->id, 'criterionId' => $criterion->id, 'periode' => $periodeId]) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="upload-form mt-4">

                                @csrf

                                <input type="hidden" name="periode" value="{{ $periodeId }}">

                                <input type="file"
                                    name="file"
                                    class="document-input hidden"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                    required>

                                <button type="button"
                                    class="choose-file-btn w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">

                                    Unggah Dokumen

                                </button>

                                <p class="text-xs text-gray-400 mt-2">
                                    Format PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.
                                    Maksimal 50 MB.
                                </p>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-xl border border-gray-200 p-10 text-center">

                    <p class="text-gray-500 text-sm">
                        Belum ada indikator KPI pada Sub Area ini.
                    </p>

                </div>

            @endforelse

        </section>

    </main>

</div>

{{-- MODAL PREVIEW DOKUMEN TERSIMPAN --}}
<div id="previewModal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 modal-backdrop">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl max-h-[95vh] flex flex-col overflow-hidden">

        <div class="flex items-center justify-between p-4 border-b border-gray-200">

            <div class="min-w-0">
                <h3 class="font-bold text-gray-900">
                    Preview Dokumen
                </h3>

                <p id="previewFileName" class="text-xs text-gray-500 mt-1 truncate"></p>
            </div>

            <button type="button"
                class="close-modal text-gray-400 hover:text-gray-700 text-2xl leading-none ml-4">
                &times;
            </button>

        </div>

        <div id="savedPreviewContent"
            class="file-preview-area flex-1 overflow-auto bg-gray-100 p-3">
        </div>

        <div class="p-3 border-t border-gray-200 flex justify-end">

            <button type="button"
                class="close-modal px-5 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold">
                Tutup
            </button>

        </div>

    </div>

</div>

{{-- MODAL UPLOAD / GANTI DOKUMEN --}}
<div id="uploadModal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 modal-backdrop">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[95vh] overflow-hidden flex flex-col">

        <div class="p-5 border-b border-gray-200 flex justify-between items-center">

            <div>
                <h3 id="uploadModalTitle" class="font-bold text-gray-900">
                    Unggah Dokumen KPI
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    Periksa dokumen sebelum mengunggah.
                </p>
            </div>

            <button type="button"
                class="close-modal text-gray-400 hover:text-gray-700 text-2xl leading-none">
                &times;
            </button>

        </div>

        <div class="p-5 overflow-y-auto">

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-4">

                <p id="selectedFileName"
                    class="text-sm font-semibold text-blue-900 break-all"></p>

                <p id="selectedFileSize"
                    class="text-xs text-blue-700 mt-1"></p>

            </div>

            <div id="uploadPreviewContent"
                class="file-preview-area rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center overflow-auto p-2">

                <p class="text-sm text-gray-500">
                    Preview dokumen akan ditampilkan di sini.
                </p>

            </div>

            <p class="text-xs text-gray-500 mt-3">
                Format yang diperbolehkan: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.
                Maksimal ukuran file 50 MB.
            </p>

        </div>

        <div class="p-4 border-t border-gray-200 flex justify-end gap-2">

            <button type="button"
                id="cancelUploadBtn"
                class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold">
                Batal
            </button>

            <button type="button"
                id="confirmUploadBtn"
                class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Upload Dokumen
            </button>

        </div>

    </div>

</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div id="deleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 modal-backdrop">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">

        <div class="p-6 text-center">

            <div class="mx-auto w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 7h12m-10 0l1 13h6l1-13M10 7V4h4v3"/>

                </svg>
            </div>

            <h3 class="text-lg font-bold text-gray-900">
                Hapus Dokumen?
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                Apakah Anda yakin ingin menghapus dokumen ini?
                Dokumen yang dihapus tidak dapat dikembalikan.
            </p>

        </div>

        <div class="p-4 border-t border-gray-100 flex justify-center gap-3">

            <button type="button"
                id="cancelDeleteBtn"
                class="px-5 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold">
                Batal
            </button>

            <button type="button"
                id="confirmDeleteBtn"
                class="px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">
                Ya, Hapus
            </button>

        </div>

    </div>

</div>

{{-- JAVASCRIPT --}}
<script>
    const MAX_FILE_SIZE = 50 * 1024 * 1024;

    const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx',
        'jpg', 'jpeg', 'png'
    ];

    let selectedUploadForm = null;
    let selectedDeleteForm = null;
    let temporaryPreviewUrl = null;

    const previewModal = document.getElementById('previewModal');
    const uploadModal = document.getElementById('uploadModal');
    const deleteModal = document.getElementById('deleteModal');

    function showModal(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function hideModal(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        const anyOpen = [
            previewModal,
            uploadModal,
            deleteModal
        ].some(item => !item.classList.contains('hidden'));

        if (!anyOpen) {
            document.body.style.overflow = '';
        }
    }

    function clearTemporaryPreview() {
        if (temporaryPreviewUrl) {
            URL.revokeObjectURL(temporaryPreviewUrl);
            temporaryPreviewUrl = null;
        }
    }

    function getPreviewElement(url, extension) {
        if (extension === 'pdf') {
            return `
                <iframe
                    src="${url}#toolbar=1&navpanes=0"
                    class="document-frame rounded-lg"
                    title="Preview PDF">
                </iframe>
            `;
        }

        if (['jpg', 'jpeg', 'png'].includes(extension)) {
            return `
                <div class="w-full flex justify-center items-center">
                    <img
                        src="${url}"
                        class="max-w-full max-h-[70vh] object-contain rounded-lg"
                        alt="Preview dokumen">
                </div>
            `;
        }

        return `
            <div class="text-center p-8">
                <div class="text-5xl mb-4">📄</div>
                <p class="font-semibold text-gray-800">
                    Preview langsung belum tersedia
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Format .${extension} belum dapat ditampilkan langsung oleh browser.
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    Silakan gunakan format PDF untuk preview langsung.
                </p>
            </div>
        `;
    }

    // PREVIEW DOKUMEN TERSIMPAN
    document.querySelectorAll('.preview-saved-btn').forEach(button => {
        button.addEventListener('click', function () {
            const url = this.dataset.url;
            const name = this.dataset.name;
            const extension = this.dataset.extension;

            document.getElementById('previewFileName').textContent = name;

            const previewContainer =
                document.getElementById('savedPreviewContent');

            previewContainer.innerHTML =
                getPreviewElement(url, extension);

            const iframe = previewContainer.querySelector('iframe');

            if (iframe) {
                iframe.addEventListener('error', function () {
                    previewContainer.textContent =
                        'Dokumen gagal dimuat. Periksa lokasi penyimpanan dan akses file.';
                });
            }

            const image = previewContainer.querySelector('img');

            if (image) {
                image.addEventListener('error', function () {
                    previewContainer.textContent =
                        'Gambar gagal dimuat. Periksa lokasi penyimpanan file.';
                });
            }

            showModal(previewModal);
        });
    });

    // PILIH FILE / GANTI DOKUMEN
    document.querySelectorAll('.criterion-card').forEach(card => {
        const form = card.querySelector('.upload-form');

        if (!form) return;

        const input = form.querySelector('.document-input');
        const chooseButton = card.querySelector('.choose-file-btn');
        const replaceButton = card.querySelector('.replace-btn');

        function openFilePicker() {
            selectedUploadForm = form;
            input.click();
        }

        if (chooseButton) {
            chooseButton.addEventListener('click', openFilePicker);
        }

        if (replaceButton) {
            replaceButton.addEventListener('click', openFilePicker);
        }

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            const extension = file.name.split('.').pop().toLowerCase();

            if (!ALLOWED_EXTENSIONS.includes(extension)) {
                alert('Format file tidak diperbolehkan.');
                this.value = '';
                selectedUploadForm = null;
                return;
            }

            if (file.size > MAX_FILE_SIZE) {
                alert('Ukuran file melebihi batas maksimal 50 MB.');
                this.value = '';
                selectedUploadForm = null;
                return;
            }

            document.getElementById('selectedFileName').textContent =
                file.name;

            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);

            document.getElementById('selectedFileSize').textContent =
                'Ukuran: ' + sizeMB + ' MB';

            const previewContainer =
                document.getElementById('uploadPreviewContent');

            clearTemporaryPreview();

            if (['pdf', 'jpg', 'jpeg', 'png'].includes(extension)) {
                temporaryPreviewUrl = URL.createObjectURL(file);

                previewContainer.innerHTML =
                    getPreviewElement(temporaryPreviewUrl, extension);
            } else {
                previewContainer.innerHTML = `
                    <div class="text-center p-8">
                        <div class="text-5xl mb-4">📄</div>
                        <p class="font-semibold text-gray-800 break-all">
                            ${escapeHtml(file.name)}
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            Preview langsung belum tersedia untuk format ini.
                            File tetap dapat diunggah.
                        </p>
                    </div>
                `;
            }

            const confirmButton =
                document.getElementById('confirmUploadBtn');

            confirmButton.disabled = false;
            confirmButton.textContent = 'Upload Dokumen';

            document.getElementById('uploadModalTitle').textContent =
                card.querySelector('.replace-btn')
                    ? 'Ganti Dokumen KPI'
                    : 'Unggah Dokumen KPI';

            showModal(uploadModal);
        });
    });

    function escapeHtml(text) {
        const element = document.createElement('div');
        element.textContent = text;
        return element.innerHTML;
    }

    // BATAL UPLOAD
    function cancelUpload() {
        if (selectedUploadForm) {
            selectedUploadForm.querySelector('.document-input').value = '';
        }

        selectedUploadForm = null;

        clearTemporaryPreview();

        document.getElementById('uploadPreviewContent').innerHTML = `
            <p class="text-sm text-gray-500">
                Preview dokumen akan ditampilkan di sini.
            </p>
        `;

        document.getElementById('selectedFileName').textContent = '';
        document.getElementById('selectedFileSize').textContent = '';

        const confirmButton =
            document.getElementById('confirmUploadBtn');

        confirmButton.disabled = false;
        confirmButton.textContent = 'Upload Dokumen';

        hideModal(uploadModal);
    }

    document.getElementById('cancelUploadBtn')
        .addEventListener('click', cancelUpload);

    // KONFIRMASI UPLOAD
    document.getElementById('confirmUploadBtn')
        .addEventListener('click', function () {
            if (!selectedUploadForm) return;

            const input =
                selectedUploadForm.querySelector('.document-input');

            const file = input.files[0];

            if (!file) {
                alert('Silakan pilih dokumen terlebih dahulu.');
                return;
            }

            if (file.size > MAX_FILE_SIZE) {
                alert('Ukuran file maksimal adalah 50 MB.');
                return;
            }

            this.disabled = true;
            this.textContent = 'Mengunggah...';

            selectedUploadForm.submit();
        });

    // MODAL HAPUS
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            selectedDeleteForm = this.closest('.delete-form');
            showModal(deleteModal);
        });
    });

    document.getElementById('cancelDeleteBtn')
        .addEventListener('click', function () {
            selectedDeleteForm = null;
            hideModal(deleteModal);
        });

    document.getElementById('confirmDeleteBtn')
        .addEventListener('click', function () {
            if (!selectedDeleteForm) return;

            this.disabled = true;
            this.textContent = 'Menghapus...';

            selectedDeleteForm.submit();
        });

    // TUTUP MODAL
    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', function () {
            const modal = this.closest('.fixed');

            if (modal === uploadModal) {
                cancelUpload();
                return;
            }

            hideModal(modal);

            if (modal === previewModal) {
                document.getElementById('savedPreviewContent').innerHTML = '';
            }
        });
    });

    // KLIK AREA LUAR MODAL
    [previewModal, uploadModal, deleteModal].forEach(modal => {
        modal.addEventListener('click', function (event) {
            if (event.target !== modal) return;

            if (modal === uploadModal) {
                cancelUpload();
                return;
            }

            hideModal(modal);

            if (modal === previewModal) {
                document.getElementById('savedPreviewContent').innerHTML = '';
            }

            if (modal === deleteModal) {
                selectedDeleteForm = null;
            }
        });
    });

    // TUTUP DENGAN ESCAPE
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (!uploadModal.classList.contains('hidden')) {
            cancelUpload();
            return;
        }

        if (!previewModal.classList.contains('hidden')) {
            hideModal(previewModal);
            document.getElementById('savedPreviewContent').innerHTML = '';
        }

        if (!deleteModal.classList.contains('hidden')) {
            selectedDeleteForm = null;
            hideModal(deleteModal);
        }
    });
</script>

</body>
</html>
