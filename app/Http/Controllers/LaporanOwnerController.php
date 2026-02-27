<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class LaporanOwnerController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        if (!$startDate || !$endDate) {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->toDateString();
        }

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $baseQuery = Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        $summary = (clone $baseQuery)
            ->selectRaw('DATE(waktu_keluar) as tanggal')
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('COUNT(DISTINCT id_kendaraan) as total_kendaraan')
            ->selectRaw('SUM(biaya_total) as total_pendapatan')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $grandTotalTransaksi = $summary->sum('jumlah_transaksi');
        $grandTotalKendaraan = $summary->sum('total_kendaraan');
        $grandTotalPendapatan = $summary->sum('total_pendapatan');

        return view('laporan.owner', compact(
            'summary',
            'startDate',
            'endDate',
            'grandTotalTransaksi',
            'grandTotalKendaraan',
            'grandTotalPendapatan'
        ));
    }

    public function print(Request $request): View
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $baseQuery = Transaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        $summary = (clone $baseQuery)
            ->selectRaw('DATE(waktu_keluar) as tanggal')
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('COUNT(DISTINCT id_kendaraan) as total_kendaraan')
            ->selectRaw('SUM(biaya_total) as total_pendapatan')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $grandTotalTransaksi = $summary->sum('jumlah_transaksi');
        $grandTotalKendaraan = $summary->sum('total_kendaraan');
        $grandTotalPendapatan = $summary->sum('total_pendapatan');

        $items = (clone $baseQuery)
            ->with(['kendaraan', 'area'])
            ->orderBy('waktu_keluar')
            ->get();

        return view('laporan.owner_print', compact(
            'summary',
            'items',
            'startDate',
            'endDate',
            'grandTotalTransaksi',
            'grandTotalKendaraan',
            'grandTotalPendapatan'
        ));
    }

    /**
     * Export laporan ke Excel (CSV) berdasarkan rentang tanggal.
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $items = Transaksi::with(['kendaraan', 'area'])
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('waktu_keluar')
            ->get();

        $filename = 'laporan_parkir_' . $startDate . '_' . $endDate . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Waktu Keluar', 'Plat', 'Jenis', 'Area', 'Durasi (jam)', 'Biaya Total']);
            foreach ($items as $i => $row) {
                fputcsv($file, [
                    $i + 1,
                    $row->waktu_keluar,
                    $row->kendaraan->plat_kendaraan ?? '-',
                    $row->kendaraan->jenis_kendaraan ?? '-',
                    $row->area->nama_area ?? '-',
                    $row->durasi,
                    $row->biaya_total,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export laporan ke PDF (halaman print-friendly, user bisa Save as PDF).
     */
    public function exportPdf(Request $request): View
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $items = Transaksi::with(['kendaraan', 'area'])
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('waktu_keluar')
            ->get();

        $totalPendapatan = $items->sum('biaya_total');

        return view('laporan.owner_pdf', compact('items', 'startDate', 'endDate', 'totalPendapatan'));
    }
}

