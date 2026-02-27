<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 1) Cek username ada atau tidak
        $user = User::where('username', $credentials['username'])->first();

        // 2) Jika user tidak ada atau password salah → pesan umum
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->withInput($request->only('username'));
        }

        // 3) Jika username & password benar tapi akun tidak aktif
        if (!(bool) $user->status_aktif) {
            return back()
                ->withErrors(['username' => 'Akun tidak aktif.'])
                ->withInput($request->only('username'));
        }

        // 4) Semua valid → login (tanpa remember me agar tidak tersimpan)
        Auth::login($user, false);

        $request->session()->regenerate();

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Login ke sistem',
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            LogAktivitas::create([
                'id_user' => Auth::id(),
                'aktivitas' => 'Logout dari sistem',
                'waktu_aktivitas' => now(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Opsional: seeder user admin pertama kali via form sederhana.
     * Bisa dihapus jika Anda lebih suka pakai seeder artisan.
     */
    public function createFirstAdmin(): View|RedirectResponse
    {
        if (User::where('role', 'admin')->exists()) {
            return redirect()->route('login');
        }

        return view('auth.first-admin');
    }

    public function storeFirstAdmin(Request $request): RedirectResponse
    {
        if (User::where('role', 'admin')->exists()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:tb_user,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'status_aktif' => 1,
        ]);

        LogAktivitas::create([
            'id_user' => $user->id_user,
            'aktivitas' => 'Membuat admin pertama kali',
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Admin pertama berhasil dibuat, silakan login.');
    }
}

