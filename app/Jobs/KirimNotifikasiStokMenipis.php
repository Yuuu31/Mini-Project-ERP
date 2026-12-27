<?php

namespace App\Jobs;

use App\Mail\StokMenipisMail;
use App\Models\StockBarang;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class KirimNotifikasiStokMenipis implements ShouldQueue
{
    use Queueable;

    public function  handle(): void
    {
        // Seluruh barang yang sedang menipis saat job dijalankan, bukan hanya yang baru berubah

        $menipis = StockBarang::denganStok()->get()->filter->menipis()->values();

        if ($menipis->isEmpty()) {
            return;
        }

        // Semua owner aktif. Daftar ini bisa diganti nanti tanpa mengubah job.
        User::where('role', User::ROLE_OWNER)->where('is_active', true)->get()
            ->each(fn (User $owner) => Mail::to($owner->email)->send(new StokMenipisMail($menipis)));
    }
}
