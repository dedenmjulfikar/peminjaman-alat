@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Kategori alat</h1>
        </div>
        <a href="{{ route('admin.kategoris.create') }}" class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
            Tambah
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-zinc-100 bg-zinc-50/80 text-xs font-medium uppercase tracking-wide text-zinc-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($kategoris as $kat)
                    <tr class="hover:bg-zinc-50/50">
                        <td class="px-4 py-3 font-medium">{{ $kat->nama }}</td>
                        <td class="px-4 py-3 text-zinc-600">{{ $kat->slug }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.kategoris.edit', $kat) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            <form action="{{ route('admin.kategoris.destroy', $kat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-zinc-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kategoris->links() }}</div>
@endsection
