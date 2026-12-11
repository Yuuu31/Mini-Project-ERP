<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['alasan' => ['required', 'string', 'min:3', 'max:200']];
    }

    //method ini untuk mengambil alasan: sudah tervalidasi, dan selalu string
    public function alasan(): string
    {
        return (string) $this->validated()['alasan'];
    }
}
