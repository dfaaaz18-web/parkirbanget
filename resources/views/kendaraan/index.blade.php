@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 text-white">Data Kendaraan</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('kendaraan.trash') }}" class="btn btn-outline-light btn-sm">Sampah</a>
            <a href="{{ route('kendaraan.create') }}" class="btn btn-primary btn-sm">Tambah Kendaraan</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat</th>
                        <th>Jenis</th>
                        <th>Warna</th>
                        <th>Pemilik</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($kendaraan as $index => $item)
                        <tr>
                            <td>{{ $kendaraan->firstItem() + $index }}</td>
                            <td>{{ $item->plat_kendaraan }}</td>
                            <td>{{ ucfirst($item->jenis_kendaraan) }}</td>
                            <td>{{ $item->warna }}</td>
                            <td>{{ $item->pemilik_kendaraan }}</td>
                            <td>
                                <a href="{{ route('kendaraan.edit', $item->id_kendaraan) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('kendaraan.destroy', $item->id_kendaraan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-dark-50 py-4">Belum ada data kendaraan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            {{ $kendaraan->links() }}
        </div>
    </div>
@endsection

