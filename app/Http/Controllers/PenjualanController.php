<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalRequest;
use App\Http\Requests\TransaksiRequest;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function __construct(private TransactionService $transaksi) {}

    public function index(Request $request): View
    {
        return view('penjualan.index', [
            'daftar' => Transaction::penjualan()->with('customer')
            ->cari($request->query('q'))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('penjualan.create', [
            'barang'    => StockBarang::opsi(tampilHarga: true),
            'pelanggan' => ['' => 'Pelanggan Umum'] + User::pilihanMember(),
        ]);
    }

    public function store(TransaksiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $trx = $this->transaksi->sell(
            $request->user(),
            $request->pelanggan(),
            $data['items'],
            $data['remarks'] ?? null);

        return $this->transaksiTersimpan($trx, "Penjualan {$trx->invoice_no} tersimpan.");
    }

    public function show(Transaction $penjualan): View
    {
        return view('penjualan.show', ['trx' => $penjualan->load('items.barang', 'customer')]);
    }

    public function batal(BatalRequest $request, Transaction $penjualan): RedirectResponse
    {
        $trx = $this->transaksi->batal($penjualan, $request-> alasan());

        return $this->transaksiTersimpan($trx, 'Transaksi dibatalkan, stok dikembalikan.');
    }

    public function retur(BatalRequest $request, Transaction $penjualan): RedirectResponse
    {
        $trx = $this->transaksi->retur($penjualan, $request->alasan());

        return $this->transaksiTersimpan($trx, 'Retur dicatat, stok dikembalikan.');
    }
}
