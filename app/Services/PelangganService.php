<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\MemberSetting;
use App\Models\User;

class PelangganService
{
    public function buat(array $data): User
    {
        return User::create([
            'nama'            => $data['nama'],
            'role'            => User::ROLE_MEMBER,
            'email'           => $data['email'] ?? null,
            'no_hp'           => $data['no_hp'] ?? null,
            'alamat'          => $data['alamat'] ?? null,
            'password_hash'   => $data['password'] ?? null,   // di-hash oleh cast
            'is_member'       => false,
            'is_active'       => true,
            'total_transaksi' => 0,
        ]);
    }

    public function ubah(User $pelanggan, array $data): User
    {
        $pelanggan->update([
            'nama'   => $data['nama'],
            'email'  => $data['email'] ?? null,
            'no_hp'  => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        return $pelanggan;
    }

    // Owner mengangkat pelanggan menjadi member. Password awal wajib jika belum ada.
    public function angkatMember(User $pelanggan, ?string $password): User
    {
        if (! $pelanggan->isMember()) {
            throw ApiException::unprocessable('Hanya akun pelanggan yang bisa diangkat menjadi member.');
        }

        if (! $pelanggan->email) {
            throw ApiException::unprocessable('Email wajib diisi sebelum diangkat menjadi member.');
        }

        if (! $pelanggan->password_hash && ! $password) {
            throw ApiException::unprocessable('Password awal wajib diisi untuk member.');
        }

        $data = [
            'is_member'    => true,
            'member_since' => $pelanggan->member_since ?? now(),
        ];

        if ($password) {
            $data['password_hash'] = $password;
        }

        $pelanggan->update($data);

        return $pelanggan;
    }

    // Nonaktif tidak menghapus data. Semua perangkat langsung keluar.
    public function toggleAktif(User $pelanggan, User $aktor): User
    {
        if ($aktor->is($pelanggan) && $pelanggan->is_active) {
            throw ApiException::unprocessable('Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $pelanggan->update(['is_active' => ! $pelanggan->is_active]);

        if (! $pelanggan->is_active) {
            $pelanggan->revokeAllTokens();
        }

        return $pelanggan;
    }

    public function hapus(User $pelanggan): void
    {
        if ($pelanggan->transaksiSebagaiPelanggan()->exists()) {
            throw ApiException::unprocessable('Pelanggan sudah punya transaksi. Nonaktifkan saja.');
        }

        $pelanggan->revokeAllTokens();
        $pelanggan->delete();
    }

    // Dipanggil setiap transaksi selesai (+1) atau dibatalkan/diretur (-1).
    // Status member tidak pernah turun, hanya naik otomatis saat syarat tercapai.
    public function catatTransaksi(User $pelanggan, int $delta): void
    {
        $pelanggan->total_transaksi = max(0, (int) $pelanggan->total_transaksi + $delta);

        if (! $pelanggan->is_member && $pelanggan->total_transaksi >= MemberSetting::aktif()->min_transaksi) {
            $pelanggan->is_member = true;
            $pelanggan->member_since = $pelanggan->member_since ?? now();
        }

        $pelanggan->save();
    }

    // Persen diskon untuk transaksi berikutnya. Hanya member yang mendapat diskon.
    public function diskonUntuk(?User $pelanggan): float
    {
        if (! $pelanggan || ! $pelanggan->is_member) {
            return 0.0;
        }

        $aturan = MemberSetting::aktif();

        return $aturan->is_discount_active ? (float) $aturan->discount_percent : 0.0;
    }
}
