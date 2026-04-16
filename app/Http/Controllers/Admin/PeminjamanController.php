<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PeminjamanFlowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $peminjamans = Peminjaman::query()
            ->with(['user', 'alat.kategori', 'pengembalian'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.peminjamans.index', compact('peminjamans', 'status'));
    }

    public function create(): View
    {
        $users = User::query()->where('role', 'peminjam')->orderBy('name')->get();
        $alats = Alat::query()->with('kategori')->orderBy('nama')->get();

        return view('admin.peminjamans.create', compact('users', 'alats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'alat_id' => ['required', 'exists:alats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'ditolak'])],
            'catatan' => ['nullable', 'string'],
        ]);

        $user = User::query()->findOrFail($data['user_id']);
        if ($user->role !== 'peminjam') {
            return back()->withErrors(['user_id' => 'Pilih akun peminjam.'])->withInput();
        }

        try {
            $peminjaman = DB::transaction(function () use ($data) {
                if ($data['status'] === 'disetujui') {
                    $alat = Alat::query()->lockForUpdate()->findOrFail($data['alat_id']);
                    if ($alat->stok < $data['jumlah']) {
                        throw new \RuntimeException('Stok tidak mencukupi untuk disetujui langsung.');
                    }
                }

                $row = Peminjaman::query()->create([
                    'user_id' => $data['user_id'],
                    'alat_id' => $data['alat_id'],
                    'jumlah' => $data['jumlah'],
                    'tanggal_mulai' => $data['tanggal_mulai'],
                    'tanggal_selesai' => $data['tanggal_selesai'],
                    'status' => $data['status'],
                    'catatan' => $data['catatan'] ?? null,
                    'diproses_oleh' => $data['status'] !== 'menunggu' ? auth()->id() : null,
                    'disetujui_at' => $data['status'] === 'disetujui' ? now() : null,
                ]);

                if ($data['status'] === 'disetujui') {
                    Alat::query()->whereKey($data['alat_id'])->decrement('stok', $data['jumlah']);
                }

                return $row;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['alat_id' => $e->getMessage()])->withInput();
        }

        ActivityLogger::log('peminjaman.create', 'Admin membuat peminjaman #'.$peminjaman->id);

        return redirect()->route('admin.peminjamans.index')->with('status', 'Data peminjaman disimpan.');
    }

    public function show(Peminjaman $peminjaman): View
    {
        $peminjaman->load(['user', 'alat.kategori', 'pengembalian', 'diprosesOleh']);

        return view('admin.peminjamans.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman): View
    {
        $users = User::query()->where('role', 'peminjam')->orderBy('name')->get();
        $alats = Alat::query()->with('kategori')->orderBy('nama')->get();

        return view('admin.peminjamans.edit', compact('peminjaman', 'users', 'alats'));
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'alat_id' => ['required', 'exists:alats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'ditolak', 'selesai'])],
            'catatan' => ['nullable', 'string'],
        ]);

        // Editing complex state with stock is error-prone; keep notes-only for approved+returned
        $peminjaman->update([
            'user_id' => $data['user_id'],
            'alat_id' => $data['alat_id'],
            'jumlah' => $data['jumlah'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        ActivityLogger::log('peminjaman.update', 'Memperbarui peminjaman #'.$peminjaman->id);

        return redirect()->route('admin.peminjamans.index')->with('status', 'Peminjaman diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        $peminjaman->load('pengembalian');

        if ($peminjaman->status === 'disetujui' && ! $peminjaman->pengembalian) {
            Alat::query()->whereKey($peminjaman->alat_id)->increment('stok', $peminjaman->jumlah);
        }

        $id = $peminjaman->id;
        $peminjaman->delete();

        ActivityLogger::log('peminjaman.delete', 'Menghapus peminjaman #'.$id);

        return redirect()->route('admin.peminjamans.index')->with('status', 'Peminjaman dihapus.');
    }

    public function approve(Peminjaman $peminjaman): RedirectResponse
    {
        try {
            PeminjamanFlowService::approve($peminjaman, (int) auth()->id());
        } catch (\Throwable $e) {
            return back()->withErrors(['approve' => $e->getMessage()]);
        }

        ActivityLogger::log('peminjaman.approve', 'Menyetujui peminjaman #'.$peminjaman->id);

        return back()->with('status', 'Peminjaman disetujui.');
    }

    public function reject(Peminjaman $peminjaman): RedirectResponse
    {
        try {
            PeminjamanFlowService::reject($peminjaman, (int) auth()->id());
        } catch (\Throwable $e) {
            return back()->withErrors(['reject' => $e->getMessage()]);
        }

        ActivityLogger::log('peminjaman.reject', 'Menolak peminjaman #'.$peminjaman->id);

        return back()->with('status', 'Peminjaman ditolak.');
    }
}
