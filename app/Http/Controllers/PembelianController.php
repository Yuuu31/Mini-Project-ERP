<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalRequest;
use App\Http\Requests\PembelianRequest;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Supplier;

class PembelianController extends Controller
{
    public function __construct(private TransactionService $transaksi) {}

    public function index(Request $request): View
    {
        return view('pembelian.index', [
            'daftar' => Transaction::pembelian()->with('supplier', 'utang')
            ->cari($request->query('q'))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('pembelian.create', [
            'barang'    => StockBarang::opsi(tampilHarga: false),
            'supplier'  => Supplier::pilihan(),
            ]);
    }

    public function store(PembelianRequest $request): RedirectResponse
    {
        $trx = $this->transaksi->buy($request->user(), $request->items(), $request->pembelian());

        return $this->transaksiTersimpan($trx, "Pembelian {$trx->invoice_no} tersimpan.");
    }

    public function show(Transaction $pembelian): View
    {
        $this->pastikanJenis($pembelian, 'buy');

        return view('pembelian.show', [
            'trx' => $pembelian->load('items.barang', 'supplier', 'utang.pembayaran'),
            ]);
    }

    public function batal(BatalRequest $request, Transaction $pembelian): RedirectResponse
    {
        $this->pastikanJenis($pembelian, 'buy');

        $trx = $this->transaksi->batal($pembelian, $request->alasan());

        return $this->transaksiTersimpan($trx, 'Pembelian dibatalkan, stok dikembalikan.');
    }
}
