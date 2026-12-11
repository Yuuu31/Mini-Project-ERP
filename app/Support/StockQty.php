<?php

namespace App\Support;

class StockQty
{
    // 2 dus x 20 pcs = 40 pcs
    public static function toPcs(float $jumlahSatuan, float $baseQty): float
    {
        return round($jumlahSatuan * $baseQty, 3);
    }

    // 13 pcs, isi 10 -> ['satuan' => 1, 'sisa_pcs' => 3]
    public static function breakdown(float $pcs, float $baseQty): array
    {
        $base = (int) $baseQty;
        $p = (int) $pcs;

        return ['satuan' => intdiv($p, $base), 'sisa_pcs' => $p % $base];
    }

    // 13 pcs, isi 10, satuan slop -> "1 slop 3 pcs"
    public static function label(float $pcs, float $baseQty, string $satuan): string
    {
        $b = self::breakdown($pcs, $baseQty);
        $parts = [];

        if ($b['satuan'] > 0) {
            $parts[] = $b['satuan'].' '.$satuan;
        }
        if ($b['sisa_pcs'] > 0 || $parts === []) {
            $parts[] = $b['sisa_pcs'].' pcs';
        }

        return implode(' ', $parts);
    }
}
