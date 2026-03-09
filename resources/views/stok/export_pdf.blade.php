<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .kop { width: 100%; margin-bottom: 10px; }
        .kop td { vertical-align: middle; }
        .kop img { height: 40px; }
        h1 { font-size: 14px; margin: 0; }
        .sub { margin: 2px 0 0; font-size: 11px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        table.data th { background: #f0f0f0; }
        .text-end { text-align: right; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td style="width: 20%;">
                <img src="{{ public_path('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo">
            </td>
            <td style="width: 60%; text-align: center;">
                <h1>HISTORI MUTASI STOK</h1>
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
                <th style="width:120px;">Waktu</th>
                <th>Item</th>
                <th style="width:90px;">Jenis</th>
                <th style="width:70px;">Delta</th>
                <th>Keterangan</th>
                <th style="width:140px;">Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $m)
                <tr>
                    <td>{{ optional($m->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $m->item?->nama }}</td>
                    <td>{{ $m->jenis }}</td>
                    <td class="text-end">{{ $m->qty_delta >= 0 ? '+' : '' }}{{ $m->qty_delta }}</td>
                    <td>{{ $m->keterangan }}</td>
                    <td>{{ $m->user?->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
