@extends('layouts.app')

@section('title', 'Dasbor Petugas')

@section('content')
    <div class="mb-8 grid gap-6 lg:grid-cols-[1.35fr_0.95fr]">
        <div class="rounded-[1.75rem] bg-[linear-gradient(135deg,_#082f49_0%,_#0369a1_45%,_#22d3ee_100%)] p-7 text-white shadow-[0_30px_80px_-36px_rgba(8,145,178,0.72)]">
            <p class="text-sm font-medium text-cyan-100">Panel Petugas</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight">Proses persetujuan dan pengembalian jadi lebih jelas.</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-cyan-50/90">
                Gunakan ringkasan ini untuk melihat antrean permintaan, pinjaman aktif, dan pengembalian yang sedang berjalan.
            </p>
        </div>
        <div class="rounded-[1.75rem] border border-cyan-100 bg-cyan-50/80 p-6">
            <p class="text-sm font-semibold text-cyan-950">Prioritas operasional</p>
            <div class="mt-4 rounded-2xl bg-white/90 p-4 shadow-sm">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Permintaan menunggu</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $menunggu }}</p>
                <p class="mt-1 text-sm text-slate-500">Cek lebih dulu agar peminjam cepat mendapat kepastian.</p>
            </div>
            <div class="mt-4 rounded-2xl bg-white/90 p-4 shadow-sm">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Pengembalian bulan ini</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $kembaliBulanIni }}</p>
                <p class="mt-1 text-sm text-slate-500">Memberi gambaran beban layanan yang sedang ditangani.</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Menunggu</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $menunggu }}</p>
            <p class="mt-2 text-sm text-zinc-500">Permintaan yang belum diproses.</p>
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Disetujui (aktif)</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $disetujuiAktif }}</p>
            <p class="mt-2 text-sm text-zinc-500">Masih berada di tangan peminjam.</p>
        </div>
        <div class="rounded-[1.5rem] border border-zinc-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-zinc-500">Pengembalian bulan ini</p>
            <p class="mt-3 text-3xl font-semibold tabular-nums">{{ $kembaliBulanIni }}</p>
            <p class="mt-2 text-sm text-zinc-500">Jumlah transaksi pengembalian terbaru.</p>
        </div>
    </div>
@endsection
