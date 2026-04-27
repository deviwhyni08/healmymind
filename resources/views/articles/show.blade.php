<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst(str_replace('-', ' ', $slug)) }} - Heal My Mind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="text-success fw-bold mb-3">{{ ucfirst(str_replace('-', ' ', $slug)) }}</h2>

        <p class="lead text-muted">
            Ini adalah artikel tentang <strong>{{ str_replace('-', ' ', $slug) }}</strong>.
            Konten lengkap artikel bisa kamu tulis di sini.
        </p>

        <a href="{{ route('articles.index') }}" class="btn btn-outline-success">Kembali ke Daftar Artikel</a>
    </div>
</body>
</html>
