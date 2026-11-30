<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Dokter</title>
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
        .badge { display: inline-block; padding: 3px 8px; background-color: #dbeafe; color: #1e40af; border-radius: 4px; font-size: 9.5px; font-weight: bold; }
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
        <h2>Laporan Data Dokter</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="18%">Nama Dokter</th>
                <th width="18%">Email</th>
                <th class="text-center" width="14%">No. KTP</th>
                <th class="text-center" width="13%">No. HP</th>
                <th width="18%">Alamat</th>
                <th class="text-center" width="14%">Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokters as $index => $dokter)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $dokter->nama }}</strong></td>
                <td>{{ $dokter->email }}</td>
                <td class="text-center">{{ $dokter->no_ktp ?? '-' }}</td>
                <td class="text-center">{{ $dokter->no_hp ?? '-' }}</td>
                <td>{{ $dokter->alamat ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge">{{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data dokter.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-box">
        <div class="summary">
            Total Dokter Terdaftar: <strong>{{ $dokters->count() }} Orang</strong>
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