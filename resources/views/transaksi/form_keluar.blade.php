@extends('layouts.app')

@section('title', 'Transaksi Keluar')

@section('content')
    <h4 class="mb-3">Transaksi Keluar</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('transaksi.keluar.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-white">Plat Kendaraan</label>
                    <input type="text" name="plat_kendaraan" class="form-control"
                           value="{{ old('plat_kendaraan') }}" required>
                </div>
                <button class="btn btn-success" type="submit">Proses Keluar</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

