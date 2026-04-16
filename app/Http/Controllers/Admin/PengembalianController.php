<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Services\ActivityLogger;
use App\Support\DendaCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $pengembalians = Pengembalian::query()
            ->with(['peminjaman.user', 'peminjaman.alat'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('peminjaman.alat', fn ($a) => $a->where('nama', 'like', "%{$q}%"))
                    ->orWhereHas('peminjaman.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->orderByDesc('tanggal_kembali')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pengembalians.index', compact('pengembalians', 'q'));
    }

    public function create(Request $request): View
    {
        $peminjamanId = $request->integer('peminjaman_id');
        $peminjaman = $peminjamanId
            ? Peminjaman::query()->with('alat', 'user')->findOrFail($peminjamanId)
            : null;

        $siapKembali = Peminjaman::query()
            ->with(['alat', 'user'])
            ->where('status', 'disetujui')
            ->whereDoesntHave('pengembalian')
            ->orderByDesc('tanggal_selesai')
            ->limit(100)
            ->get();

        return view('admin.pengembalians.create', compact('peminjaman', 'siapKembali'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'peminjaman_id' => ['required', 'exists:peminjamans,id'],
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_alat' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string'],
        ]);

        $peminjaman = Peminjaman::query()->with('pengembalian')->findOrFail($data['peminjaman_id']);

        try {
            \App\Services\PeminjamanFlowService::recordPengembalian($peminjaman, [
                'tanggal_kembali' => $data['tanggal_kembali'],
                'kondisi_alat' => $data['kondisi_alat'],
                'catatan' => $data['catatan'] ?? null,
            ], (int) auth()->id());
        } catch (\Throwable $e) {
            return back()->withErrors(['peminjaman_id' => $e->getMessage()])->withInput();
        }

        ActivityLogger::log('pengembalian.create', 'Mencatat pengembalian untuk peminjaman #'.$peminjaman->id);

        return redirect()->route('admin.pengembalians.index')->with('status', 'Pengembalian dicatat.');
    }

    public function show(Pengembalian $pengembalian): View
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.alat.kategori', 'dicatatOleh']);

        return view('admin.pengembalians.show', compact('pengembalian'));
    }

    public function edit(Pengembalian $pengembalian): View
    {
        $pengembalian->load(['peminjaman.alat', 'peminjaman.user']);

        return view('admin.pengembalians.edit', compact('pengembalian'));
    }

    public function update(Request $request, Pengembalian $pengembalian): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_alat' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string'],
        ]);

        $peminjaman = $pengembalian->peminjaman;

        $denda = DendaCalculator::hitung($peminjaman->tanggal_selesai, $data['tanggal_kembali']);

        DB::transaction(function () use ($pengembalian, $data, $denda) {
            $pengembalian->update([
                'tanggal_kembali' => $data['tanggal_kembali'],
                'denda' => $denda,
                'kondisi_alat' => $data['kondisi_alat'],
                'catatan' => $data['catatan'] ?? null,
                'dicatat_oleh' => auth()->id(),
            ]);
        });

        ActivityLogger::log('pengembalian.update', 'Memperbarui pengembalian #'.$pengembalian->id);

        return redirect()->route('admin.pengembalians.index')->with('status', 'Pengembalian diperbarui.');
    }

    public function destroy(Pengembalian $pengembalian): RedirectResponse
    {
        DB::transaction(function () use ($pengembalian) {
            $peminjaman = $pengembalian->peminjaman()->lockForUpdate()->firstOrFail();
            $alat = $peminjaman->alat()->lockForUpdate()->firstOrFail();

            $alat->decrement('stok', $peminjaman->jumlah);
            $peminjaman->update(['status' => 'disetujui']);
            $pengembalian->delete();
        });

        ActivityLogger::log('pengembalian.delete', 'Menghapus catatan pengembalian (stok dikoreksi).');

        return redirect()->route('admin.pengembalians.index')->with('status', 'Pengembalian dihapus dan stok dikoreksi.');
    }
}
