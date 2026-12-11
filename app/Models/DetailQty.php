<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class DetailQty extends Model
{
    protected $table = 'detail_qty';

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = ['id_stock_barang', 'base_qty', 'price', 'actual_qty'];

    protected $casts = [
        'base_qty'   => 'float',
        'price'      => 'float',
        'actual_qty' => 'float',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(StockBarang::class, 'id_stock_barang');
    }

    public static function totalNilai(): float
    {
        return (float) static::query()->sum(DB::raw('actual_qty * price'));
    }

    public static function totalPcs(): float
    {
        return (float) static::query()->sum('actual_qty');
    }
}
