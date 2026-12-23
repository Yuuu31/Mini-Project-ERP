<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalRequest;
use App\Http\Requests\PembelianRequest;
use App\Http\Requests\TransaksiRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class TransactionController extends Controller
{
    public function __construct(private TransactionService $transaksi) {}

    public function index(Request $request)
    {
        $transaksi = Transaction::visibleTo($request->user())
            ->with('items.barang')
            ->latest('created_at')
            ->paginate(20);

            return TransactionResource::collection($transaksi);
    }

    public function show(Request $request, int $id)
    {
        $transaction = Transaction::visibleTo($request->user())
            ->with('items.barang')
            ->findOrFail($id);

            return new TransactionResource($transaction);
    }

    public function sell(TransaksiRequest $request): JsonResponse
    {
        $data = $request->validated();

        $trx = $this->transaksi->sell(
            $request->user(),
            $request->pelanggan(),
            $request->pembayaran(),
            $data['items'],
            $data['remarks'] ?? null);

            return ApiResponse::created((new TransactionResource($trx))->resolve(), 'Penjualan tersimpan.');
    }

    public function buy(PembelianRequest $request): JsonResponse
    {
        $trx = $this->transaksi->buy(
            $request->user(),
            $request->items(),
            $request->pembelian());

            return ApiResponse::created((new TransactionResource($trx))->resolve(), 'Pembelian tersimpan.');
    }

    public function batal(BatalRequest $request, int $id): JsonResponse
    {
        $trx = $this->transaksi->batal(Transaction::findOrFail($id), $request->alasan());

        return ApiResponse::ok((new TransactionResource($trx))->resolve(), 'Transaksi dibatalkan.');
    }

    public function retur(BatalRequest $request, int $id): JsonResponse
    {
        $trx = $this->transaksi->retur(Transaction::findOrFail($id), $request->alasan());

        return ApiResponse::ok((new TransactionResource($trx))->resolve(), 'Retur dicatat.');
    }
}
