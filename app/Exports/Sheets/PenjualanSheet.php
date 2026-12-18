<?php

namespace App\Exports\Sheets;
class PenjualanSheet extends BaseSheet
{
    public function title(): string
    {
        return 'Penjualan';
    }

    protected function judul(): string
    {
        return 'Laporan Penjualan Bulanan';
    }

    public function headings(): array
    {
        return ['Bulan', 'Jumlah Transaksi', 'Total Penjualan', 'Total Diskon', 'Total Bersih'];
    }

    protected function barisData(array $b): array
    {
        return [$b['label'], $b['jumlah_jual'], $b['total_jual'], $b['total_diskon'], $b['total_bersih']];
    }

    protected function kolomUang(): array
    {
        return ['C', 'D', 'E'];
    }

    protected function kolomAngka(): array
    {
        return ['B'];
    }

    protected function kolomTotal(): array
    {
        return ['B', 'C', 'D', 'E'];
    }
}
