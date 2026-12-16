<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Support\Format;

class PenjualanSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private array $bulanan) {}

    public function title(): string
    {
        return 'Penjualan';
    }

    public function headings(): array
    {
        return ['Bulan', 'Jumlah_Transaksi', 'Total_Penjualan', 'Total_Diskon', 'Total_Bersih'];
    }

    public function array(): array
    {
        return array_map(fn (array $b) => [
            $b['label'],
            $b['jumlah_jual'],
            $b['total_jual'],
            $b['total_diskon'],
            $b['total_bersih'],
        ], $this->bulanan);
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]
            ],
            'C2:E13' => ['numberFormat' => ['formatCode' => Format::EXCEL_RUPIAH,
            ],
        ],
    ];
    }
}
