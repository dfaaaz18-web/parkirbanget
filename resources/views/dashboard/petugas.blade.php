@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
    @if(isset($parkirTerlaluLama) && $parkirTerlaluLama > 0)
        <div class="alert alert-warning mb-3">
            <strong>Notifikasi:</strong> Ada <strong>{{ $parkirTerlaluLama }}</strong> kendaraan yang sudah parkir lebih dari 8 jam. Silakan cek di daftar transaksi.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Kendaraan Sedang Parkir</h6>
                    <h3 class="text-white mb-0">{{ $transaksiAktif }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Transaksi Selesai Hari Ini</h6>
                    <h3 class="text-white mb-0">{{ $transaksiSelesaiHariIni }}</h3>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('transaksi.create') }}" class="btn btn-primary me-2">Transaksi Masuk Baru</a>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-light">Daftar Transaksi</a>
@endsection

