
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
            @forelse ($daftarKpi as $index => $sub)
                @php
                    $totalLevel = (int) ($sub->total_level ?? 0);
                    $totalUpload = (int) ($sub->total_lampiran ?? 0);

                    $totalUpload = min($totalUpload, $totalLevel);

                    $progres = $totalLevel > 0
                        ? round(($totalUpload / $totalLevel) * 100)
                        : 0;

                    $progres = min(100, max(0, $progres));

                    if ($totalLevel > 0 && $totalUpload >= $totalLevel) {
                        $statusTampilan = 'Lengkap';
                        $statusClass = 'status-success';
                    } elseif ($totalLevel === 0) {
                        $statusTampilan = 'Belum Ada Kriteria';
                        $statusClass = 'status-warning';
                    } else {
                        $statusTampilan = 'Belum Lengkap';
                        $statusClass = 'status-warning';
                    }

                    $nilaiTertinggi = (float) ($sub->nilai_tertinggi ?? 0);
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        <strong>{{ $sub->nama_sub_area }}</strong>

                        <small>
                            Kode: {{ $sub->kode_sub_area ?? '-' }}
                        </small>
                    </td>

                    <td>
                        <span class="status-badge {{ $statusClass }}">
                            {{ $statusTampilan }}
                        </span>
                    </td>

                    <td>
                        <strong>
                            {{ $totalUpload }}/{{ $totalLevel }} Dokumen
                        </strong>

                        <small>{{ $progres }}% selesai</small>

                        <div style="
                            width: 100%;
                            height: 7px;
                            background: #e5e7eb;
                            border-radius: 10px;
                            overflow: hidden;
                            margin-top: 7px;
                        ">
                            <div style="
                                width: {{ $progres }}%;
                                height: 100%;
                                background: #2875d6;
                                border-radius: 10px;
                            "></div>
                        </div>
                    </td>

                    <td>
                        <a
                            href="{{ route('Unit.penilaianKpi', array_filter([
                                'id' => $sub->id,
                                'periode' => $periodeId,
                            ], fn ($value) => $value !== null)) }}"
                            class="btn-action"
                        >
                            @if ($periodeAktif)
                                {{ $totalUpload > 0 ? 'Tinjau' : 'Lengkapi' }}
                            @else
                                Lihat Dokumen
                            @endif
                        </a>
                    </td>

                    <td style="white-space: nowrap; text-align: center;">
                        <strong style="
                            display: block;
                            color: #b91c1c;
                            font-size: 16px;
                            font-weight: 800;
                        ">
                            {{ number_format($nilaiTertinggi, 2, ',', '.') }}
                        </strong>

                        <small>Indeks KPI</small>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-table">
                        Belum ada data Sub Area KPI.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
