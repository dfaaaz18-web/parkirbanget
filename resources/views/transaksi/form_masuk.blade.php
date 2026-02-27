@extends('layouts.app')

@section('title', 'Transaksi Masuk')

@section('content')
    <h4 class="mb-3">Transaksi Masuk</h4>

    @if(session('success_transaksi_masuk'))
        @php($info = session('success_transaksi_masuk'))
        <div class="alert alert-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>Transaksi masuk berhasil disimpan.</strong><br>
                    No: {{ $info['id_transaksi'] }} |
                    Plat: {{ $info['plat_kendaraan'] }} |
                    Jenis: {{ ucfirst($info['jenis_kendaraan']) }} |
                    Area: {{ $info['nama_area'] }} |
                    Waktu Masuk: {{ $info['waktu_masuk'] }}
                </div>
                <a href="{{ route('transaksi.create') }}" class="btn btn-light btn-sm">
                    Kembali ke Transaksi Masuk
                </a>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <h6>Data Kendaraan</h6>
                        <div class="mb-3">
                            <label class="form-label text-white">Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" class="form-select" required>
                                <option value="motor" {{ old('jenis_kendaraan') === 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="mobil" {{ old('jenis_kendaraan') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Plat Kendaraan</label>
                            <input type="text" name="plat_kendaraan" class="form-control"
                                   value="{{ old('plat_kendaraan') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Warna</label>
                            <input type="text" name="warna" class="form-control" value="{{ old('warna') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Pemilik Kendaraan</label>
                            <input type="text" name="pemilik_kendaraan" class="form-control"
                                   value="{{ old('pemilik_kendaraan') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Data Parkir</h6>
                        <div class="mb-3">
                            <label class="form-label text-white">Area Parkir</label>
                            <select name="id_area" class="form-select" required>
                                <option value="">-- Pilih Area --</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id_area }}" {{ old('id_area') == $area->id_area ? 'selected' : '' }}>
                                        {{ $area->nama_area }}
                                        (Terisi: {{ $area->transaksi_aktif_count ?? $area->terisi }}/{{ $area->kapasitas }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-warning ">
                            - Hanya area dengan kapasitas tersisa yang ditampilkan.<br>
                            - Waktu masuk akan otomatis diisi dengan waktu saat ini.
                        </p>
                    </div>
                </div>

                <button class="btn btn-primary" type="submit">Simpan Transaksi</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali ke Daftar Transaksi</a>
            </form>
        </div>
    </div>
@endsection

