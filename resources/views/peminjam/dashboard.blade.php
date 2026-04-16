@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
    <div class="mb-8 grid gap-6 lg:grid-cols-[1.35fr_0.95fr]">
        <div class="rounded-[1.75rem] bg-[linear-gradient(135deg,_#1e293b_0%,_#0f766e_45%,_#2dd4bf_100%)] p-7 text-white shadow-[0_30px_80px_-36px_rgba(13,148,136,0.75)]">
            <p class="text-sm font-medium text-teal-100">Halo, {{ auth()->user()->name }}</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">Ajukan pinjam, pantau status, dan kembalikan alat tanpa bingung.</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-teal-50/90">
                Semua informasi penting Anda diringkas di sini agar mudah melihat pinjaman yang masih aktif dan riwayat yang sudah selesai.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('peminjam.alats.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                    Lihat alat
                </a>
                <a href="{{ route('peminjam.peminjamans.create') }}" class="rounded-xl border border-white/30 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">
                    Ajukan pinjam
                </a>
            </div>
        </div>

        <div class="grid gap-4">
            <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Peminjaman aktif</p>
                <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $aktif->count() }}</p>
                <p class="mt-2 text-sm text-zinc-500">Sedang dipinjam atau masih diproses.</p>
            </div>
            <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Riwayat selesai</p>
                <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $riwayat->count() }}</p>
                <p class="mt-2 text-sm text-zinc-500">Sudah selesai dan tercatat di sistem.</p>
            </div>
        </div>
    </div>

    <div class="mb-8 grid gap-4 xl:grid-cols-2">
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold">Peminjaman aktif</h2>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">{{ $aktif->count() }} item</span>
            </div>
            @forelse ($aktif as $p)
                <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-zinc-100 bg-zinc-50/70 px-4 py-3 text-sm first:mt-5">
                    <div>
                        <p class="font-medium text-zinc-900">{{ $p->alat->nama }}</p>
                        <p class="mt-1 text-xs text-zinc-500">Pantau status peminjaman Anda di sini.</p>
                    </div>
                    @include('partials.status-peminjaman', ['status' => $p->status])
                </div>
            @empty
                <p class="mt-4 rounded-2xl border border-dashed border-zinc-200 bg-zinc-50 px-4 py-6 text-sm text-zinc-500">Tidak ada peminjaman aktif saat ini.</p>
            @endforelse
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold">Riwayat selesai</h2>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">{{ $riwayat->count() }} item</span>
            </div>
            @forelse ($riwayat as $p)
                <div class="mt-4 rounded-2xl border border-zinc-100 bg-zinc-50/70 px-4 py-3 text-sm first:mt-5">
                    <p class="font-medium text-zinc-900">{{ $p->alat->nama }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Pengembalian sudah selesai tercatat.</p>
                </div>
            @empty
                <p class="mt-4 rounded-2xl border border-dashed border-zinc-200 bg-zinc-50 px-4 py-6 text-sm text-zinc-500">Belum ada riwayat peminjaman yang selesai.</p>
            @endforelse
        </div>
    </div>
@endsection
