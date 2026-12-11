<?php

namespace App\Services;

use App\Models\DetailQty;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Support\Format;
use App\Support\Periode;
// use App\Support\StockQty;

class DashboardService
{
    public function for(User $user, ?string $kata = null): array
    {
        return $user->isOwner() ? $this->owner($kata) : $this->member($user);
    }

    private function owner(?string $kata): array
    {
        $ini  = Periode::bulanIni();
        $lalu = Periode::bulanLalu();

        $jualIni  = Transaction::totalPenjualan($ini);
        $jualLalu = Transaction::totalPenjualan($lalu);
        $trxIni   = Transaction::jumlahPenjualan($ini);
        $trxLalu  = Transaction::jumlahPenjualan($lalu);

        return [
            'stats' => [
                $this->kartu('Total Penjualan', $jualIni, 'rupiah', 'bi-cash-stack', Format::persen($jualIni, $jualLalu)),
                $this->kartu('Total Transaksi', $trxIni, 'angka', 'bi-receipt', Format::persen($trxIni, $trxLalu), 'transaksi'),
                $this->kartu('Nilai Inventori', DetailQty::totalNilai(), 'rupiah', 'bi-box-seam'),
                $this->kartu('Total Stok', DetailQty::totalPcs(), 'angka', 'bi-stack', null, 'pcs'),
            ],
            'cashflow'    => $this->cashflow($ini),
            'inventory'   => $this->inventory($kata),
            'topProducts' => $this->topProducts(),
        ];
    }

    private function member(User $user): array
    {
        $terakhir = Transaction::visibleTo($user)->selesai()->latest('created_at')->value('created_at');

        return [
            'stats' => [
                $this->kartu('Status', $user->is_member ? 'Member' : 'Belum member', 'teks', 'bi-award'),
                $this->kartu('Total Transaksi', (int) $user->total_transaksi, 'angka', 'bi-receipt', null, 'transaksi'),
                $this->kartu('Belanja Terakhir', Format::tanggal($terakhir), 'teks', 'bi-clock-history'),
            ],
            'cashflow'    => null,
            'inventory'   => null,
            'topProducts' => null,
        ];
    }

    private function kartu(string $label, $value, string $format, string $icon, ?array $delta = null, ?string $satuan = null): array
    {
        return compact('label', 'value', 'format', 'icon', 'delta', 'satuan');
    }

    private function cashflow(array $periode): array
    {
        return [
            'labels'  => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            'income'  => Transaction::totalPerMinggu('sell', ...$periode),
            'expense' => Transaction::totalPerMinggu('buy', ...$periode),
        ];
    }

    private function inventory(?string $kata): array
    {
        return StockBarang::aktif()->denganStok()->cari($kata)
        // ->limit(20)
        ->get()
            ->map(fn (StockBarang $s) => [
                'nama'  => $s->nama_barang,
                'stok'  => $s->stokLabel(),
                'harga' => $s->harga(),
                'nilai' => (float) $s->nilai,
                'menipis' => $s->menipis(),
            ])
            ->sortBy([
                ['menipis', 'desc'],    // barang menipis tampil paling atas agar owner lebih aware
                ['nilai', 'desc']      // lalu di susul dengan nilai terbesar
,            ])
            ->values()
            ->take(10)
            ->all();
    }

    private function topProducts(): array
    {
        return TransactionItem::terlaris(5)->get()
            ->map(fn ($r) => [
                'nama'    => $r->nama_barang,
                'satuan'  => $r->type,
                'terjual' => (float) $r->terjual,
            ])
            ->all();
    }
}
