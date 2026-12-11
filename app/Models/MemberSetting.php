<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberSetting extends Model
{
    protected $table = 'member_settings';

    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = ['min_transaksi', 'discount_percent', 'is_discount_active'];

    protected $casts = [
        'min_transaksi'      => 'integer',
        'discount_percent'   => 'float',
        'is_discount_active' => 'boolean',
    ];

    // Satu-satunya cara membaca aturan member
    public static function aktif(): self
    {
        return static::findOrFail(1);
    }

    // Satu-satunya cara mengubah aturan member
    public static function ubah(array $data): self
    {
        $setting = static::aktif();
        $setting->update($data);

        return $setting;
    }
}
