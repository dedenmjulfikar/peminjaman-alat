@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Pengembalian #{{ $pengembalian->id }}</h1>
    </div>
    <div class="rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        <dl class="space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Peminjam</dt><dd>{{ $pengembalian->peminjaman->user->name }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Alat</dt><dd>{{ $pengembalian->peminjaman->alat->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Tanggal kembali</dt><dd>{{ $pengembalian->tanggal_kembali->format('d M Y') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-zinc-500">Denda</dt><dd>Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</dd></div>
        </dl>
        <div class="mt-6 flex gap-2">
            <a href="{{ route('petugas.pengembalians.edit', $pengembalian) }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Ubah</a>
            <a href="{{ route('petugas.pengembalians.index') }}" class="rounded-lg px-4 py-2 text-sm text-indigo-600 hover:underline">Daftar</a>
        </div>
    </div>
@endsection
