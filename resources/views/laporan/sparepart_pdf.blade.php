<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventori Suku Cadang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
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
            padding: 8px;
        }
        table td {
            border: 1px solid #dddddd;
            padding: 8px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Inventori Suku Cadang</h2>
        <p>Sistem Informasi Manajemen Bengkel Kendaraan - MyBengkel</p>
        @if($filter === 'habis')
            <p style="margin-top: 5px;">Status: <strong>BARANG HABIS (STOK 0)</strong></p>
        @endif
        <p style="font-size: 10px; margin-top: 5px;">Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">ID</th>
                <th>Nama Suku Cadang</th>
                <th style="width: 25%;">Harga Satuan</th>
                <th style="width: 15%;">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parts as $part)
                <tr>
                    <td>#{{ $part->id_suku_cadang }}</td>
                    <td><strong>{{ $part->nama_suku_cadang }}</strong></td>
                    <td>Rp {{ number_format($part->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $part->stok }} Pcs</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan Suku Cadang MyBengkel - Halaman 1
    </div>
</body>
</html>
