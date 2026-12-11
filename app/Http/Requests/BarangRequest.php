<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unik = Rule::unique('stock_barang', 'kode_barang');
        $id = $this->route('stok')?->id;

        if ($id) {
            $unik->ignore($id);
        }

        return [
            'kode_barang'  => ['nullable', 'string', 'max:30', $unik],
            'nama_barang'  => ['required', 'string', 'max:150'],
            'type'         => ['required', Rule::in(['dus', 'pak', 'slop'])],
            'base_qty'     => ['required', 'integer', 'min:1'],
            'price'        => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'stok_awal'    => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function toData(): array
    {
        return $this->validated() + ['is_active' => $this->boolean('is_active')];
    }
}
