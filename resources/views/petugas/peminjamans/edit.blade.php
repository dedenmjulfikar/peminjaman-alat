@extends('layouts.app')

@section('title', 'Ubah peminjaman')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Ubah peminjaman #{{ $peminjaman->id }}</h1>
    <form method="POST" action="{{ route('petugas.peminjamans.update', $peminjaman) }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-medium text-zinc-600">Peminjam</label>
            <select name="user_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" @selected(old('user_id', $peminjaman->user_id) == $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Alat</label>
            <select name="alat_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                @foreach ($alats as $a)
                    <option value="{{ $a->id }}" @selected(old('alat_id', $peminjaman->alat_id) == $a->id)>{{ $a->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Jumlah</label>
            <input name="jumlah" type="number" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-zinc-600">Mulai</label>
                <input name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $peminjaman->tanggal_mulai->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-zinc-600">Harus kembali</label>
                <input name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai', $peminjaman->tanggal_selesai->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Status</label>
            <select name="status" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                <option value="menunggu" @selected(old('status', $peminjaman->status) === 'menunggu')>Menunggu</option>
                <option value="disetujui" @selected(old('status', $peminjaman->status) === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected(old('status', $peminjaman->status) === 'ditolak')>Ditolak</option>
                <option value="selesai" @selected(old('status', $peminjaman->status) === 'selesai')>Selesai</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Catatan</label>
            <textarea name="catatan" rows="2" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('catatan', $peminjaman->catatan) }}</textarea>
        </div>
        <div class="flex flex-wrap gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('petugas.peminjamans.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
