<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Pelanggan</title>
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
        <h2>Laporan Data Pelanggan</h2>
        <p>Sistem Informasi Manajemen Bengkel Kendaraan - MyBengkel</p>
        <p style="font-size: 10px; margin-top: 5px;">Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">ID</th>
                <th>Nama Lengkap</th>
                <th>Nomor Telepon</th>
                <th style="width: 20%;">Jumlah Kendaraan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelanggans as $pelanggan)
                <tr>
                    <td>#{{ $pelanggan->id_pelanggan }}</td>
                    <td><strong>{{ $pelanggan->nama_lengkap }}</strong></td>
                    <td>{{ $pelanggan->nomor_telpon }}</td>
                    <td>{{ $pelanggan->kendaraan_count }} Unit</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan Pelanggan MyBengkel - Halaman 1
    </div>
</body>
</html>
