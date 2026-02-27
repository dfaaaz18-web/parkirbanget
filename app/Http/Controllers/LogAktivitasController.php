<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function index(): View
    {
        $query = LogAktivitas::with('user')->orderByDesc('waktu_aktivitas');
        if (auth()->user()->role === 'petugas') {
            $query->where('id_user', auth()->id());
        }
        $logs = $query->paginate(20);

        return view('log.index', compact('logs'));
    }
}

