<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalRequest;
use App\Http\Requests\TransaksiRequest;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PelangganService;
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

    public function create(PelangganService $pelangganService): View
    {
        $opsiPelanggan = User::pilihanMember();

        $diskonPelanggan = User::whereIn('id', array_keys($opsiPelanggan))
            ->get()
            ->mapWithKeys(fn (User $pelanggan) => [
                $pelanggan->id => $pelangganService->diskonUntuk($pelanggan),
            ]) ->all();

        return view('penjualan.create', [
            'barang'    => StockBarang::opsi(tampilHarga: true),
            'harga'     => StockBarang::aktif()->denganStok()->get()
                            ->mapWithKeys(fn ($b) =>[
                                $b->id => [
                                    'harga' => $b->harga(),
                                    'stok'  => $b->stokPcs(),
                                    'base'  => $b->baseQty(),
                                    'nama'  => $b->nama_barang]])
                            ->all(),
            'pelanggan'         => ['' => 'Pelanggan Umum'] + $opsiPelanggan,
            'diskonPelanggan'   => $diskonPelanggan
        ]);
    }

    public function store(TransaksiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $trx = $this->transaksi->sell(
            $request->user(),
            $request->pelanggan(),
            $data['items'],
            $request->pembayaran(),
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
