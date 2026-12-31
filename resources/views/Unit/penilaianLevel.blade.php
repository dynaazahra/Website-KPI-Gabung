```blade
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Maturity Level - PLN NPS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .modal {
            display: none;
        }

        .modal.show {
            display: flex;
        }

        .criterion-card {
            scroll-margin-top: 24px;
        }
    </style>
</head>

<body class="min-h-screen text-gray-800">

@php
    $periodeId = $periodeId ?? ($selectedPeriod->id ?? request('periode'));

    $canUploadPeriod = (bool) ($canUpload ?? false);

    $selectedLevelId = $selectedLevel?->id ?? null;

    $daftarKriteria = $kriteria ?? collect();

    $progress = $progress ?? [];

    $totalKriteria = $totalKriteria ?? ($progress['totalKriteria'] ?? 0);
    $totalTerunggah = $totalTerunggah ?? ($progress['totalTerunggah'] ?? 0);
    $totalSesuai = $totalSesuai ?? ($progress['totalSesuai'] ?? 0);
    $totalRevisi = $totalRevisi ?? ($progress['totalRevisi'] ?? 0);
    $persentaseProgres = $persentaseProgres ?? ($progress['persentase'] ?? 0);
@endphp

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <header class="flex flex-wrap items-center justify-between gap-4 mb-6">

        <div>
            <a href="{{ url('/dashboardUnit') }}?periode={{ $periodeId }}"
                class="text-sm text-blue-700 font-semibold hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-2xl font-extrabold text-blue-900 mt-3">
                Penilaian Maturity Level
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                {{ $selectedPeriod->nama_periode ?? 'Periode penilaian' }}
            </p>
        </div>

        <div class="bg-blue-50 text-blue-800 px-5 py-3 rounded-xl">
            <span class="text-xs block">Nilai Maturity Level</span>
            <strong class="text-2xl">
                {{ number_format($totalScore ?? 0, 2) }}
            </strong>
        </div>

    </header>

    {{-- STATUS PERIODE --}}
    @if($selectedPeriod ?? false)

        @if(!$canUploadPeriod)

            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <strong class="text-amber-800">
                    Mode Lihat Arsip / Periode Ditutup
                </strong>

                <p class="text-sm text-amber-700 mt-1">
                    Dokumen pada {{ $selectedPeriod->nama_periode }}
                    hanya dapat dilihat. Pengunggahan dan perubahan dokumen tidak tersedia.
                </p>
            </div>

        @else

            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4">
                <strong class="text-green-800">
                    Periode Penilaian Aktif
                </strong>

                <p class="text-sm text-green-700 mt-1">
                    Kamu dapat mengunggah bukti sesuai ketentuan penilaian.
                </p>
            </div>

        @endif

    @endif

    {{-- NOTIFIKASI SESSION --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDASI --}}
    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="font-bold text-red-800 text-sm mb-2">
                Terdapat kesalahan:
            </p>

            <ul class="list-disc pl-5 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN PROGRES --}}
    <section class="bg-white rounded-xl border shadow-sm p-5 mb-6">

        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <div>
                <h2 class="font-bold text-gray-800">
                    Progres Penilaian
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Ringkasan pengumpulan bukti pada periode terpilih.
                </p>
            </div>

            <span class="text-lg font-extrabold text-blue-700">
                {{ number_format($persentaseProgres, 1) }}%
            </span>
        </div>

        <div class="w-full h-3 rounded-full bg-gray-100 overflow-hidden">
            <div class="h-full rounded-full bg-blue-700 transition-all"
                style="width: {{ min(100, max(0, $persentaseProgres)) }}%">
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-5">

            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-xs text-gray-500">Total Kriteria</p>
                <p class="text-xl font-bold text-gray-800">
                    {{ $totalKriteria }}
                </p>
            </div>

            <div class="bg-blue-50 rounded-lg p-3">
                <p class="text-xs text-blue-600">Sudah Upload</p>
                <p class="text-xl font-bold text-blue-800">
                    {{ $totalTerunggah }}
                </p>
            </div>

            <div class="bg-green-50 rounded-lg p-3">
                <p class="text-xs text-green-600">Sesuai</p>
                <p class="text-xl font-bold text-green-800">
                    {{ $totalSesuai }}
                </p>
            </div>

            <div class="bg-red-50 rounded-lg p-3">
                <p class="text-xs text-red-600">Perlu Revisi</p>
                <p class="text-xl font-bold text-red-800">
                    {{ $totalRevisi }}
                </p>
            </div>

        </div>

    </section>

    {{-- SIDEBAR DAN KONTEN --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

        {{-- SIDEBAR SUB AREA --}}
        <aside class="bg-white rounded-xl shadow-sm border p-4 h-fit">

            <h2 class="font-bold text-gray-800 mb-4">
                Sub Area Penilaian
            </h2>

            <div class="space-y-2">

                @foreach($subAreas as $item)

                    <a href="{{ route('Unit.penilaian', [
                        'id' => $item->id,
                        'periode' => $periodeId,
                        'level' => $selectedLevelId
                    ]) }}"
                        class="block rounded-lg px-3 py-3 text-sm font-semibold
                        {{ $item->id == $subArea->id
                            ? 'bg-blue-700 text-white'
                            : 'bg-gray-50 text-gray-700 hover:bg-blue-50' }}">

                        {{ $item->nama_sub_area ?? $item->nama ?? 'Sub Area' }}

                    </a>

                @endforeach

            </div>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="md:col-span-3 space-y-5">

            {{-- HEADER SUB AREA --}}
            <section class="bg-white rounded-xl shadow-sm border p-5">

                <h2 class="text-xl font-bold text-blue-900">
                    {{ $subArea->nama_sub_area ?? $subArea->nama ?? 'Penilaian Sub Area' }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Pilih level untuk melihat kriteria penilaian.
                </p>

                {{-- TAB LEVEL --}}
                <div class="flex flex-wrap gap-2 mt-5">

                    @foreach($levels as $lvl)

                        <a href="{{ route('Unit.penilaian', [
                            'id' => $subArea->id,
                            'level' => $lvl->id,
                            'periode' => $periodeId
                        ]) }}"
                            class="px-4 py-2 rounded-lg text-sm font-semibold
                            {{ $selectedLevelId == $lvl->id
                                ? 'bg-blue-700 text-white'
                                : 'bg-gray-100 text-gray-600 hover:bg-blue-50' }}">

                            {{ $lvl->nama_level ?? 'Level ' . $loop->iteration }}

                        </a>

                    @endforeach

                </div>

            </section>

            {{-- DAFTAR KRITERIA --}}
            <section class="space-y-4">

                @forelse($daftarKriteria as $index => $krit)

                    @php
                        $submission = $krit->submission ?? null;

                        $fileBukti = $krit->file_bukti ?? null;

                        $namaFile = $fileBukti
                            ? basename($fileBukti)
                            : null;

                        $status = strtolower(trim(
                            $krit->status_verifikasi ?? 'belum_upload'
                        ));

                        $catatan = $krit->catatan_admin ?? '';

                        $isUploaded = (bool) ($krit->file_exists ?? false);

                        $isRevision = $status === 'tidak_sesuai';

                        $isApproved = $status === 'sesuai';

                        $isWaiting = $status === 'menunggu';

                        $canUploadCriterion = $canUploadPeriod
                            && (bool) ($krit->can_upload ?? false);

                        $canEdit = $canUploadPeriod
                            && (bool) ($krit->can_edit ?? false);

                        $canDelete = $canUploadPeriod
                            && (bool) ($krit->can_delete ?? false);

                        $fileUrl = $isUploaded
                            ? asset('storage/' . ltrim($fileBukti, '/'))
                            : null;

                        $extension = strtolower(
                            pathinfo($namaFile ?? '', PATHINFO_EXTENSION)
                        );

                        $namaKriteria = $krit->indikator
                            ?? $krit->nama_kriteria
                            ?? $krit->nama
                            ?? 'Kriteria Penilaian';
                    @endphp

                    <article id="kriteria-{{ $krit->id }}"
                        class="criterion-card bg-white rounded-xl border shadow-sm p-5">

                        {{-- JUDUL DAN STATUS --}}
                        <div class="flex flex-wrap justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="font-bold text-gray-800">
                                    {{ $index + 1 }}. {{ $namaKriteria }}
                                </h3>

                                @if($krit->uraian)
                                    <p class="text-sm text-gray-500 mt-2">
                                        {{ $krit->uraian }}
                                    </p>
                                @endif
                            </div>

                            <div class="shrink-0">

                                @if($isApproved)

                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        Sesuai
                                    </span>

                                @elseif($isRevision)

                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Perlu Revisi
                                    </span>

                                @elseif($isWaiting)

                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        Menunggu Verifikasi
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                                        Belum Upload
                                    </span>

                                @endif

                            </div>

                        </div>

                        {{-- CATATAN ADMIN --}}
                        @if($catatan)

                            <div class="mt-4 rounded-lg bg-red-50 border border-red-100 p-3">

                                <p class="text-xs font-bold text-red-700">
                                    Catatan Admin
                                </p>

                                <p class="text-sm text-red-700 mt-1">
                                    {{ $catatan }}
                                </p>

                            </div>

                        @endif

                        {{-- DOKUMEN --}}
                        @if($isUploaded)

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-gray-50 rounded-lg p-3">

                                <div class="min-w-0">
                                    <p class="text-xs text-gray-500">
                                        Dokumen Bukti
                                    </p>

                                    <p class="text-sm font-semibold truncate">
                                        {{ $namaFile }}
                                    </p>
                                </div>

                                <button type="button"
                                    onclick="openPreview(
                                        @js($fileUrl),
                                        @js($namaFile),
                                        @js($extension)
                                    )"
                                    class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold hover:bg-blue-100">

                                    Lihat Dokumen

                                </button>

                            </div>

                        @endif

                        {{-- FORM UPLOAD / REVISI --}}
                        @if($canUploadCriterion && (!$isUploaded || $canEdit))

                            <form action="{{ route('Unit.penilaian.upload', [
                                'id' => $subArea->id,
                                'kriteria' => $krit->id
                            ]) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="mt-4 flex flex-wrap items-center gap-3">

                                @csrf

                                <input type="hidden"
                                    name="periode"
                                    value="{{ $periodeId }}">

                                <input type="file"
                                    name="file_bukti"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                    required
                                    onchange="validateFile(this)"
                                    class="block w-full text-sm text-gray-600 border rounded-lg p-2">

                                <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold">

                                    {{ $isRevision ? 'Kirim Revisi' : 'Upload Dokumen' }}

                                </button>

                                <p class="w-full text-xs text-gray-400">
                                    Format PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG. Maksimal 10 MB.
                                </p>

                            </form>

                        @elseif($isUploaded && $isWaiting)

                            <p class="text-xs text-amber-600 mt-3">
                                Dokumen sedang menunggu verifikasi admin dan belum dapat diubah.
                            </p>

                        @elseif($isApproved)

                            <p class="text-xs text-green-600 mt-3">
                                Dokumen telah dinyatakan sesuai dan tidak dapat diubah.
                            </p>

                        @elseif(!$canUploadPeriod)

                            <p class="text-xs text-gray-400 mt-3">
                                Periode ini hanya dapat dilihat.
                            </p>

                        @elseif(!$isUploaded && !$canUploadCriterion)

                            <p class="text-xs text-gray-400 mt-3">
                                Selesaikan pengunggahan kriteria sebelumnya untuk membuka kriteria ini.
                            </p>

                        @endif

                        {{-- HAPUS DOKUMEN REVISI --}}
                        @if($canDelete && $isUploaded)

                            <form action="{{ route('Unit.penilaian.hapus', [
                                'id' => $subArea->id,
                                'kriteria' => $krit->id
                            ]) }}"
                                method="POST"
                                class="mt-3"
                                onsubmit="return confirm('Hapus dokumen revisi ini?')">

                                @csrf
                                @method('DELETE')

                                <input type="hidden"
                                    name="periode"
                                    value="{{ $periodeId }}">

                                <button type="submit"
                                    class="text-xs font-semibold text-red-600 hover:text-red-800">

                                    Hapus Dokumen

                                </button>

                            </form>

                        @endif

                    </article>

                @empty

                    <div class="bg-white rounded-xl border p-8 text-center text-gray-500">

                        Belum ada kriteria pada level ini.

                    </div>

                @endforelse

            </section>

        </main>

    </div>

</div>

{{-- MODAL PREVIEW --}}
<div id="previewModal"
    class="modal fixed inset-0 z-50 bg-black/60 items-center justify-center p-4">

    <div class="bg-white rounded-xl w-full max-w-5xl max-h-[90vh] overflow-hidden">

        <div class="flex justify-between items-center p-4 border-b">

            <h3 id="previewTitle" class="font-bold truncate">
                Preview Dokumen
            </h3>

            <button type="button"
                onclick="closePreview()"
                class="text-gray-500 text-2xl">
                &times;
            </button>

        </div>

        <div id="previewContent"
            class="p-4 overflow-auto"
            style="height:75vh">
        </div>

        <div class="p-4 border-t flex justify-end">

            <a id="downloadLink"
                href="#"
                target="_blank"
                class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">

                Buka / Download

            </a>

        </div>

    </div>

</div>

<script>
    const allowedExtensions = [
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'jpg',
        'jpeg',
        'png'
    ];

    function validateFile(input) {
        if (!input.files || !input.files.length) {
            return;
        }

        const file = input.files[0];

        const extension = file.name
            .split('.')
            .pop()
            .toLowerCase();

        const maxSize = 10 * 1024 * 1024;

        if (!allowedExtensions.includes(extension)) {
            alert('Format file tidak didukung.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Ukuran file maksimal 10 MB.');
            input.value = '';
            return;
        }
    }

    function openPreview(url, filename, extension) {
        const modal = document.getElementById('previewModal');

        const content = document.getElementById('previewContent');

        document.getElementById('previewTitle').textContent = filename;

        document.getElementById('downloadLink').href = url;

        content.innerHTML = '';

        if (['jpg', 'jpeg', 'png'].includes(extension)) {

            const img = document.createElement('img');

            img.src = url;
            img.alt = filename;

            img.className = 'max-w-full max-h-full mx-auto object-contain';

            content.appendChild(img);

        } else if (extension === 'pdf') {

            const frame = document.createElement('iframe');

            frame.src = url;

            frame.className = 'w-full h-full border-0';

            content.appendChild(frame);

        } else {

            const message = document.createElement('p');

            message.className = 'text-center text-gray-600 py-10';

            message.textContent =
                'Preview langsung tidak tersedia untuk format ini. Gunakan tombol Buka / Download.';

            content.appendChild(message);

        }

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';
    }

    function closePreview() {
        document.getElementById('previewModal').classList.remove('show');

        document.getElementById('previewContent').innerHTML = '';

        document.body.style.overflow = '';
    }

    document.getElementById('previewModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closePreview();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePreview();
        }
    });

    // Jika halaman dibuka dari notifikasi, arahkan ke kartu kriteria terkait.
    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.hash.startsWith('#kriteria-')) {
            const target = document.querySelector(window.location.hash);

            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }
    });
</script>

</body>
</html>
```