<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

// Code ini untuk pembuat filter pencarian. Mencocokkan kata kunci ke beberapa kolom (OR)
// Dipakai untuk semua halaman: jadi cukup sebutkan kolomnya.
class Pencarian
{
    public static function terapkan(Builder $query, ?string $kata, array $kolom): Builder
    {
        $kata = trim((string) $kata);

        if ($kata === '' || $kolom === []) {
            return $query;
        }

        return $query->where(function(Builder $q) use ($kata, $kolom) {
            foreach ($kolom as $i => $k) {
                $method = $i === 0 ? 'where' : 'orWhere';
                $q->{$method}($k, 'like', "%{$kata}%");
            }
        });
    }
}
