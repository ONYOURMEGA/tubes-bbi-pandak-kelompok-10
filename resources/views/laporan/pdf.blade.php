<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produksi Benih BBI Pandak</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #222;
        }

        h2, p {
            text-align: center;
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background-color: #e8edf2;
            text-align: center;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>LAPORAN PRODUKSI BENIH IKAN</h2>
    <p>BALAI BENIH IKAN (BBI) PANDAK</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Jenis Ikan</th>
                <th>Kolam</th>
                <th>Jumlah</th>
                <th>Kondisi / Hasil</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['kegiatan'] }}</td>
                    <td>{{ $item['jenis_ikan'] }}</td>
                    <td>{{ $item['kolam'] }}</td>
                    <td class="center">{{ number_format($item['jumlah']) }}</td>
                    <td>{{ $item['kondisi'] }}</td>
                    <td>{{ $item['keterangan'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">Tidak ada data laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
