<?php

namespace App\Http\Controllers;

use App\Services\AccountService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private AccountService $accounts) {}

    //Web (sessions)
    public function showLogin(): View
    {
        $pesanSesi = Cache::pull('pesan_sesi_'.session()->getId());
        return view('auth.login', ['pesanSesi' => $pesanSesi]);
    }

    //Dipakai API dan Web
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user  = $this->accounts->login($data['email'], $data['password']);

        if ($request->isApi()) {
            $token = $user->createToken('api')->plainTextToken;

            return ApiResponse::ok([
                'token' => $token,
                'user'  => $user->toSummary(),
            ], 'Login berhasil.');
        }

        Auth::login($user);
            $request->session()->regenerate();
            $this->accounts->endOtherSessions($user, $request->session()->getId());

            return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->isApi()) {
            $this->accounts->logout($request->user());

            return ApiResponse::ok([], 'Logout berhasil.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // API saja
    public function me(Request $request): JsonResponse
    {
        return ApiResponse::ok($request->user()->toSummary(), 'Data akun.');
    }
}
