@extends('layouts.app')

@section('title', 'Alat')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Alat</h1>
        </div>
        <a href="{{ route('admin.alats.create') }}" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
            Tambah
        </a>
    </div>

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama / kode…" class="min-w-[180px] flex-1 rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        <select name="kategori_id" class="rounded-lg border border-zinc-200 px-3 py-2 text-sm">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>{{ $kat->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm hover:bg-zinc-50">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-zinc-100 bg-zinc-50/80 text-xs font-medium uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($alats as $alat)
                    <tr class="hover:bg-zinc-50/50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $alat->kode }}</td>
                        <td class="px-4 py-3 font-medium">{{ $alat->nama }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $alat->kategori->nama }}</td>
                        <td class="px-4 py-3 tabular-nums">{{ $alat->stok }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.alats.edit', $alat) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            <form action="{{ route('admin.alats.destroy', $alat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus alat?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $alats->links() }}</div>
@endsection
