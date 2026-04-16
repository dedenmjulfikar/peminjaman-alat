@extends('layouts.app')

@section('title', 'Ubah alat')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Ubah alat</h1>
    <form method="POST" action="{{ route('admin.alats.update', $alat) }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kategori</label>
            <select name="kategori_id" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected(old('kategori_id', $alat->kategori_id) == $kat->id)>{{ $kat->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Nama</label>
            <input name="nama" value="{{ old('nama', $alat->nama) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kode unik</label>
            <input name="kode" value="{{ old('kode', $alat->kode) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm font-mono" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Stok</label>
            <input name="stok" type="number" min="0" value="{{ old('stok', $alat->stok) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kondisi</label>
            <input name="kondisi" value="{{ old('kondisi', $alat->kondisi) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.alats.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
