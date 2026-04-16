@extends('layouts.app')

@section('title', 'Ubah kategori')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Ubah kategori</h1>
    <form method="POST" action="{{ route('admin.kategoris.update', $kategori) }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-medium text-zinc-600">Nama</label>
            <input name="nama" value="{{ old('nama', $kategori->nama) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.kategoris.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
