@extends('layouts.app')

@section('title', 'Catat pengembalian')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Catat pengembalian</h1>
    <form method="POST" action="{{ route('admin.pengembalians.store') }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label class="block text-xs font-medium text-zinc-600">Peminjaman aktif</label>
            <select name="peminjaman_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                @foreach ($siapKembali as $p)
                    <option value="{{ $p->id }}" @selected($peminjaman && $peminjaman->id === $p->id)>
                        #{{ $p->id }} — {{ $p->user->name }} — {{ $p->alat->nama }} (jatuh tempo {{ $p->tanggal_selesai->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
            @if ($siapKembali->isEmpty())
                <p class="mt-2 text-xs text-amber-700">Tidak ada peminjaman disetujui yang belum dikembalikan.</p>
            @endif
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Tanggal kembali aktual</label>
            <input name="tanggal_kembali" type="date" value="{{ old('tanggal_kembali', now()->toDateString()) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kondisi alat</label>
            <input name="kondisi_alat" value="{{ old('kondisi_alat', 'baik') }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Catatan</label>
            <textarea name="catatan" rows="2" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('catatan') }}</textarea>
        </div>
        <p class="text-xs text-zinc-500">Denda dihitung otomatis jika melewati tanggal harus kembali ({{ config('peminjaman.denda_per_hari') }} / hari).</p>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.pengembalians.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
