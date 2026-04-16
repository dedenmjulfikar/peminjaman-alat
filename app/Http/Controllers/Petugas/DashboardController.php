<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('petugas.dashboard', [
            'menunggu' => Peminjaman::query()->where('status', 'menunggu')->count(),
            'disetujuiAktif' => Peminjaman::query()->where('status', 'disetujui')->count(),
            'kembaliBulanIni' => Pengembalian::query()
                ->whereMonth('tanggal_kembali', now()->month)
                ->whereYear('tanggal_kembali', now()->year)
                ->count(),
        ]);
    }
}
