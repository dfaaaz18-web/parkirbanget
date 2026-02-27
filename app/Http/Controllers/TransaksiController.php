<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use App\Models\Tarif;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaksi::with(['kendaraan', 'area', 'petugas']);

        // Filter plat nomor (cari di relasi kendaraan)
        $request->whenFilled('plat', function ($plat) use ($query) {
            $query->whereHas('kendaraan', function ($q) use ($plat) {
                $q->where('plat_kendaraan', 'like', '%' . $plat . '%');
            });
        });

        // Filter tanggal (waktu masuk)
        $request->whenFilled('tanggal_mulai', function ($tanggal) use ($query) {
            $query->whereDate('waktu_masuk', '>=', $tanggal);
        });
        $request->whenFilled('tanggal_akhir', function ($tanggal) use ($query) {
            $query->whereDate('waktu_masuk', '<=', $tanggal);
        });

        // Filter status
        $request->whenFilled('status', function ($status) use ($query) {
            $query->where('status', $status);
        });

        $transaksi = $query->orderByDesc('waktu_masuk')->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create(): View
    {
        $areas = AreaParkir::where('status', 'aktif')
            ->withCount(['transaksi as transaksi_aktif_count' => function ($q) {
                $q->where('status', 'masuk');
            }])
            ->get()
            ->filter(function (AreaParkir $area) {
                return $area->transaksi_aktif_count < $area->kapasitas;
            })
            ->sortBy('nama_area')
            ->values();

        return view('transaksi.form_masuk', compact('areas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
            'plat_kendaraan' => ['required', 'string', 'max:20'],
            'warna' => ['nullable', 'string', 'max:50'],
            'pemilik_kendaraan' => ['nullable', 'string', 'max:100'],
            'id_area' => ['required', 'exists:tb_area_parkir,id_area'],
        ]);

        $area = AreaParkir::withCount(['transaksi as transaksi_aktif_count' => function ($q) {
            $q->where('status', 'masuk');
        }])->findOrFail($data['id_area']);

        if ($area->status !== 'aktif') {
            return back()
                ->withInput()
                ->with('error', 'Area parkir yang dipilih tidak aktif.');
        }

        if ($area->transaksi_aktif_count >= $area->kapasitas) {
            return back()
                ->withInput()
                ->with('error', 'Kapasitas area parkir "'.$area->nama_area.'" sudah penuh.');
        }

        $kendaraan = Kendaraan::firstOrCreate(
            ['plat_kendaraan' => $data['plat_kendaraan']],
            [
                'jenis_kendaraan' => $data['jenis_kendaraan'],
                'warna' => $data['warna'] ?? null,
                'pemilik_kendaraan' => $data['pemilik_kendaraan'] ?? null,
            ]
        );

        $transaksi = Transaksi::create([
            'id_kendaraan' => $kendaraan->id_kendaraan,
            'waktu_masuk' => now(),
            'status' => 'masuk',
            'id_user' => auth()->id(),
            'id_area' => $data['id_area'],
        ]);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Transaksi masuk untuk kendaraan '.$kendaraan->plat_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('transaksi.create')
            ->with('success_transaksi_masuk', [
                'id_transaksi' => $transaksi->id_transaksi,
                'plat_kendaraan' => $kendaraan->plat_kendaraan,
                'jenis_kendaraan' => $kendaraan->jenis_kendaraan,
                'nama_area' => $area->nama_area,
                'waktu_masuk' => $transaksi->waktu_masuk,
            ]);
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load(['kendaraan', 'area', 'petugas']);

        return view('transaksi.show', compact('transaksi'));
    }

    public function formKeluar(): View
    {
        return view('transaksi.form_keluar');
    }

    public function prosesKeluar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plat_kendaraan' => ['required', 'string', 'max:20'],
        ]);

        $kendaraan = Kendaraan::where('plat_kendaraan', $data['plat_kendaraan'])->first();

        if (!$kendaraan) {
            return back()->with('error', 'Kendaraan dengan plat tersebut tidak ditemukan.');
        }

        $transaksi = Transaksi::where('id_kendaraan', $kendaraan->id_kendaraan)
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->first();

        if (!$transaksi) {
            return back()->with('error', 'Tidak ada transaksi aktif untuk kendaraan ini.');
        }

        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $waktuKeluar = now();

        $durasiJam = (int) ceil($waktuMasuk->diffInMinutes($waktuKeluar) / 60);
        if ($durasiJam < 1) {
            $durasiJam = 1;
        }

        $tarif = Tarif::where('id_area', $transaksi->id_area)
            ->where('jenis_kendaraan', $kendaraan->jenis_kendaraan)
            ->first();
        $tarifPerJam = $tarif?->tarif_per_jam ?? 0;

        $biayaTotal = $durasiJam * $tarifPerJam;

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'status' => 'keluar',
        ]);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Transaksi keluar untuk kendaraan '.$kendaraan->plat_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('transaksi.struk', [
                'transaksi' => $transaksi->id_transaksi,
                'from' => 'keluar',
            ])
            ->with('success', 'Transaksi keluar berhasil diproses.');
    }

    public function struk(Request $request, Transaksi $transaksi): View
    {
        $transaksi->load(['kendaraan', 'area', 'petugas']);

        $from = $request->query('from', 'index');

        $backRoute = $from === 'keluar'
            ? route('transaksi.keluar.form')
            : route('transaksi.index');

        $tarifPerJam = null;
        if ($transaksi->durasi && $transaksi->biaya_total !== null) {
            $tarifPerJam = $transaksi->biaya_total / $transaksi->durasi;
        }

        return view('transaksi.struk', compact('transaksi', 'backRoute', 'tarifPerJam'));
    }
}

