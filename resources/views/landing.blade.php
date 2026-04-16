<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @include('partials.vite-assets')
</head>
<body class="min-h-full bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.18),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(20,184,166,0.16),_transparent_28%),linear-gradient(180deg,_#f8fafc_0%,_#ecfeff_100%)] px-4 py-10 font-sans text-zinc-900 antialiased">
    <div class="mx-auto flex min-h-[calc(100vh-5rem)] w-full max-w-6xl items-center">
        <div class="grid w-full gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-sky-700">Selamat Datang</p>
                <h1 class="mt-4 max-w-3xl text-5xl font-semibold leading-tight tracking-tight text-slate-950">
                    Aplikasi peminjaman alat yang lebih modern dan mudah dipahami.
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600">
                    Pantau ketersediaan alat, ajukan peminjaman, dan kelola pengembalian dalam satu sistem dengan alur yang lebih jelas untuk semua pengguna.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-200 transition hover:bg-sky-700">
                        Masuk Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl border border-sky-200 bg-white px-6 py-3 text-sm font-semibold text-sky-700 transition hover:bg-sky-50">
                        Buat Akun Baru
                    </a>
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/70 bg-white/82 p-8 shadow-[0_30px_90px_-40px_rgba(14,116,144,0.45)] backdrop-blur">
                <div class="grid gap-4">
                    <div class="rounded-2xl bg-slate-900 p-5 text-white">
                        <p class="text-sm text-slate-300">Untuk Admin</p>
                        <p class="mt-2 text-xl font-semibold">Kelola pengguna, alat, dan persetujuan lebih cepat.</p>
                    </div>
                    <div class="rounded-2xl bg-sky-50 p-5">
                        <p class="text-sm text-sky-700">Untuk Petugas</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">Proses peminjaman dan pengembalian lebih terstruktur.</p>
                    </div>
                    <div class="rounded-2xl bg-teal-50 p-5">
                        <p class="text-sm text-teal-700">Untuk Peminjam</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">Cari alat dan lihat status pinjaman tanpa ribet.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
