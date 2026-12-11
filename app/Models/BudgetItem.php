<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetItem extends Model
{
    protected $table = 'budget_items';

    public $timestamps = false;

    protected $fillable = ['budget_id', 'id_stock_barang', 'est_qty_pcs', 'est_harga_per_pcs', 'est_total'];

    protected $casts = [
        'est_qty_pcs'       => 'float',
        'est_harga_per_pcs' => 'float',
        'est_total'         => 'float',
    ];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class, 'budget_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(StockBarang::class, 'id_stock_barang');
    }
}
