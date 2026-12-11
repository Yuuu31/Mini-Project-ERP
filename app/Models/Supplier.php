<?php

namespace App\Models;

use App\Support\Pencarian;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Payable;

class Supplier extends Model
{
    protected $table = 'suppliers';

    protected $fillable = ['kode', 'nama', 'no_hp', 'alamat', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaction::class, 'supplier_id');
    }

    public function utang(): HasMany
    {
        return $this->hasMany(Payable::class, 'supplier_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return Pencarian::terapkan($query, $kata, ['nama', 'kode', 'no_hp']);
    }

    // Pilihan untuk form pembelian: id => "Nama (kode)"
    public static function pilihan(): array
    {
        return static::aktif()->orderBy('nama')->get()
        ->mapWithKeys(fn (Supplier $s) => [$s->id => $s->nama.($s->kode ? "({$s->kode})" : '')])
        ->all();
    }
}
