<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @include('partials.vite-assets')
</head>
<body class="min-h-full bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.16),_transparent_32%),linear-gradient(180deg,_#f8fafc_0%,_#e0f2fe_100%)] px-4 py-10 font-sans text-zinc-900 antialiased">
    <div class="mx-auto grid min-h-[calc(100vh-5rem)] w-full max-w-6xl items-center gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="hidden lg:block">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-sky-700">Peminjaman Alat</p>
            <h1 class="mt-4 max-w-2xl text-5xl font-semibold leading-tight tracking-tight text-slate-950">
                Sistem peminjaman yang lebih jelas, rapi, dan nyaman digunakan.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-slate-600">
                Kelola proses peminjaman, pengembalian, dan pemantauan alat dalam tampilan yang lebih mudah dipahami untuk admin, petugas, maupun peminjam.
            </p>
        </div>

        <div class="w-full rounded-[2rem] border border-white/70 bg-white/88 p-8 shadow-[0_30px_90px_-40px_rgba(14,116,144,0.45)] backdrop-blur">
            <div class="mb-6">
                <p class="text-sm font-medium uppercase tracking-[0.22em] text-sky-700">Masuk</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Masuk ke akun Anda</h1>
                <p class="mt-2 text-sm text-slate-500">Gunakan akun yang sudah terdaftar untuk melanjutkan ke dashboard.</p>
            </div>

            @if (app()->environment('local'))
                <div class="mt-4 rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-left text-xs text-zinc-600">
                    <p class="font-medium text-zinc-800">Akun demo (setelah <code class="rounded bg-zinc-200 px-1">migrate:fresh --seed</code>):</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        <li><span class="font-mono">admin@example.com</span> — sandi: <span class="font-mono">password</span></li>
                        <li><span class="font-mono">petugas@example.com</span> — sandi: <span class="font-mono">password</span></li>
                        <li><span class="font-mono">peminjam@example.com</span> — sandi: <span class="font-mono">password</span></li>
                    </ul>
                </div>
            @endif

            @include('partials.flash')

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none ring-sky-500/0 transition focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10" />
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-700">Kata sandi</label>
                    <input id="password" name="password" type="password" required
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10" />
                </div>
                <label class="flex items-center gap-2 text-sm text-zinc-600">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 text-sky-600 focus:ring-sky-500" />
                    Ingat saya
                </label>
                <button type="submit" class="w-full rounded-xl bg-sky-600 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-200 transition hover:bg-sky-700">
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-medium text-sky-700 hover:text-sky-800 hover:underline">Daftar sekarang</a>
            </p>

            <p class="mt-2 text-center text-sm text-zinc-500">
                <a href="{{ route('home') }}" class="font-medium text-sky-700 hover:text-sky-800 hover:underline">Kembali ke halaman utama</a>
            </p>
        </div>
    </div>
</body>
</html>
