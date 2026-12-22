
<style>
    .table-unit {
        width: 100%;
        min-width: 1100px;
        table-layout: fixed;
    }

    .table-unit th:nth-child(1),
    .table-unit td:nth-child(1) { width: 5%; }

    .table-unit th:nth-child(2),
    .table-unit td:nth-child(2) { width: 30%; }

    .table-unit th:nth-child(3),
    .table-unit td:nth-child(3) { width: 15%; }

    .table-unit th:nth-child(4),
    .table-unit td:nth-child(4) { width: 19%; }

    .table-unit th:nth-child(5),
    .table-unit td:nth-child(5) { width: 15%; }

    .table-unit th:nth-child(6),
    .table-unit td:nth-child(6) { width: 16%; }

    .table-unit td:nth-child(6) {
        white-space: nowrap;
        text-align: center;
    }

    .table-unit td:nth-child(6) strong {
        color: #b91c1c;
        font-size: 16px;
        font-weight: 800;
    }
</style>

@php
    $periodeId = $periodeId ?? ($selectedPeriod?->id ?? null);
    $periodeAktif = (bool) ($canUpload ?? false);
@endphp

<div class="table-responsive">
    <table class="table-unit">
        <thead>
            <tr>
                <th>NO.</th>
                <th>SUB AREA / AREA</th>
                <th>STATUS</th>
                <th>PROGRES</th>
                <th>TINDAKAN</th>
                <th>NILAI TERTINGGI</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($daftarSubArea as $index => $sub)
                @php
                    $totalKriteria = (int) ($sub->criteria_count ?? 0);
                    $totalTerunggah = (int) ($sub->total_terunggah ?? 0);

                    $totalTerunggah = min($totalTerunggah, $totalKriteria);

                    $sudahLengkap = $totalKriteria > 0
                        && $totalTerunggah >= $totalKriteria;

                    $persentaseProgres = $totalKriteria > 0
                        ? round(($totalTerunggah / $totalKriteria) * 100)
                        : 0;

                    $persentaseProgres = min(100, max(0, $persentaseProgres));

                    $nilaiTertinggi = (float) ($sub->nilai_tertinggi ?? 0);
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        <strong>{{ $sub->nama_sub_area }}</strong>
                        <small>{{ $sub->kode_sub_area ?? '-' }}</small>
                    </td>

                    <td>
                        @if ($sudahLengkap)
                            <span class="status-badge status-success">
                                Sudah Lengkap
                            </span>
                        @elseif ($totalKriteria === 0)
                            <span class="status-badge status-warning">
                                Belum Ada Kriteria
                            </span>
                        @else
                            <span class="status-badge status-warning">
                                Belum Lengkap
                            </span>
                        @endif
                    </td>

                    <td>
                        <strong>
                            {{ $totalTerunggah }}/{{ $totalKriteria }} Dokumen
                        </strong>

                        <small>{{ $persentaseProgres }}% selesai</small>

                        <div style="
                            width: 100%;
                            height: 7px;
                            background: #e5e7eb;
                            border-radius: 10px;
                            overflow: hidden;
                            margin-top: 7px;
                        ">
                            <div style="
                                width: {{ $persentaseProgres }}%;
                                height: 100%;
                                background: #2875d6;
                                border-radius: 10px;
                                transition: width .3s ease;
                            "></div>
                        </div>
                    </td>

                    <td>
                        <a
                            href="{{ route('Unit.penilaian', array_filter([
                                'id' => $sub->id,
                                'periode' => $periodeId,
                            ], fn ($value) => $value !== null)) }}"
                            class="btn-action"
                        >
                            @if ($periodeAktif)
                                {{ $sudahLengkap ? 'Tinjau' : 'Lengkapi' }}
                            @else
                                Lihat Dokumen
                            @endif
                        </a>
                    </td>

                    <td>
                        <strong>
                            {{ number_format($nilaiTertinggi, 2, ',', '.') }}
                        </strong>

                        <small>Indeks ML</small>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-table">
                        Belum ada data Sub Area.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
