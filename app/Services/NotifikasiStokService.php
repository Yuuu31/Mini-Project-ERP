<?php

namespace App\Services;

use App\Jobs\KirimNotifikasiStokMenipis;
use App\Models\StockBarang;

// Satu-satunya tempat yang memutuskan apakah notifikasi stok menipis perlu dikirim.
// Dipanggil setelah setiap perubahan stok (di dalam DB::transaction, lalu dijadwalkan.
class NotifikasiStokService
{
    // Cek satu barang setelah stoknya berubah
    public function periksa(StockBarang $barang): void
    {
        $barang->refresh();

        // Stok naik lagi di atas minimum: siap memberi tahu ulang nanti
        if (! $barang->menipis()) {
            if ($barang->sudah_diberitahu_menipis) {
                $barang->update(['sudah_diberitahu_menipis' => false]);
            }

            return;
        }

        // Sudah pernah diberi tahu dan belum naik lagi: jangan kirim ulang
        if ($barang->sudah_diberitahu_menipis) {
            return;
        }

        $barang->update(['sudah_diberitahu_menipis' =>true]);
        // Dikirim ke antrean supaya transaksi tidak menunggu SMTP
        KirimNotifikasiStokMenipis::dispatch($barang->id)->afterCommit();
    }

}
