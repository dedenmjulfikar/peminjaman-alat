<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @include('partials.vite-assets')
</head>
<body class="min-h-full bg-[radial-gradient(circle_at_top,_rgba(45,212,191,0.16),_transparent_32%),linear-gradient(180deg,_#f8fafc_0%,_#ecfeff_100%)] px-4 py-10 font-sans text-zinc-900 antialiased">
    <div class="mx-auto grid min-h-[calc(100vh-5rem)] w-full max-w-6xl items-center gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="hidden lg:block">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-teal-700">Buat Akun Baru</p>
            <h1 class="mt-4 max-w-2xl text-5xl font-semibold leading-tight tracking-tight text-slate-950">
                Daftar akun peminjam dengan tampilan yang sederhana dan mudah diisi.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-slate-600">
                Setelah akun dibuat, Anda langsung masuk ke sistem dan bisa mulai melihat alat serta mengajukan peminjaman.
            </p>
        </div>

        <div class="w-full rounded-[2rem] border border-white/70 bg-white/90 p-8 shadow-[0_30px_90px_-40px_rgba(13,148,136,0.35)] backdrop-blur">
            <div class="mb-6">
                <p class="text-sm font-medium uppercase tracking-[0.22em] text-teal-700">Daftar</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Bikin akun baru</h1>
                <p class="mt-2 text-sm text-slate-500">Isi data singkat di bawah ini. Akun baru akan dibuat sebagai peminjam.</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-700">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none ring-teal-500/0 transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10" />
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none ring-teal-500/0 transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10" />
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-700">Kata sandi</label>
                    <input id="password" name="password" type="password" required
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10" />
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-zinc-700">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="mt-2 w-full rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10" />
                </div>
                <button type="submit" class="w-full rounded-xl bg-teal-600 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-200 transition hover:bg-teal-700">
                    Buat Akun
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-teal-700 hover:text-teal-800 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
