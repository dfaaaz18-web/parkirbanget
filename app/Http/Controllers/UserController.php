<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('nama_lengkap')->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:tb_user,username'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,petugas,owner'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'status_aktif' => $data['status_aktif'],
        ]);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Membuat user baru: '.$user->username,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:tb_user,username,'.$user->id_user.',id_user'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,petugas,owner'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        $user->nama_lengkap = $data['nama_lengkap'];
        $user->username = $data['username'];
        $user->role = $data['role'];
        $user->status_aktif = $data['status_aktif'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Mengubah user: '.$user->username,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id_user) {
            return back()->with('error', 'Tidak dapat menghapus user yang sedang login.');
        }

        $username = $user->username;
        $user->delete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Soft delete user: '.$username,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    public function trash(): View
    {
        $users = User::onlyTrashed()
            ->orderBy('nama_lengkap')
            ->paginate(10);

        return view('users.trash', compact('users'));
    }

    public function restore(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Restore user: '.$user->username,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('users.trash')->with('success', 'User berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $username = $user->username;
        $user->forceDelete();

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Force delete user: '.$username,
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('users.trash')->with('success', 'User dihapus permanen.');
    }
}

