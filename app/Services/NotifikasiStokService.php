<?php

namespace App\Services;

use App\Jobs\KirimNotifikasiStokMenipis;
use App\Models\StockBarang;

// Satu-satunya tempat yang memutuskan kapan notifikasi stok menipis perlu dikirim.
// Email dikirim jika dalam satu transaksi ada barang yang berpindah dari
// di atas batas minimum ke batas minimum atau di bawahnya.
class NotifikasiStokService
{
    // id barang => stok sebelum transaksi (yang pertama dicatat)
    private array $sebelum = [];

    // id barang => stok sesudah transaksi (yang terakhir dicatat)
    private array $sesudah = [];

    // Dipanggil dari StockService::apply()
    public function catat(array $perubahan): void
    {
        foreach ($perubahan as $id => $angka) {
            $this->sebelum[$id] ??= $angka['sebelum'];
            $this->sesudah[$id] = $angka['sesudah'];
        }
    }

    // Dipanggil sekali setelah transaksi berhasil (lihat TransactionService::jalankan)
    public function selesai(): void
    {
        $sebelum = $this->sebelum;
        $sesudah = $this->sesudah;
        $this->batalkan();

        if ($sebelum === []) {
            return;
        }

        $barang = StockBarang::whereIn('id', array_keys($sebelum))->get()->keyBy('id');

        foreach ($sebelum as $id => $awal) {
            $b = $barang->get($id);

            if (! $b || (float) $b->stok_minimum <= 0) {
                continue;
            }

            $min = (float) $b->stok_minimum;

            if ($awal > $min && $sesudah[$id] <= $min) {
                // Ada barang yang baru menipis: satu email untuk semua barang yang menipis
                KirimNotifikasiStokMenipis::dispatch()->afterCommit();
                return;
            }
        }
    }

    // Dipanggil saat transaksi gagal, atau setelah selesai() membaca datanya
    public function batalkan(): void
    {
        $this->sebelum = [];
        $this->sesudah = [];
    }
}
