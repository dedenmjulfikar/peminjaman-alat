@extends('layouts.app')

@section('title', 'Daftar alat')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight">Daftar alat</h1>
    </div>

    <form method="GET" class="mb-6 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari…" class="min-w-[200px] flex-1 rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        <select name="kategori_id" class="rounded-lg border border-zinc-200 px-3 py-2 text-sm">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>{{ $kat->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm hover:bg-zinc-50">Filter</button>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($alats as $alat)
            <a href="{{ route('peminjam.alats.show', $alat) }}" class="group rounded-xl border border-zinc-200/80 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                <p class="font-mono text-xs text-zinc-400">{{ $alat->kode }}</p>
                <h2 class="mt-1 font-semibold text-zinc-900 group-hover:text-indigo-700">{{ $alat->nama }}</h2>
                <p class="mt-1 text-xs text-zinc-500">{{ $alat->kategori->nama }}</p>
                <p class="mt-3 text-sm text-zinc-600">Stok: <span class="tabular-nums font-medium">{{ $alat->stok }}</span></p>
            </a>
        @empty
            <p class="text-sm text-zinc-500">Tidak ada alat.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $alats->links() }}</div>
@endsection
