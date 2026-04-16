<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'jumlahUser' => User::query()->count(),
            'jumlahAlat' => Alat::query()->count(),
            'pinjamAktif' => Peminjaman::query()->whereIn('status', ['menunggu', 'disetujui'])->count(),
            'pinjamMenunggu' => Peminjaman::query()->where('status', 'menunggu')->count(),
        ]);
    }
}
