<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalUser = User::count();
            $totalArea = AreaParkir::count();
            $totalKendaraanHariIni = Transaksi::whereDate('waktu_masuk', now()->toDateString())->count();
            $totalPemasukanHarian = Transaksi::where('status', 'keluar')
                ->whereDate('waktu_keluar', now()->toDateString())
                ->sum('biaya_total');
            $kendaraanMasihParkir = Transaksi::where('status', 'masuk')->count();
            // Grafik: 7 hari terakhir jumlah transaksi keluar per hari
            $chartLabels = [];
            $chartData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $chartLabels[] = $date->format('d/m');
                $chartData[] = Transaksi::where('status', 'keluar')
                    ->whereDate('waktu_keluar', $date->toDateString())
                    ->count();
            }
            $parkirTerlaluLama = Transaksi::where('status', 'masuk')
                ->where('waktu_masuk', '<', now()->subHours(8))
                ->count();

            return view('dashboard.admin', compact(
                'user', 'totalUser', 'totalArea', 'totalKendaraanHariIni', 'totalPemasukanHarian',
                'kendaraanMasihParkir', 'chartLabels', 'chartData', 'parkirTerlaluLama'
            ));
        }

        if ($user->role === 'petugas') {
            $transaksiAktif = Transaksi::where('status', 'masuk')->count();
            $transaksiSelesaiHariIni = Transaksi::where('status', 'keluar')
                ->whereDate('waktu_keluar', now()->toDateString())
                ->count();
            $parkirTerlaluLama = Transaksi::where('status', 'masuk')
                ->where('waktu_masuk', '<', now()->subHours(8))
                ->count();

            return view('dashboard.petugas', compact('user', 'transaksiAktif', 'transaksiSelesaiHariIni', 'parkirTerlaluLama'));
        }

        // role owner
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $baseQuery = Transaksi::where('status', 'keluar')
            ->whereDate('waktu_keluar', '>=', $startDate)
            ->whereDate('waktu_keluar', '<=', $endDate);

        $totalTransaksi = (clone $baseQuery)->count();
        $totalPendapatan = (clone $baseQuery)->sum('biaya_total');

        // Grafik pendapatan per hari pada rentang tanggal
        $chartRows = (clone $baseQuery)
            ->selectRaw('DATE(waktu_keluar) as tanggal, SUM(biaya_total) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $chartLabels = $chartRows->map(function ($row) {
            return date('d/m', strtotime($row->tanggal));
        })->toArray();

        $chartData = $chartRows->pluck('total')->toArray();

        return view('dashboard.owner', compact(
            'user',
            'startDate',
            'endDate',
            'totalTransaksi',
            'totalPendapatan',
            'chartLabels',
            'chartData'
        ));
    }
}

