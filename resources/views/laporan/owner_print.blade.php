<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffffff; }
        .laporan-container { max-width: 900px; margin: 20px auto; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; }
            .laporan-container { margin: 0; }
        }
    </style>
</head>
<body>
<div class="laporan-container">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h5 class="mb-0">Laporan Pendapatan Parkir</h5>
        <button class="btn btn-primary btn-sm" onclick="window.print()">Print</button>
    </div>

    <h5 class="text-center mb-1">LAPORAN PENDAPATAN PARKIR</h5>
    <p class="text-center mb-3">
        Periode: <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong>
    </p>

    <div class="mb-3">
        <p class="mb-1">Total Transaksi: <strong>{{ $grandTotalTransaksi }}</strong></p>
        <p class="mb-1">Total Kendaraan Masuk: <strong>{{ $grandTotalKendaraan }}</strong></p>
        <p class="mb-1">Total Pendapatan:
            <strong>Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</strong>
        </p>
    </div>

    <h6 class="mt-4">Rekap Harian</h6>
    <table class="table table-bordered table-sm">
        <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 20%;">Tanggal</th>
            <th style="width: 25%;">Jumlah Transaksi</th>
            <th style="width: 25%;">Total Kendaraan</th>
            <th style="width: 25%;">Total Pendapatan</th>
        </tr>
        </thead>
        <tbody>
        @forelse($summary as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->jumlah_transaksi }}</td>
                <td>{{ $row->total_kendaraan }}</td>
                <td>Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada transaksi pada rentang tanggal ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <h6 class="mt-4">Detail Transaksi</h6>
    <table class="table table-bordered table-sm">
        <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 18%;">Waktu Keluar</th>
            <th style="width: 12%;">Plat</th>
            <th style="width: 10%;">Jenis</th>
            <th style="width: 20%;">Area</th>
            <th style="width: 10%;">Durasi (jam)</th>
            <th style="width: 15%;">Biaya</th>
        </tr>
        </thead>
        <tbody>
        @forelse($items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->waktu_keluar }}</td>
                <td>{{ $item->kendaraan->plat_kendaraan ?? '-' }}</td>
                <td>{{ ucfirst($item->kendaraan->jenis_kendaraan ?? '-') }}</td>
                <td>{{ $item->area->nama_area ?? '-' }}</td>
                <td>{{ $item->durasi }}</td>
                <td>Rp {{ number_format($item->biaya_total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada transaksi pada rentang tanggal ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>

