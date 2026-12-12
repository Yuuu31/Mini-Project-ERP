<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    public const ROLE_OWNER  = 'OWNER';
    public const ROLE_MEMBER = 'MEMBER';
    public const PESAN_SESI_DIGANTI = 'Akun Anda sedang login di perangkat lain';

    protected $fillable = [
        'nama', 'role', 'alamat', 'is_member', 'email', 'password_hash',
        'no_hp', 'is_active', 'member_since', 'total_transaksi',
    ];

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'is_member'       => 'boolean',
            'is_active'       => 'boolean',
            'member_since'    => 'datetime',
            'total_transaksi' => 'integer',
            'password_hash'   => 'hashed',
        ];
    }

    // ---- Peran ----

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isMember(): bool
    {
        return $this->role === self::ROLE_MEMBER;
    }

    public function scopeMember(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_MEMBER);
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return \App\Support\Pencarian::terapkan($query, $kata, ['nama', 'email', 'no_hp']);
    }

    // Pilihan untuk form: id => nama (email)
    public static function pilihanMember(): array
    {
        return static::member()->where('is_active', true)->orderBy('nama')->get()
            ->mapWithKeys(fn (User $u) => [$u->id => $u->nama.($u->email ? " ({$u->email})" : '')])
            ->all();
    }

    // ---- Relasi ----

    public function transaksiSebagaiPelanggan(): HasMany
    {
        return $this->hasMany(Transaction::class, 'customer_id');
    }

    // ---- Login dan sesi ----

    public function checkPassword(string $plain): bool
    {
        return $this->password_hash !== null && Hash::check($plain, $this->password_hash);
    }

    public function loginBlockReason(): ?string
    {
        if (! $this->is_active) {
            return 'Akun Anda nonaktif.';
        }

        if ($this->isMember() && ! $this->is_member) {
            return 'Login hanya untuk member.';
        }

        return null;
    }

    public function revokeAllTokens(): void
    {
        $this->tokens()->delete();
    }

    public function toSummary(): array
    {
        return [
            'id'        => $this->id,
            'nama'      => $this->nama,
            'role'      => $this->role,
            'is_member' => $this->is_member,
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }
}
