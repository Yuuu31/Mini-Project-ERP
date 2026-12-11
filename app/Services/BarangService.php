<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\DetailQty;
use App\Models\StockBarang;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BarangService
{
    public function __construct(private TransactionService $transaksi) {}

    // Barang baru. Stok awal dicatat sebagai penyesuaian (ADJ), bukan angka mati.
    public function buat(array $data, User $aktor): StockBarang
    {
        return DB::transaction(function () use ($data, $aktor) {
            $barang = StockBarang::create($this->atribut($data));

            DetailQty::create([
                'id_stock_barang' => $barang->id,
                'base_qty'        => $data['base_qty'],
                'price'           => $data['price'],
                'actual_qty'      => 0,
            ]);

            $awal = (float) ($data['stok_awal'] ?? 0);

            if ($awal > 0) {
                $this->transaksi->penyesuaian($aktor, $barang->fresh('detail'), $awal, 'Stok awal');
            }

            return $barang;
        });
    }

    // Ubah data barang dan isi kemasan/harga. Stok nyata tidak berubah di sini (pakai penyesuaian).
    public function ubah(StockBarang $barang, array $data): StockBarang
    {
        return DB::transaction(function () use ($barang, $data) {
            $barang->update($this->atribut($data));

            $barang->detail()->update([
                'base_qty' => $data['base_qty'],
                'price'    => $data['price'],
            ]);

            return $barang->fresh('detail');
        });
    }

    public function sesuaikanStok(StockBarang $barang, float $delta, User $aktor, string $catatan): void
    {
        $this->transaksi->penyesuaian($aktor, $barang, $delta, $catatan);
    }

    public function toggleAktif(StockBarang $barang): StockBarang
    {
        $barang->update(['is_active' => ! $barang->is_active]);

        return $barang;
    }

    public function hapus(StockBarang $barang): void
    {
        if ($barang->sudahDipakai()) {
            throw ApiException::unprocessable('Barang sudah pernah ditransaksikan. Nonaktifkan saja.');
        }

        DB::transaction(function () use ($barang) {
            $barang->detail()->delete();
            $barang->delete();
        });
    }

    private function atribut(array $data): array
    {
        return [
            'kode_barang'  => $data['kode_barang'] ?? null,
            'nama_barang'  => $data['nama_barang'],
            'type'         => $data['type'],
            'stok_minimum' => $data['stok_minimum'] ?? 0,
            'is_active'    => $data['is_active'] ?? true,
        ];
    }
}
