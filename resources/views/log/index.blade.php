@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <h4 class="mb-2 text-white">Log Aktivitas</h4>
    @if(auth()->user()->role === 'petugas')
        <p class="text-white-50 small mb-3">Menampilkan aktivitas Anda.</p>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-light mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $nomorAwal = $logs->firstItem() ?? 1;
                    @endphp
                    @forelse($logs as $index => $log)
                        <tr>
                            <td>{{ $nomorAwal + $index }}</td>
                            <td>{{ $log->waktu_aktivitas }}</td>
                            <td>{{ $log->user->nama_lengkap ?? '-' }}</td>
                            <td>{{ $log->aktivitas }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-white-50">Belum ada log aktivitas.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-0">{{ $logs->links() }}</div>
    </div>
@endsection

