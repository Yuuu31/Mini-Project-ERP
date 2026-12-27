<?php

namespace App\Services;

use App\Services\NotifikasiStokService;
use App\Exceptions\ApiException;
use App\Models\DetailQty;
use App\Models\StockBarang;
use App\Support\StockQty;

class StockService
{
    // Satu-satunya tempat konversi satuan besar ke pcs
    public function toPcs(StockBarang $barang, float $qty, string $satuan): float
    {
        if ($qty <= 0) {
            throw ApiException::unprocessable('Jumlah harus lebih dari 0.');
        }

        $pcs = $satuan === 'satuan'
            ? StockQty::toPcs($qty, $barang->baseQty())
            : $qty;

        if (abs($pcs - round($pcs)) > 0.0001) {
            throw ApiException::unprocessable('Jumlah harus dalam pcs bulat.');
        }

        return round($pcs);
    }

    // Satu-satunya tempat yang mengubah actual_qty. Harus dipanggil di dalam DB::transaction.
    // $perubahan: [id_stock_barang => delta_pcs]. Baris dikunci dan diurutkan agar tidak deadlock.
    public function apply(array $perubahan): array
    {
        ksort($perubahan);

        $detail = DetailQty::whereIn('id_stock_barang', array_keys($perubahan))
        ->orderBy('id_stock_barang')
        ->lockForUpdate()
        ->get()
        ->keyBy('id_stock_barang');

        $sesudah = [];
        $catatan = [];

        foreach ($perubahan as $barangId => $delta) {
            $baris = $detail->get($barangId)
                ?? throw ApiException::unprocessable('Data stok barang tidak ditemukan.');



            $awal = (float) $baris->actual_qty;
            $baru = $awal + (float) $delta;

            if ($baru < 0) {
                throw ApiException::unprocessable(
                    'Stok tidak mencukupi. Sisa stok: '.$awal.' pcs.'
                );
            }

        $baris->actual_qty = $baru;
        $baris->save();

        $sesudah[$barangId] = $baru;
        $catatan[$barangId] = ['sebelum' => $awal, 'sesudah' => $baru];
        }

        app(NotifikasiStokService::class)->catat($catatan);

        return $sesudah;
    }
}
