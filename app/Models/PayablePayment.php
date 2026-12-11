<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayablePayment extends Model
{
    const UPDATED_AT = null;

    protected $table = 'payable_payments';

    protected $fillable = ['payable_id', 'no_bukti', 'tanggal', 'jumlah',
    'metode', 'catatan', 'created_by'];

    protected $casts = [
        'tanggal'   => 'datetime',
        'jumlah'    => 'float',
    ];

    public function utang():BelongsTo
    {
        return $this->belongsTo(payable::class, 'payable_id');
    }
}
