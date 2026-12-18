<?php

namespace App\Exports\Sheets;
class PembelianSheet extends BaseSheet
{
    public function title(): string
    {
        return 'Pembelian';
    }

    protected function judul(): string
    {
        return 'Laporan Pembelian Bulanan';
    }

    public function headings(): array
    {
        return ['Bulan', 'Jumlah Transaksi', 'Total Pembelian', 'Dibayar Tunai', 'Tagihan Utang', 'Sisa Utang'];
    }

    protected function barisData(array $b): array
    {
        return [$b['label'], $b['jumlah_beli'], $b['total_beli'], $b['dibayar_tunai'], $b['tagihan_utang'], $b['sisa_utang']];
    }

    protected function kolomUang(): array
    {
        return ['C', 'D', 'E', 'F'];
    }

    protected function kolomAngka(): array
    {
        return ['B'];
    }

    protected function kolomTotal(): array
    {
        return ['B', 'C', 'D', 'E', 'F'];
    }
}
