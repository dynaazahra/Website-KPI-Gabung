<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Maturity Level - {{ $namaUnit }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    * { box-sizing: border-box; }
    body { margin:0; font-family:'Poppins',sans-serif; color:#244f77; background:radial-gradient(ellipse at 10% 10%,#fff 0%,transparent 48%),linear-gradient(140deg,#f5fbff 0%,#e6f5ff 55%,#d9f0ff 100%); min-height:100vh; }
    .top-nav { max-width:1180px; margin:0 auto 28px; display:flex; justify-content:space-between; align-items:center; gap:15px; }
    .top-nav a { color:#078bd0; text-decoration:none; font-size:13px; font-weight:600; }
    .page { max-width:1180px; margin:0 auto; }
    .eyebrow { display:inline-flex; align-items:center; gap:9px; margin-bottom:12px; color:#7e9bb7; font-size:12px; font-weight:600; }
    .eyebrow span { padding:6px 10px; border-radius:7px; background:#d8f6ff; border:1px solid #bceeff; color:#087bc1; font-weight:700; }
    h1 { margin:0 0 8px; color:#103f78; font-size:clamp(25px,4vw,36px); font-weight:800; letter-spacing:-.6px; }
    .intro { margin:0 0 25px; color:#6c94ba; font-size:13px; }
    .period-card { margin:18px 0; padding:22px; background:rgba(255,255,255,.95); border:1px solid #d6eafa; border-radius:20px; box-shadow:0 9px 28px rgba(91,168,229,.11); }
    .period-head { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding-bottom:15px; border-bottom:1px solid #e5f1fa; }
    .period-head h2 { margin:0; color:#174779; font-size:17px; font-weight:700; }
    .period-meta { color:#7c9dbb; font-size:11px; font-weight:600; }
    .count { display:inline-block; padding:6px 11px; border-radius:20px; background:#eaf5ff; color:#087bc1; font-size:11px; font-weight:700; }
    .table-wrap { overflow-x:auto; margin-top:14px; }
    table { width:100%; min-width:790px; border-collapse:collapse; text-align:left; }
    th { padding:13px 12px; background:#eaf5ff; color:#28618f; font-size:10px; text-transform:uppercase; letter-spacing:.45px; white-space:nowrap; }
    td { padding:14px 12px; border-bottom:1px solid #e5f1fa; color:#46759e; font-size:12px; vertical-align:middle; }
    tbody tr:hover td { background:#f7fbff; }
    tbody tr:last-child td { border-bottom:0; }
    .status { display:inline-block; padding:6px 9px; border-radius:8px; background:#fff0d9; color:#a55b0c; font-size:10px; font-weight:700; white-space:nowrap; }
    .status.sesuai { background:#ddfaed; color:#07966a; }
    .status.tidak_sesuai { background:#ffe5e6; color:#d3313d; }
    .file-link { color:#078bd0; font-weight:700; text-decoration:none; white-space:nowrap; }
    .file-link:hover { color:#005a8a; text-decoration:underline; }
    .note { max-width:260px; white-space:normal; }
    .empty { padding:30px 20px; text-align:center; color:#7190b0; background:rgba(255,255,255,.92); border:1px dashed #cfe4f5; border-radius:16px; font-size:13px; }
    @media(max-width:600px) { body { padding:18px !important; } .period-card { padding:15px; } .top-nav { align-items:flex-start; } }
</style>
</head>
<body style="padding:28px 24px 45px;">
    <main class="page">
        <nav class="top-nav">
            <a href="{{ route('dashboardUnit') }}">← Kembali ke Portal Unit</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Keluar</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
        </nav>
        <div class="eyebrow"><span>Portal Unit</span>{{ $namaUnit }}</div>
        <h1>Riwayat Maturity Level</h1>
        <p class="intro">Lihat dokumen Maturity Level yang pernah diunggah beserta status pemeriksaannya untuk unit {{ $namaUnit }}.</p>
        @forelse($periods as $period)
            <section class="period-card">
                <div class="period-head">
                    <div>
                        <h2>{{ $period->nama_periode }} @if($period->tahun) · {{ $period->tahun }} @endif</h2>
                        <div class="period-meta">@if($period->jenis === 'triwulan' && $period->triwulan) Triwulan {{ $period->triwulan }} · Tahun {{ $period->tahun }} @else Periode arsip sebelum sistem triwulan @endif</div>
                    </div>
                    <span class="count">{{ $period->riwayatItems->count() }} dokumen</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Sub Area</th><th>Level</th><th>Kriteria</th><th>Status Verifikasi</th><th>Catatan Admin</th><th>Dokumen</th><th>Terakhir Diperbarui</th></tr></thead>
                        <tbody>
                            @foreach($period->riwayatItems as $item)
<tr>
    <td>{{ $item->criterion?->subArea?->nama_sub_area ?? '—' }}</td>
    <td>{{ $item->criterion?->maturityLevel?->nama_level ?? ($item->criterion?->maturityLevel?->level ? 'Level '.$item->criterion->maturityLevel->level : '—') }}</td>
    <td>{{ $item->criterion?->nama_kriteria ?? '—' }}</td>
    <td><span class="status {{ $item->status_verifikasi ?? 'menunggu' }}">{{ $item->status_verifikasi === 'sesuai' ? 'Sesuai' : ($item->status_verifikasi === 'tidak_sesuai' ? 'Tidak Sesuai' : 'Menunggu') }}</span></td>
    <td class="note">{{ $item->catatan_admin ?: '—' }}</td>
    <td>@if($item->file_bukti)<a class="file-link" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_bukti) }}" target="_blank" rel="noopener">Lihat Dokumen</a>@else—@endif</td>
    <td>{{ $item->updated_at?->format('d/m/Y H:i') ?? '—' }}</td>
</tr>
@endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <div class="empty">Belum ada dokumen Maturity Level yang tersimpan pada periode penilaian.</div>
        @endforelse
    </main>
</body>
</html>
