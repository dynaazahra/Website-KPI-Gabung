
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Unit</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 28px;
            font-family: Poppins, sans-serif;
            color: #244f77;
            background: linear-gradient(140deg, #f5fbff, #e6f5ff);
        }

        .wrap {
            max-width: 850px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        a {
            color: #078bd0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .card {
            background: #fff;
            border: 1px solid #dcecf9;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 9px 28px rgba(91,168,229,.1);
        }

        .item {
            padding: 17px 14px;
            border-bottom: 1px solid #e5f1fa;
            border-radius: 12px;
            transition: background .2s;
        }

        .item:last-child {
            border-bottom: 0;
        }

        .item.unread {
            background: #f0f9ff;
        }

        .item:hover {
            background: #eaf6ff;
        }

        .item h3 {
            margin: 0 0 5px;
            font-size: 14px;
            color: #123f70;
        }

        .item p {
            margin: 0;
            font-size: 12px;
            line-height: 1.7;
            color: #6687a5;
        }

        .meta {
            margin-top: 7px;
            font-size: 10px;
            color: #91a8bd;
        }

        .notification-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .notification-link:focus-visible {
            outline: 2px solid #078bd0;
            outline-offset: 4px;
            border-radius: 8px;
        }

        .action {
            display: inline-block;
            margin-top: 9px;
            color: #078bd0;
            font-size: 11px;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 35px 10px;
            color: #7190b0;
            font-size: 13px;
        }

        .success {
            background: #e8fff4;
            color: #07865d;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .pagination {
            padding-top: 16px;
        }

        @media(max-width:600px) {
            body {
                padding: 16px;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 14px;
            }
        }
    </style>
</head>

<body>
<div class="wrap">

    <div class="top">
        <div>
            <h1 style="font-size:23px;margin:0;color:#123f70">
                Notifikasi
            </h1>

            <p style="font-size:12px;color:#7190b0;margin:5px 0 0">
                Aktivitas terbaru penilaian Maturity Level dan KPI.
            </p>
        </div>

        <a href="{{ route('dashboardUnit') }}">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card">

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($notifications->isEmpty())

            <div class="empty">
                Belum ada notifikasi.
            </div>

        @else

            @foreach ($notifications as $notification)

                @php
                    $data = $notification->data ?? [];

                    $type = $data['type'] ?? 'submitted';

                    $label = match ($type) {
                        'submitted' => 'Laporan dikirim',
                        'resubmitted' => 'Revisi dikirim ulang',
                        'approved' => 'Laporan diterima',
                        'revision' => 'Perlu revisi',
                        default => 'Aktivitas penilaian',
                    };
                @endphp

                <div class="item {{ $notification->read_at ? '' : 'unread' }}">

                    <a
                        class="notification-link"
                        href="{{ route('unit.notifications.read', $notification->id) }}"
                    >

                        <h3>
                            {{ $data['title'] ?? 'Aktivitas penilaian' }}
                        </h3>

                        <p>
                            {{ $data['message'] ?? 'Ada pembaruan pada laporan penilaian unit.' }}
                        </p>

                        <div class="meta">
                            {{ $notification->created_at?->format('d/m/Y H:i') }}
                            ·
                            {{ $label }}
                            ·
                            {{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}
                        </div>

                        <span class="action">
                            Lihat laporan →
                        </span>

                    </a>

                </div>

            @endforeach

            <div class="pagination">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>
</div>
</body>
</html>
