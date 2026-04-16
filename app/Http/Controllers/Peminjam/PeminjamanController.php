<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(): View
    {
        $peminjamans = Peminjaman::query()
            ->with(['alat.kategori', 'pengembalian'])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('peminjam.peminjamans.index', compact('peminjamans'));
    }

    public function create(Request $request): View
    {
        $alatId = $request->integer('alat_id');
        $alat = $alatId ? Alat::query()->with('kategori')->findOrFail($alatId) : null;
        $alats = Alat::query()->with('kategori')->orderBy('nama')->get();

        return view('peminjam.peminjamans.create', compact('alat', 'alats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'alat_id' => ['required', 'exists:alats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan' => ['nullable', 'string'],
        ]);

        $alat = Alat::query()->findOrFail($data['alat_id']);
        if ($alat->stok < $data['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi untuk diajukan (akan dicek lagi saat disetujui).'])->withInput();
        }

        $peminjaman = Peminjaman::query()->create([
            'user_id' => auth()->id(),
            'alat_id' => $data['alat_id'],
            'jumlah' => $data['jumlah'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'status' => 'menunggu',
            'catatan' => $data['catatan'] ?? null,
        ]);

        ActivityLogger::log('peminjaman.ajukan', 'Peminjam mengajukan #'.$peminjaman->id, auth()->id());

        return redirect()->route('peminjam.peminjamans.index')->with('status', 'Pengajuan dikirim. Menunggu persetujuan petugas.');
    }

    public function show(Peminjaman $peminjaman): View
    {
        abort_unless($peminjaman->user_id === auth()->id(), 403);
        $peminjaman->load(['alat.kategori', 'pengembalian', 'diprosesOleh']);

        return view('peminjam.peminjamans.show', compact('peminjaman'));
    }
}
