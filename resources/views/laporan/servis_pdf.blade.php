<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Servis</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            color: #666666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: left;
            border: 1px solid #dddddd;
            padding: 6px;
        }
        table td {
            border: 1px solid #dddddd;
            padding: 6px;
        }
        .total-box {
            background-color: #f9f9f9;
            border: 1px solid #dddddd;
            padding: 10px;
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
            color: #666666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Transaksi Servis & Pendapatan</h2>
        <p>Sistem Informasi Manajemen Bengkel Kendaraan - MyBengkel</p>
        @if($tglAwal && $tglAkhir)
            <p style="margin-top: 5px;">Periode: <strong>{{ $tglAwal }}</strong> s/d <strong>{{ $tglAkhir }}</strong></p>
        @endif
        <p style="font-size: 9px; margin-top: 5px;">Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <div class="total-box">
        TOTAL PENDAPATAN: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 12%;">Plat Nomor</th>
                <th>Pemilik</th>
                <th>Mekanik</th>
                <th>Deskripsi</th>
                <th style="width: 15%;">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servis as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal_servis->format('Y-m-d') }}</td>
                    <td><strong>{{ $item->plat_nomor }}</strong></td>
                    <td>{{ $item->kendaraan?->pelanggan?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->mekanik?->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td><strong>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan Keuangan MyBengkel - Halaman 1
    </div>
</body>
</html>
