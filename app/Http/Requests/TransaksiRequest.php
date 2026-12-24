<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // hak akses dijaga route (can:owner)
    }

    // Aturan item dan catatan. Dipakai penjualan dan pembelian (usable function)
    public static function dasarRules(): array
    {
        return [
            'remarks'           => ['nullable', 'string', 'max:500'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:stock_barang,id'],
            'items.*.qty'       => ['required', 'numeric', 'gt:0'],
            'items.*.satuan'    => ['nullable', Rule::in(['satuan', 'pcs'])],
            'items.*.harga'     => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function rules(): array
    {
        return [
            'customer_id'       => ['nullable', 'uuid', 'exists:users,id'],
            'metode'            => ['required', Rule::in(['TUNAI', 'TRANSFER', 'QRIS'])],
            'uang_diterima'     => ['nullable', 'numeric', 'min:0'],
        ] + self::dasarRules();
    }

    public function pembayaran(): array
    {
        return [
            'metode'            => $this->input('metode'),
            'uang_diterima'     => $this->input('uang_diterima'),
        ];
    }

    //Tempat mengubah customer_id menjadi pelanggan (null = Pelanggan Umum)
    public function pelanggan(): ?User
    {
        return $this->filled('customer_id') ? User::find($this->input('customer_id')) : null;
    }
}
