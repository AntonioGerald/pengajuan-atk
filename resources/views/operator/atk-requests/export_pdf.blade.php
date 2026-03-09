<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pengajuan ATK - Operator</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .kop { width: 100%; margin-bottom: 10px; }
        .kop td { vertical-align: middle; }
        .kop img { height: 40px; }
        h1 { font-size: 14px; margin: 0; }
        .sub { margin: 2px 0 0; font-size: 11px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        table.data th { background: #f0f0f0; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td style="width: 20%;">
                <img src="{{ public_path('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo">
            </td>
            <td style="width: 60%; text-align: center;">
                <h1>REKAP PENGAJUAN ATK (OPERATOR)</h1>
                <div class="sub">Balai Kekarantinaan Kesehatan Kelas II Bengkulu</div>
            </td>
            <td style="width: 20%; text-align: right;">
                <img src="{{ public_path('assets_images/Logo Karantina Kesehatan.png') }}" alt="Logo">
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Requester</th>
                <th>Team</th>
                <th>Status</th>
                <th>Catatan Pengajuan</th>
                <th>Item</th>
                <th>Qty Diminta</th>
                <th>Qty Disetujui Ketua</th>
                <th>Qty Diproses Operator</th>
                <th>Catatan Ketua</th>
                <th>Catatan Operator</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
                @php
                    $req = $row['request'];
                    $itemRow = $row['itemRow'];
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $req->id }}</td>
                    <td>{{ optional($req->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $req->requester?->name }}</td>
                    <td>{{ $req->team?->nama }}</td>
                    <td>{{ $req->status }}</td>
                    <td>{{ $req->catatan }}</td>
                    <td>{{ $itemRow->item?->nama }}</td>
                    <td>{{ $itemRow->qty_requested }}</td>
                    <td>{{ $itemRow->qty_approved_ketua }}</td>
                    <td>{{ $itemRow->qty_processed_operator }}</td>
                    <td>{{ $req->ketua_note }}</td>
                    <td>{{ $req->operator_note }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
