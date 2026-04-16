@extends('layouts.app')

@section('title', 'Peminjaman #'.$peminjaman->id)

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Peminjaman #{{ $peminjaman->id }}</h1>
            <p class="mt-1 text-sm text-zinc-500">{{ $peminjaman->user->name }} — {{ $peminjaman->alat->nama }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.peminjamans.edit', $peminjaman) }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Ubah</a>
            @if ($peminjaman->status === 'menunggu')
                <form method="POST" action="{{ route('admin.peminjamans.approve', $peminjaman) }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Setujui</button>
                </form>
                <form method="POST" action="{{ route('admin.peminjamans.reject', $peminjaman) }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Tolak</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-zinc-900">Ringkasan</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">Status</dt><dd>@include('partials.status-peminjaman', ['status' => $peminjaman->status])</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">Jumlah</dt><dd class="tabular-nums">{{ $peminjaman->jumlah }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">Mulai</dt><dd>{{ $peminjaman->tanggal_mulai->format('d M Y') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">Harus kembali</dt><dd>{{ $peminjaman->tanggal_selesai->format('d M Y') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">Catatan</dt><dd class="text-right text-zinc-700">{{ $peminjaman->catatan ?: '—' }}</dd></div>
            </dl>
        </div>
        <div class="rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-zinc-900">Pengembalian</h2>
            @if ($peminjaman->pengembalian)
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-zinc-500">Tanggal kembali</dt><dd>{{ $peminjaman->pengembalian->tanggal_kembali->format('d M Y') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-zinc-500">Denda</dt><dd>Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-zinc-500">Kondisi</dt><dd>{{ $peminjaman->pengembalian->kondisi_alat }}</dd></div>
                </dl>
            @else
                <p class="mt-4 text-sm text-zinc-500">Belum ada pengembalian.</p>
                @if ($peminjaman->status === 'disetujui')
                    <a href="{{ route('admin.pengembalians.create', ['peminjaman_id' => $peminjaman->id]) }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Catat pengembalian</a>
                @endif
            @endif
        </div>
    </div>

    <form action="{{ route('admin.peminjamans.destroy', $peminjaman) }}" method="POST" class="mt-8" onsubmit="return confirm('Hapus peminjaman ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm text-red-600 hover:underline">Hapus peminjaman</button>
    </form>
@endsection
