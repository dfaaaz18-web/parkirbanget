@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <h4 class="mb-3">Detail Transaksi</h4>

    <div class="card mb-3">
        <div class="card-body">
            <h6>Data Kendaraan</h6>
            <p class="mb-1">Plat: <strong>{{ $transaksi->kendaraan->plat_kendaraan ?? '-' }}</strong></p>
            <p class="mb-1">Jenis: {{ ucfirst($transaksi->kendaraan->jenis_kendaraan ?? '-') }}</p>
            <p class="mb-1">Warna: {{ $transaksi->kendaraan->warna ?? '-' }}</p>
            <p class="mb-1">Pemilik: {{ $transaksi->kendaraan->pemilik_kendaraan ?? '-' }}</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h6>Data Parkir</h6>
            <p class="mb-1">Area: {{ $transaksi->area->nama_area ?? '-' }}</p>
            <p class="mb-1">Waktu Masuk: {{ $transaksi->waktu_masuk }}</p>
            <p class="mb-1">Waktu Keluar: {{ $transaksi->waktu_keluar ?? '-' }}</p>
            <p class="mb-1">Durasi: {{ $transaksi->durasi ? $transaksi->durasi.' jam' : '-' }}</p>
            <p class="mb-1">Biaya Total:
                @if($transaksi->biaya_total)
                    <strong>Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</strong>
                @else
                    -
                @endif
            </p>
            <p class="mb-1">Status:
                <span class="badge bg-{{ $transaksi->status === 'masuk' ? 'warning' : 'success' }}">
                    {{ ucfirst($transaksi->status) }}
                </span>
            </p>
            <p class="mb-1">Petugas: {{ $transaksi->petugas->nama_lengkap ?? '-' }}</p>
        </div>
    </div>

    @if($transaksi->status === 'keluar')
        <a href="{{ route('transaksi.struk', $transaksi->id_transaksi) }}" class="btn btn-secondary">Lihat Struk</a>
    @endif
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

