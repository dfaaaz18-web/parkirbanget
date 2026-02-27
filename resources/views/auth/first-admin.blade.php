<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup Admin - Aplikasi Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 55%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.22), transparent 55%),
                #020617;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #e5e7eb;
        }
        .card {
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 55%), rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(22px);
            box-shadow:
                0 18px 55px rgba(15, 23, 42, 0.9),
                0 0 30px rgba(79, 70, 229, 0.65);
            color: #e5e7eb;
        }
        .brand-logo-img {
            width: 96px;
            height: 96px;
            border-radius: 24px;
            box-shadow:
                0 0 28px rgba(59, 130, 246, 0.9),
                0 0 40px rgba(168, 85, 247, 0.8);
            object-fit: cover;
            margin: 0 auto 1rem;
            display: block;
        }
        .app-title {
            font-weight: 600;
            font-size: 1.1rem;
        }
        .app-subtitle {
            font-size: 0.82rem;
            color: #9ca3af;
        }
        .form-control {
            background-color: rgba(15, 23, 42, 0.95);
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.7);
            color: #e5e7eb;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: transparent;
            outline: none;
            box-shadow:
                0 0 0 1px rgba(59, 130, 246, 0.95),
                0 0 0 5px rgba(59, 130, 246, 0.28);
                background: radial-gradient(circle at 0 0, rgba(59, 130, 246, 0.3), transparent 55%), rgba(15, 23, 42, 0.98);
            color: #f9fafb !important;
        }
        input,
        textarea,
        select {
            color: #f9fafb !important;
            caret-color: #f9fafb;
            background-color: rgba(15, 23, 42, 0.95);
        }
        label.form-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
        }
        .btn-primary {
            border-radius: 999px;
            border: none;
            background-image: linear-gradient(135deg, #3b82f6, #a855f7);
            box-shadow:
                0 0 18px rgba(59, 130, 246, 0.7),
                0 0 32px rgba(129, 140, 248, 0.7);
            font-weight: 500;
            font-size: 0.92rem;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow:
                0 0 26px rgba(59, 130, 246, 0.9),
                0 0 40px rgba(168, 85, 247, 0.95);
            filter: brightness(1.05);
        }
        .alert {
            border-radius: 999px;
            font-size: 0.82rem;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-center mb-2">
                        <img src="{{ asset('logo-parkirx.png') }}" alt="ParkirX" class="brand-logo-img">
                        <div class="app-title">Setup Admin Pertama</div>
                        <div class="app-subtitle mb-3">
                            Form ini hanya muncul jika belum ada user dengan role <strong>admin</strong>.
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('setup-admin.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control"
                                   value="{{ old('nama_lengkap') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                   value="{{ old('username') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Simpan Admin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

