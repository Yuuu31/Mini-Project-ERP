<?php

namespace App\Http\Requests;

use App\Http\Requests\TransaksiRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PembelianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return TransaksiRequest::dasarRules() + [
            'supplier_id'   => ['required', 'integer', 'exists:suppliers,id'],
            'no_faktur'     => ['nullable', 'string', 'max:50'],
            'mode'          => ['required', Rule::in(['LUNAS', 'UTANG'])],
            'dp'            => ['nullable', 'numeric', 'min:0'],
            'metode_dp'     => ['nullable', Rule::in(['TUNAI', 'TRANSFER'])],
            'jatuh_tempo'   => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function items(): array
    {
        return $this->validated()['items'];
    }

    public function pembelian(): array
    {
        return $this->safe()->only(['supplier_id', 'no_faktur', 'mode', 'dp', 'metode_dp', 'jatuh_tempo', 'remarks']);
    }
}
