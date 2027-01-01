<?php

namespace App\Jobs;

use App\Mail\StokMenipisMail;
use App\Models\StockBarang;
use App\Support\Penerima;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class KirimNotifikasiStokMenipis implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $menipis = StockBarang::denganStok()->get()->filter->menipis()->values();

        if ($menipis->isEmpty()) {
            return;
        }

        foreach (Penerima::stokMenipis() as $email) {
            // Satu email per penerima, supaya penerima tidak melihat alamat penerima lain.
            // Jika satu alamat gagal, penerima lain tetap menerima.
            try {
                Mail::to($email)->send(new StokMenipisMail($menipis));
            } catch (\Throwable $e) {
                Log::warning("Gagal kirim notifikasi stok ke {$email}: ".$e->getMessage());
            }
        }
    }
}
