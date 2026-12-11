<?php

namespace App\Http\Controllers;

use App\Services\ModuleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function __construct(private ModuleService $modules) {}

    public function index(Request $request, string $modul): View
    {
        abort_unless($this->modules->allowed($modul, $request->user()), 403);

        return view('modules.index', [
            'modul' => config("modules.{$modul}"),
            'data'  => $this->modules->build($modul, $request->user(), $request->query('q')),
        ]);
    }
}
