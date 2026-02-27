<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Aplikasi Parkir</title>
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
            color: #f9fafb !important;
            caret-color: #f9fafb;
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
        .form-control::placeholder {
            color: #9ca3af !important;
            opacity: 0.9;
        }
        /* Autofill: paksa teks tetap putih di tema gelap */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f9fafb !important;
            transition: background-color 9999s ease-out 0s;
            box-shadow: 0 0 0px 1000px rgba(15, 23, 42, 0.98) inset;
        }
        .form-check-label {
            color: #e5e7eb;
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
        .login-footer-text {
            font-size: 0.78rem;
            color: #9ca3af;
        }
        .link-setup {
            color: #a5b4fc;
        }
        .link-setup:hover {
            color: #c4b5fd;
        }
        .alert {
            border-radius: 999px;
            font-size: 0.82rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-2">
                        <img src="{{ asset('logo-parkirx.png') }}" alt="ParkirX" class="brand-logo-img">
                        <div class="app-title">ParkirX Control Center</div>
                        <div class="app-subtitle mb-3 text-info">Masuk untuk mengelola area parkir</div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success mb-3 text-center">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger mb-3 text-center">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label text-white">Username</label>
                            <input type="text" name="username" id="username" class="form-control"
                                   value="{{ old('username') }}" required autofocus autocomplete="off"
                                   placeholder="Username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-white">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required
                                   autocomplete="new-password" placeholder="Password">
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                    </form>
                </div>
            </div>

            @if(!\App\Models\User::where('role','admin')->exists())
                <p class="mt-3 text-center login-footer-text">
                    Belum ada admin?
                    <a href="{{ route('setup-admin') }}" class="fw-bold link-setup">Buat admin pertama</a>
                </p>
            @endif
        </div>
    </div>
</div>
</body>
</html>

