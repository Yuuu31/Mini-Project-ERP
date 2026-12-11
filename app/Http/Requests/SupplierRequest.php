<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unik = Rule::unique('suppliers', 'kode');

        if ($id = $this->route('supplier')?->id) {
            $unik->ignore($id);
        }

        return [
            'kode'  => ['nullable', 'string', 'max:20', $unik],
            'nama'  => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat'=> ['nullable', 'string', 'max:255'],
        ];
    }

    public function toData(): array
    {
        return $this->validated() + ['is_active' => $this->boolean('is_active')];
    }
}
