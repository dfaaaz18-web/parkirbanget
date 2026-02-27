@extends('layouts.app')

@section('title', 'Transaksi Parkir')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="mb-0">Transaksi Parkir</h4>
        <div class="btn-group">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">Transaksi Masuk</a>
            <a href="{{ route('transaksi.keluar.form') }}" class="btn btn-success btn-sm">Transaksi Keluar</a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('transaksi.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label text-white small mb-0">Plat</label>
                    <input type="text" name="plat" class="form-control form-control-sm" placeholder="Plat"
                           value="{{ request('plat') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white small mb-0">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-sm"
                           value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white small mb-0">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control form-control-sm"
                           value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white small mb-0">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="masuk" {{ request('status') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ request('status') === 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
                </div>
            </form>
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
                        <th>Area</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($transaksi as $index => $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $index }}</td>
                            <td>{{ $item->kendaraan->plat_kendaraan ?? '-' }}</td>
                            <td>{{ ucfirst($item->kendaraan->jenis_kendaraan ?? '-') }}</td>
                            <td>{{ $item->area->nama_area ?? '-' }}</td>
                            <td>{{ $item->waktu_masuk }}</td>
                            <td>{{ $item->waktu_keluar ?? '-' }}</td>
                            <td>
                                @if($item->status === 'masuk')
                                    <span class="durasi-realtime text-danger" data-waktu-masuk="{{ $item->waktu_masuk }}">
                                        Menghitung...
                                    </span>
                                @else
                                    {{ $item->durasi }} jam
                                @endif
                            </td>
                            <td>
                                @if($item->biaya_total)
                                    Rp {{ number_format($item->biaya_total, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->status === 'masuk' ? 'warning' : 'success' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('transaksi.show', $item->id_transaksi) }}" class="btn btn-info btn-sm">Detail</a>
                                @if($item->status === 'keluar')
                                    <a href="{{ route('transaksi.struk', ['transaksi' => $item->id_transaksi, 'from' => 'index']) }}" class="btn btn-secondary btn-sm">Struk</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-top">
            {{ $transaksi->links() }}
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            function formatDurasi(menit) {
                if (menit < 60) return menit + ' menit';
                var jam = Math.floor(menit / 60);
                var sisa = menit % 60;
                return jam + ' jam' + (sisa ? ' ' + sisa + ' mnt' : '');
            }
            function updateDurasi() {
                document.querySelectorAll('.durasi-realtime').forEach(function (el) {
                    var masuk = el.getAttribute('data-waktu-masuk');
                    if (!masuk) return;
                    var m = new Date(masuk.replace(' ', 'T'));
                    var now = new Date();
                    var menit = Math.floor((now - m) / 60000);
                    el.textContent = formatDurasi(menit);
                });
            }
            updateDurasi();
            setInterval(updateDurasi, 10000); // setiap 10 detik
        })();
    </script>
    @endpush
@endsection

