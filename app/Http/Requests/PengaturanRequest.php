<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'min_transaksi'    => ['required', 'integer', 'min:1'],
            'discount_percent' => ['required', 'numeric', 'between:0,100'],
        ];
    }

    public function toData(): array
    {
        return $this->validated() + ['is_discount_active' => $this->boolean('is_discount_active')];
    }
}
