@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Kembalikan alat</h1>

    @if ($siap->isEmpty())
        <p class="text-sm text-zinc-500">Tidak ada peminjaman yang siap dikembalikan.</p>
        <a href="{{ route('peminjam.peminjamans.index') }}" class="mt-4 inline-block text-sm text-indigo-600 hover:underline">← Kembali</a>
    @else
        <form method="POST" action="{{ route('peminjam.pengembalians.store') }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium text-zinc-600">Peminjaman</label>
                <select name="peminjaman_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                    @foreach ($siap as $p)
                        <option value="{{ $p->id }}" @selected($selected && $selected->id === $p->id)>
                            {{ $p->alat->nama }} — jatuh tempo {{ $p->tanggal_selesai->format('d/m/Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-600">Tanggal kembali</label>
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
            <p class="text-xs text-zinc-500">Denda dihitung otomatis jika terlambat (Rp {{ number_format(config('peminjaman.denda_per_hari'), 0, ',', '.') }} / hari).</p>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Kirim</button>
                <a href="{{ route('peminjam.peminjamans.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
            </div>
        </form>
    @endif
@endsection
