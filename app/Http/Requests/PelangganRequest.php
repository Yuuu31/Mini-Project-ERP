<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unik = Rule::unique('users', 'email');
        $id = $this->route('pelanggan')?->id;

        if ($id) {
            $unik->ignore($id);
        }

        return [
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['nullable', 'email', 'max:120', $unik],
            'no_hp'    => ['nullable', 'string', 'max:30'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
