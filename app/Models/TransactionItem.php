<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    protected $table = 'transaction_items';

    public $timestamps = false;

    protected $fillable = [
        'transaction_id', 'id_stock_barang', 'qty_pcs', 'price',
        'subtotal', 'stock_change', 'stock_after',
    ];

    protected $casts = [
        'qty_pcs'      => 'float',
        'price'        => 'float',
        'subtotal'     => 'float',
        'stock_change' => 'float',
        'stock_after'  => 'float',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(StockBarang::class, 'id_stock_barang');
    }

    // Barang paling banyak terjual dari transaksi jual yang selesai
    public function scopeTerlaris(Builder $query, int $limit = 5, ?array $periode = null): Builder
    {
        return $query
            ->join('transactions as t', 't.id', '=', 'transaction_items.transaction_id')
            ->join('stock_barang as s', 's.id', '=', 'transaction_items.id_stock_barang')
            ->where('t.type', Transaction::JENIS_PENJUALAN)
            ->where('t.status', Transaction::SELESAI)
            ->when($periode, fn (Builder $q) => $q->whereBetween('t.created_at', $periode))
            ->groupBy('s.id', 's.nama_barang', 's.type')
            ->select('s.nama_barang', 's.type')
            ->selectRaw('SUM(transaction_items.qty_pcs) AS terjual')
            ->orderByDesc('terjual')
            ->limit($limit);
    }
}
