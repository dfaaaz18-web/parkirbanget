@extends('layouts.app')

@section('title', 'Tarif Parkir - Sampah')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-white">Tarif Parkir (Sampah)</h4>
            <p class="text-white-50 small mb-0">Tarif yang sudah dihapus (soft delete). Admin bisa restore atau hapus permanen.</p>
        </div>
        <a href="{{ route('tarif.index') }}" class="btn btn-outline-light btn-sm">Kembali ke Daftar</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Area Parkir</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif per Jam</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tarif as $index => $item)
                        <tr>
                            <td>{{ $tarif->firstItem() + $index }}</td>
                            <td>{{ $item->area->nama_area ?? '-' }}</td>
                            <td>{{ ucfirst($item->jenis_kendaraan) }}</td>
                            <td>Rp {{ number_format($item->tarif_per_jam, 0, ',', '.') }}</td>
                            <td>{{ $item->deleted_at }}</td>
                            <td>
                                <form action="{{ route('tarif.restore', $item->id_tarif) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                </form>
                                <form action="{{ route('tarif.force-delete', $item->id_tarif) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus permanen tarif ini? Data tidak bisa dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-white-50 py-4">Tidak ada tarif di sampah.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            {{ $tarif->links() }}
        </div>
    </div>
@endsection

