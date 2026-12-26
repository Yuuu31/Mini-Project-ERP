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

    public function __construct(private int $barangId) {}

    public function  handle(): void
    {
        $barang = StockBarang::denganStok()->find($this->barangId);

        // Barang sudah tidak menipis lagi saat job dijalankan: tidak perlu kirim
        if (! $barang || ! $barang->menipis()) {
            return;
        }

        // Semua owner aktif. Daftar ini bisa diganti nanti tanpa mengubah job.
        User::where('role', User::ROLE_OWNER)->where('is_active', true)->get()
            ->each(fn (User $owner) => Mail::to($owner->email)->send(new StokMenipisMail($barang)));
    }
}
