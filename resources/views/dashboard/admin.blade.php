@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @if(isset($parkirTerlaluLama) && $parkirTerlaluLama > 0)
        <div class="alert alert-warning mb-3">
            <strong>Notifikasi:</strong> Ada <strong>{{ $parkirTerlaluLama }}</strong> kendaraan yang sudah parkir lebih dari 8 jam. Cek menu Transaksi Parkir.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Total User</h6>
                    <h3 class="text-white mb-0">{{ $totalUser }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Area Parkir</h6>
                    <h3 class="text-white mb-0">{{ $totalArea }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Kendaraan Hari Ini</h6>
                    <h3 class="text-white mb-0">{{ $totalKendaraanHariIni }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Pemasukan Harian</h6>
                    <h3 class="text-white mb-0">Rp {{ number_format($totalPemasukanHarian, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase">Masih Parkir</h6>
                    <h3 class="text-white mb-0">{{ $kendaraanMasihParkir }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="text-white mb-3">Grafik Transaksi (7 Hari Terakhir)</h6>
            <canvas id="chartTransaksi" height="120"></canvas>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            var ctx = document.getElementById('chartTransaksi');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [{
                        label: 'Transaksi Keluar',
                        data: @json($chartData ?? []),
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(168, 85, 247, 0.8)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { labels: { color: '#e5e7eb' } } },
                    scales: {
                        y: { beginAtZero: true, ticks: { color: '#9ca3af' }, grid: { color: 'rgba(148,163,184,0.2)' } },
                        x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(148,163,184,0.2)' } }
                    }
                }
            });
        })();
    </script>
    @endpush
@endsection

