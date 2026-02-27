@extends('layouts.app')

@section('title', $area->exists ? 'Edit Area Parkir' : 'Tambah Area Parkir')

@section('content')
    <h4 class="mb-3">{{ $area->exists ? 'Edit Area Parkir' : 'Tambah Area Parkir' }}</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ $area->exists ? route('area.update', $area->id_area) : route('area.store') }}" method="POST">
                @csrf
                @if($area->exists)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label">Nama Area</label>
                    <input type="text" name="nama_area" class="form-control"
                           value="{{ old('nama_area', $area->nama_area) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" min="1"
                           value="{{ old('kapasitas', $area->kapasitas) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', $area->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $area->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('area.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

