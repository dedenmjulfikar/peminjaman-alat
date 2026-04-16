<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Support\DendaCalculator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PeminjamanFlowService
{
    public static function approve(Peminjaman $peminjaman, int $processorId): void
    {
        DB::transaction(function () use ($peminjaman, $processorId) {
            /** @var Peminjaman $row */
            $row = Peminjaman::query()->lockForUpdate()->findOrFail($peminjaman->id);

            if ($row->status !== 'menunggu') {
                throw new RuntimeException('Peminjaman tidak dalam status menunggu.');
            }

            /** @var Alat $alat */
            $alat = Alat::query()->lockForUpdate()->findOrFail($row->alat_id);

            if ($alat->stok < $row->jumlah) {
                throw new RuntimeException('Stok alat tidak mencukupi.');
            }

            $alat->decrement('stok', $row->jumlah);

            $row->update([
                'status' => 'disetujui',
                'diproses_oleh' => $processorId,
                'disetujui_at' => now(),
            ]);
        });
    }

    public static function reject(Peminjaman $peminjaman, int $processorId): void
    {
        DB::transaction(function () use ($peminjaman, $processorId) {
            /** @var Peminjaman $row */
            $row = Peminjaman::query()->lockForUpdate()->findOrFail($peminjaman->id);

            if ($row->status !== 'menunggu') {
                throw new RuntimeException('Peminjaman tidak dalam status menunggu.');
            }

            $row->update([
                'status' => 'ditolak',
                'diproses_oleh' => $processorId,
                'disetujui_at' => null,
            ]);
        });
    }

    /**
     * @param  array{tanggal_kembali: string, kondisi_alat: string, catatan?: string|null}  $data
     */
    public static function recordPengembalian(Peminjaman $peminjaman, array $data, ?int $dicatatOlehId): Pengembalian
    {
        return DB::transaction(function () use ($peminjaman, $data, $dicatatOlehId) {
            /** @var Peminjaman $row */
            $row = Peminjaman::query()->lockForUpdate()->findOrFail($peminjaman->id);

            if ($row->status !== 'disetujui') {
                throw new RuntimeException('Hanya peminjaman yang disetujui yang dapat dikembalikan.');
            }

            if ($row->pengembalian) {
                throw new RuntimeException('Pengembalian sudah dicatat.');
            }

            $denda = DendaCalculator::hitung($row->tanggal_selesai, $data['tanggal_kembali']);

            $pengembalian = Pengembalian::query()->create([
                'peminjaman_id' => $row->id,
                'tanggal_kembali' => $data['tanggal_kembali'],
                'denda' => $denda,
                'kondisi_alat' => $data['kondisi_alat'],
                'catatan' => $data['catatan'] ?? null,
                'dicatat_oleh' => $dicatatOlehId,
            ]);

            /** @var Alat $alat */
            $alat = Alat::query()->lockForUpdate()->findOrFail($row->alat_id);
            $alat->increment('stok', $row->jumlah);

            $row->update(['status' => 'selesai']);

            return $pengembalian;
        });
    }
}
