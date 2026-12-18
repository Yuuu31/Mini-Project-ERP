<?php

namespace App\Exports\Sheets;
class LabaSheet extends BaseSheet
{
    public function title(): string
    {
        return 'Laba';
    }

    protected function judul(): string
    {
        return 'Laporan Laba Rugi Bulanan';
    }

    public function headings(): array
    {
        return ['Bulan', 'Total Bersih Penjualan', 'Total Pembelian', 'Laba / Rugi'];
    }

    protected function barisData(array $b): array
    {
        return [$b['label'], $b['total_bersih'], $b['total_beli'], $b['laba']];
    }

    protected function kolomUang(): array
    {
        return ['B', 'C', 'D'];
    }

    protected function kolomAngka(): array
    {
        return [];
    }

    protected function kolomTotal(): array
    {
        return ['B', 'C', 'D'];
    }
}
