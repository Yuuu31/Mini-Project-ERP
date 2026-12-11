<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\Payable;
use App\Models\Supplier;

class SupplierService
{
    public function buat(array $data): Supplier
    {
        return Supplier::create($this->atribut($data));
    }

    public function ubah(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($this->atribut($data));

        return $supplier;
    }

    public function toggleAktif(Supplier $supplier): Supplier
    {
        $supplier->update(['is_active' => ! $supplier->is_active]);

        return $supplier;
    }

    public function hapus(Supplier $supplier): void
    {
        if ($supplier->transaksi()->exists()) {
            throw ApiException::unprocessable('Supplier sudah punya pembelian. Nonaktifkan saja');
        }

        $supplier->delete();
    }

    // Angka ringkasan untuk halaman detail supplier
    public function ringkasan(Supplier $supplier): array
    {
        $sisa = $supplier->utang()
        ->whereNotIn('status', [Payable::LUNAS, Payable::DIBATALKAN])
        ->get()
        ->sum(fn (Payable $u) => $u->sisa());

        return [
            'total_pembelian'   => (float) $supplier->transaksi()->pembelian()->selesai()->sum('total'),
            'sisa_utang'        => (float) $sisa,
        ];
    }

    private function atribut(array $data): array
    {
        return [
            'kode'      => $data['kode'] ?? null,
            'nama'      => $data['nama'],
            'no_hp'     => $data['no_hp'] ?? null,
            'alamat'    => $data['alamat'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ];
    }
}
