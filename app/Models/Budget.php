<?php

namespace App\Models;

use App\Support\Pencarian;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Budget extends Model
{
    const DRAFT = 'DRAFT';
    const FINAL = 'FINAL';
    const DIBATALKAN = 'DIBATALKAN';

    protected $table = 'budgets';

    protected $fillable = [
        'budget_number', 'title', 'period_start', 'period_end', 'status',
        'total_estimate', 'finalized_at', 'finalized_by', 'created_by',
    ];

    protected $casts = [
        'period_start'   => 'date',
        'period_end'     => 'date',
        'total_estimate' => 'float',
        'finalized_at'   => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(BudgetItem::class, 'budget_id');
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return Pencarian::terapkan($query, $kata, ['title', 'budget_number']);
    }
}


