@extends('layouts.app')

@section('title', 'Dasbor Admin')

@section('content')
    <div class="mb-8 grid gap-6 lg:grid-cols-[1.4fr_0.9fr]">
        <div class="rounded-[1.75rem] bg-[linear-gradient(135deg,_#0f172a_0%,_#1d4ed8_55%,_#38bdf8_100%)] p-7 text-white shadow-[0_30px_80px_-36px_rgba(37,99,235,0.8)]">
            <p class="text-sm font-medium text-sky-100">Panel Admin</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">Kontrol data dan alur peminjaman dalam satu tempat.</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-sky-100/90">
                Pantau pengguna, ketersediaan alat, serta permintaan yang perlu ditindaklanjuti agar operasional tetap lancar.
            </p>
        </div>
        <div class="rounded-[1.75rem] border border-sky-100 bg-sky-50/80 p-6">
            <p class="text-sm font-semibold text-sky-900">Fokus hari ini</p>
            <div class="mt-4 space-y-4 text-sm text-slate-700">
                <div class="rounded-2xl bg-white/90 p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Persetujuan</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $pinjamMenunggu }}</p>
                    <p class="mt-1 text-xs text-slate-500">Permintaan sedang menunggu keputusan.</p>
                </div>
                <div class="rounded-2xl bg-white/90 p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Peminjaman aktif</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $pinjamAktif }}</p>
                    <p class="mt-1 text-xs text-slate-500">Perlu dipantau sampai proses pengembalian selesai.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Pengguna</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $jumlahUser }}</p>
            <p class="mt-2 text-sm text-zinc-500">Total akun yang bisa mengakses sistem.</p>
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Alat</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $jumlahAlat }}</p>
            <p class="mt-2 text-sm text-zinc-500">Data alat yang tersedia untuk dikelola.</p>
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Peminjaman aktif</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $pinjamAktif }}</p>
            <p class="mt-2 text-sm text-zinc-500">Sedang dipinjam dan belum selesai dikembalikan.</p>
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Menunggu persetujuan</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $pinjamMenunggu }}</p>
            <p class="mt-2 text-sm text-zinc-500">Perlu ditinjau agar proses peminjaman tidak terhambat.</p>
        </div>
    </div>
@endsection
