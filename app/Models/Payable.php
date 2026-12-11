<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\PayablePayment;

class Payable extends Model
{
    const BELUM     = 'BELUM_DIBAYAR';
    const SEBAGIAN  = 'DIBAYAR_SEBAGIAN';
    const LUNAS     = 'LUNAS';
    const DIBATALKAN = 'DIBATALKAN';

    protected $table = 'payables';

    protected $fillable = ['transaction_id', 'supplier_id', 'total_tagihan',
    'total_dibayar', 'jatuh_tempo', 'status'];

    protected $casts = [
        'total_tagihan'     => 'float',
        'total_dibayar'     => 'float',
        'jatuh_tempo'       => 'date',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PayablePayment::class, 'payable_id')->orderBy('tanggal');
    }

    // Satu-satunya rumus sisa utang, dpt digunakan kembali di modul mana saja
    public function sisa(): float
    {
        return round($this->total_tagihan - $this->total_dibayar, 2);
    }

    public function sudahTutup(): bool
    {
        return in_array($this->status, [self::LUNAS, self::DIBATALKAN], true);
    }

    public function jatuhTempoLewat(): bool
    {
        if ($this->sudahTutup() || ! $this->jatuh_tempo) {
            return false;
        }
        return $this->jatuh_tempo->isBefore(today());
    }

    // Status yang ditampilkan: JATUH_TEMPO dihitung dari tanggal, tidak disimpan
    public function statusTampil(): string
    {
        return $this->jatuhTempoLewat() ? 'JATUH_TEMPO' : $this->status;
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kata) {
            $q->whereHas('transaksi', fn (Builder $t) => $t->where('invoice_no', 'like', "%{$kata}%")
            ->orWhere('no_faktur', 'like', "%{$kata}%"))
            ->orWhereHas('supplier', fn (Builder $s) => $s->where('nama', 'like', "%{$kata}%"));
        });
    }
}
