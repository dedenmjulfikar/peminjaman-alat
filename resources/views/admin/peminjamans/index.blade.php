@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Peminjaman</h1>
        </div>
        <a href="{{ route('admin.peminjamans.create') }}" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
            Tambah
        </a>
    </div>

    <form method="GET" class="mb-4">
        <select name="status" class="rounded-lg border border-zinc-200 px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
        </select>
    </form>

    <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-zinc-100 bg-zinc-50/80 text-xs font-medium uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Peminjam</th>
                    <th class="px-4 py-3">Alat</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($peminjamans as $p)
                    <tr class="hover:bg-zinc-50/50">
                        <td class="px-4 py-3 font-mono text-xs">#{{ $p->id }}</td>
                        <td class="px-4 py-3">{{ $p->user->name }}</td>
                        <td class="px-4 py-3">{{ $p->alat->nama }}</td>
                        <td class="px-4 py-3">@include('partials.status-peminjaman', ['status' => $p->status])</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.peminjamans.show', $p) }}" class="text-indigo-600 hover:underline">Detail</a>
                            <a href="{{ route('admin.peminjamans.edit', $p) }}" class="ml-2 text-zinc-600 hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $peminjamans->links() }}</div>
@endsection
