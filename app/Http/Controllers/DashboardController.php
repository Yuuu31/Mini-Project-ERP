<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Support\Periode;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(Request $request): View
    {
        $filter = Periode::dariFilter(
            $request->query('preset', 'bulan_ini'),
            $request->query('tanggal'),
            $request->query('jenis', 'hari')
        );

        $data = $this->dashboard->for(
            $request->user(),
            $request->query('q'),
            $filter
        );

        // Eksplisit: setiap kunci menjadi variabel di view
        return view('dashboard.index')
            ->with('stats', $data['stats'])
            ->with('cashflow', $data['cashflow'])
            ->with('inventory', $data['inventory'])
            ->with('topProducts', $data['topProducts'])
            ->with('filter', $filter);
    }
}
