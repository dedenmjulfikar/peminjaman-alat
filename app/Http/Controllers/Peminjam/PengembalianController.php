<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Services\ActivityLogger;
use App\Services\PeminjamanFlowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function create(Request $request): View
    {
        $peminjamanId = $request->integer('peminjaman_id');
        $selected = $peminjamanId
            ? Peminjaman::query()
                ->where('user_id', auth()->id())
                ->with('alat')
                ->findOrFail($peminjamanId)
            : null;

        $siap = Peminjaman::query()
            ->with('alat')
            ->where('user_id', auth()->id())
            ->where('status', 'disetujui')
            ->whereDoesntHave('pengembalian')
            ->orderBy('tanggal_selesai')
            ->get();

        return view('peminjam.pengembalians.create', compact('selected', 'siap'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'peminjaman_id' => ['required', 'exists:peminjamans,id'],
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_alat' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string'],
        ]);

        $peminjaman = Peminjaman::query()
            ->where('user_id', auth()->id())
            ->findOrFail($data['peminjaman_id']);

        try {
            PeminjamanFlowService::recordPengembalian($peminjaman, [
                'tanggal_kembali' => $data['tanggal_kembali'],
                'kondisi_alat' => $data['kondisi_alat'],
                'catatan' => $data['catatan'] ?? null,
            ], null);
        } catch (\Throwable $e) {
            return back()->withErrors(['peminjaman_id' => $e->getMessage()])->withInput();
        }

        ActivityLogger::log('pengembalian.pengguna', 'Peminjam mengembalikan #'.$peminjaman->id, auth()->id());

        return redirect()->route('peminjam.peminjamans.index')->with('status', 'Pengembalian dicatat. Terima kasih.');
    }
}
