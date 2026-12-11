<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BayarUtangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah'    => ['required', 'numeric', 'gt:0'],
            'metode'    => ['required', Rule::in(['TUNAI', 'TRANSFER'])],
            'catatan'   => ['nullable', 'string', 'max:200'],
        ];
    }
}
