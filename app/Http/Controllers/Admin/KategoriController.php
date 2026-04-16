<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategoris = Kategori::query()->orderBy('nama')->paginate(15);

        return view('admin.kategoris.index', compact('kategoris'));
    }

    public function create(): View
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($data['nama']);
        $base = $slug;
        $i = 1;
        while (Kategori::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        Kategori::query()->create([
            'nama' => $data['nama'],
            'slug' => $slug,
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        ActivityLogger::log('kategori.create', 'Menambah kategori: '.$data['nama']);

        return redirect()->route('admin.kategoris.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori): View
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $slug = Str::slug($data['nama']);
        if ($slug !== $kategori->slug) {
            $base = $slug;
            $i = 1;
            while (Kategori::query()->where('slug', $slug)->where('id', '!=', $kategori->id)->exists()) {
                $slug = $base.'-'.$i;
                $i++;
            }
        }

        $kategori->update([
            'nama' => $data['nama'],
            'slug' => $slug,
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        ActivityLogger::log('kategori.update', 'Memperbarui kategori: '.$kategori->nama);

        return redirect()->route('admin.kategoris.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $nama = $kategori->nama;
        $kategori->delete();

        ActivityLogger::log('kategori.delete', 'Menghapus kategori: '.$nama);

        return redirect()->route('admin.kategoris.index')->with('status', 'Kategori berhasil dihapus.');
    }
}
