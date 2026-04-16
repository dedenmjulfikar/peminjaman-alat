<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $dari = $request->date('dari')?->toDateString() ?? now()->startOfMonth()->toDateString();
        $sampai = $request->date('sampai')?->toDateString() ?? now()->toDateString();

        $peminjamans = Peminjaman::query()
            ->with(['user', 'alat.kategori'])
            ->whereBetween('created_at', [$dari.' 00:00:00', $sampai.' 23:59:59'])
            ->orderByDesc('created_at')
            ->limit(500)
            ->get();

        $pengembalians = Pengembalian::query()
            ->with(['peminjaman.user', 'peminjaman.alat'])
            ->whereBetween('tanggal_kembali', [$dari, $sampai])
            ->orderByDesc('tanggal_kembali')
            ->limit(500)
            ->get();

        $totalDenda = (int) $pengembalians->sum('denda');

        return view('petugas.laporan.index', compact('peminjamans', 'pengembalians', 'dari', 'sampai', 'totalDenda'));
    }

    public function print(Request $request): View
    {
        $dari = $request->date('dari')?->toDateString() ?? now()->startOfMonth()->toDateString();
        $sampai = $request->date('sampai')?->toDateString() ?? now()->toDateString();

        $peminjamans = Peminjaman::query()
            ->with(['user', 'alat.kategori'])
            ->whereBetween('created_at', [$dari.' 00:00:00', $sampai.' 23:59:59'])
            ->orderByDesc('created_at')
            ->limit(500)
            ->get();

        $pengembalians = Pengembalian::query()
            ->with(['peminjaman.user', 'peminjaman.alat'])
            ->whereBetween('tanggal_kembali', [$dari, $sampai])
            ->orderByDesc('tanggal_kembali')
            ->limit(500)
            ->get();

        $totalDenda = (int) $pengembalians->sum('denda');

        return view('petugas.laporan.print', compact('peminjamans', 'pengembalians', 'dari', 'sampai', 'totalDenda'));
    }
}
