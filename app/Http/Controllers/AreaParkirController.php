<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AreaParkirController extends Controller
{
    public function index(): View
    {
        $areas = AreaParkir::orderBy('nama_area')->paginate(10);

        return view('area.index', compact('areas'));
    }

    public function create(): View
    {
        return view('area.form', ['area' => new AreaParkir()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_area' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $area = AreaParkir::create($data);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Menambah area parkir: '.$area->nama_area,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil ditambahkan.');
    }

    public function edit(AreaParkir $area): View
    {
        return view('area.form', compact('area'));
    }

    public function update(Request $request, AreaParkir $area): RedirectResponse
    {
        $data = $request->validate([
            'nama_area' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $area->update($data);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Mengubah area parkir: '.$area->nama_area,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil diperbarui.');
    }

    public function destroy(AreaParkir $area): RedirectResponse
    {
        $nama = $area->nama_area;
        $area->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Soft delete area parkir: '.$nama,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil dihapus.');
    }

    public function trash(): View
    {
        $areas = AreaParkir::onlyTrashed()
            ->orderBy('nama_area')
            ->paginate(10);

        return view('area.trash', compact('areas'));
    }

    public function restore(int $id): RedirectResponse
    {
        $area = AreaParkir::onlyTrashed()->findOrFail($id);
        $area->restore();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Restore area parkir: '.$area->nama_area,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.trash')->with('success', 'Area parkir berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $area = AreaParkir::onlyTrashed()->findOrFail($id);
        $nama = $area->nama_area;
        $area->forceDelete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Force delete area parkir: '.$nama,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('area.trash')->with('success', 'Area parkir dihapus permanen.');
    }
}

