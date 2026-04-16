@extends('layouts.app')

@section('title', 'Log aktivitas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight">Log aktivitas</h1>
    </div>

    <form method="GET" class="mb-4">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari aksi atau deskripsi…" class="w-full max-w-md rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
    </form>

    <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-zinc-100 bg-zinc-50/80 text-xs font-medium uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-zinc-50/50">
                        <td class="px-4 py-3 whitespace-nowrap text-xs text-zinc-600">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $log->user?->name ?? '—' }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $log->action }}</td>
                        <td class="px-4 py-3 text-zinc-700">{{ $log->description }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-zinc-500">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Belum ada log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
