<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>403 Akses Ditolak — PusatGTA6.id</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#090a14] px-4 text-[#f1f5f9]">
    <div class="max-w-md rounded-2xl border border-[#262a47] bg-[#121424] p-8 text-center">
        <p class="font-mono text-sm font-semibold text-rose-400">ERROR 403</p>
        <h1 class="mt-2 text-2xl font-bold">Akses Tidak Diizinkan</h1>
        <p class="mt-3 text-sm text-[#94a3b8]">{{ $exception?->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman atau melakukan aksi ini.' }}</p>
        <a href="{{ url('/') }}" class="mt-6 inline-flex min-h-11 items-center rounded-lg bg-[#f43f5e] px-5 text-sm font-semibold text-white">Kembali ke Beranda</a>
    </div>
</body>
</html>
