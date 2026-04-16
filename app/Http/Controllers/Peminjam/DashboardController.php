<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $userId = auth()->id();

        $aktif = Peminjaman::query()
            ->with('alat')
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderByDesc('created_at')
            ->get();

        $riwayat = Peminjaman::query()
            ->with('alat')
            ->where('user_id', $userId)
            ->where('status', 'selesai')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return view('peminjam.dashboard', compact('aktif', 'riwayat'));
    }
}
