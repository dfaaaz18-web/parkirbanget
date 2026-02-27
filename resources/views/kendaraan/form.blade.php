@extends('layouts.app')

@section('title', $kendaraan->exists ? 'Edit Kendaraan' : 'Tambah Kendaraan')

@section('content')
    <h4 class="mb-3">{{ $kendaraan->exists ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ $kendaraan->exists ? route('kendaraan.update', $kendaraan->id_kendaraan) : route('kendaraan.store') }}" method="POST">
                @csrf
                @if($kendaraan->exists)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan" class="form-select" required>
                        <option value="motor" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) === 'motor' ? 'selected' : '' }}>Motor</option>
                        <option value="mobil" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) === 'mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Plat Kendaraan</label>
                    <input type="text" name="plat_kendaraan" class="form-control"
                           value="{{ old('plat_kendaraan', $kendaraan->plat_kendaraan) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" class="form-control"
                           value="{{ old('warna', $kendaraan->warna) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pemilik Kendaraan</label>
                    <input type="text" name="pemilik_kendaraan" class="form-control"
                           value="{{ old('pemilik_kendaraan', $kendaraan->pemilik_kendaraan) }}">
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

