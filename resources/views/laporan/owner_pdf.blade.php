<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Parkir {{ $startDate }} - {{ $endDate }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #111; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .no-print { display: none; }
        @media print { body { padding: 0; } .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:16px;">
        <button onclick="window.print()">Cetak / Save as PDF</button>
        <a href="{{ route('laporan.owner') }}">Kembali</a>
    </div>
    <h1>Laporan Pendapatan Parkir</h1>
    <p>Periode: <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong></p>
    <p>Total Pendapatan: <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Keluar</th>
                <th>Plat</th>
                <th>Jenis</th>
                <th>Area</th>
                <th>Durasi (jam)</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->waktu_keluar }}</td>
                    <td>{{ $row->kendaraan->plat_kendaraan ?? '-' }}</td>
                    <td>{{ ucfirst($row->kendaraan->jenis_kendaraan ?? '-') }}</td>
                    <td>{{ $row->area->nama_area ?? '-' }}</td>
                    <td>{{ $row->durasi }}</td>
                    <td>Rp {{ number_format($row->biaya_total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
