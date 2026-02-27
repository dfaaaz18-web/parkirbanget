@extends('layouts.app')

@section('title', 'Area Parkir')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 text-white">Area Parkir</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('area.trash') }}" class="btn btn-outline-light btn-sm">Sampah</a>
            <a href="{{ route('area.create') }}" class="btn btn-primary btn-sm">Tambah Area</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($areas as $index => $area)
                        <tr>
                            <td>{{ $areas->firstItem() + $index }}</td>
                            <td>{{ $area->nama_area }}</td>
                            <td>{{ $area->kapasitas }}</td>
                            <td>
                                <span class="badge bg-{{ $area->status === 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($area->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('area.edit', $area->id_area) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('area.destroy', $area->id_area) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus area ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-white-50 py-4">Belum ada data area parkir.</td>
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

