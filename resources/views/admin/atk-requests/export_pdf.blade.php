<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Export Pengajuan ATK (Admin)</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .kop { width: 100%; margin-bottom: 10px; }
        .kop td { vertical-align: middle; }
        .kop img { height: 40px; }
        h1 { font-size: 14px; margin: 0; }
        .sub { margin: 2px 0 0; font-size: 11px; }
        .meta { color: #555; margin: 8px 0 0; font-size: 10px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        table.data th { background: #f0f0f0; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td style="width: 20%;">
                <img src="{{ public_path('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo">
            </td>
            <td style="width: 60%; text-align: center;">
                <h1>REKAP PENGAJUAN ATK (ADMIN)</h1>
                <div class="sub">Balai Kekarantinaan Kesehatan Kelas II Bengkulu</div>
                <div class="meta">
                    Status: {{ $status ?? 'all' }}
                    @if(!empty($dateFrom) || !empty($dateTo))
                        | Tanggal: {{ $dateFrom ?: '-' }} s/d {{ $dateTo ?: '-' }}
                    @endif
                    | Dicetak: {{ now()->format('d/m/Y H:i') }}
                </div>
            </td>
            <td style="width: 20%; text-align: right;">
                <img src="{{ public_path('assets_images/Logo Karantina Kesehatan.png') }}" alt="Logo">
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Requester</th>
                <th>Team</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Item</th>
                <th class="right">Qty Request</th>
                <th class="right">Qty Approve Ketua</th>
                <th class="right">Qty Proses Operator</th>
                <th>Catatan Ketua</th>
                <th>Catatan Operator</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
                <tr>
                    <td>{{ $row['request']->id }}</td>
                    <td>{{ optional($row['request']->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $row['request']->requester?->name }}</td>
                    <td>{{ $row['request']->team?->nama }}</td>
                    <td>{{ $row['request']->status }}</td>
                    <td>{{ $row['request']->catatan }}</td>
                    <td>{{ $row['itemRow']->item?->nama }}</td>
                    <td class="right">{{ $row['itemRow']->qty_requested }}</td>
                    <td class="right">{{ $row['itemRow']->qty_approved_ketua ?? '-' }}</td>
                    <td class="right">{{ $row['itemRow']->qty_processed_operator ?? '-' }}</td>
                    <td>{{ $row['request']->ketua_note }}</td>
                    <td>{{ $row['request']->operator_note }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
