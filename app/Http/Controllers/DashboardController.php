<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(Request $request): View
    {
        $data = $this->dashboard->for($request->user(), $request->query('q'));

        // Eksplisit: setiap kunci menjadi variabel di view
        return view('dashboard.index')
            ->with('stats', $data['stats'])
            ->with('cashflow', $data['cashflow'])
            ->with('inventory', $data['inventory'])
            ->with('topProducts', $data['topProducts']);
    }
}
