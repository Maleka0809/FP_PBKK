<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — SISWAQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card border-0 shadow-sm text-center p-4 p-sm-5" style="max-width: 480px;">
        <div class="text-danger mb-3">
            <i class="bi bi-shield-lock-fill" style="font-size: 3.5rem;"></i>
        </div>
        <h1 class="h3 fw-bold">403 — Akses Ditolak</h1>
        <p class="text-muted mb-4">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau data ini.' }}
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>
