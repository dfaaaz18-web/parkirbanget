@extends('layouts.app')

@section('title', 'Laporan Pendapatan Owner')

@section('content')
    <h4 class="mb-3">Laporan Pendapatan Parkir</h4>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label text-white">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label text-white">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2 flex-wrap">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a href="{{ route('laporan.owner.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               target="_blank" class="btn btn-outline-info btn-sm">Print</a>
            <a href="{{ route('laporan.owner.export.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="btn btn-outline-success btn-sm">Export Excel (CSV)</a>
            <a href="{{ route('laporan.owner.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               target="_blank" class="btn btn-outline-danger btn-sm">Export PDF</a>
        </div>
    </form>

    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-1">Periode:
                <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong>
            </p>
            <p class="mb-1">Total Hari Aktif: <strong>{{ $summary->count() }}</strong></p>
            <p class="mb-1">Total Transaksi: <strong>{{ $grandTotalTransaksi }}</strong></p>
            <p class="mb-1">Total Kendaraan Masuk: <strong>{{ $grandTotalKendaraan }}</strong></p>
            <p class="mb-0">Total Pendapatan:
                <strong>Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</strong>
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Kendaraan</th>
                        <th>Total Pendapatan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($summary as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row->tanggal }}</td>
                            <td>{{ $row->jumlah_transaksi }}</td>
                            <td>{{ $row->total_kendaraan }}</td>
                            <td>Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

