<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Support\Format;

class LabaSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private array $bulanan) {}

    public function title(): string
    {
        return 'Laba';
    }

    public function headings(): array
    {
        return ['Bulan', 'Total Bersih Penjualan', 'Total Pembelian', 'Laba / Rugi'];
    }

    public function array(): array
    {
        return array_map(fn (array $b) => [
            $b['label'],
            $b['total_bersih'],
            $b['total_beli'],
            $b['laba'],
        ], $this->bulanan);
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]
            ],
            'B2:D13' => ['numberFormat' => ['formatCode' => Format::EXCEL_RUPIAH,
            ],
        ],
    ];
    }
}
