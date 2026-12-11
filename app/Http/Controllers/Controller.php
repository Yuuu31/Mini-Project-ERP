<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    //Redirect sukses umum: nama route dan parameter
    protected function berhasil(string $route, string $pesan, $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('status', $pesan);
    }

    /* Satu-satunya redirect setelah transaksi (jual, beli, retur) di web,
    penjualan kembali ke index penjualan dan pembelian kembali ke index pembelian.
    */
    protected function transaksiTersimpan(Transaction $trx, string $pesan): RedirectResponse
    {
        $route = $trx->type === 'sell' ? 'penjualan.index' : 'pembelian.index';

        return redirect()->route($route, $trx)->with('status', $pesan);
    }

    //  Pusat pemeriksaan jenis transaksi di controller.
    // Detail penjualan tidak bisa dibuka lewat URL pembelian, dan sebaliknya.
    protected function pastikanJenis(Transaction $trx, string $type): void
    {
        abort_unless($trx->type === $type, 404);
    }
}
