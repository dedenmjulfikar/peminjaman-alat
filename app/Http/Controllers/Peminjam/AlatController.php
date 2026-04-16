<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;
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
            ->paginate(12)
            ->withQueryString();

        $kategoris = \App\Models\Kategori::query()->orderBy('nama')->get();

        return view('peminjam.alats.index', compact('alats', 'kategoris', 'q', 'kategoriId'));
    }

    public function show(Alat $alat): View
    {
        $alat->load('kategori');

        return view('peminjam.alats.show', compact('alat'));
    }
}
