<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Support\Format;

class ModuleService
{
    public function allowed(string $key, User $user): bool
    {
        return in_array($user->role, config("modules.{$key}.roles", []), true);
    }

    // Bentuk seragam: ['kolom' => [...], 'baris' => [[...], ...]]. Null untuk modul segera.
    public function build(string $key, User $user, ?string $kata = null): ?array
    {
        if (config("modules.{$key}.status") === 'segera') {
            return null;
        }

        return match ($key) {
            'laporan' => $this->laporan($kata),
            'riwayat' => $this->riwayat($user),
            default   => null,
        };
    }

    private function laporan(?string $kata): array
    {
        $baris = Transaction::penjualan()->selesai()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS jumlah, SUM(total) AS omzet")
            ->groupBy('bulan')
            ->orderByDesc('bulan')
            ->limit(12)
            ->get()
            ->filter(fn ($r) => $kata = null || $kata === '' || str_contains($r->bulan, trim($kata)))
            ->map(fn ($r) => [$r->bulan, Format::angka($r->jumlah), Format::rupiah($r->omzet)])
            ->values()
            ->all();

        return ['kolom' => ['Bulan', 'Jumlah Transaksi', 'Total Penjualan'], 'baris' => $baris];
    }

    private function riwayat(User $user): array
    {
        $baris = Transaction::visibleTo($user)->penjualan()->latest('created_at')->limit(50)->get()
            ->map(fn (Transaction $t) => [
                $t->invoice_no ?? '—',
                Format::tanggal($t->created_at),
                Format::rupiah($t->total),
                $t->status,
            ])
            ->all();

        return ['kolom' => ['Invoice', 'Tanggal', 'Total', 'Status'], 'baris' => $baris];
    }
}
