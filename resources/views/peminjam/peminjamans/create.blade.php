@extends('layouts.app')

@section('title', 'Ajukan peminjaman')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Ajukan peminjaman</h1>
    <form method="POST" action="{{ route('peminjam.peminjamans.store') }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="block text-xs font-medium text-zinc-600">Alat</label>
            <select name="alat_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                @foreach ($alats as $a)
                    <option value="{{ $a->id }}" @selected($alat && $alat->id === $a->id)>{{ $a->nama }} — stok {{ $a->stok }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Jumlah</label>
            <input name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-zinc-600">Mulai</label>
                <input name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', now()->toDateString()) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-600">Harus kembali</label>
                <input name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai') }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Catatan</label>
            <textarea name="catatan" rows="2" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('catatan') }}</textarea>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Kirim pengajuan</button>
            <a href="{{ route('peminjam.peminjamans.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
