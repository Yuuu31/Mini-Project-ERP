<?php

namespace App\Models;

use App\Support\Periode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    protected $table = 'transactions';

    const UPDATED_AT = null;

    const SELESAI    = 'SELESAI';
    const DIBATALKAN = 'DIBATALKAN';
    const DIRETUR    = 'DIRETUR';

    const JENIS_PENJUALAN = 'sell';
    const JENIS_PEMBELIAN = 'buy';
    const JENIS_STOK      = 'manage';

    const PREFIX = [
        self::JENIS_PENJUALAN   => 'INV',
        self::JENIS_PEMBELIAN   => 'PBL',
        self::JENIS_STOK        => 'ADJ',
        ];

    protected $fillable = [
        'invoice_no', 'type', 'user_id', 'customer_id', 'supplier_id', 'no_faktur', 'dp',
        'metode_dp', 'status', 'subtotal', 'discount_percent', 'discount_amount', 'total',
        'remarks', 'cancel_reason', 'metode_bayar', 'uang_diterima', 'kembalian',
    ];

    protected $casts = [
        'created_at'       => 'datetime',
        'subtotal'         => 'float',
        'discount_percent' => 'float',
        'discount_amount'  => 'float',
        'total'            => 'float',
        'dp'               => 'float',
    ];

    // ---- Relasi ----

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Utang dari pembelian ini (hanya ada jika pembelian dengan cara utang)
    public function utang(): HasOne
    {
        return $this->hasOne(Payable::class, 'transaction_id');
    }

    // ---- Scope: aturan data transaksi dipakai dari sini saja ----

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isOwner() ? $query : $query->where('customer_id', $user->id);
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status', self::SELESAI);
    }

    public function scopePenjualan(Builder $query): Builder
    {
        return $query->where('type', self::JENIS_PENJUALAN);
    }

    public function scopePembelian(Builder $query): Builder
    {
        return $query->where('type', self::JENIS_PEMBELIAN);
    }

    public function scopePeriode(Builder $query, $awal, $akhir): Builder
    {
        return $query->whereBetween('created_at', [$awal, $akhir]);
    }

    // Pencarian: invoice, catatan, no_faktur, nama_pelanggan, atau nama_supplier.
    // OR dikelompokkan dalam satu where, sehingga filter jenis tidak ikut terbawa.
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kata) {
            $q->where('invoice_no', 'like', "%{$kata}%")
            ->orWhere('remarks', 'like', "%{$kata}%")
            ->orWhere('no_faktur', 'like', "%{$kata}%")
            ->orWhereHas('customer', fn (Builder $c) => $c->where('nama', 'like', "%{$kata}%"))
            ->orWhereHas('supplier', fn (Builder $s) => $s->where('nama', 'like', "%{$kata}%"));
        });
    }

    // ---- Agregat untuk dashboard dan laporan ----

    public static function totalPenjualan(array $periode): float
    {
        return (float) static::penjualan()->selesai()->periode(...$periode)->sum('total');
    }

    public static function jumlahPenjualan(array $periode): float
    {
        return (float) static::penjualan()->selesai()->periode(...$periode)->count();
    }

    // Total per minggu (4 angka) untuk satu jenis transaksi
    public static function totalPerMinggu(string $type, $awal, $akhir): array
    {
        $hasil = [0.0, 0.0, 0.0, 0.0];

        foreach (static::where('type', $type)->selesai()->periode($awal, $akhir)->get(['total', 'created_at']) as $t) {
            $hasil[Periode::indexMinggu($t->created_at)] += (float) $t->total;
        }

        return $hasil;
    }

    // ---- Status dan tampilan----

    public function bisaDibatalkan(): bool
    {
        return $this->status === self::SELESAI;
    }

    public function bisaDiretur(): bool
    {
        return $this->bisaDibatalkan() && $this->type === self::JENIS_PENJUALAN;
    }

    public function namaPelanggan(): string
    {
        return $this->customer?->nama ?? 'Pelanggan Umum';
    }

    // Kembalian dan status bayar penjualan. Satu-satunya tempat rumus kembalian.
    public function kembalianUntuk(float $uangDiterima): float
    {
        return round($uangDiterima - $this->total, 2);
    }

    // Pihak lawan transaksi: pelanggan untuk penjualan, supplier dan faktur untuk pembelian.
    public function pihakLain(): string
    {
        if ($this->type === self::JENIS_PEMBELIAN) {
            return($this->supplier?->nama ?? '-').' .Faktur: '.($this->no_faktur ?? '-');
        }

        return $this->namaPelanggan();
    }

    // Status bayar pembelian: ikut status utang. Lunas jika tidak ada utang.
    public function statusBayar(): string
    {
        if ($this->status !== self::SELESAI) {
            return $this->status;
        }
            return $this->utang?->statusTampil() ?? 'LUNAS';
    }
}
