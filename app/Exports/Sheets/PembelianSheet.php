<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Support\Format;

class PembelianSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private array $bulanan) {}

    public function title(): string
    {
        return 'Pembelian';
    }

    public function headings(): array
    {
        return ['Bulan', 'Jumlah Transaksi', 'Total Pembelian', 'Dibayar Tunai', 'Tagihan Utang', 'Sisa Utang'];
    }

    public function array(): array
    {
        return array_map(fn (array $b) => [
            $b['label'],
            $b['jumlah_beli'],
            $b['total_beli'],
            $b['dibayar_tunai'],
            $b['tagihan_utang'],
            $b['sisa_utang'],
        ], $this->bulanan);
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]
            ],
            'C2:F13' => ['numberFormat' => ['formatCode' => Format::EXCEL_RUPIAH,
            ],
        ],
    ];
    }
}
