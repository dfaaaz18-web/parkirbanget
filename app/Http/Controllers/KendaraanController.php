<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KendaraanController extends Controller
{
    public function index(): View
    {
        $kendaraan = Kendaraan::orderBy('plat_kendaraan')->paginate(10);

        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create(): View
    {
        return view('kendaraan.form', ['kendaraan' => new Kendaraan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
            'plat_kendaraan' => ['required', 'string', 'max:20'],
            'warna' => ['nullable', 'string', 'max:50'],
            'pemilik_kendaraan' => ['nullable', 'string', 'max:100'],
        ]);

        $kendaraan = Kendaraan::create($data);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Menambah data kendaraan: '.$kendaraan->plat_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan): View
    {
        return view('kendaraan.form', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan): RedirectResponse
    {
        $data = $request->validate([
            'jenis_kendaraan' => ['required', 'in:motor,mobil'],
            'plat_kendaraan' => ['required', 'string', 'max:20'],
            'warna' => ['nullable', 'string', 'max:50'],
            'pemilik_kendaraan' => ['nullable', 'string', 'max:100'],
        ]);

        $kendaraan->update($data);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Mengubah data kendaraan: '.$kendaraan->plat_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan): RedirectResponse
    {
        if ($kendaraan->transaksi()->where('status', 'masuk')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus kendaraan yang masih memiliki transaksi aktif.');
        }

        $plat = $kendaraan->plat_kendaraan;
        $kendaraan->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Soft delete kendaraan: '.$plat,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus (soft delete).');
    }

    public function trash(): View
    {
        $kendaraan = Kendaraan::onlyTrashed()
            ->orderBy('plat_kendaraan')
            ->paginate(10);

        return view('kendaraan.trash', compact('kendaraan'));
    }

    public function restore(int $id): RedirectResponse
    {
        $kendaraan = Kendaraan::onlyTrashed()->findOrFail($id);
        $kendaraan->restore();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Restore kendaraan: '.$kendaraan->plat_kendaraan,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('kendaraan.trash')->with('success', 'Data kendaraan berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $kendaraan = Kendaraan::onlyTrashed()->findOrFail($id);

        if ($kendaraan->transaksi()->where('status', 'masuk')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus permanen kendaraan yang masih memiliki transaksi aktif.');
        }

        $plat = $kendaraan->plat_kendaraan;
        $kendaraan->forceDelete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Force delete kendaraan: '.$plat,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('kendaraan.trash')->with('success', 'Data kendaraan dihapus permanen.');
    }
}

