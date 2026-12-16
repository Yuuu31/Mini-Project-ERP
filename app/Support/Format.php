<?php

namespace App\Support;

use Carbon\Carbon;

class Format
{
    public const EXCEL_RUPIAH = '"Rp "#,##0';
    
    public static function rupiah($nilai): string
    {
        return 'Rp '.number_format((float) $nilai, 0, ',', '.');
    }

    public static function angka($nilai): string
    {
        return number_format((float) $nilai, 0, ',', '.');
    }

    public static function tanggal($nilai): string
    {
        return $nilai ? Carbon::parse($nilai)->format('d/m/Y H:i') : '—';
    }

    // Perubahan dibanding periode sebelumnya. Null jika keduanya nol.
    public static function persen(float $sekarang, float $sebelumnya): ?array
    {
        if ($sekarang == 0.0 && $sebelumnya == 0.0) {
            return null;
        }

        if ($sebelumnya == 0.0) {
            return ['nilai' => 100.0, 'naik' => true];
        }

        $selisih = (($sekarang - $sebelumnya) / $sebelumnya) * 100;

        return ['nilai' => round(abs($selisih), 1), 'naik' => $selisih >= 0];
    }
}
