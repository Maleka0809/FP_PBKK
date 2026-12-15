<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SISWAQU Sistem Informasi Akademik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sq-forest: #2F5F43;
            --sq-forest-hover: #244A34;
            --sq-forest-deep: #193324;
            --sq-gold: #F2D34F;
            --sq-gold-ink: #18281E;
            --sq-cream: #FBFBF6;
            --sq-surface: #F3F3EB;
            --sq-border: #DFE1D4;
            --sq-border-strong: #C9CCB9;
            --sq-ink: #1A241E;
            --sq-ink-muted: #536057;
        }
        body {
            min-height: 100vh;
            background-color: var(--sq-cream);
            color: var(--sq-ink);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            margin: 0;
        }
        .font-editorial {
            font-family: 'Newsreader', Georgia, serif;
        }
        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 992px) {
            .auth-shell {
                grid-template-columns: 1.05fr 1fr;
            }
        }
        .auth-brand-pane {
            background-color: var(--sq-forest);
            color: var(--sq-cream);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            border-bottom: 4px solid var(--sq-gold);
        }
        @media (min-width: 992px) {
            .auth-brand-pane {
                padding: 3.5rem 4rem;
                border-bottom: none;
                border-right: 4px solid var(--sq-gold);
            }
        }
        .brand-mark {
            width: 46px;
            height: 46px;
            background-color: var(--sq-gold);
            color: var(--sq-gold-ink);
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .brand-rule {
            width: 56px;
            height: 3px;
            background-color: var(--sq-gold);
            margin: 1.5rem 0;
        }
        .auth-pillar {
            border-top: 1px solid rgba(251, 251, 246, 0.2);
            padding-top: 1rem;
        }
        .auth-form-pane {
            background-color: var(--sq-cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.25rem 1.25rem;
        }
        .auth-form-box {
            width: 100%;
            max-width: 430px;
            background-color: #FFFFFF;
            border: 1px solid var(--sq-border);
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 4px 16px rgba(26, 36, 30, 0.05);
        }
        .form-control {
            border-color: var(--sq-border-strong);
            color: var(--sq-ink);
            background-color: #FFFFFF;
        }
        .form-control:focus {
            border-color: var(--sq-forest);
            box-shadow: 0 0 0 0.2rem rgba(47, 95, 67, 0.16);
        }
        .input-group-text {
            background-color: var(--sq-surface);
            border-color: var(--sq-border-strong);
            color: var(--sq-ink-muted);
        }
        .btn-forest {
            background-color: var(--sq-forest);
            border-color: var(--sq-forest);
            color: var(--sq-cream);
            font-weight: 600;
        }
        .btn-forest:hover, .btn-forest:focus {
            background-color: var(--sq-forest-hover);
            border-color: var(--sq-forest-hover);
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-brand-pane">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-mark">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="font-editorial fw-bold fs-4 lh-1" style="color: #FBFBF6;">SISWAQU</div>
                    <div style="font-size: 0.78rem; color: rgba(251, 251, 246, 0.78);">Sistem Informasi Akademik</div>
                </div>
            </div>

            <div class="my-4 my-lg-0">
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.1em; color: var(--sq-gold);">Portal Akademik Sekolah</div>
                <div class="brand-rule"></div>
                <h1 class="font-editorial fw-bold display-6 mb-3" style="color: #FBFBF6; line-height: 1.18;">
                    Pengelolaan data siswa, guru, kelas, dan nilai dalam satu sistem rapi.
                </h1>
                <p class="mb-0" style="color: rgba(251, 251, 246, 0.85); max-width: 44ch; line-height: 1.6;">
                    Masuk sesuai akun Anda untuk mengelola data master sekolah, mencatat penilaian mata pelajaran, atau mengunduh transkrip nilai resmi PDF.
                </p>
            </div>

            <div class="row g-3 d-none d-lg-flex">
                <div class="col-4">
                    <div class="auth-pillar">
                        <div class="fw-bold small" style="color: var(--sq-gold);">Administrator</div>
                        <div style="font-size: 0.78rem; color: rgba(251, 251, 246, 0.78);">Data master &amp; pengguna</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="auth-pillar">
                        <div class="fw-bold small" style="color: var(--sq-gold);">Guru Pengampu</div>
                        <div style="font-size: 0.78rem; color: rgba(251, 251, 246, 0.78);">Input nilai &amp; rekap mapel</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="auth-pillar">
                        <div class="fw-bold small" style="color: var(--sq-gold);">Siswa</div>
                        <div style="font-size: 0.78rem; color: rgba(251, 251, 246, 0.78);">Biodata &amp; laporan nilai</div>
                    </div>
                </div>
            </div>
        </aside>

        <main class="auth-form-pane">
            <div class="auth-form-box">
                <div class="mb-4">
                    <h2 class="font-editorial fw-bold h3 mb-1" style="color: var(--sq-ink);">Masuk ke Akun Anda</h2>
                    <p class="small mb-0" style="color: var(--sq-ink-muted);">Gunakan email dan kata sandi yang terdaftar di sekolah.</p>
                </div>

                @if(session('success'))
                    <div class="alert small py-2 mb-3" style="background-color: #EAF1EC; border: 1px solid #C3D6CA; color: #193324;">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert small py-2 mb-3" style="background-color: #FBEAEA; border: 1px solid #E4B7B7; color: #6E1C1C;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form id="loginForm" action="{{ url('/login') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small" style="color: var(--sq-ink);">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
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
                        <label for="password" class="form-label fw-semibold small" style="color: var(--sq-ink);">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan kata sandi"
                                   required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePasswordBtn" style="border-color: var(--sq-border-strong); color: var(--sq-ink-muted);" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" style="color: var(--sq-ink-muted);" for="remember">
                            Ingat sesi saya
                        </label>
                    </div>

                    <button type="submit" id="loginSubmitBtn" class="btn btn-forest w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                    </button>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('togglePasswordBtn').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...';
        });
    </script>
</body>
</html>
