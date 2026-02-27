@extends('layouts.app')

@section('title', 'Area Parkir - Sampah')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-white">Area Parkir (Sampah)</h4>
            <p class="text-white-50 small mb-0">Data area yang sudah dihapus (soft delete). Admin bisa restore atau hapus permanen.</p>
        </div>
        <a href="{{ route('area.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Daftar</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($areas as $index => $area)
                        <tr>
                            <td>{{ $areas->firstItem() + $index }}</td>
                            <td>{{ $area->nama_area }}</td>
                            <td>{{ $area->kapasitas }}</td>
                            <td>{{ $area->deleted_at }}</td>
                            <td>
                                <form action="{{ route('area.restore', $area->id_area) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                </form>
                                <form action="{{ route('area.force-delete', $area->id_area) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus permanen area ini? Data tidak bisa dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-white-50 py-4">Tidak ada area di sampah.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            {{ $areas->links() }}
        </div>
    </div>
@endsection

