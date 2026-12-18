<?php

namespace App\Http\Controllers;

use App\Exports\LaporanBulananExport;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    public function __construct(private ReportService $laporan) {}

    public function export(Request $request): BinaryFileResponse
    {
        $tahun = (int) $request->query('tahun', now()->year);

        $bulanan = $this->laporan->bulanan($tahun);

        return Excel::download(
            new LaporanBulananExport($bulanan, $tahun),
            "laporan-bulanan-{$tahun}.xlsx"
        );
    }
}
