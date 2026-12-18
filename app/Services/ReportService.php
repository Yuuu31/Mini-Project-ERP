<?php

namespace App\Services;

use App\Models\Payable;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

// Satu-satunya tempat menghitung angka laporan bulanan
// Dipakai oleh export Excel dan bisa dipakai halaman laporan nanti.
class ReportService
{
    // Hasil satu tahun: 12 baris, satu per bulan. Bulan tanpa transaksi tetap ada dengan nol.
    public function bulanan(int $tahun): array
    {
        \Carbon\Carbon::setLocale('id');

        $penjualan = $this->penjualanPerBulan($tahun);
        $pembelian = $this->pembelianPerBulan($tahun);

        $hasil = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $kunci = sprintf('%d-%02d', $tahun, $bulan);

            $jual = $penjualan[$kunci] ?? null;
            $beli = $pembelian[$kunci] ?? null;

            $totalJual  = (float) ($jual->total ?? 0);
            $diskon     = (float) ($jual->diskon ?? 0);
            $totalBeli  = (float) ($beli->total ?? 0);
            $tunai      = (float) ($beli->tunai ?? 0);
            $tagihan    = (float) ($beli->tagihan ?? 0);
            $sisaUtang  = (float) ($beli->sisa ?? 0);

            $hasil[] = [
                'bulan'         => $kunci,
                'label'         => \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y'),

                // Penjualan
                'jumlah_jual'       => (int) ($jual->jumlah ?? 0),
                'total_jual'        => $totalJual,
                'total_diskon'      => $diskon,
                'total_bersih'      => $totalJual - $diskon,

                // Pembelian
                'jumlah_beli'       => (int) ($beli->jumlah ?? 0),
                'total_beli'        => $totalBeli,
                'dibayar_tunai'     => $tunai,
                'tagihan_utang'     => $tagihan,
                'sisa_utang'        => $sisaUtang,

                // Laba: penjualan bersih dikurangi pembelian (arus pengeluaran per bulan)
                'laba'  => ($totalJual - $diskon) - $totalBeli,
            ];
        }

        return $hasil;
    }

    private function penjualanPerBulan(int $tahun): array
    {
        return Transaction::penjualan()->selesai()
        ->whereYear('created_at', $tahun)
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS jumlah, SUM(total) AS total, SUM(discount_amount) AS diskon")
        ->groupBy('bulan')
        ->get()
        ->keyBy('bulan')
        ->all();
    }

    private function pembelianPerBulan(int $tahun): array
    {
        // Sisa utang per bulan pembelian: tagihan - cicilan, untuk utang yang belum dibatalkan
        $utang = Payable::query()
            ->join('transactions as t', 't.id', '=', 'payables.transaction_id')
            ->where('payables.status', '!=', Payable::DIBATALKAN)
            ->selectRaw("DATE_FORMAT(t.created_at, '%Y-%m') AS bulan, SUM(payables.total_tagihan) AS tagihan, SUM(payables.total_tagihan - payables.total_dibayar) AS sisa")
            ->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        return Transaction::pembelian()->selesai()
            ->whereYear('created_at', $tahun)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS jumlah, SUM(total) AS total, SUM(dp) AS tunai")
            ->groupBy('bulan')
            ->get()
            ->map(function ($r) use ($utang) {
                $u = $utang->get($r->bulan);

                // Dibayar tunai = DP saat pembelian + pembelian lunas (total dikurangi tagihan utang)
                $r->tagihan = (float) ($u->tagihan ?? 0);
                $r->sisa    = (float) ($u->sisa ?? 0);
                $r->tunai   = (float) $r->total - $r->tagihan;

                return $r;
            })
            ->keyBy('bulan')
            ->all();
    }
}

