@extends('layouts.app')

@section('title', $user->exists ? 'Edit User' : 'Tambah User')

@section('content')
    <h4 class="mb-2 text-white">{{ $user->exists ? 'Edit User' : 'Tambah User' }}</h4>
    

    <div class="card">
        <div class="card-body">
            <form action="{{ $user->exists ? route('users.update', $user->id_user) : route('users.store') }}" method="POST">
                @csrf
                @if($user->exists)
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label text-white">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control"
                           value="{{ $user->exists ? old('nama_lengkap', $user->nama_lengkap) : old('nama_lengkap') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Username</label>
                    <input type="text" name="username" class="form-control"
                           value="{{ $user->exists ? old('username', $user->username) : old('username') }}"
                           {{ !$user->exists ? 'autocomplete="off"' : '' }} required placeholder="Untuk login (unik)">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
                    <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} minlength="8"
                           placeholder="{{ $user->exists ? 'Kosongkan jika tidak ubah' : 'Min. 8 karakter untuk login' }}"
                           autocomplete="new-password">
                    <div class="form-text text-white">Minimal 8 karakter.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Role</label>
                    <select name="role" class="form-select" required>
                        @php $defaultRole = $user->exists ? $user->role : 'petugas'; @endphp
                        @foreach(['admin' => 'Admin', 'petugas' => 'Petugas', 'owner' => 'Owner'] as $value => $label)
                            <option value="{{ $value }}" {{ old('role', $defaultRole) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>   
                  
                <div class="mb-3">
                    <label class="form-label text-white">Status</label>
                    <select name="status_aktif" class="form-select" required>
                        <option value="1" {{ old('status_aktif', $user->status_aktif) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !old('status_aktif', $user->status_aktif) ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

