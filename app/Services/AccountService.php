<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

class AccountService
{
    //Dipakai API dan web: cek password, cek boleh login, cabut sesi/token lama
    public function login(string $email, string $password): User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! $user->checkPassword($password)) {
            throw ApiException::unauthorized('Email atau password salah.');
        }

        if ($reason = $user->loginBlockReason()) {
            throw ApiException::forbidden($reason);
        }

        // Sesi tunggal lintas API dan web: perangkat sebelumnya tertendang
        $user->revokeAllTokens();
        return $user;
    }

    //Logout hanya mencabut token yang sedang dipakai, perangkat lain tidak akan terpengaruh
    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }

    //web: hapus sesi browser lain milik akun ini, sisakan sesi yang baru dibuat
    public function endOtherSessions(User $user, string $currentSessionId): void
    {
        $sesiLama = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->pluck('id');

        foreach ($sesiLama as $idLama) {
            Cache::put('pesan_sesi_'.$idLama, User::PESAN_SESI_DIGANTI, now()->addMinutes(30));
        }

        DB::table('sessions')
            ->whereIn('id', $sesiLama)
            ->delete();
    }
}
