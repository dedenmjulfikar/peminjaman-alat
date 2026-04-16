@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Laporan</h1>
            <p class="mt-1 text-sm text-zinc-500">Filter periode, lalu cetak.</p>
        </div>
        <a target="_blank" href="{{ route('petugas.laporan.print', request()->query()) }}" class="inline-flex justify-center rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-medium shadow-sm hover:bg-zinc-50">
            Cetak / PDF
        </a>
    </div>

    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3 rounded-xl border border-zinc-200/80 bg-white p-4 shadow-sm">
        <div>
            <label class="block text-xs font-medium text-zinc-600">Dari</label>
            <input name="dari" type="date" value="{{ $dari }}" class="mt-1 rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Sampai</label>
            <input name="sampai" type="date" value="{{ $sampai }}" class="mt-1 rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Terapkan</button>
    </form>

    <p class="mb-4 text-sm text-zinc-600">Total denda pada periode: <span class="font-semibold tabular-nums text-zinc-900">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span></p>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
            <div class="border-b border-zinc-100 bg-zinc-50/80 px-4 py-3 text-sm font-semibold">Peminjaman (dibuat)</div>
            <div class="max-h-96 overflow-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="text-zinc-500"><tr><th class="px-3 py-2">ID</th><th class="px-3 py-2">Peminjam</th><th class="px-3 py-2">Status</th></tr></thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($peminjamans as $p)
                            <tr>
                                <td class="px-3 py-2 font-mono">#{{ $p->id }}</td>
                                <td class="px-3 py-2">{{ $p->user->name }}</td>
                                <td class="px-3 py-2">@include('partials.status-peminjaman', ['status' => $p->status])</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-6 text-center text-zinc-500">Kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
            <div class="border-b border-zinc-100 bg-zinc-50/80 px-4 py-3 text-sm font-semibold">Pengembalian</div>
            <div class="max-h-96 overflow-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="text-zinc-500"><tr><th class="px-3 py-2">ID</th><th class="px-3 py-2">Tgl</th><th class="px-3 py-2">Denda</th></tr></thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($pengembalians as $pg)
                            <tr>
                                <td class="px-3 py-2 font-mono">#{{ $pg->id }}</td>
                                <td class="px-3 py-2">{{ $pg->tanggal_kembali->format('d/m/Y') }}</td>
                                <td class="px-3 py-2 tabular-nums">Rp {{ number_format($pg->denda, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-6 text-center text-zinc-500">Kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
