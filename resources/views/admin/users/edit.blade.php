@extends('layouts.app')

@section('title', 'Ubah pengguna')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight">Ubah pengguna</h1>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="max-w-lg space-y-4 rounded-xl border border-zinc-200/80 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-medium text-zinc-600">Nama</label>
            <input name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Email</label>
            <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Peran</label>
            <select name="role" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm">
                <option value="peminjam" @selected(old('role', $user->role) === 'peminjam')>Peminjam</option>
                <option value="petugas" @selected(old('role', $user->role) === 'petugas')>Petugas</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Kata sandi baru (opsional)</label>
            <input name="password" type="password" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-zinc-600">Ulangi kata sandi</label>
            <input name="password_confirmation" type="password" class="mt-1 w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm" />
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm hover:bg-zinc-50">Batal</a>
        </div>
    </form>
@endsection
