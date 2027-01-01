<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Str;

// Satu-satunya penentu penerima notifikasi.
// Owner aktif selalu menerima, ditambah alamat dari TOKO_NOTIF_EMAIL.
final class Penerima
{
    public static function stokMenipis(): array
    {
        $owner = User::where('role', User::ROLE_OWNER)
            ->where('is_active', true)
            ->whereNotNull('email')
            ->pluck('email');

        $tambahan = collect(explode(',', (string) config('toko.notif_email')))
            ->map(fn (string $email) => trim($email));

        return $owner->merge($tambahan)
            ->filter(fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->map(fn (string $email) => Str::lower($email))
            ->unique()
            ->values()
            ->all();
    }
}
