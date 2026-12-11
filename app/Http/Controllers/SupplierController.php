<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Services\SupplierService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(private SupplierService $supplier) {}

    public function index(Request $request): View
    {
        return view('supplier.index', [
            'daftar' => Supplier::cari($request->query('q'))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('supplier.form', ['supplier' => new Supplier()]);
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        $this->supplier->buat($request->toData());

        return $this->berhasil('supplier.index', 'Supplier ditambahkan.');
    }

    public function show(Supplier $supplier): View
    {
        return view('supplier.show', [
            'supplier'  => $supplier,
            'ringkasan' => $this->supplier->ringkasan($supplier),
            'pembelian' => $supplier
            ->transaksi()
            ->pembelian()
            ->latest('created_at')
            ->paginate(10),
        ]);
    }

    public function edit(Supplier $supplier): View
    {
        return view('supplier.form', ['supplier' => $supplier]);
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $this->supplier->ubah($supplier, $request->toData());

        return $this->berhasil('supplier.index', 'Data supplier diperbarui.');
    }

    public function toggle(Supplier $supplier): RedirectResponse
    {
        $this->supplier->toggleAktif($supplier);

        return $this->berhasil('supplier.index', 'Status supplier diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->supplier->hapus($supplier);

        return $this->berhasil('supplier.index', 'Supplier dihapus.');
    }
}
