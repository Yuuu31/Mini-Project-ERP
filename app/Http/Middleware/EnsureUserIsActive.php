<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // akun di blokir: semua perangkat ikut keluar
        if ($reason = $user->loginBlockReason()) {
            $user->revokeAllTokens();

            if ($request->expectsJson()) {
                throw ApiException::forbidden($reason);
            }

            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => $reason]);
        }

        // Sesi/token ini dihapus karena login di perangkat lain
        if ($request->expectsJson() && $this->tokenSudahDiganti($request)) {
            throw ApiException::unauthorized(User::PESAN_SESI_DIGANTI);
        }

        if (! $request->expectsJson() && $this->sesiWebSudahDiganti($request, $user)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status_sesi', User::PESAN_SESI_DIGANTI);
        }

        return $next($request);
    }

    // Api: token ini sudah tidak ada di database, berarti sudah dihapus oleh login baru
    private function tokenSudahDiganti(Request $request): bool
    {
        return $request->bearerToken() !== null && $request->user()->currentAccessToken() === null;
    }

    // Web: sesi ini sudah dihapus dari tabel sessions oleh login baru
    private function sesiWebSudahDiganti(Request $request, User $user): bool
    {
        return ! DB::table('sessions')->where('id', $request->session()->getId())->exists();
    }
}
