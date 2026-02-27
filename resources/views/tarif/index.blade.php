@extends('layouts.app')

@section('title', 'Manajemen Tarif Parkir')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-white">Manajemen Tarif Parkir</h4>
            <p class="text-white-50 small mb-0">Tarif per area dan jenis kendaraan (hanya admin).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tarif.trash') }}" class="btn btn-outline-light btn-sm">Sampah</a>
            <a href="{{ route('tarif.create') }}" class="btn btn-primary">Tambah Tarif</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-dark">
                    <thead>
                    <tr>
                        <th class="text-white-50">No</th>
                        <th class="text-white-50">Area Parkir</th>
                        <th class="text-white-50">Jenis Kendaraan</th>
                        <th class="text-white-50">Tarif per Jam</th>
                        <th class="text-white-50">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tarif as $index => $item)
                        <tr>
                            <td class="text-white">{{ $index + 1 }}</td>
                            <td class="text-white">{{ $item->area->nama_area ?? '-' }}</td>
                            <td class="text-white">{{ ucfirst($item->jenis_kendaraan) }}</td>
                            <td class="text-white">Rp {{ number_format($item->tarif_per_jam, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('tarif.edit', $item) }}" class="btn btn-warning btn-sm me-1">Ubah</a>
                                <form action="{{ route('tarif.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus tarif {{ $item->area->nama_area ?? '' }} - {{ $item->jenis_kendaraan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-white-50 py-4">Belum ada data tarif. Tambah tarif per area dan jenis kendaraan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

