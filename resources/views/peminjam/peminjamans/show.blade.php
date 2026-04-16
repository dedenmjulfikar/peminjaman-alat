@extends('layouts.app')

@section('title', 'Peminjaman #'.$peminjaman->id)

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Peminjaman #{{ $peminjaman->id }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ $peminjaman->alat->nama }}</p>
    </div>

    <div class="rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Status</dt><dd>@include('partials.status-peminjaman', ['status' => $peminjaman->status])</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Jumlah</dt><dd class="tabular-nums">{{ $peminjaman->jumlah }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Harus kembali</dt><dd>{{ $peminjaman->tanggal_selesai->format('d M Y') }}</dd></div>
        </dl>

        @if ($peminjaman->pengembalian)
            <div class="mt-6 border-t border-zinc-100 pt-4">
                <h2 class="text-sm font-semibold">Pengembalian</h2>
                <dl class="mt-2 space-y-2 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-zinc-500">Tanggal kembali</dt><dd>{{ $peminjaman->pengembalian->tanggal_kembali->format('d M Y') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-zinc-500">Denda</dt><dd>Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</dd></div>
                </dl>
            </div>
        @elseif ($peminjaman->status === 'disetujui')
            <a href="{{ route('peminjam.pengembalians.create', ['peminjaman_id' => $peminjaman->id]) }}" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Kembalikan alat</a>
        @endif
    </div>
@endsection
