<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SISWAQU Sistem Informasi Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
        }
        .login-card {
            max-width: 440px;
            width: 100%;
            border-radius: 1rem;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="card login-card overflow-hidden">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-primary text-white mb-3 shadow-sm" style="width: 56px; height: 56px;">
                    <i class="bi bi-mortarboard-fill fs-3"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">SISWAQU</h1>
                <p class="text-muted small mb-0">Sistem Informasi Akademik Sekolah</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success small py-2">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small py-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form id="loginForm" action="{{ url('/login') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-medium small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@siswaqu.sch.id"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               required>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">
                        Ingat sesi saya
                    </label>
                </div>

                <button type="submit" id="loginSubmitBtn" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            <hr class="my-4">

            <div class="bg-light rounded-3 p-3 border">
                <div class="small fw-semibold text-secondary mb-2">
                    <i class="bi bi-info-circle me-1"></i> Akun Demo (Password: <code>password</code>)
                </div>
                <div class="d-grid gap-1">
                    <button type="button" class="btn btn-sm btn-outline-primary text-start demo-btn" data-email="admin@siswaqu.sch.id">
                        <span class="badge bg-primary me-1">Admin</span> admin@siswaqu.sch.id
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success text-start demo-btn" data-email="budi.santoso@siswaqu.sch.id">
                        <span class="badge bg-success me-1">Guru</span> budi.santoso@siswaqu.sch.id
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-info text-dark text-start demo-btn" data-email="andi.pratama@siswaqu.sch.id">
                        <span class="badge bg-info text-dark me-1">Siswa</span> andi.pratama@siswaqu.sch.id
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.demo-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('email').value = btn.getAttribute('data-email');
                document.getElementById('password').value = 'password';
            });
        });

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
        });
    </script>
</body>
</html>
