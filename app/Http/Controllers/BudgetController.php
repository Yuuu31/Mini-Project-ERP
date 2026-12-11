<?php

namespace App\Http\Controllers;

use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use App\Models\StockBarang;
use App\Models\User;
use App\Services\BudgetService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BudgetController extends Controller {
    public function __construct(private BudgetService $rab) {}

    public function index(Request $request): View
    {
        $daftar = Budget::query()
        ->cari($request->query('q'))
        ->latest('period_start')
        ->paginate(20)
        ->withQueryString();

        $progress = collect($daftar->items())
        ->mapWithKeys(fn (Budget $b) => [$b->id => $this->rab->total($b)]);

        return view('rab.index', ['daftar' => $daftar, 'progress' => $progress]);
    }

    public function create(): View
    {
        return view('rab.form', [
            'budget' => new Budget(),
            'barang' => StockBarang::opsi(tampilHarga: false),
            'baris'  => old('items', []),
        ]);
    }

    public function store(BudgetRequest $request): RedirectResponse
    {
        $budget = $this->rab->buat($request->validated(), $request->user());

        return redirect()->route('rab.show', $budget)
            ->with('status', "RAB {$budget->budget_number} disimpan sebagai draft.");
    }

    public function show(Budget $rab): View
    {
        return view('rab.show', [
            'budget'    => $rab,
            'ringkasan' => $this->rab->ringkasan($rab),
        ]);
    }

    public function edit(Budget $rab): View|RedirectResponse
    {
        if ($rab->status !== Budget::DRAFT) {
            return redirect()->route('rab.show', $rab)->with('status', 'RAB final tidak bisa diubah.');
        }

        $rab->loadMissing('items');

        return view('rab.form', [
            'budget' => $rab,
            'barang' => StockBarang::opsi(tampilHarga: false),
            'baris'  => $rab->items->map(fn ($i) => [
                'barang_id' => $i->id_stock_barang,
                'qty'       => $i->est_qty_pcs,
                'satuan'    => 'pcs',
                'harga'     => $i->est_harga_per_pcs,
            ])->all(),
        ]);
    }

    public function update(BudgetRequest $request, Budget $rab): RedirectResponse
    {
        $this->rab->ubah($rab, $request->validated());

        return redirect()->route('rab.show', $rab)->with('status', 'RAB diperbarui.');
    }

    public function finalkan(Request $request, Budget $rab): RedirectResponse
    {
        $this->rab->finalkan($rab, $request->user());

        return redirect()->route('rab.show', $rab)->with('status', 'RAB difinalkan. Sekarang tidak bisa diubah lagi.');
    }

    public function batal(Budget $rab): RedirectResponse
    {
        $this->rab->batalkan($rab);

        return redirect()->route('rab.show', $rab)->with('status', 'RAB dibatalkan.');
    }

    public function destroy(Budget $rab): RedirectResponse
    {
        $this->rab->hapus($rab);

        return redirect()->route('rab.index')->with('status', 'RAB draft dihapus.');
    }
}

