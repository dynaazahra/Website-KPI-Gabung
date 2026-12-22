
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Maturity Level - PLN NPS</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .modal { display: none; }
        .modal.show { display: flex; }
    </style>
</head>

<body class="min-h-screen text-gray-800">

@php
    $periodeId = $periodeId ?? ($selectedPeriod->id ?? request('periode'));
    $canUploadPeriod = (bool) ($canUpload ?? false);
    $selectedLevelNumber = is_array($selectedLevel ?? null)
        ? ($selectedLevel['level'] ?? 1)
        : ($selectedLevel ?? 1);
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

        <div class="bg-blue-50 text-blue-800 px-4 py-3 rounded-xl">
            <span class="text-xs block">Nilai Maturity Level</span>
            <strong class="text-2xl">
                {{ $penilaian->score_ml ?? 0 }}
            </strong>
        </div>
    </header>

    {{-- STATUS PERIODE --}}
    @if($selectedPeriod ?? false)
        @if(!$canUploadPeriod)
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <strong class="text-amber-800">Mode Lihat Arsip / Periode Ditutup</strong>
                <p class="text-sm text-amber-700 mt-1">
                    Dokumen pada {{ $selectedPeriod->nama_periode }}
                    hanya dapat dilihat. Pengunggahan dan perubahan dokumen tidak tersedia.
                </p>
            </div>
        @else
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4">
                <strong class="text-green-800">Periode Penilaian Aktif</strong>
                <p class="text-sm text-green-700 mt-1">
                    Kamu dapat mengunggah bukti sesuai ketentuan penilaian.
                </p>
            </div>
        @endif
    @endif

    {{-- SIDEBAR SUB AREA --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

        <aside class="bg-white rounded-xl shadow-sm border p-4 h-fit">
            <h2 class="font-bold text-gray-800 mb-4">Sub Area Penilaian</h2>

            <div class="space-y-2">
                @foreach($subAreas as $item)
                    <a href="{{ route('Unit.penilaian', [
                        'id' => $item->id,
                        'periode' => $periodeId,
                        'level' => $selectedLevelNumber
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
                            'level' => $lvl['level'],
                            'periode' => $periodeId
                        ]) }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold
                           {{ $selectedLevelNumber == $lvl['level']
                                ? 'bg-blue-700 text-white'
                                : 'bg-gray-100 text-gray-600 hover:bg-blue-50' }}">
                            Level {{ $lvl['level'] }}
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- DAFTAR KRITERIA --}}
            <section class="space-y-4">

                @forelse($penilaian->kriteria as $index => $krit)

                    @php
                        $fileBukti = $krit->file_path ?? null;
                        $namaFile = $krit->file ?? ($fileBukti ? basename($fileBukti) : null);
                        $status = strtolower(trim($krit->status_verifikasi ?? 'belum_upload'));
                        $catatan = $krit->catatan ?? '';
                        $isUploaded = !empty($fileBukti);
                        $isRejected = in_array($status, ['tidak_sesuai', 'ditolak']);
                        $isApproved = $status === 'sesuai';

                        $canUploadCriterion = $canUploadPeriod
                            && (bool) ($krit->can_upload ?? false);

                        $canPreview = (bool) ($krit->can_preview ?? $isUploaded);
                        $canEdit = $canUploadPeriod && $isRejected;
                        $canDelete = $canUploadPeriod && $isRejected;

                        $fileUrl = $fileBukti
                            ? asset('storage/' . ltrim($fileBukti, '/'))
                            : null;

                        $extension = strtolower(pathinfo($namaFile ?? '', PATHINFO_EXTENSION));
                    @endphp

                    <article class="bg-white rounded-xl border shadow-sm p-5">

                        <div class="flex flex-wrap justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-gray-800">
                                    {{ $index + 1 }}. {{ $krit->indikator ?? $krit->nama_kriteria ?? 'Kriteria Penilaian' }}
                                </h3>

                                @if($krit->uraian ?? false)
                                    <p class="text-sm text-gray-500 mt-2">
                                        {{ $krit->uraian }}
                                    </p>
                                @endif
                            </div>

                            <div>
                                @if($isApproved)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        Sesuai
                                    </span>
                                @elseif($isRejected)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Tidak Sesuai
                                    </span>
                                @elseif($status === 'menunggu')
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
                                <p class="text-xs font-bold text-red-700">Catatan Admin</p>
                                <p class="text-sm text-red-700 mt-1">{{ $catatan }}</p>
                            </div>
                        @endif

                        {{-- FILE --}}
                        @if($isUploaded)
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-gray-50 rounded-lg p-3">
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-500">Dokumen Bukti</p>
                                    <p class="text-sm font-semibold truncate">{{ $namaFile }}</p>
                                </div>

                                @if($canPreview)
                                    <button type="button"
                                        onclick="openPreview(@js($fileUrl), @js($namaFile), @js($extension))"
                                        class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-bold">
                                        Lihat Dokumen
                                    </button>
                                @endif
                            </div>
                        @endif

                        {{-- FORM UPLOAD / REVISI --}}
                        @if($canUploadCriterion && (!$isUploaded || $canEdit))
                            <form action="{{ route('Unit.penilaian.upload', [
                                'id' => $subArea->id,
                                'kriteria' => $krit->id,
                                'periode' => $periodeId
                            ]) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="mt-4 flex flex-wrap items-center gap-3">

                                @csrf
                                <input type="hidden" name="periode" value="{{ $periodeId }}">

                                <input type="file"
                                    name="file_bukti"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                    required
                                    onchange="validateFile(this)"
                                    class="block w-full text-sm text-gray-600">

                                <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold">
                                    {{ $isRejected ? 'Kirim Revisi' : 'Upload Dokumen' }}
                                </button>

                                <p class="w-full text-xs text-gray-400">
                                    Format PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG. Maksimal 50 MB.
                                </p>
                            </form>
                        @elseif($isUploaded && !$isRejected)
                            <p class="text-xs text-gray-400 mt-3">
                                Dokumen tidak dapat diubah selama menunggu verifikasi atau setelah disetujui.
                            </p>
                        @elseif(!$canUploadPeriod)
                            <p class="text-xs text-gray-400 mt-3">
                                Periode ini hanya dapat dilihat.
                            </p>
                        @else
                            <p class="text-xs text-gray-400 mt-3">
                                Selesaikan kriteria pada level sebelumnya untuk membuka kriteria ini.
                            </p>
                        @endif

                        {{-- FORM HAPUS DOKUMEN DITOLAK --}}
                        @if($canDelete && $isUploaded)
                            <form action="{{ route('Unit.penilaian.hapus', [
                                'id' => $subArea->id,
                                'kriteria' => $krit->id,
                                'periode' => $periodeId
                            ]) }}"
                                method="POST"
                                class="mt-3"
                                onsubmit="return confirm('Hapus dokumen revisi ini?')">

                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="periode" value="{{ $periodeId }}">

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
            <h3 id="previewTitle" class="font-bold truncate">Preview Dokumen</h3>
            <button type="button" onclick="closePreview()"
                class="text-gray-500 text-2xl">&times;</button>
        </div>

        <div id="previewContent" class="p-4 overflow-auto" style="height:75vh"></div>

        <div class="p-4 border-t flex justify-end">
            <a id="downloadLink" href="#" target="_blank"
                class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                Buka / Download
            </a>
        </div>
    </div>
</div>

<script>
    const allowedExtensions = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx',
        'jpg', 'jpeg', 'png'
    ];

    function validateFile(input) {
        if (!input.files || !input.files.length) return;

        const file = input.files[0];
        const extension = file.name.split('.').pop().toLowerCase();
        const maxSize = 50 * 1024 * 1024;

        if (!allowedExtensions.includes(extension)) {
            alert('Format file tidak didukung.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Ukuran file maksimal 50 MB.');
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
            message.textContent = 'Preview langsung tidak tersedia untuk format ini. Gunakan tombol Buka / Download.';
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
        if (event.target === this) closePreview();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') closePreview();
    });
</script>

</body>
</html>
