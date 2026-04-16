<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlatController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;

        $alats = Alat::query()
            ->with('kategori')
            ->when($q, fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%");
            }))
            ->when($kategoriId, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $kategoris = Kategori::query()->orderBy('nama')->get();

        return view('admin.alats.index', compact('alats', 'kategoris', 'q', 'kategoriId'));
    }

    public function create(): View
    {
        $kategoris = Kategori::query()->orderBy('nama')->get();

        return view('admin.alats.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:50', 'unique:alats,kode'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Alat::query()->create($data);

        ActivityLogger::log('alat.create', 'Menambah alat: '.$data['kode'].' — '.$data['nama']);

        return redirect()->route('admin.alats.index')->with('status', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat): View
    {
        $kategoris = Kategori::query()->orderBy('nama')->get();

        return view('admin.alats.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat): RedirectResponse
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:50', Rule::unique('alats', 'kode')->ignore($alat->id)],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $alat->update($data);

        ActivityLogger::log('alat.update', 'Memperbarui alat: '.$alat->kode);

        return redirect()->route('admin.alats.index')->with('status', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat): RedirectResponse
    {
        $label = $alat->kode;
        $alat->delete();

        ActivityLogger::log('alat.delete', 'Menghapus alat: '.$label);

        return redirect()->route('admin.alats.index')->with('status', 'Alat berhasil dihapus.');
    }
}
