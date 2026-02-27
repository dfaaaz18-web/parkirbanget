@extends('layouts.app')

@section('title', $tarif->exists ? 'Ubah Tarif' : 'Tambah Tarif')

@section('content')
    <h4 class="mb-2 text-white">{{ $tarif->exists ? 'Ubah Tarif' : 'Tambah Tarif' }}</h4>
    <p class="text-white-50 small mb-3">Tarif digunakan otomatis saat transaksi keluar berdasarkan area dan jenis kendaraan.</p>

    <div class="card">
        <div class="card-body">
            <form action="{{ $tarif->exists ? route('tarif.update', $tarif) : route('tarif.store') }}" method="POST">
                @csrf
                @if($tarif->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label text-white">Area Parkir</label>
                    <select name="id_area" class="form-select" required>
                        <option value="">-- Pilih Area --</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id_area }}" {{ old('id_area', $tarif->id_area) == $area->id_area ? 'selected' : '' }}>
                                {{ $area->nama_area }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_area')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-white">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan" class="form-select" required>
                        <option value="motor" {{ old('jenis_kendaraan', $tarif->jenis_kendaraan) === 'motor' ? 'selected' : '' }}>Motor</option>
                        <option value="mobil" {{ old('jenis_kendaraan', $tarif->jenis_kendaraan) === 'mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                    @error('jenis_kendaraan')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-white">Tarif per Jam (Rp)</label>
                    <input type="number" name="tarif_per_jam" class="form-control" min="0" step="500"
                           value="{{ old('tarif_per_jam', $tarif->tarif_per_jam) }}" required>
                    @error('tarif_per_jam')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('tarif.index') }}" class="btn btn-outline-secondary text-white">Kembali</a>
            </form>
        </div>
    </div>
@endsection

