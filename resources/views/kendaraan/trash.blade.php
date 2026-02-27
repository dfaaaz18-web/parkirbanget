@extends('layouts.app')

@section('title', 'Data Kendaraan - Sampah')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-white">Data Kendaraan (Sampah)</h4>
            <p class="text-white-50 small mb-0">Kendaraan yang sudah dihapus (soft delete). Admin bisa restore atau hapus permanen.</p>
        </div>
        <a href="{{ route('kendaraan.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Daftar</a>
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
                        <th>Dihapus Pada</th>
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
                            <td>{{ $item->deleted_at }}</td>
                            <td>
                                <form action="{{ route('kendaraan.restore', $item->id_kendaraan) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                </form>
                                <form action="{{ route('kendaraan.force-delete', $item->id_kendaraan) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus permanen kendaraan ini? Data tidak bisa dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-white-50 py-4">Tidak ada kendaraan di sampah.</td>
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

