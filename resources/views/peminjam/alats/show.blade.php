@extends('layouts.app')

@section('title', $alat->nama)

@section('content')
    <div class="mb-6">
        <p class="font-mono text-xs text-zinc-400">{{ $alat->kode }}</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $alat->nama }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ $alat->kategori->nama }} · Kondisi: {{ $alat->kondisi }}</p>
    </div>

    <div class="rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        <p class="text-sm leading-relaxed text-zinc-700">{{ $alat->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        <p class="mt-4 text-sm">Stok tersedia: <span class="tabular-nums font-semibold">{{ $alat->stok }}</span></p>
        <div class="mt-6">
            <a href="{{ route('peminjam.peminjamans.create', ['alat_id' => $alat->id]) }}" class="inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Ajukan peminjaman</a>
            <a href="{{ route('peminjam.alats.index') }}" class="ml-2 text-sm text-indigo-600 hover:underline">← Kembali</a>
        </div>
    </div>
@endsection
