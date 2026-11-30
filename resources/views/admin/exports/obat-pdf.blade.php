<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Obat</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .kop { border-bottom: 3px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-title { font-size: 17px; font-weight: bold; color: #1e3a8a; margin: 0; letter-spacing: 0.5px; }
        .kop-sub { font-size: 10px; color: #475569; margin: 3px 0 0 0; }
        .report-header { text-align: center; margin-bottom: 16px; }
        .report-header h2 { font-size: 14px; margin: 0; text-transform: uppercase; letter-spacing: 0.8px; color: #0f172a; }
        .report-header p { font-size: 9.5px; color: #64748b; margin: 4px 0 0 0; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th { background-color: #1e3a8a; color: #ffffff; font-weight: bold; font-size: 10px; text-transform: uppercase; padding: 9px 8px; border: 1px solid #1e3a8a; text-align: left; }
        table.data td { padding: 8px; border: 1px solid #cbd5e1; font-size: 10.5px; vertical-align: middle; }
        table.data tr:nth-child(even) td { background-color: #f8fafc; }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .badge-green { display: inline-block; padding: 3px 8px; background-color: #dcfce7; color: #166534; border-radius: 4px; font-size: 9.5px; font-weight: bold; }
        .footer-box { margin-top: 24px; width: 100%; }
        .summary { font-size: 10px; color: #475569; float: left; }
        .ttd { float: right; text-align: center; width: 200px; font-size: 10.5px; }
        .ttd-space { height: 55px; }
    </style>
</head>
<body>
    <div class="kop">
        <p class="kop-title">POLIKLINIK BENGKEL KODING</p>
        <p class="kop-sub">Jl. Imam Bonjol No. 207, Pendrikan Kidul, Kec. Semarang Tengah, Kota Semarang</p>
    </div>

    <div class="report-header">
        <h2>Laporan Data Stok & Harga Obat</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="7%">No</th>
                <th width="33%">Nama Obat</th>
                <th class="text-center" width="22%">Kemasan</th>
                <th class="text-center" width="15%">Stok</th>
                <th class="text-right" width="23%">Harga Satuan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obats as $index => $obat)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $obat->nama_obat }}</strong></td>
                <td class="text-center"><span class="badge-green">{{ $obat->kemasan ?? '-' }}</span></td>
                <td class="text-center">{{ $obat->stok ?? 0 }}</td>
                <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data obat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-box">
        <div class="summary">
            Total Jenis Obat: <strong>{{ $obats->count() }} Item</strong>
        </div>
        <div class="ttd">
            <div>Semarang, {{ now()->format('d/m/Y') }}</div>
            <div>Administrator Poliklinik,</div>
            <div class="ttd-space"></div>
            <div><strong>( ____________________ )</strong></div>
        </div>
    </div>
</body>
</html>