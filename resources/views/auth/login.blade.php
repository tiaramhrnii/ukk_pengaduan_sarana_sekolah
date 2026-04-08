<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Sarana Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; border-radius: 15px; }
        .btn-success { border-radius: 8px; padding: 10px; font-weight: bold; }
        .form-label { font-size: 0.9rem; }
        .alert { border-radius: 10px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4 fw-bold text-success">LOGIN</h4>
                        <p class="text-center text-muted small">Silahkan masuk ke akun Anda</p>

                        @if (session('success'))
                            <div class="alert alert-success py-2 small text-center">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger py-2">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email / NIS</label>
                                <input type="text" name="email" class="form-control" placeholder="Masukkan email atau NIS" value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small" for="remember">Ingat Saya</label>
                            </div>

                            <button type="submit" class="btn btn-success w-100 shadow-sm mt-2">Masuk Sekarang</button>
                            
                            <hr class="my-4">
                            
                            <p class="text-center mb-0">
                                Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-success">Daftar di sini</a>
                            </p>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-4 text-muted small">&copy; 2026 Pengaduan Sarana Sekolah</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>