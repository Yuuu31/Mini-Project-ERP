<?php

namespace App\Models;

use App\Support\Format;
use App\Support\StockQty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\DetailQty;

class StockBarang extends Model
{
    protected $table = 'stock_barang';

    protected $fillable = ['kode_barang', 'nama_barang', 'type', 'stok_minimum', 'is_active'];

    protected $casts = [
        'is_active'    => 'boolean',
        'stok_minimum' => 'float',
    ];

    // ---- Relasi ----

    public function detail(): HasOne
    {
        return $this->hasOne(DetailQty::class, 'id_stock_barang');
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'id_stock_barang');
    }

    // ---- Scope ----

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('stock_barang.is_active', true);
    }

    // Barang termasuk stok (pcs), harga jual, dan nilainya

    public function scopeDenganStok(Builder $query): Builder
    {
        return $query
            ->join('detail_qty as d', 'd.id_stock_barang', '=', 'stock_barang.id')
            ->select('stock_barang.*', 'd.base_qty', 'd.actual_qty', 'd.price')
            ->selectRaw('d.actual_qty * d.price AS nilai');
    }

    /* Query untuk Barang yang stok nya menipis(ini satu sumber dengan
    menipis() di bawah) -> Menghitung dalam banyak barang sekaligus di DB */

    public function scopeMenipis(Builder $query): Builder
    {
        return $query->denganStok()
            ->where('stock_barang.stok_minimum', '>', 0)
            ->whereColumn('d.actual_qty', '<=', 'stock_barang.stok_minimum');
    }

    public function ScopeCari(Builder $query, ?string $kata): Builder
    {
        return \App\Support\Pencarian::terapkan($query, $kata, ['stock_barang.kode_barang', 'stock_barang.nama_barang']);
    }

    // ---- Akses nilai stok (pakai atribut hasil scope jika ada, jika tidak ambil dari relasi) ----

    public function stokPcs(): float
    {
        return (float) ($this->getAttribute('actual_qty') ?? $this->detail?->actual_qty ?? 0);
    }

    public function baseQty(): float
    {
        return (float) ($this->getAttribute('base_qty') ?? $this->detail?->base_qty ?? 1);
    }

    public function harga(): float
    {
        return (float) ($this->getAttribute('price') ?? $this->detail?->price ?? 0);
    }

    public function stokLabel(): string
    {
        return StockQty::label($this->stokPcs(), $this->baseQty(), $this->type);
    }

    // Satu-satunya aturan "menipis" untuk satu barang/objek (dipakai tabel, modul, dan API)

    public function menipis(): bool
    {
        return $this->stok_minimum > 0 && $this->stokPcs() <= $this->stok_minimum;
    }

    public function sudahDipakai(): bool
    {
        return $this->transactionItems()->exists();
    }

    // Pilihan untuk form: id => "Nama — stok — harga/pcs"
    public static function opsi(bool $tampilHarga = true): array
    {
        return static::aktif()->denganStok()->orderBy('stock_barang.nama_barang')->get()
            ->mapWithKeys(function (StockBarang $b) use ($tampilHarga) {
                $teks = $b->nama_barang.' — stok '.$b->stokLabel();

                if ($tampilHarga) {
                    $teks .= ' — '.Format::rupiah($b->harga()).'/pcs';
                }

                return [$b->id => $teks];
            })
            ->all();
    }
}
