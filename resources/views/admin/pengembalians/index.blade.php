@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Pengembalian</h1>
            <p class="mt-1 text-sm text-zinc-500">Denda per hari terlambat: Rp {{ number_format(config('peminjaman.denda_per_hari'), 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('admin.pengembalians.create') }}" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
            Catat pengembalian
        </a>
    </div>

    <form method="GET" class="mb-4">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama alat atau peminjam…" class="w-full max-w-md rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
    </form>

    <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-zinc-100 bg-zinc-50/80 text-xs font-medium uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Peminjam</th>
                    <th class="px-4 py-3">Alat</th>
                    <th class="px-4 py-3">Tgl kembali</th>
                    <th class="px-4 py-3">Denda</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($pengembalians as $pg)
                    <tr class="hover:bg-zinc-50/50">
                        <td class="px-4 py-3 font-mono text-xs">#{{ $pg->id }}</td>
                        <td class="px-4 py-3">{{ $pg->peminjaman->user->name }}</td>
                        <td class="px-4 py-3">{{ $pg->peminjaman->alat->nama }}</td>
                        <td class="px-4 py-3">{{ $pg->tanggal_kembali->format('d M Y') }}</td>
                        <td class="px-4 py-3 tabular-nums">Rp {{ number_format($pg->denda, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.pengembalians.show', $pg) }}" class="text-indigo-600 hover:underline">Detail</a>
                            <a href="{{ route('admin.pengembalians.edit', $pg) }}" class="ml-2 text-zinc-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-zinc-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $pengembalians->links() }}</div>
@endsection
