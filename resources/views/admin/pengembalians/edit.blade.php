@extends('layouts.app')

@section('title', 'Ubah pengembalian')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Ubah pengembalian #{{ $pengembalian->id }}</h1>
    <form method="POST" action="{{ route('admin.pengembalians.update', $pengembalian) }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-medium text-zinc-600">Tanggal kembali</label>
            <input name="tanggal_kembali" type="date" value="{{ old('tanggal_kembali', $pengembalian->tanggal_kembali->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kondisi alat</label>
            <input name="kondisi_alat" value="{{ old('kondisi_alat', $pengembalian->kondisi_alat) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Catatan</label>
            <textarea name="catatan" rows="2" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('catatan', $pengembalian->catatan) }}</textarea>
        </div>
        <p class="text-xs text-zinc-500">Denda dihitung ulang dari selisih tanggal.</p>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.pengembalians.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
