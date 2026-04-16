<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DendaCalculator
{
    public static function hitung(
        CarbonInterface|string $tanggalJatuhTempo,
        CarbonInterface|string $tanggalKembali,
        ?int $dendaPerHari = null
    ): int {
        $due = \Carbon\Carbon::parse($tanggalJatuhTempo)->startOfDay();
        $back = \Carbon\Carbon::parse($tanggalKembali)->startOfDay();

        if ($back->lte($due)) {
            return 0;
        }

        $hariTerlambat = (int) $due->diffInDays($back);
        $tarif = $dendaPerHari ?? (int) config('peminjaman.denda_per_hari', 5000);

        return $hariTerlambat * $tarif;
    }
}
