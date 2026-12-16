<?php

namespace App\Exports;

use App\Exports\Sheets\LabaSheet;
use App\Exports\Sheets\PembelianSheet;
use App\Exports\Sheets\PenjualanSheet;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

// Satu file, tiga sheet. Hitungan di ambil dari ReportService, bukan dihitung disini.
class LaporanBulananExport implements Export, WithMultipleSheets
{
    public function __construct(private array $bulanan) {}

    public function sheets(): array
    {
        return [
            new PenjualanSheet($this->bulanan),
            new PembelianSheet($this->bulanan),
            new LabaSheet($this->bulanan),
        ];
    }
}
