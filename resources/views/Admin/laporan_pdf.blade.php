<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $periode }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 18px;
        }

        h3 {
            margin-top: 20px;
            font-size: 15px;
            color: #444;
        }

        p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 6px 8px;
            font-size: 12px;
        }

        th {
            background-color: #f8f8f8;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        .summary {
            margin-top: 10px;
            background: #f8f8f8;
            border: 1px solid #ddd;
            padding: 8px;
            width: fit-content;
            border-radius: 4px;
        }
    </style>

</head>

<body>
    <h2>Laporan Keuangan Periode {{ $periode }}</h2>
    <p><strong>Tanggal Cetak:</strong> {{ $tanggalHariIni }}</p>

    <div class="summary">
        <p><strong>Total Pendapatan:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        <p><strong>Laba Bersih:</strong> Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
    </div>

    <h3>Rincian Per Unit Usaha</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Unit Usaha</th>
                <th>Pendapatan</th>
                <th>Pengeluaran</th>
                <th>Laba</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataUnit as $i => $unit)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $unit['nama'] }}</td>
                <td style="text-align: right;">Rp {{ number_format($unit['pendapatan'], 0, ',', '.') }}</td>
                <td style="text-align: right;">Rp {{ number_format($unit['pengeluaran'], 0, ',', '.') }}</td>
                <td style="text-align: right;">Rp {{ number_format($unit['pendapatan'] - $unit['pengeluaran'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>