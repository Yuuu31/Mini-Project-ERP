<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangRequest;
use App\Models\StockBarang;
use App\Services\BarangService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function __construct(private BarangService $barang) {}

    public function index(Request $request): View
    {
        return view('stok.index', [
            'daftar' => StockBarang::denganStok()
            ->cari($request->query('q'))
            ->orderBy('stock_barang.nama_barang')
            ->get(),
        ]);
    }

    public function create(): View
    {
        return view('stok.form', ['barang' => new StockBarang()]);
    }

    public function store(BarangRequest $request): RedirectResponse
    {
        $this->barang->buat($request->toData(), $request->user());

        return $this->berhasil('stok.index', 'Barang berhasil ditambahkan.');
    }

    public function edit(StockBarang $stok): View
    {
        return view('stok.form', ['barang' => $stok->load('detail')]);
    }

    public function update(BarangRequest $request, StockBarang $stok): RedirectResponse
    {
        $this->barang->ubah($stok, $request->toData());

        return $this->berhasil('stok.index', 'Data barang diperbarui.');
    }

    public function sesuaikan(Request $request, StockBarang $stok): RedirectResponse
    {
        $data = $request->validate([
            'delta'   => ['required', 'numeric', 'not_in:0'],
            'catatan' => ['required', 'string', 'min:3', 'max:200'],
        ]);

        $this->barang->sesuaikanStok($stok, (float) $data['delta'], $request->user(), $data['catatan']);

        return $this->berhasil('stok.index', 'Stok disesuaikan.');
    }

    public function toggle(StockBarang $stok): RedirectResponse
    {
        $this->barang->toggleAktif($stok);

        return $this->berhasil('stok.index', 'Status barang diperbarui.');
    }

    public function destroy(StockBarang $stok): RedirectResponse
    {
        $this->barang->hapus($stok);

        return $this->berhasil('stok.index', 'Barang dihapus.');
    }
}
