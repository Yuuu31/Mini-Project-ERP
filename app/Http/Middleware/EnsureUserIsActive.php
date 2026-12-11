<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && ($reason = $user->loginBlockReason())) {
            $user->revokeAllTokens();   // akun di blokir: semua perangkat ikut keluar

            if ($request->isApi()) {
                throw ApiException::forbidden($reason);
            }

            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => $reason]);
        }

        return $next($request);
    }
}
