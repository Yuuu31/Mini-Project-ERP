<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'             => ['required', 'string', 'max:150'],
            'periode_awal'      => ['required', 'date'],
            'periode_akhir'     => ['required', 'date', 'after_or_equal:periode_awal'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:stock_barang,id'],
            'items.*.qty'       => ['required', 'numeric', 'gt:0'],
            'items.*.satuan'    => ['nullable', Rule::in(['satuan', 'pcs'])],
            'items.*.harga'     => ['required', 'numeric', 'min:0'],
        ];
    }
}
