<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>422 Tidak Dapat Diproses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex align-items-center justify-content-center text-center">
        <div>
            <h1 class="display-1 fw-bold text-warning">422</h1>
            <h4>Aksi Tidak Dapat Diproses</h4>
            <p class="text-muted">{{ $exception->getMessage() ?: 'Perubahan status tidak valid.' }}</p>
            <a href="{{ route('pendaftaran.index') }}" class="btn btn-primary">Kembali ke Pendaftaran</a>
        </div>
    </div>
</body>
</html>