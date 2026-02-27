<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; }
        .struk-container {
            max-width: 420px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .struk-container { box-shadow: none; margin: 0; border-radius: 0; }
        }
    </style>
</head>
<body>
<div class="struk-container">
    <h5 class="text-center mb-1">STRUK PARKIR</h5>
    <p class="text-center mb-3">Aplikasi Parkir</p>
    <hr>
    <p class="mb-1">No Transaksi: <strong>{{ $transaksi->id_transaksi }}</strong></p>
    <p class="mb-1">Plat: <strong>{{ $transaksi->kendaraan->plat_kendaraan ?? '-' }}</strong></p>
    <p class="mb-1">Jenis: {{ ucfirst($transaksi->kendaraan->jenis_kendaraan ?? '-') }}</p>
    <p class="mb-1">Area: {{ $transaksi->area->nama_area ?? '-' }}</p>
    <hr>
    <p class="mb-1">Masuk: {{ $transaksi->waktu_masuk }}</p>
    <p class="mb-1">Keluar: {{ $transaksi->waktu_keluar }}</p>
    <p class="mb-1">Durasi: {{ $transaksi->durasi }} jam</p>
    <p class="mb-1">Tarif per Jam:
        @if(!is_null($tarifPerJam))
            <strong>Rp {{ number_format($tarifPerJam, 0, ',', '.') }}</strong>
        @else
            -
        @endif
    </p>
    <p class="mb-1">Biaya:
        <strong>Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</strong>
    </p>
    <p class="mb-1">Petugas: {{ $transaksi->petugas->nama_lengkap ?? '-' }}</p>
    <hr>
    <p class="text-center mb-1">Terima kasih</p>
    <p class="text-center mb-3">Silakan simpan struk ini</p>

    <div class="text-center no-print">
        <button class="btn btn-primary btn-sm" onclick="window.print()">Cetak Struk</button>
        <a class="btn btn-secondary btn-sm" href="{{ $backRoute }}">Kembali</a>
    </div>
</div>
</body>
</html>

