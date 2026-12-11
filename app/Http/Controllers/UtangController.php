<?php

namespace App\Http\Controllers;

use App\Http\Requests\BayarUtangRequest;
use App\Models\Payable;
use App\Services\PayableService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UtangController extends Controller
{
    public function __construct(private PayableService $utang) {}

    public function index(Request $request): View
    {
        return view('utang.index', [
            'daftar' => Payable::with('supplier', 'transaksi')
            ->cari($request->query('q'))
            ->orderByRaw('jatuh_tempo IS NULL, jatuh_tempo')
            ->paginate(20)
            ->withQueryString(),
        ]);
    }

    public function show(Payable $utang): View
    {
        return view('utang.show', [
            'utang' => $utang->load('supplier', 'transaksi', 'pembayaran'),
        ]);
    }

    public function bayar(BayarUtangRequest $request, Payable $utang): RedirectResponse
    {
        $data = $request->validated();

        $this->utang->bayar(
            $utang,
            (float) $data['jumlah'],
            $data['metode'],
            $data['catatan'] ?? null,
            $request->user()->id,
        );

        return $this->berhasil('utang.show', 'Pembayaran utang tercatat.', $utang);
    }
}
