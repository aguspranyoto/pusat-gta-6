<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>403 Akses Ditolak — PusatGTA6.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#ffffff] px-4 text-[#111110]">
    <div class="koval-raster" aria-hidden="true"></div>
    <div class="koval-sheet--dashed w-full max-w-md p-8 text-center">
        <p class="koval-label">ERROR / 403</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-[#111110]">Akses Tidak Diizinkan</h1>
        <p class="mt-3 text-sm leading-relaxed text-[#3a3a38]">{{ $exception?->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman atau melakukan aksi ini.' }}</p>
        <a href="{{ url('/') }}" class="cut-button mt-6">
            <span>Kembali ke beranda</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>
</body>
</html>
