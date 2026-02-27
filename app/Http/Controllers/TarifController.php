<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use App\Models\Tarif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TarifController extends Controller
{
    public function index(): View
    {
        $tarif = Tarif::with('area')
            ->orderBy('id_area')
            ->orderBy('jenis_kendaraan')
            ->get();

        return view('tarif.index', compact('tarif'));
    }

    public function create(): View
    {
        $areas = AreaParkir::orderBy('nama_area')->get();
        return view('tarif.form', ['tarif' => new Tarif(), 'areas' => $areas]);
    }

    public function edit(Tarif $tarif): View
    {
        $tarif->load('area');
        $areas = AreaParkir::orderBy('nama_area')->get();
        return view('tarif.form', compact('tarif', 'areas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_area' => ['required', 'exists:tb_area_parkir,id_area'],
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
            'tarif_per_jam' => ['required', 'numeric', 'min:0'],
        ], [], [
            'id_area' => 'Area parkir',
            'jenis_kendaraan' => 'Jenis kendaraan',
            'tarif_per_jam' => 'Tarif per jam',
        ]);

        $exists = Tarif::where('id_area', $data['id_area'])
            ->where('jenis_kendaraan', $data['jenis_kendaraan'])
            ->exists();
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['jenis_kendaraan' => 'Tarif untuk area dan jenis kendaraan ini sudah ada.']);
        }

        $tarif = Tarif::create($data);
        $area = $tarif->area;

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Menambah tarif parkir: '.($area ? $area->nama_area : '').' - '.ucfirst($tarif->jenis_kendaraan),
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function update(Request $request, Tarif $tarif): RedirectResponse
    {
        $data = $request->validate([
            'id_area' => ['required', 'exists:tb_area_parkir,id_area'],
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
            'tarif_per_jam' => ['required', 'numeric', 'min:0'],
        ], [], [
            'id_area' => 'Area parkir',
            'jenis_kendaraan' => 'Jenis kendaraan',
            'tarif_per_jam' => 'Tarif per jam',
        ]);

        $exists = Tarif::where('id_area', $data['id_area'])
            ->where('jenis_kendaraan', $data['jenis_kendaraan'])
            ->where('id_tarif', '!=', $tarif->id_tarif)
            ->exists();
        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['jenis_kendaraan' => 'Tarif untuk area dan jenis kendaraan ini sudah ada.']);
        }

        $tarif->id_area = $data['id_area'];
        $tarif->jenis_kendaraan = $data['jenis_kendaraan'];
        $tarif->tarif_per_jam = $data['tarif_per_jam'];
        $tarif->save();
        $area = $tarif->area;

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Mengubah tarif parkir: '.($area ? $area->nama_area : '').' - '.ucfirst($tarif->jenis_kendaraan),
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Tarif $tarif): RedirectResponse
    {
        $area = $tarif->area;
        $label = ($area ? $area->nama_area : '').' - '.ucfirst($tarif->jenis_kendaraan);
        $tarif->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Soft delete tarif parkir: '.$label,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil dihapus (soft delete).');
    }

    public function trash(): View
    {
        $tarif = Tarif::onlyTrashed()
            ->with('area')
            ->orderBy('id_area')
            ->orderBy('jenis_kendaraan')
            ->paginate(10);

        return view('tarif.trash', compact('tarif'));
    }

    public function restore(int $id): RedirectResponse
    {
        $tarif = Tarif::onlyTrashed()->findOrFail($id);
        $tarif->restore();
        $area = $tarif->area;

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Restore tarif parkir: '.($area ? $area->nama_area : '').' - '.ucfirst($tarif->jenis_kendaraan),
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.trash')->with('success', 'Tarif berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $tarif = Tarif::onlyTrashed()->findOrFail($id);
        $area = $tarif->area;
        $label = ($area ? $area->nama_area : '').' - '.ucfirst($tarif->jenis_kendaraan);
        $tarif->forceDelete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Force delete tarif parkir: '.$label,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('tarif.trash')->with('success', 'Tarif dihapus permanen.');
    }
}

